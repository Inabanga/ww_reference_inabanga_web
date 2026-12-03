<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Payment extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('payment_model');

		$this->head = $this->home_model->get_header();
	}

	public function save(){
		$arg = array(
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'address' => $this->input->post('customer_addr'),
				'zone_id' => $this->input->post('zone_id'),
 				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'total_amount_paid' => str_replace(',','',$this->input->post('total_amount_paid')),
				'data' => json_decode($this->input->post('data'),true),
				'data1' => json_decode($this->input->post('data1'),true),
				'advance' => str_replace(',','',$this->input->post('advance')),
				'advance_payment' => $this->input->post('advance_payment'),
				'discount' => str_replace(',','',$this->input->post('discount')),
				'or_no' => $this->input->post('or_no'),
				'particulars' => $this->input->post('particulars'),
				'reference_no' => $this->input->post('ref_no'),
				'penalty' => $this->input->post('penalty'),
				'curr_yr' => $this->input->post('curr_yr'),
				'prev_yr' => $this->input->post('prev_yr'),
				'total' => $this->input->post('total'),
				'others' => $this->input->post('others')
			);

		echo $this->payment_model->save($arg);
	}

	//save cashiering
	public function save_cashiering(){
		$arg = array(
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'address' => $this->input->post('address'),
 				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'total_amount' => str_replace(',','',$this->input->post('total_amount')),
				'item_details' => json_decode($this->input->post('item_details'),true),
				'cashiering_details' => json_decode($this->input->post('cashiering_details'),true),
				'or_no' => $this->input->post('or_no'),
				'particulars' => $this->input->post('particulars'),
				'cash_flow' => $this->input->post('cash_flow')
				// 'amount_paid' => $this->input->post('amount_paid')
			);

		echo $this->payment_model->save_cashiering($arg);
	}

	//payment list
	public function get_payment_list(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);
		$data['list_table'] = $this->payment_model->get_payment_list($arg);
		// $data['cashiering_list'] = $this->payment_model->get_cashiering_list($arg);

		$this->load->view('payment_list_table_view',$data);
	}

	//delete payment
	public function delete(){
		$id =  $this->input->post('id');

		echo $this->payment_model->delete($id);

	}

	//get billing customer
	public function get_billing_customer(){
		$customer_id = $this->input->get('customer_id');

		$result = $this->payment_model->get_billing_customer($customer_id);

		echo json_encode($result);
	}

	public function get_customer_arrears(){
		$customer_id = $this->input->get('customer_id');

		$result = $this->payment_model->get_customer_arrears($customer_id);

		echo json_encode($result);
	}

	//display payment account
	public function get_payment_account(){
		$data['list'] = $this->payment_model->get_payment_account();

		$this->load->view('payment_account_setup_table_view',$data);
	}

	//save payment account
	public function save_setup(){
		$arg = array(
				'payment_account' => $this->input->post('payment_account'),
				'account_id' => $this->input->post('account_id'),
				'account_code' => $this->input->post('account_code'),
				'amount' => str_replace(',','',$this->input->post('amount'))
		);
		echo $this->payment_model->save_setup($arg);
	}

	public function get_payment_account_id(){
		$arg = array(
				'id' => $this->input->get('id')
		);

		$result = $this->payment_model->get_payment_account_id($arg);

		echo json_encode($result);
	}

	//update payment account
	public function update_setup(){
		$arg = array(
				'id' => $this->input->post('id'),
				'payment_account' => $this->input->post('payment_account'),
				'account_id' => $this->input->post('account_id'),
				'account_code' => $this->input->post('account_code'),
				'amount' => str_replace(',','',$this->input->post('amount'))
		);

		echo $this->payment_model->update_setup($arg);
	}

	//delete payment account
	public function delete_setup(){
		$arg = array(
				'id' => $this->input->post('id')
		);

		echo $this->payment_model->delete_setup($arg);
	}

	public function get_accounts(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+ /', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND payment_account LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->payment_model->get_accounts($where);

		echo json_encode($result);
	}

	public function get_discount(){
		$customer_id = $this->input->get('customer_id');

		$result = $this->payment_model->get_discount($customer_id);

		echo json_encode($result);
	}

	public function get_ref_no(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			$where = "AND (acct_no LIKE '%{$this->db->escape_str($row)}%' or applicant LIKE '%{$this->db->escape_str($row)}%' or  account_no LIKE '%{$this->db->escape_str($row)}%')";
		}
			
		$result = $this->payment_model->get_ref_no($where);

		echo json_encode($result);
	}

	public function getsearch(){
		$filter = $this->input->post('filter');
		$search = $this->input->post('search');
		$where = "";

		switch($filter){
			case "account_no":
					$where = "AND account_no LIKE '%{$search}'";
				break;
			case "reference_no":
					$where = "AND acct_no LIKE '%{$search}%'";
				break;
			case "account_name":
					$where = "AND applicant LIKE '%{$search}%'";
				break;
		}
		

		$data['list'] = $this->home_model->get_by("setup_application_installation","WHERE status <> 'REJECTED' {$where}");
		$data['mode'] = $this->input->post('mode');

		$this->load->view('account_details_table_view',$data);
	}

	public function get_acct_no(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			$where = "AND account_no LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->payment_model->get_acct_no($where);

		echo json_encode($result);
	}

	public function get_acct_name(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			$where = "AND applicant LIKE '%{$this->db->escape_str($row)}%'";
		}
		$result = $this->payment_model->get_acct_name($where);
		echo json_encode($result);
	}

	public function check_orno(){
		$or_no = $this->input->get('or_no');

		$result = $this->payment_model->check_orno($or_no);

		echo json_encode($result);
	}

	public function get_daily_collection(){
		$datefrom = date('Y-m-d',strtotime($this->input->post('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->post('dateto')));

		$data['list'] = $this->payment_model->get_daily_collection($datefrom,$dateto);

		$this->load->view('daily_collection_table_view',$data);
	}

	public function get_monthly_collection(){
		$month = date('Y-m-d',strtotime($this->input->post('monthly_coll')));

		$data['list'] = $this->payment_model->get_monthly_collection_byzone($month);
		$data['list1'] = $this->payment_model->get_monthly_collection_bydate($month);
		$data['list2'] = $this->payment_model->get_monthly_collection_byteller($month);

		$this->load->view('monthly_collection_table_view',$data);
	}

	public function get_daily_report(){
		$arg = array(
			'daily' => date('Y-m-d',strtotime($this->input->post('daily'))),
			'teller' => $this->input->post('teller')
		);
		$data['list'] = $this->payment_model->get_daily_report($arg);

		$this->load->view('daily_report_table_view',$data);
	}

	public function print_payment($payment_id = '') { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$data['main'] = $this->payment_model->get_main_id($payment_id);
		$data['details'] = $this->payment_model->get_detail_id($payment_id);
		$data['header'] = $this->head;
		
		$this->load->view('print/print_payment_view', $data);
	}

	public function print_cashiering($payment_id = '') { 
		$user_id = $this->session->userdata('userid');
		$branch_id = $this->session->userdata('branch_id');

		$data['main'] = $this->payment_model->get_main_cashiering_id($payment_id);
		$data['details'] = $this->payment_model->get_detail_cashiering_id($payment_id);
		$data['item_details'] = $this->payment_model->get_item_detail_cashiering_id($payment_id);
		$data['amount_words'] = $this->home_model->convert_number_to_words($data['main']['total_amount']);
		$data['header'] = $this->head;
		
		$this->load->view('print/print_cashiering_view', $data);
	}

	public function get_ending_balance_report(){
		$daily = date('Y-m-d',strtotime($this->input->post('daily')));

		$data['list'] = $this->payment_model->get_ending_balance_report($daily);

		$this->load->view('ending_balance_report_table_view',$data);
	}

	public function get_payment_tellers(){
		$result = $this->payment_model->get_payment_tellers($this->input->get('id'));

		echo json_encode($result);
	}

	public function get_next_term(){
		$id = $this->input->post('id');

		$data['list'] = $this->payment_model->get_next_term($id);

		$this->load->view('term_table_view',$data);
	}

	public function get_term(){
		$term_id = $this->input->get('term_id');

		$result = $this->payment_model->get_term($term_id);

		echo json_encode($result);
	}

	public function get_customer_byznacctno(){
		$search = $this->input->get('search');

		$result = $this->payment_model->get_customer_byznacctno($search);

		echo json_encode($result);
	}

	public function get_customer_byaccountno(){
		$search = $this->input->get('search');

		$result = $this->payment_model->get_customer_byaccountno($search);

		echo json_encode($result);
	}

	public function get_collection(){
		$date = $this->input->get('date');

		$result = $this->payment_model->get_collection($date);

		echo json_encode($result);
	}

	public function remove_penalty(){
		$id = $this->input->post('id');

		echo $this->payment_model->remove_penalty($id);
	}

	public function get_monthly_transaction(){
		$arg = array(
			'monthly' => date('Y-m-d',strtotime($this->input->post('monthly')))
		);

		$data['list'] = $this->payment_model->get_monthly_transaction($arg);

		$this->load->view('monthly_transaction_table_view',$data);
	}

	public function get_mlhuillier_collection(){
		$arg = array(
			'monthly' => date('Y-m-d',strtotime($this->input->post('monthly')))
		);

		$data['list'] = $this->payment_model->get_mlhuillier_collection($arg);

		$this->load->view('mlhuillier_collection_table_view',$data);
	}

	public function get_bayad_center_collection(){
		$arg = array(
			'monthly' => date('Y-m-d',strtotime($this->input->post('monthly')))
		);

		$data['list'] = $this->payment_model->get_bayad_center_collection($arg);

		$this->load->view('bayad_center_collection_table_view',$data);
	}

	public function compute(){
		$arg = array(
			'date_from' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
			'date_to' => date('Y-m-d',strtotime($this->input->post('dateto')))
		);

		echo $this->payment_model->compute($arg);
	}

	public function get_orno(){
		$result = $this->payment_model->get_orno();

		echo json_encode($result);
	}

	public function export_daily_collectors_report(){
		$this->load->model('home_model');
		$date = date('Y-m-d',strtotime($this->input->get('date')));
		$teller = $this->input->get('teller');

		$data['date'] = $date;
		$data['teller'] = $this->home_model->get_by_row('setup_users',"WHERE id = '{$teller}' AND status = 'ACTIVE'");

		$arg = array(
			'daily' => date('Y-m-d',strtotime($this->input->get('date'))),
			'teller' => $this->input->get('teller')
		);

		$data['list'] = $this->payment_model->get_daily_report($arg);

		$filename = "daily_collectors_report_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('daily_collectors_report_export_view',$data);
	}
}

?>