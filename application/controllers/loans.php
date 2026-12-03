<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Loans extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('loan_model');
	}

	public function save(){
		$arg = array(
				'product_id' => $this->input->post('product_id'),
	            'borrower_id' => $this->input->post('borrower_id'),
	            'disbursed_by' => $this->input->post('disbursed_by'),
	            'principal_amount' => str_replace(',','',$this->input->post('principal_amount')),
	            'loan_date' => date('Y-m-d',strtotime($this->input->post('loan_date'))),
	            'guarantor_id' => $this->input->post('guarantor_id'),
	            'loan_status' => $this->input->post('loan_status'),
	            'description' => $this->input->post('description'),
	            'interest_method' => $this->input->post('interest_method'),
	            'interest_type' => $this->input->post('interest_type'),
	            'loan_interest' => $this->input->post('loan_interest'),
	            'loan_interest_per' => $this->input->post('loan_interest_per'),
	            'loan_duration' => $this->input->post('loan_duration'),
	            'loan_duration_per' => $this->input->post('loan_duration_per'),
	            'repayment_cycle' => $this->input->post('repayment_cycle'),
	            'no_repayments' => $this->input->post('no_repayments')
			);

		echo $this->loan_model->save($arg);
	}

	public function get_loan_list(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);
		$data['list_table'] = $this->loan_model->get_loan_list($arg);

		$this->load->view('loan_list_table_view',$data);
	}

	public function delete(){
		$id = $this->input->post('id');

		echo $this->loan_model->delete($id);

	}

	public function update(){
		$arg = array(
				'id' => $this->input->post('id'),
				'first_name' => $this->input->post('first_name'),
				'last_name' => $this->input->post('last_name'),
				'business_name' => $this->input->post('business_name'),
				'unique_no' => $this->input->post('unique_no'),
				'gender' => $this->input->post('gender'),
				'address' => $this->input->post('address'),
				'city' => $this->input->post('city'),
				'province' => $this->input->post('province'),
				'mobile_no' => $this->input->post('mobile_no'),
				'email' => $this->input->post('email'),
				'birthdate' => date('Y-m-d',strtotime($this->input->post('birthdate'))),
				'zipcode' => $this->input->post('zipcode'),
				'landline_no' => $this->input->post('landline_no'),
				'working_status' => $this->input->post('working_status')
			);

		echo $this->borrowers_model->update($arg);
	}

	public function save_group(){
		$arg = array(
				'leader_id' => $this->input->post('leader_id'),
				'group_name' => $this->input->post('group_name'),
				'collector_name' => $this->input->post('collector_name'),
				'meeting_schedule' => $this->input->post('meeting_schedule'),
				'description' => $this->input->post('description'),
				'data' => json_decode($this->input->post('data'),true)
			);
		echo $this->borrowers_model->save_group($arg);
	}

	public function get_borrowers_group_list(){
		$data['list_table'] = $this->borrowers_model->get_borrowers_group_list();
		$data['list'] = $this->borrowers_model->get_borrowers_list();

		$this->load->view('borrowers_group_list_table_view',$data);
	}

	public function update_group(){
		$arg = array(
				'borrower_group_id' => $this->input->post('id'),
				'leader_id' => $this->input->post('leader_id'),
				'group_name' => $this->input->post('group_name'),
				'collector_name' => $this->input->post('collector_name'),
				'meeting_schedule' => $this->input->post('meeting_schedule'),
				'description' => $this->input->post('description'),
				'data' => json_decode($this->input->post('data'),true)
			);
		echo $this->borrowers_model->update_group($arg);
	}

	public function delete_group(){
		$id = $this->input->post('id');

		echo $this->borrowers_model->delete_group($id);

	}

	public function lists(){
		$id = $this->input->post('id');
		
		$data['details'] = $this->loan_model->get_details($id);
		$data['borrowers_details'] = $this->loan_model->get_borrower_details($data['details']['borrower_id']);
		$data['loan_schedule'] = $this->loan_model->get_loan_schedule($id);
		$data['payment'] = $this->loan_model->get_payment($id);

		$this->load->view('loan_list_details_view',$data);
	}

	public function save_repayments(){
		$arg = array(
				'loan_id' => $this->input->post('loan_id'),
				'repayment_amount' => str_replace(',','',$this->input->post('repayment_amount')),
				'repayment_method' => $this->input->post('repayment_method'),
				'no_payments' => $this->input->post('no_payments'),
				'collection_date' => date('Y-m-d',strtotime($this->input->post('collection_date'))),
				'collection_by' => $this->input->post('collection_by')
			);
		echo $this->loan_model->save_repayments($arg);
	}

}

?>
