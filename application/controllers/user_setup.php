<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->user_model->get_all_data();

		$this->load->view('user_setup_table_view',$data);
	}

	//save user
	public function save_user(){
		$arg = array(
				'fullname' => $this->input->post('fullname'),
				'project_id' => $this->input->post('project_id'),
				'type_user' => $this->input->post('type_user'),
				'username' => $this->input->post('username'),
				'password' => $this->input->post('password'),
				'dept_code' => $this->input->post('dept_code')
			);

		echo $this->user_model->save_user($arg);
	}

	//delete user
	public function delete_user(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->user_model->delete_user($arg);
	}

	//update user
	public function update_user(){
		$arg = array(
			'id' => $this->input->post('id'),
			'fullname' => $this->input->post('fullname'),
            'project_id' => $this->input->post('project_id'),
            'type_user' => $this->input->post('type_user'),
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'),
            'dept_code' => $this->input->post('dept_code')
		);

		echo $this->user_model->update_user($arg);
	}

	//update password
	public function update_password(){
		$arg = array(
				'id' => $this->input->post('id'),
				'username' => $this->input->post('username'),
				'new_password' => $this->input->post('new_password')
			);

		echo $this->user_model->update_password($arg);
	}

}