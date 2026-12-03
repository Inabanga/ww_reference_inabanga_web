<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Login extends CI_Controller{

	public function __construct(){
		parent::__construct();	
	}
	
	public function index(){
		$data['title'] = "Meter Reading System";
		$data['message'] = $this->session->flashdata('login_message');
		$this->load->view('login_view',$data);
	}
	
	public function login_error(){
		$data['message'] = $this->session->flashdata('login_message');
		$data['title'] = "Meter Reading System Login Page";
		$this->load->view('login_view',$data);
	}

	public function login_multiple(){
		$data['message'] = $this->session->flashdata('login_message');
		$data['title'] = "Meter Reading System Login Page";
		$this->load->view('login_view',$data);
	}
}

?>