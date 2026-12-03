<?php	if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Verifylogin extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
	}
	
	public function index(){
		$this->load->library('form_validation');
		
		$this->form_validation->set_rules('username','Username','trim|required|xss_clean');
		$this->form_validation->set_rules('password','Password','trim|required|xss_clean|callback_check_database');
		
		if($this->form_validation->run() == FALSE){
			$this->session->set_flashdata('login_message','Invalid username or password');
			redirect('','refresh');
		}else{
			redirect('index.php/home','refresh');
			/*$date = date('Y-m-d');
			$result = $this->home_model->get_num_rows("task_logs","WHERE rundate = '{$date}'");*/

			/*if($result >= '4'){	
				redirect('index.php/home','refresh');
			}else{
			 	$this->form_validation->set_message('check_database','Penalty not generated for this day! Please manually generate!');
			 	$this->session->set_flashdata('login_message','Penalty not generated for this day! Please manually generate!');
			 	redirect('','refresh');
			}*/
		}
	}
	
	public function check_database($password){
		$username = $this->input->post('username');
		
		$result = $this->user_model->login($username,$password);
		
		if($result){
			$sess_array = array();
			foreach($result as $row){
				$sess_array = array(
					'id' => $row->id,
					'username' => $row->username,
					'fullname' => $row->user_fullname,
					'type_user' => $row->type_user,
					'status' => $row->status,
					'project_code' => $row->proj_code,
					'project_main' => $row->proj_main,
					'employee_id' => $row->employee_id
				);
				$this->session->set_userdata($sess_array);
			}
			return TRUE;
		}else{
			$this->form_validation->set_message('check_database','Invalid username or password');
			return FALSE;
		}
	}
	
}

