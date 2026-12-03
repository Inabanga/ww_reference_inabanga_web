<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sequence_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('sequence_setup_model');
	}

	//get available customers per zones
	public function get_customers(){
		$arg = array(
				'zone' => $this->input->post('zone'),
				'book' => $this->input->post('book')
		);
	

		$data['list'] = $this->sequence_setup_model->get_customers($arg); 

		/*echo json_encode($result );*/

		$this->load->view('sequence_table_view',$data);
	}

	//save sequence
	public function save(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true)
		);

		echo $this->sequence_setup_model->save($arg);
	}

}