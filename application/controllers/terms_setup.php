<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Terms_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('terms_model');
	}

	public function get_terms(){
		$data['list'] = $this->terms_model->get_terms();

		$this->load->view('terms_table_view',$data);
	}

	public function get_supplier_select(){
		$result = $this->home_model->get_supplier();

		echo json_encode($result);
	}

	public function terms_save(){
		$arg = array(
				'term_name' => $this->input->post('term_name'),
				'term_days' => $this->input->post('term_days'),
			);

		echo $this->terms_model->terms_save($arg);
	}

	public function terms_update(){
		$arg = array(
				'term_id' => $this->input->post('term_id'),
				'term_name' => $this->input->post('term_name'),
				'term_days' => $this->input->post('term_days')
			);

		echo $this->terms_model->terms_update($arg);
	}

	public function terms_delete(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->terms_model->terms_delete($arg);
	}
}

?>