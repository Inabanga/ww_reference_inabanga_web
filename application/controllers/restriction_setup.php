<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Restriction_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('restriction_setup_model');
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->restriction_setup_model->get_all_data();

		$this->load->view('restriction_setup_table_view',$data);
	}

	//save restriction
	public function save_restriction(){
		$arg = array(
				'user_id' => $this->input->post('user_id'),
				'module' => $this->input->post('module')
			);

		echo $this->restriction_setup_model->save_restriction($arg);
	}

	//delete restriction
	public function delete_restriction(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->restriction_setup_model->delete_restriction($arg); 
	}
}