<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Customer_ledger extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('customer_ledger_model');
	}

	public function get_ledger(){
		$customer_id = $this->input->post('customer_id');
		$data = array();

		$results = $this->customer_ledger_model->get_ledger($customer_id); 

		$no = $this->input->post('start');
        foreach ($results as $row) 
        {
            
            $no++;
            $reading_date = ($row->reading_date == '') ? 'N/A' : date('m/d/Y',strtotime($row->reading_date));
            $penalty_date = ($row->penalty_date == '') ? 'N/A' : date('m/d/Y',strtotime($row->penalty_date));
            $disconnection_date = ($row->disconnection_date == '') ? 'N/A' : date('m/d/Y',strtotime($row->disconnection_date));
            $data[] = array($row->id,$row->trans_no,date('m/d/Y',strtotime($row->trans_date)), $row->particulars,$reading_date,$row->reading,$row->usage,$penalty_date,$disconnection_date, number_format($row->debit,2), number_format($row->credit,2),number_format($row->balance,2));
        }

		$output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->customer_ledger_model->count_all($customer_id),
            "recordsFiltered" => $this->customer_ledger_model->count_filtered($customer_id),
            "data" => $data,
        );
        //output to json format



        echo json_encode($output);
	}

	public function get_customer_ledger_list(){
		$arg = array(
				'applicant' => $this->input->post('applicant')
			);
		$data['list_table'] = $this->customer_ledger_model->get_customer_ledger_list($arg);

		$this->load->view('customer_ledger_table_list_view',$data);
	}


	public function get_ledger_list(){
		$id = $this->input->post('applicant');
		$arg = array(
				'applicant' => $this->input->post('applicant'),
				'view_all' => $this->input->post('view_all')
			);
		$this->load->model('home_model');

		$data['ledger'] = $this->customer_ledger_model->get_ledger_list($arg);
		$data['customer_ledger'] = $this->customer_ledger_model->get_customer_ledger_list($arg);
		$data['customer'] = $this->home_model->get_by_row('setup_application_installation',"WHERE id = '{$id}'");
		
 
		$this->load->view('ledger_table_view',$data);
	}

	public function run_export(){
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$id = $this->input->get('id');
		$account_no = $this->input->get('account_no');

		$arg = array(
			'applicant' => $this->input->get('id')
		);

		$data['list'] = $this->customer_ledger_model->get_ledger_list($arg);
		$data['account_no'] = $account_no;
		//$data['customer_ledger'] = $this->customer_ledger_model->get_customer_ledger_list($id);

		$filename = "ledger_".$account_no;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('ledger_export_view',$data);
	}

	public function get_promissory_details(){
		$arg = array(
				'trans_id' => $this->input->post('trans_id'),
				'customer_id' => $this->input->post('customer_id')
		);
		$data['list'] = $this->customer_ledger_model->get_promissory_details($arg);

		$this->load->view('ledger_details_table_view',$data);
	}

	public function ledger_bypass(){
		$data['fullname'] = $this->session->userdata('fullname');
		$data['username'] = $this->session->userdata('username');
		$data['title'] = "Ledger Bypass";

		$this->load->view('ledger_bypass_view', $data);
	}

	public function get_ledger_bypass_list(){
		$id = $this->input->post('applicant');
		$arg = array(
				'applicant' => $this->input->post('applicant'),
				'view_all' => $this->input->post('view_all')
			);
		$this->load->model('home_model');

		$data['ledger'] = $this->customer_ledger_model->get_ledger_list($arg);
		$data['customer_ledger'] = $this->customer_ledger_model->get_customer_ledger_list($arg);
		$data['customer'] = $this->home_model->get_by_row('setup_application_installation',"WHERE id = '{$id}'");
		
		$this->load->view('ledger_bypass_table_view',$data);
	}

	public function delete_ledger_bypass(){
		$arg = array(
			'id' => $this->input->post('id')
		);

		echo $this->customer_ledger_model->delete_ledger_bypass($arg);
	}

	public function ledger_bypass_duplicate(){
		$data['fullname'] = $this->session->userdata('fullname');
		$data['username'] = $this->session->userdata('username');
		$data['title'] = "Ledger Bypass Duplicate";
		$data['duplicate'] = $this->customer_ledger_model->get_double_entry();

		$this->load->view('ledger_bypass_duplicate_view', $data);
	}

	public function get_ledger_bypass_duplicate_list(){
		$id = $this->input->post('applicant');
		$arg = array(
				'applicant' => $this->input->post('applicant'),
				'view_all' => $this->input->post('view_all'),
				'trans_date' => $this->input->post('trans_date')
			);
		$this->load->model('home_model');

		$data['ledger'] = $this->customer_ledger_model->get_ledger_list_duplicate($arg);
		$data['customer_ledger'] = $this->customer_ledger_model->get_customer_ledger_list($arg);
		$data['customer'] = $this->home_model->get_by_row('setup_application_installation',"WHERE id = '{$id}'");
		
		$this->load->view('ledger_bypass_table_view',$data);
	}

	public function delete_all(){
		echo $this->customer_ledger_model->delete_all();
	}
}

?>