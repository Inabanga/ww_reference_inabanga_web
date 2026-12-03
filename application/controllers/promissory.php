<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Promissory extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('promissory_model');
		$this->load->model('application_installation_model');
	}

	//generate promissory
	public function generate(){
		$arg = array(
				'customer_id' => $this->input->post('customer_id'),
				'billing_id' => $this->input->post('billing_id'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'amount' => str_replace(',','',$this->input->post('amount')),
				'terms' => str_replace(',','',$this->input->post('terms')),
				'staggard' => $this->input->post('staggard')
			);

		echo $this->promissory_model->generate($arg);
	}

	//save promissory
	public function save(){
		$arg = array(
				'customer_id' => $this->input->post('customer_id'),
				'customer_name' => $this->input->post('customer_name'),
				'billing_id' => $this->input->post('billing_id'),
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'amount' => str_replace(',','',$this->input->post('amount')),
				'terms' => str_replace(',','',$this->input->post('terms')),
				'staggard' => $this->input->post('staggard'),
				'id' => $this->input->post('id'),
				'acct_no' => $this->input->post('acct_no'),
				'data' => json_decode($this->input->post('data'),true)
			);

		echo $this->promissory_model->save($arg);
	}

	//promissory list
	public function get_promissory_list(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);
		$data['list_table'] = $this->promissory_model->get_promissory_list($arg);

		$this->load->view('promissory_list_table_view',$data);
	}

	//get promissory customer
	public function get_promissory(){
		$arg = array('id' => $this->input->get('id'));

		$result = $this->promissory_model->get_promissory($arg);

		echo json_encode($result);
	}

	public function get_details_id(){
		$id = $this->input->post('id');

		$data['list_table'] = $this->promissory_model->get_details_id($id);

		$this->load->view('promissory_list_tables_view',$data);
	}

	public function delete(){
		$id = $this->input->post('id');

		echo $this->promissory_model->delete($id);

	}

	//billing customer
	public function get_billing_customer(){
		$customer_id = $this->input->get('customer_id');

		$result = $this->payment_model->get_billing_customer($customer_id);

		echo json_encode($result);
	}

	public function get_payment_account(){
		$data['list'] = $this->payment_model->get_payment_account();

		$this->load->view('payment_account_setup_table_view',$data);
	}

	public function save_setup(){
		$arg = array(
				'payment_account' => $this->input->post('payment_account'),
				'account_id' => $this->input->post('account_id'),
				'account_code' => $this->input->post('account_code'),
				'amount' => str_replace(',','',$this->input->post('amount'))
		);
		echo $this->payment_model->save_setup($arg);
	}

	public function delete_setup(){
		echo $this->payment_model->delete_setup($this->input->post('id'));
	}

	public function get_payment_account_id(){
		$arg = array(
				'id' => $this->input->get('id')
		);

		$result = $this->payment_model->get_payment_account_id($arg);

		echo json_encode($result);
	}

	public function update_setup(){
		$arg = array(
				'id' => $this->input->post('id'),
				'payment_account' => $this->input->post('payment'),
				'account_id' => $this->input->post('account_id'),
				'account_code' => $this->input->post('account_code'),
				'amount' => str_replace(',','',$this->input->post('amount'))
		);

		echo $this->payment_model->update_setup($arg);
	}

	public function get_accounts(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			 $where = "AND payment_account LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->payment_model->get_accounts($where);

		echo json_encode($result);
	}

	public function details(){
		$id = $this->input->post('id');
		$customer_id = $this->input->post('customer_id');

		$data['list'] = $this->promissory_model->get_details($id,$customer_id);
		$data['list_main'] = $this->application_installation_model->get_main_id($customer_id);
		$data['id'] = $id;

		$this->load->view('promissory_details_view',$data);
	}

	public function get_bills(){
		$id = $this->input->get('id');

		$result = $this->promissory_model->get_bills($id);

		echo json_encode($result);
	}

	public function update_term_date(){
		$arg = array(
			'term_date' => date('Y-m-d',strtotime($this->input->post('term_date'))),
			'id' => $this->input->post('id'),
			'trans_id' => $this->input->post('trans_id'),
			'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
			'customer_id' => $this->input->post('customer_id')
		);

		echo $this->promissory_model->update_term_date($arg);
	}
}

?>
