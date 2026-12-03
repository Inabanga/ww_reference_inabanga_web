<?php
defined('BASEPATH') or exit('No direct script access allowed');

include 'Classes/PHPExcel/IOFactory.php';


class etrack extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('etrack_model', 'model');
		$this->load->model('Payment_model', 'payment');
		$this->load->model('customer_setup_model','customer');
		// $this->load->library('uuid');

		if (!$this->session->userdata('username')) {
			redirect('', 'refresh');
		}
	}

	public function index()
	{
		if (!$this->session->userdata('id')) {
			redirect('', 'refresh');
		} else {
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');


			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Upload Payment";

			if (!$this->input->get('id')) {
				$data['id'] = '';
				$data['list'] = '';
			} else {
				$data['id'] = $id = $this->input->get('id');
				$data['list'] = $this->home_model->get_by_row('setup_payment_trans_date', "WHERE id = '{$id}'");
			}

			$restrictions = $this->site_model->get_result('setup_restrictions', array('user_id' => $this->session->userdata('type_user'), 'module' => 'SETUP'));

			$this->load->view('etrack_upload', $data);
		}
	}
	public function getData()
	{
		$data['list'] = $this->model->getData();
		dd($data['list']);

		$this->load->view('etrack_upload', $data);
	}


	public function do_upload_payment(){
		$upload_path = './uploads/payments/';
		$config = array(
            'upload_path'   => $upload_path,
            'allowed_types' => '*'                     
        );
		$this->load->library('upload', $config);

		$current_date = date('Y-m-d');

		$ctr_ufilename = $_FILES['payment']['name'];
		$exp_ufilename = explode('.', $ctr_ufilename);
		$file_ext = end($exp_ufilename);
		$uploaded_filename = '';

		$ctr_upload = FALSE;
		
		$filename	 = $current_date . $ctr_ufilename;
		
					
		switch ( strtoupper(ENVIRONMENT) ) { 
			case 'PRODUCTION':
					$uploaded_file = $_SERVER['DOCUMENT_ROOT'] . '/uploads/payments/' . $filename;
				break;
			default:
					$uploaded_file = $_SERVER['DOCUMENT_ROOT'] . '/waterworks/uploads/payments/' . $filename;
				break;
		}
		if ( file_exists($uploaded_file) ) { unlink($uploaded_file);}

		$config['file_name'] 	= $filename; 
		
		$this->upload->initialize($config);
		if ( $this->upload->do_upload('payment') ) {
			$upload_data = $this->upload->data(); 
			
			$uploaded_filename = $upload_data['file_name'];
			$ctr_upload = true;
		}else {
			$error_upload = $this->upload->display_errors();
			// print_r($error_upload);
			// exit();
			$this->session->set_flashdata('upload_payment_err_msg', $error_upload);
		}
		
		$file_data = $upload_path . $uploaded_filename;
		$save=false;
		if ( file_exists($file_data) && ( trim($uploaded_filename) != '' && $ctr_upload ) ) { 
			$inputFileName 	= $file_data; 
			$objPHPExcel 	= PHPExcel_IOFactory::load($inputFileName);
			$allDataInSheet = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
			$arrayCount 	= count($allDataInSheet);  // Here get total count of row in that Excel sheet

  
			$date = $allDataInSheet[12]['AF'];
			$remitance = $allDataInSheet[11]['AF'];
			$newDate = date("Y-m-d", strtotime($date));
		
			$uuid=$this->model->find_uuid($newDate,$remitance);  
			if($uuid==''){
					$this->session->set_flashdata('Invalid reference', $error_upload);
					return;
			}
			
			$this->db->where('batchId',$uuid);
			$this->db->delete('ledger'); 

			$this->db->where('batchId',$uuid);
			$this->db->where('remittance',$remitance);
			$this->db->delete('uploaded_payment'); 

			$this->db->where('batchId',$uuid);
			$this->db->delete('NotFoundPayment'); 

		    $this->db->where('batchId',$uuid);
			$this->db->delete('payment_details'); 
			
			$this->db->where('batchId',$uuid);
			$this->db->delete('payment_main'); 
	
 

			 for ( $i = 20; $i <= $arrayCount; $i++ ) {  
				
				
				$orNo = $allDataInSheet[$i]['H'];
				$customerName = $allDataInSheet[$i]['R'];  
				$payment = $allDataInSheet[$i]['AK'];  
				$remarks = $allDataInSheet[$i]['Z'];  
			    $customerId=0;
				$customer= $this->customer->find_one_by_name($customerName);

				$key= "WATER FEE";
				$result=strpos($remarks, $key); 
				if($result===false) continue;
				
				if(empty(($customer))){
					// print_r('no record'. $customerName); 
					$notfound = array(  
					'transdate' => $newDate,
					'customerName' => $customerName,
					'remittance' => $remitance  ,
					'particulars' =>  $remarks, 
					'amount' => str_replace(',','', $payment), 
					'or_no' => $orNo ,
					'batchId' => $uuid ,
				);
				  $this->db->insert('NotFoundPayment',$notfound);
				  continue; 
				}
					// print_r($customerId);

				$customerId=$customer->id;
				$zone_id=$customer->zone_id;
				$address=$customer->address;
				
				
				$insert = array(  
				 	'trans_type' => 'PAYMENT', 
					'trans_date' => $newDate,
					'customer_id' =>$customerId,
					'customer_name' => $customerName,
					'particulars' =>  $remarks, 
					'credit' => str_replace(',','', $payment), 
					'or_no' => $orNo ,
					'batchId' => $uuid  
				);
				$this->db->insert('ledger',$insert);
				$save=true;

			 	$this->save_payment($insert,$zone_id,$address,$remitance,$uuid);

			}

			if($save){  
				$insert = array(  
				 	'trans_date' =>  $newDate, 
				 	'remittance' =>  $remitance, 
					'batchId' => $uuid,
				);
				$this->db->insert('uploaded_payment',$insert);
			} 
		}  

		
		if ( $ctr_upload )	 {
			$this->session->set_flashdata('upload_payment_msg', 'Payment uploaded successfully.');
		}
		
		foreach(glob($upload_data . '/*') as $file){ 
			if(is_file($file))
			{ 
				unlink($file); 
			 }
		 }

		// $this->delete_uploaded_files($upload_data);
		
		 redirect(base_url() . 'index.php/etrack');

	}

	public function delete_uploaded_files($upload_path)
	{
		foreach(glob($upload_path . '/*') as $file){ 
			if(is_file($file))
			{ 
				unlink($file); 
			 }
		 }
	}

	public function save_payment($data,$zone_id,$address,$remitance,$batchId){
 
		$data1 = array(array( 
					'meter_reading_id' =>  "0",
					'reading_id' =>  "0",
					'meter_reading_date' =>$data['trans_date'] ,
					'trans_date' =>$data['trans_date'] ,
					'amount' =>  $data['credit'],
					'paid' =>  $data['credit'],
					'typ' =>  "-", 
					'particulars' =>$data['particulars'] ,
					'trans_type' =>  'PAYMENT BILLING',
					'payment_account_id' => "0",
					'batchId' =>  $batchId,
					'id' => "0",
					'mode' => 'PAYMENT'
				));

		$arg =  array(
				'customer_id' =>$data['customer_id'], 
				'customer_name' =>$data['customer_name'],
				'address' =>$address,
				'zone_id' =>$zone_id,
 				'trans_date' =>$data['trans_date'],
				'total_amount' => $data['credit'] ,
				'total_amount_paid' => $data['credit'] ,
				'data' => $data1,
				'data1' => $data1,
				'advance' => "0",
				'advance_payment' =>"0",
				'discount' => "0",
				'or_no' =>$data['or_no'] ,
				'particulars' => $data['particulars'] ,
				'reference_no' =>  $remitance ,
				'penalty' => "0" ,
				'curr_yr' =>"0",
				'prev_yr' =>"0" ,
				'batchId' =>  $batchId,
				'total' => $data['credit'] ,
				'others' =>"0"
			);

		// echo '<pre>';
		// 	print_r($arg);
		// echo '</pre>'; 
	     $this->payment->save_uploaded_payment($arg);
	}
}