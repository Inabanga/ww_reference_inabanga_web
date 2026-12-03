<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Application_installation_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('application_installation_model');

		$this->head = $this->home_model->get_header();
	}

	//display data
	public function get_application_data(){
		// echo $this->application_installation_model->update_expire_applicant();
		$data['listdata'] = $this->application_installation_model->get_application_data();

		$this->load->view('application_installation_table_view',$data);
	}

	//get customer data
	public function get_customer_data(){
		$data['listdata'] = $this->application_installation_model->get_customer_data($this->input->post('customer_id'));

		$this->load->view('application_installation_table_view',$data);
	}

	//get active application
	public function get_active_application(){
		$arg = array(
			'zone_id' => $this->input->post('zone_id'),
			'book_id' => $this->input->post('book_id'),
			'type' => $this->input->post('type')
		);
		$data['list'] = $this->application_installation_model->get_active_application($arg);

		$this->load->view('applicant_list_table_view',$data);
	}

	//get customer application
	public function get_customer_application(){
		$data['list'] = $this->application_installation_model->get_customer_application($this->input->post('customer_id'));

		$this->load->view('applicant_list_table_view',$data);
	}

	public function get_item_enter(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND description LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->application_installation_model->get_item_enter($where);

		echo json_encode($result);
	}

	//save application and installation setup
	public function save(){
		$arg = array(
				'data2' => json_decode($this->input->post('data2'),true),
				'applicant' => $this->input->post('applicant'),
				'address' => $this->input->post('address'),
				'brgy_id' => $this->input->post('brgy_id'),
				'contact_no' => $this->input->post('contact_no'),
				'near' => $this->input->post('near'),
				//'application_date' => date('Y-m-d',strtotime($this->input->post('application_date'))),
				'is_senior_citizen' => $this->input->post('is_senior_citizen'),
				'senior_citizen_expiry' => (!empty($this->input->post('senior_citizen_expiry'))) ? date('Y-m-d',strtotime($this->input->post('senior_citizen_expiry'))) : '',
				'is_pwd' => $this->input->post('is_pwd'),
				'orient_date' => date('Y-m-d',strtotime($this->input->post('orient_date'))),
				'orient_tstart' => date('h:i A',strtotime($this->input->post('orient_tstarted'))),
				'orient_tfinish' => date('h:i A',strtotime($this->input->post('orient_tfinished'))),
				'oriented_by' => $this->input->post('oriented_by'),
				'house_no' => $this->input->post('house_no'),
				'street_name' => $this->input->post('street_name'),
				'sitio' => $this->input->post('sitio'),
				'town' => $this->input->post('town'),
				'province' => $this->input->post('province'),
				'business_type' => $this->input->post('business_type'),
				'settings' => $this->input->post('settings'),
				'applicant_old_id' => $this->input->post('applicant_old_id'),
				'applicant_old' => $this->input->post('applicant_old'),
				'non_revenue' => $this->input->post('non_revenue')
			);

		echo $this->application_installation_model->save($arg);
	}

	//inspect
	public function inspect(){
		$data['list_main'] = $this->application_installation_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->application_installation_model->get_detail_id($this->input->post('id'));
		$data['id'] = $this->input->post('id');

		$this->load->view('inspect_view',$data);
	}

	//approve
	public function approve(){
		$data['list_main'] = $this->application_installation_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->application_installation_model->get_detail_id($this->input->post('id'));
		$data['id'] = $this->input->post('id');

		$this->load->view('approve_view',$data);
	}

	//activate
	public function activate(){
		$data['list_main'] = $this->application_installation_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->application_installation_model->get_detail_id($this->input->post('id'));
		$data['classification'] = $this->home_model->get_by('setup_classification',"WHERE status = 'ACTIVE'");
		$data['id'] = $this->input->post('id');
		$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE'");
		// $data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");
		$data['rate'] = $this->home_model->get_by('setup_rate',"WHERE status = 'ACTIVE' ORDER BY class_name");
		$data['meter_brand'] = $this->home_model->get_by('setup_meter_brand',"WHERE status = 'ACTIVE'");

		$this->load->view('activate_view',$data);
	}

	// public function delete(){
	// 	$arg = array(
	// 			'id' => $this->input->post('id')
	// 		);

	// 	echo $this->customer_setup_model->delete($arg);
	// }

	//reject
	public function rejected_status(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->application_installation_model->rejected_status($arg);
	}

	//update inspect
	public function update_inspect(){
		$arg = array(
				'id' => $this->input->post('id'),
				'no_mat' => $this->input->post('no_mat'),
				'no_row' => $this->input->post('no_row'),
				'no_expe' => $this->input->post('no_expe'),
				'status' => $this->input->post('status'),
				'insp_date' => date('Y-m-d',strtotime($this->input->post('insp_date'))),
				'insp_tstart' => date('h:i A',strtotime($this->input->post('insp_tstart'))),
				'insp_tfinish' => date('h:i A',strtotime($this->input->post('insp_tfinish'))),
				'remark' => $this->input->post('remark'),
				'insp_by'  => $this->input->post('insp_by')
			);

		echo $this->application_installation_model->update_inspect($arg);
	}

	//update approve
	public function update_approve(){
		$arg = array(
				'id' => $this->input->post('id'),
				'status' => $this->input->post('status'),
				'app_amount' => $this->input->post('app_amount'),
				'paid_date' => $this->input->post('paid_date'),
				'or_no' => $this->input->post('or_no'),
				'approved_date' => date('Y-m-d',strtotime($this->input->post('approved_date')))
			);

		echo $this->application_installation_model->update_approve($arg);
	}

	//update application and installation setup
	public function update(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true),
				'id' => $this->input->post('id'),
				'status' => $this->input->post('status'),
				'class_id' => $this->input->post('class_id'),
				'class' => $this->input->post('class'),
				'mtr_no' => $this->input->post('mtr_no'),
				'mtr_brand' => $this->input->post('mtr_brand'),
				'init_rdg' => $this->input->post('init_rdg'),
				'nearest_wmno' => $this->input->post('nearest_wmno'),
				'inst_date' => $this->input->post('inst_date'),
				'inst_tstart' => $this->input->post('inst_tstart'),
				'inst_tfinish' => $this->input->post('inst_tfinish'),
				'zone_id' => $this->input->post('zone_id'),
				'book_id' => $this->input->post('book_id'),
				'conformed' => $this->input->post('conformed'),
				'zone' => $this->input->post('zone'),
				'sizes_code' => $this->input->post('sizes_code'),
            	'class_code' => $this->input->post('class_code'),
				// 'book' => $this->input->post('book'),
				'care_of' => $this->input->post('care_of') 
			);

		echo $this->application_installation_model->update($arg);
	}

	//get customer details
	public function details(){
		$id = $this->input->post('id');

		$data['list_main'] = $this->application_installation_model->get_main_id($id);
		$data['list'] = $this->application_installation_model->get_details($id);
		$data['id'] = $id;

		$this->load->view('application_details_view',$data);
	}

	//take picture
	public function take_picture(){
		$id = $this->input->post('id');

		$data['list_main'] = $this->application_installation_model->get_main_id($id);
		$data['id'] = $id;

		$this->load->view('applicant_picture_view',$data);
	}

	//update take picture
	public function update_picture(){
		$applicant_picture = $this->input->post('applicant_picture');
		$app_id = $this->input->post('app_id');

		$applicant = $this->application_installation_model->get_main_id($app_id);
		$filename = $app_id . '-' . $applicant['applicant'] . '.png';
		if ( trim($applicant_picture) != '' ) {
			$img_data = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $applicant_picture));


			file_put_contents($_SERVER['DOCUMENT_ROOT'].'/sogodreading/applicant-images/'.$filename, $img_data); // dev site

			// file_put_contents($_SERVER['DOCUMENT_ROOT'].'/applicant-images/'.$filename, $img_data); // LIVE

			$update = array(
				'applicant_picture' => $filename
			);
			$this->db->where('id',$app_id);
			$this->db->update('setup_application_installation',$update);
		}
		
		echo '1';
	}

	public function edit(){
		$this->load->model('water_rate_setup_model');

		$data['list_main'] = $this->application_installation_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->application_installation_model->get_detail_id($this->input->post('id'));
		$data['discount_detail'] = $this->application_installation_model->get_discount_detail_id($this->input->post('id'));
		$data['classification'] = $this->home_model->get_by('setup_classification',"WHERE status = 'ACTIVE'");
		$data['discount'] = $this->home_model->get_by('setup_discount',"WHERE status = 'ACTIVE'");
		$data['id'] = $this->input->post('id');
		$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' ORDER BY project_name,book");
		$data['mtr_brand'] = $this->home_model->get_by('setup_meter_brand',"WHERE status = 'ACTIVE'");
		$data['rate'] = $this->water_rate_setup_model->get_all_data();

		$this->load->view('customer_edit_view',$data);
	}

	public function customer_edit(){
		$arg = array(
				'data2' => json_decode($this->input->post('data2'),true),
				'id' => $this->input->post('id'),
				'acct_no' => $this->input->post('acct_no'),
				'contact_no' => $this->input->post('contact_no'),
				'near' => $this->input->post('near'),
				'nearest_wmno' => $this->input->post('nearest_wmno'),
				'care_of' => $this->input->post('care_of'),
				'system_id' => $this->input->post('system_id'),
	            'flow_meter' => $this->input->post('flow_meter'),
	            'tap_stand' => $this->input->post('tap_stand'),
	            'x' => $this->input->post('x'),
	            'y' => $this->input->post('y'),
	            'elevation' => $this->input->post('elevation')

				// 'remark' => $this->input->post('remark'),
				// 'class_id' => $this->input->post('class_id'),
				// 'class' => $this->input->post('class'),
				// 'mtr_no' => $this->input->post('mtr_no'),
				// 'mtr_brand' => $this->input->post('mtr_brand'),
				// 'zone_id' => $this->input->post('zone_id'),
				// 'book_id' => $this->input->post('book_id'),
				// 'zone' => $this->input->post('zone'),
				// 'book' => $this->input->post('book'),
				
			);

		echo $this->application_installation_model->edit($arg);
	}

	public function edit_name(){
		$this->load->model('water_rate_setup_model');

		$data['main'] = $this->application_installation_model->get_main_id($this->input->post('id'));
		$data['rate'] = $this->water_rate_setup_model->get_all_data();
		$data['brand'] = $this->home_model->get_by('setup_meter_brand',"WHERE status = 'ACTIVE'");
		$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');
		$data['brgy'] = $this->home_model->get_by2('lgu_brgy_setup',"WHERE stat = 'ACTIVE'");

		$this->load->view('customer_edit_name_view',$data);
	}

	public function update_name(){
		$arg = array(
			'customer_id' => $this->input->post('customer_id'),
			'customer_name' => $this->input->post('customer_name'),
			'business_type' => $this->input->post('business_type'),
			'address' => $this->input->post('address'),
			'rate_id' => $this->input->post('rate_id'),
			'rate' => $this->input->post('rate'),
			'zone_id' => $this->input->post('zone_id'),
			'book_id' => $this->input->post('book_id')
		);

		echo $this->application_installation_model->update_name($arg);
	}

	public function get_acct_no(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			$where = "WHERE account_no LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->application_installation_model->get_acct_nos($where);

		echo json_encode($result);
	}

	//manual activation
	public function manual_activation(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->application_installation_model->manual_activation($arg);
	}

	public function view(){
		$data['list_main'] = $this->application_installation_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->application_installation_model->get_detail_id($this->input->post('id'));
		$data['classification'] = $this->home_model->get_by('setup_classification',"WHERE status = 'ACTIVE'");
		$data['id'] = $this->input->post('id');
		$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE'");
		$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");
		$data['rate'] = $this->home_model->get_by('setup_rate',"WHERE status = 'ACTIVE'");
		$data['meter_brand'] = $this->home_model->get_by('setup_meter_brand',"WHERE status = 'ACTIVE'");

		$this->load->view('customer_view',$data);
	}

	public function run_export(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$zone_id = $this->input->get('zone_id');
		$book_id = $this->input->get('book_id');
		$type = $this->input->get('type');

		$data['zone'] = $this->home_model->get_by_row('setup_zone',"WHERE project_name = '{$zone_id}' AND book = '{$book_id}'");
		// $data['book'] = $this->home_model->get_by_row('setup_book',"WHERE id = '{$book_id}'");

		$arg = array(
			'zone_id' => $zone_id,
			'book_id' => $book_id,
			'type' => $type
		); 

		$data['customer_list'] = $this->application_installation_model->get_active_application($arg);
	
		$filename = "customer_list_".$data['zone']['project_name'].'-'.$data['zone']['book'];

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('customer_export_view',$data);

		
	}

	public function print_customer_list($zone_id = '', $book_id = '',$type) { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$data['zone'] = $this->home_model->get_by_row('setup_zone',"WHERE project_name = '{$zone_id}' AND book = '{$book_id}'");
		// $data['book'] = $this->home_model->get_by_row('setup_book',"WHERE id = '{$book_id}'");

		$arg = array(
			'zone_id' => $zone_id,
			'book_id' => $book_id,
			'type' => $type
		);

		$data['customer_list'] = $this->application_installation_model->get_active_application($arg);
		$data['header'] = $this->head;
		
		$this->load->view('print/print_customer_list_view', $data);
		
	}

	public function upload_picture(){
		$id = $this->input->post('id');

		$data['list_main'] = $this->application_installation_model->get_main_id($id);
		$data['id'] = $id;

		$this->load->view('customer_picture_view',$data);
	}

	public function near(){
		$data['customer'] = $this->home_model->get_by('setup_application_installation',"WHERE status = 'ACTIVE'");

		$this->load->view('near_view',$data);
	}

	//get accounts
	public function get_accounts(){
		$q = $this->input->get('q');		
		$search = $this->input->get('search');
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			if($search == 'account_no'){
				$where = "AND account_no LIKE '%{$this->db->escape_str($row)}%'";
			}elseif($search == 'account_name'){
				$where = "AND applicant LIKE '%{$this->db->escape_str($row)}%'";
			}elseif($search == 'meter_no'){
				$where = "AND mtr_no LIKE '%{$this->db->escape_str($row)}%'";
			}
		}
			
		$result = $this->application_installation_model->get_accounts($where);

		echo json_encode($result);
	}

	//update penalty exception
	public function update_penalty_exception(){
		$id = $this->input->post('id');

		$update = array(
			'penalty_exception' => $this->input->post('except_penalty')
		);

		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);

		echo '1';
	}

	public function update_senior_citizen(){
		$id = $this->input->post('id');

		$update = array(
			'senior_citizen' => $this->input->post('is_senior_citizen')
		);

		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);

		$this->db2 = $this->load->database('otherdb', TRUE);

		$this->db->select('*');
		$this->db->from('setup_application_installation');
		$this->db->where('id',$id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			if($row['b_type'] == 'BUSINESS'){
				$update = array('senior_citizen' => $this->input->post('is_senior_citizen'));
				$this->db2->where('business_number',$row['b_ref_id']);
				$this->db2->where('type_entry','Waterworks');
				$this->db2->update('qpsii_lgusystem.ebplo_business_list',$update);
			}else{
				$update = array('senior_citizen' => $this->input->post('is_senior_citizen'));
				$this->db2->where('pp_person_code',$row['b_ref_id']);
				$this->db2->where('type_entry','Waterworks');
				$this->db2->update('qpsii_lgusystem.hr_person_profile',$update);
			}
		}
		$this->db2->close();

		echo '1';
	}

	public function update_non_revenue(){
		$id = $this->input->post('id');

		$update = array(
			'non_revenue' => $this->input->post('non_revenue')
		);

		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);

		echo '1';
	}

	public function add_free_usage(){
		$data['main'] = $this->application_installation_model->get_main_id($this->input->post('id'));

		$this->load->view('customer_add_discount_usage_view',$data);
	}

	public function update_discount_usage(){
		$arg = array(
			'customer_id' => $this->input->post('customer_id'),
			'discount_usage' => str_replace(',','',$this->input->post('discount_usage'))
		);

		echo $this->application_installation_model->update_discount_usage($arg);
	}

	//get applicants list (default)
	public function get_applicants_list_default(){
		$arg = array(
			'date_from' => date('Y-m-d',strtotime($this->input->post('date_from'))),
			'date_to' => date('Y-m-d',strtotime($this->input->post('date_to')))
		);

		$data['list'] = $this->application_installation_model->get_applicants_list_default($arg);
		$data['list_inspection'] = $this->application_installation_model->get_applicants_list_default_inspection($arg);
		$data['list_approved'] = $this->application_installation_model->get_applicants_list_default_approved($arg);
		$data['list_installed'] = $this->application_installation_model->get_applicants_list_default_installed($arg);
		$data['list_activation'] = $this->application_installation_model->get_applicants_list_default_activation($arg);
		$data['list_expired'] = $this->application_installation_model->get_applicants_list_default_expired($arg);

		$this->load->view('applicants_list_table_view',$data);
	}

	//get applicants list (filter)
	public function get_applicants_list(){
		$arg = array(
			'date_from' => date('Y-m-d',strtotime($this->input->post('date_from'))),
			'date_to' => date('Y-m-d',strtotime($this->input->post('date_to')))
		);

		$data['list'] = $this->application_installation_model->get_applicants_list($arg);
		$data['list_inspection'] = $this->application_installation_model->get_applicants_list_inspection($arg);
		$data['list_approved'] = $this->application_installation_model->get_applicants_list_approved($arg);
		$data['list_installed'] = $this->application_installation_model->get_applicants_list_installed($arg);
		$data['list_activation'] = $this->application_installation_model->get_applicants_list_activation($arg);
		$data['list_expired'] = $this->application_installation_model->get_applicants_list_expired($arg);

		$this->load->view('applicants_list_table_view',$data);
	}

	public function reconnect(){
		$arg = array(
			'id' => $this->input->post('id'),
			'name' => $this->input->post('name')
		);

		echo $this->application_installation_model->reconnect($arg);
	}

	public function add_customer(){
		$arg = array(
				'business_type' => $this->input->post('business_type'),
	            'customer_name' => $this->input->post('customer_name'),
	            'house_no' => $this->input->post('house_no'),
	            'street_name' => $this->input->post('street_name'),
	            'sitio' => $this->input->post('sitio'),
	            'brgy' => $this->input->post('brgy'),
	            'town' => $this->input->post('town'),
	            'province' => $this->input->post('province'),
	            'addr' => $this->input->post('addr'),
	            'rate_id'=> $this->input->post('rate_id'),
	            'rate'=> $this->input->post('rate'),
	            'mtr_brand' => $this->input->post('mtr_brand'),
	            'mtr_no' => $this->input->post('mtr_no'),
	            'zone_id' => $this->input->post('zone_id'),
	            'book_id'=> $this->input->post('book_id'),
	            'contact_no' => $this->input->post('contact_no'),
	            'inst_date' => date('Y-m-d',strtotime($this->input->post('inst_date'))),
	            'is_senior_citizen' => $this->input->post('is_senior_citizen'),
				'senior_citizen_expiry' => (!empty($this->input->post('senior_citizen_expiry'))) ? date('Y-m-d',strtotime($this->input->post('senior_citizen_expiry'))) : '',
				'is_pwd' => $this->input->post('is_pwd'),
	            'sequence_no' => $this->input->post('sequence_no')
			);

		echo $this->application_installation_model->add_customer($arg);
	}

	public function manual_activate(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->application_installation_model->manual_activate($arg);
	}

	public function get_old_accounts(){
		$result = $this->application_installation_model->get_old_accounts($this->input->get('business_type'));

		echo json_encode($result);
	}

	public function delete_customer(){
		echo $this->application_installation_model->delete_customer($this->input->post('id'));
	}

	public function hard_delete_customer(){
		echo $this->application_installation_model->hard_delete_customer($this->input->post('id'));
	}

	public function manual_disconnect_customer(){
		echo $this->application_installation_model->manual_disconnect_customer($this->input->post('id'));
	}

	public function reopen_customer(){
		echo $this->application_installation_model->reopen_customer($this->input->post('id'));
	}

	public function manual_payment(){
		$data['customer_id'] = $this->input->post('id');
		$data['customer_name'] = $this->site_model->get_row('setup_application_installation', array('status' =>  'ACTIVE','id' => $this->input->post('id')));

		$this->load->view('customer_manual_payment_view',$data);
	}

	public function manual_pay(){
		$arg = array(
			'customer_id' => $this->input->post('customer_id'),
			'amount' => str_replace(',','',$this->input->post('amount')),
			'date' => date('Y-m-d',strtotime($this->input->post('date'))),
			'or_no' => $this->input->post('or_no'),
			'particulars' => $this->input->post('particulars')
		);

		echo $this->application_installation_model->manual_pay($arg);
	}

	//get reading
	public function reading(){
		$id = $this->input->post('id');

		$result = $this->application_installation_model->get_reading($id);
		$data['customer'] = $this->site_model->get_row('setup_application_installation', array('status' =>  'ACTIVE','id' => $this->input->post('id')));
		$data['id'] = $id;

		$data['jan_mnt'] = "";
		$data['jan_yr'] = "";
		$data['jan_reading'] = "0";
		$data['jan_consume'] = "0";
		$data['jan_amount'] = "0.00";

		$data['feb_mnt'] = "";
		$data['feb_yr'] = "";
		$data['feb_reading'] = "0";
		$data['feb_consume'] = "0";
		$data['feb_amount'] = "0.00";

		$data['mar_mnt'] = "";
		$data['mar_yr'] = "";
		$data['mar_reading'] = "0";
		$data['mar_consume'] = "0";
		$data['mar_amount'] = "0.00";

		$data['apr_mnt'] = "";
		$data['apr_yr'] = "";
		$data['apr_reading'] = "0";
		$data['apr_consume'] = "0";
		$data['apr_amount'] = "0.00";

		$data['may_mnt'] = "";
		$data['may_yr'] = "";
		$data['may_reading'] = "0";
		$data['may_consume'] = "0";
		$data['may_amount'] = "0.00";

		$data['jun_mnt'] = "";
		$data['jun_yr'] = "";
		$data['jun_reading'] = "0";
		$data['jun_consume'] = "0";
		$data['jun_amount'] = "0.00";

		$data['jul_mnt'] = "";
		$data['jul_yr'] = "";
		$data['jul_reading'] = "0";
		$data['jul_consume'] = "0";
		$data['jul_amount'] = "0.00";

		$data['aug_mnt'] = "";
		$data['aug_yr'] = "";
		$data['aug_reading'] = "0";
		$data['aug_consume'] = "0";
		$data['aug_amount'] = "0.00";

		$data['sep_mnt'] = "";
		$data['sep_yr'] = "";
		$data['sep_reading'] = "0";
		$data['sep_consume'] = "0";
		$data['sep_amount'] = "0.00";

		$data['oct_mnt'] = "";
		$data['oct_yr'] = "";
		$data['oct_reading'] = "0";
		$data['oct_consume'] = "0";
		$data['oct_amount'] = "0.00";

		$data['nov_mnt'] = "";
		$data['nov_yr'] = "";
		$data['nov_reading'] = "0";
		$data['nov_consume'] = "0";
		$data['nov_amount'] = "0.00";

		$data['dec_mnt'] = "";
		$data['dec_yr'] = "";
		$data['dec_reading'] = "0";
		$data['dec_consume'] = "0";
		$data['dec_amount'] = "0.00";

		if(!empty($result)){
			foreach($result as $row){
				if($row['mnt'] == 'January'){
					$data['jan_mnt'] = $row['mnt'];
					$data['jan_yr'] = $row['yr'];
					$data['jan_reading'] = $row['reading'];
					$data['jan_consume'] = $row['consume'];
					$data['jan_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'February'){
					$data['feb_mnt'] = $row['mnt'];
					$data['feb_yr'] = $row['yr'];
					$data['feb_reading'] = $row['reading'];
					$data['feb_consume'] = $row['consume'];
					$data['feb_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'March'){
					$data['mar_mnt'] = $row['mnt'];
					$data['mar_yr'] = $row['yr'];
					$data['mar_reading'] = $row['reading'];
					$data['mar_consume'] = $row['consume'];
					$data['mar_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'April'){
					$data['apr_mnt'] = $row['mnt'];
					$data['apr_yr'] = $row['yr'];
					$data['apr_reading'] = $row['reading'];
					$data['apr_consume'] = $row['consume'];
					$data['apr_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'May'){
					$data['may_mnt'] = $row['mnt'];
					$data['may_yr'] = $row['yr'];
					$data['may_reading'] = $row['reading'];
					$data['may_consume'] = $row['consume'];
					$data['may_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'June'){
					$data['jun_mnt'] = $row['mnt'];
					$data['jun_yr'] = $row['yr'];
					$data['jun_reading'] = $row['reading'];
					$data['jun_consume'] = $row['consume'];
					$data['jun_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'July'){
					$data['jul_mnt'] = $row['mnt'];
					$data['jul_yr'] = $row['yr'];
					$data['jul_reading'] = $row['reading'];
					$data['jul_consume'] = $row['consume'];
					$data['jul_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'August'){
					$data['aug_mnt'] = $row['mnt'];
					$data['aug_yr'] = $row['yr'];
					$data['aug_reading'] = $row['reading'];
					$data['aug_consume'] = $row['consume'];
					$data['aug_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'September'){
					$data['sep_mnt'] = $row['mnt'];
					$data['sep_yr'] = $row['yr'];
					$data['sep_reading'] = $row['reading'];
					$data['sep_consume'] = $row['consume'];
					$data['sep_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'October'){
					$data['oct_mnt'] = $row['mnt'];
					$data['oct_yr'] = $row['yr'];
					$data['oct_reading'] = $row['reading'];
					$data['oct_consume'] = $row['consume'];
					$data['oct_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'November'){
					$data['nov_mnt'] = $row['mnt'];
					$data['nov_yr'] = $row['yr'];
					$data['nov_reading'] = $row['reading'];
					$data['nov_consume'] = $row['consume'];
					$data['nov_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'December'){
					$data['dec_mnt'] = $row['mnt'];
					$data['dec_yr'] = $row['yr'];
					$data['dec_reading'] = $row['reading'];
					$data['dec_consume'] = $row['consume'];
					$data['dec_amount']= $row['Amount'];
				}
			}
		}

		$this->load->view('application_reading_view',$data);
	}

	public function run_export_reading(){
		$id = $this->input->get('id');

		$result = $this->application_installation_model->get_reading($id);
		$data['customer'] = $this->site_model->get_row('setup_application_installation', array('status' =>  'ACTIVE','id' => $this->input->get('id')));
		$data['id'] = $id;

		$data['jan_mnt'] = "";
		$data['jan_yr'] = "";
		$data['jan_reading'] = "0";
		$data['jan_consume'] = "0";
		$data['jan_amount'] = "0.00";

		$data['feb_mnt'] = "";
		$data['feb_yr'] = "";
		$data['feb_reading'] = "0";
		$data['feb_consume'] = "0";
		$data['feb_amount'] = "0.00";

		$data['mar_mnt'] = "";
		$data['mar_yr'] = "";
		$data['mar_reading'] = "0";
		$data['mar_consume'] = "0";
		$data['mar_amount'] = "0.00";

		$data['apr_mnt'] = "";
		$data['apr_yr'] = "";
		$data['apr_reading'] = "0";
		$data['apr_consume'] = "0";
		$data['apr_amount'] = "0.00";

		$data['may_mnt'] = "";
		$data['may_yr'] = "";
		$data['may_reading'] = "0";
		$data['may_consume'] = "0";
		$data['may_amount'] = "0.00";

		$data['jun_mnt'] = "";
		$data['jun_yr'] = "";
		$data['jun_reading'] = "0";
		$data['jun_consume'] = "0";
		$data['jun_amount'] = "0.00";

		$data['jul_mnt'] = "";
		$data['jul_yr'] = "";
		$data['jul_reading'] = "0";
		$data['jul_consume'] = "0";
		$data['jul_amount'] = "0.00";

		$data['aug_mnt'] = "";
		$data['aug_yr'] = "";
		$data['aug_reading'] = "0";
		$data['aug_consume'] = "0";
		$data['aug_amount'] = "0.00";

		$data['sep_mnt'] = "";
		$data['sep_yr'] = "";
		$data['sep_reading'] = "0";
		$data['sep_consume'] = "0";
		$data['sep_amount'] = "0.00";

		$data['oct_mnt'] = "";
		$data['oct_yr'] = "";
		$data['oct_reading'] = "0";
		$data['oct_consume'] = "0";
		$data['oct_amount'] = "0.00";

		$data['nov_mnt'] = "";
		$data['nov_yr'] = "";
		$data['nov_reading'] = "0";
		$data['nov_consume'] = "0";
		$data['nov_amount'] = "0.00";

		$data['dec_mnt'] = "";
		$data['dec_yr'] = "";
		$data['dec_reading'] = "0";
		$data['dec_consume'] = "0";
		$data['dec_amount'] = "0.00";

		if(!empty($result)){
			foreach($result as $row){
				if($row['mnt'] == 'January'){
					$data['jan_mnt'] = $row['mnt'];
					$data['jan_yr'] = $row['yr'];
					$data['jan_reading'] = $row['reading'];
					$data['jan_consume'] = $row['consume'];
					$data['jan_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'February'){
					$data['feb_mnt'] = $row['mnt'];
					$data['feb_yr'] = $row['yr'];
					$data['feb_reading'] = $row['reading'];
					$data['feb_consume'] = $row['consume'];
					$data['feb_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'March'){
					$data['mar_mnt'] = $row['mnt'];
					$data['mar_yr'] = $row['yr'];
					$data['mar_reading'] = $row['reading'];
					$data['mar_consume'] = $row['consume'];
					$data['mar_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'April'){
					$data['apr_mnt'] = $row['mnt'];
					$data['apr_yr'] = $row['yr'];
					$data['apr_reading'] = $row['reading'];
					$data['apr_consume'] = $row['consume'];
					$data['apr_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'May'){
					$data['may_mnt'] = $row['mnt'];
					$data['may_yr'] = $row['yr'];
					$data['may_reading'] = $row['reading'];
					$data['may_consume'] = $row['consume'];
					$data['may_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'June'){
					$data['jun_mnt'] = $row['mnt'];
					$data['jun_yr'] = $row['yr'];
					$data['jun_reading'] = $row['reading'];
					$data['jun_consume'] = $row['consume'];
					$data['jun_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'July'){
					$data['jul_mnt'] = $row['mnt'];
					$data['jul_yr'] = $row['yr'];
					$data['jul_reading'] = $row['reading'];
					$data['jul_consume'] = $row['consume'];
					$data['jul_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'August'){
					$data['aug_mnt'] = $row['mnt'];
					$data['aug_yr'] = $row['yr'];
					$data['aug_reading'] = $row['reading'];
					$data['aug_consume'] = $row['consume'];
					$data['aug_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'September'){
					$data['sep_mnt'] = $row['mnt'];
					$data['sep_yr'] = $row['yr'];
					$data['sep_reading'] = $row['reading'];
					$data['sep_consume'] = $row['consume'];
					$data['sep_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'October'){
					$data['oct_mnt'] = $row['mnt'];
					$data['oct_yr'] = $row['yr'];
					$data['oct_reading'] = $row['reading'];
					$data['oct_consume'] = $row['consume'];
					$data['oct_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'November'){
					$data['nov_mnt'] = $row['mnt'];
					$data['nov_yr'] = $row['yr'];
					$data['nov_reading'] = $row['reading'];
					$data['nov_consume'] = $row['consume'];
					$data['nov_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'December'){
					$data['dec_mnt'] = $row['mnt'];
					$data['dec_yr'] = $row['yr'];
					$data['dec_reading'] = $row['reading'];
					$data['dec_consume'] = $row['consume'];
					$data['dec_amount']= $row['Amount'];
				}
			}
		}
	
		$filename = "meter_reading_".$data['customer']->account_no;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('application_reading_export_view',$data);

		
	}

	public function print_customer_reading($id) { 
		$result = $this->application_installation_model->get_reading($id);
		$data['customer'] = $this->site_model->get_row('setup_application_installation', array('status' =>  'ACTIVE','id' => $id));
		$data['id'] = $id;

		$data['jan_mnt'] = "";
		$data['jan_yr'] = "";
		$data['jan_reading'] = "0";
		$data['jan_consume'] = "0";
		$data['jan_amount'] = "0.00";

		$data['feb_mnt'] = "";
		$data['feb_yr'] = "";
		$data['feb_reading'] = "0";
		$data['feb_consume'] = "0";
		$data['feb_amount'] = "0.00";

		$data['mar_mnt'] = "";
		$data['mar_yr'] = "";
		$data['mar_reading'] = "0";
		$data['mar_consume'] = "0";
		$data['mar_amount'] = "0.00";

		$data['apr_mnt'] = "";
		$data['apr_yr'] = "";
		$data['apr_reading'] = "0";
		$data['apr_consume'] = "0";
		$data['apr_amount'] = "0.00";

		$data['may_mnt'] = "";
		$data['may_yr'] = "";
		$data['may_reading'] = "0";
		$data['may_consume'] = "0";
		$data['may_amount'] = "0.00";

		$data['jun_mnt'] = "";
		$data['jun_yr'] = "";
		$data['jun_reading'] = "0";
		$data['jun_consume'] = "0";
		$data['jun_amount'] = "0.00";

		$data['jul_mnt'] = "";
		$data['jul_yr'] = "";
		$data['jul_reading'] = "0";
		$data['jul_consume'] = "0";
		$data['jul_amount'] = "0.00";

		$data['aug_mnt'] = "";
		$data['aug_yr'] = "";
		$data['aug_reading'] = "0";
		$data['aug_consume'] = "0";
		$data['aug_amount'] = "0.00";

		$data['sep_mnt'] = "";
		$data['sep_yr'] = "";
		$data['sep_reading'] = "0";
		$data['sep_consume'] = "0";
		$data['sep_amount'] = "0.00";

		$data['oct_mnt'] = "";
		$data['oct_yr'] = "";
		$data['oct_reading'] = "0";
		$data['oct_consume'] = "0";
		$data['oct_amount'] = "0.00";

		$data['nov_mnt'] = "";
		$data['nov_yr'] = "";
		$data['nov_reading'] = "0";
		$data['nov_consume'] = "0";
		$data['nov_amount'] = "0.00";

		$data['dec_mnt'] = "";
		$data['dec_yr'] = "";
		$data['dec_reading'] = "0";
		$data['dec_consume'] = "0";
		$data['dec_amount'] = "0.00";

		if(!empty($result)){
			foreach($result as $row){
				if($row['mnt'] == 'January'){
					$data['jan_mnt'] = $row['mnt'];
					$data['jan_yr'] = $row['yr'];
					$data['jan_reading'] = $row['reading'];
					$data['jan_consume'] = $row['consume'];
					$data['jan_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'February'){
					$data['feb_mnt'] = $row['mnt'];
					$data['feb_yr'] = $row['yr'];
					$data['feb_reading'] = $row['reading'];
					$data['feb_consume'] = $row['consume'];
					$data['feb_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'March'){
					$data['mar_mnt'] = $row['mnt'];
					$data['mar_yr'] = $row['yr'];
					$data['mar_reading'] = $row['reading'];
					$data['mar_consume'] = $row['consume'];
					$data['mar_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'April'){
					$data['apr_mnt'] = $row['mnt'];
					$data['apr_yr'] = $row['yr'];
					$data['apr_reading'] = $row['reading'];
					$data['apr_consume'] = $row['consume'];
					$data['apr_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'May'){
					$data['may_mnt'] = $row['mnt'];
					$data['may_yr'] = $row['yr'];
					$data['may_reading'] = $row['reading'];
					$data['may_consume'] = $row['consume'];
					$data['may_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'June'){
					$data['jun_mnt'] = $row['mnt'];
					$data['jun_yr'] = $row['yr'];
					$data['jun_reading'] = $row['reading'];
					$data['jun_consume'] = $row['consume'];
					$data['jun_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'July'){
					$data['jul_mnt'] = $row['mnt'];
					$data['jul_yr'] = $row['yr'];
					$data['jul_reading'] = $row['reading'];
					$data['jul_consume'] = $row['consume'];
					$data['jul_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'August'){
					$data['aug_mnt'] = $row['mnt'];
					$data['aug_yr'] = $row['yr'];
					$data['aug_reading'] = $row['reading'];
					$data['aug_consume'] = $row['consume'];
					$data['aug_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'September'){
					$data['sep_mnt'] = $row['mnt'];
					$data['sep_yr'] = $row['yr'];
					$data['sep_reading'] = $row['reading'];
					$data['sep_consume'] = $row['consume'];
					$data['sep_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'October'){
					$data['oct_mnt'] = $row['mnt'];
					$data['oct_yr'] = $row['yr'];
					$data['oct_reading'] = $row['reading'];
					$data['oct_consume'] = $row['consume'];
					$data['oct_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'November'){
					$data['nov_mnt'] = $row['mnt'];
					$data['nov_yr'] = $row['yr'];
					$data['nov_reading'] = $row['reading'];
					$data['nov_consume'] = $row['consume'];
					$data['nov_amount']= $row['Amount'];
				}

				if($row['mnt'] == 'December'){
					$data['dec_mnt'] = $row['mnt'];
					$data['dec_yr'] = $row['yr'];
					$data['dec_reading'] = $row['reading'];
					$data['dec_consume'] = $row['consume'];
					$data['dec_amount']= $row['Amount'];
				}
			}
		}
		$data['header'] = $this->head;
		
		$this->load->view('print/print_customer_reading_view', $data);
		
	}

}