<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Signatory_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('signatory_model');
	}

	public function get_signatory(){
		$data['list'] = $this->signatory_model->get_signatory();

		$this->load->view('signatory_table_view',$data);
	}

	public function get_supplier_select(){
		$result = $this->home_model->get_supplier();

		echo json_encode($result);
	}

	public function signatory_save(){
		$arg = array(
				'signatory_type' => $this->input->post('signatory_type'),
				'signatory_name' => $this->input->post('signatory_name'),
			);

		echo $this->signatory_model->signatory_save($arg);
	}

	public function signatory_update(){
		$arg = array(
				'signatory_id' => $this->input->post('signatory_id'),
				'signatory_type' => $this->input->post('type'),
				'signatory_name' => $this->input->post('name')
			);

		echo $this->signatory_model->signatory_update($arg);
	}

	public function signatory_delete(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->signatory_model->signatory_delete($arg);
	}
}

?>