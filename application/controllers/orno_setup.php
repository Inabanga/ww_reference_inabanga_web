<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Orno_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('orno_setup_model');
	}

	public function get_all_data(){
		$data['list'] = $this->orno_setup_model->get_all_data();

		$this->load->view('orno_setup_table_view',$data);
	}

	public function save_orno(){
		$arg = array(
				'orno_start' => $this->input->post('orno_start'),
				'orno_end' => $this->input->post('orno_end'),
				'user_id' => $this->input->post('user_id')
			);

		echo $this->orno_setup_model->save_orno($arg);
	}

}