<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Penalty_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('penalty_model');
	}

	//edit penalty popup form
	public function penalty_popup(){
		$id = $this->input->post('id');
		$data['id'] = $id;
		$data['list'] = $this->home_model->get_by_row('setup_penalty',"WHERE id = '{$id}'");

		$this->load->view('penalty_setup_edit_view',$data);
	}

	//update penalty
	public function update_penalty(){
		$arg = array(
			'id' => $this->input->post('id'),
			'penalty' => $this->input->post('penalty')
		);

		$result = $this->penalty_model->update_penalty($arg);

		echo $result;
	}

}