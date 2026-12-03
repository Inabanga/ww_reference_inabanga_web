<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Customer_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('customer_setup_model');
	}

	public function get_all_data(){
		$data['list'] = $this->customer_setup_model->get_all_data();

		$this->load->view('customer_setup_table_view',$data);
	}
 

	public function save(){
		$arg = array(
				'code' => $this->input->post('code'),
				'customer_name' => $this->input->post('customer_name'),
				'address' => $this->input->post('address'),
				'contact_no' => $this->input->post('contact_no'),
				'email' => $this->input->post('email')
			);

		echo $this->customer_setup_model->save($arg);
	}

	public function delete(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->customer_setup_model->delete($arg);
	}

	public function update_password(){
		$arg = array(
				'id' => $this->input->post('id'),
				'username' => $this->input->post('username'),
				'new_password' => $this->input->post('new_password')
			);

		echo $this->user_model->update_password($arg);
	}

	public function update(){
		$arg = array(
				'id' => $this->input->post('id'),
				'code' => $this->input->post('code'),
				'customer_name' => $this->input->post('customer_name'),
				'address' => $this->input->post('address'),
				'contact_no' => $this->input->post('contact_no'),
				'email' => $this->input->post('email')
			);

		echo $this->customer_setup_model->update($arg);
	}

}