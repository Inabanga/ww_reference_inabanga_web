<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Signatoryprint_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('signatoryprint_model');
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->signatoryprint_model->get_all_data();

		$this->load->view('signatoryprint_table_view',$data);
	}

	//save signatory print
	public function save_signatoryprint(){
		$arg = array(
				'form' => $this->input->post('form'),
				'form_name' => $this->input->post('form_name'),
	            'id' => $this->input->post('id'),
	            'name' => $this->input->post('name'),
	            'signatory' => $this->input->post('signatory'),
	            'signatory_name' => $this->input->post('signatory_name')
			);

		echo $this->signatoryprint_model->save_signatoryprint($arg);
	}

	//delete signatory print
	public function delete(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->signatoryprint_model->delete($arg);
	}

	//update signatory print
	public function update(){
		$arg = array(
				'id' => $this->input->post('id'),
	            'form' => $this->input->post('form'),
				'form_name' => $this->input->post('form_name'),
	            'name' => $this->input->post('name'),
	            'signatory' => $this->input->post('signatory'),
	            'signatory_name' => $this->input->post('signatory_name')
			);

		echo $this->signatoryprint_model->update($arg);
	}

}