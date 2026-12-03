<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Connection_fee_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('connection_fee_model');
	}

	//edit connection fee popup form
	public function connection_fee_popup(){
		$id = $this->input->post('id');
		$data['id'] = $id;
		$data['list'] = $this->home_model->get_by_row('setup_connection_fee',"WHERE id = '{$id}'");

		$this->load->view('connection_fee_setup_edit_view',$data);
	}

	//update penalty
	public function update_connection_fee(){
		$arg = array(
			'id' => $this->input->post('id'),
			'amount' => str_replace(',','',$this->input->post('amount'))
		);

		$result = $this->connection_fee_model->update_connection_fee($arg);

		echo $result;
	}

}