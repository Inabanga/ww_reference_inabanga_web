<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Payment_transdate_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('payment_transdate_model');
	}

	//display data
	public function get_all_data(){
		$id = $this->session->userdata('id');

		$data['list'] = $this->payment_transdate_model->get_all_data($id);

		$this->load->view('payment_transdate_table_view',$data);
	}

	public function get_transdate(){
					
		$result = $this->payment_transdate_model->get_transdate();

		echo json_encode($result);
	}

	//check trans date if exist
	public function check_data(){
		$id = $this->session->userdata('id');

		echo $this->payment_transdate_model->check_data($id);
	}

	//save payment trans date
	public function save_payment_transdate(){
		$arg = array(
				'date' => date('Y-m-d',strtotime($this->input->post('date'))),
				'user_id' => $this->input->post('id')
			);

		echo $this->payment_transdate_model->save_payment_transdate($arg);
	}

	//update payment trans date
	public function update_payment_transdate(){
		$arg = array(
				'id' => $this->input->post('id'),
				'date' => date('Y-m-d',strtotime($this->input->post('date'))),
				'user_id' => $this->input->post('user_id')
			);
		echo $this->payment_transdate_model->update_payment_transdate($arg);
	}

	//delete payment trans date
	public function delete(){
		$arg = array(
				'id' => $this->input->post('id')
			);
		echo $this->payment_transdate_model->delete($arg);
	}

}