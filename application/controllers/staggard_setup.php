<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Staggard_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('staggard_setup_model');
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->staggard_setup_model->get_all_data();

		$this->load->view('staggard_table_view',$data);
	}

	//save staggard
	public function save_staggard(){
		$arg = array(
				'staggard_name' => $this->input->post('staggard_name'),
				'account_id' => $this->input->post('account_id'),
				'account_code' => $this->input->post('account_code')
			);

		echo $this->staggard_setup_model->save_staggard($arg);
	}

	//update staggard
	public function update_staggard(){
		$arg = array(
				'id' => $this->input->post('id'),
				'staggard_name' => $this->input->post('staggard_name'),
				'account_id' => $this->input->post('account_id'),
				'account_code' => $this->input->post('account_code')
			);

		echo $this->staggard_setup_model->update_staggard($arg);
	}

	//delete staggard
	public function delete_staggard(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->staggard_setup_model->delete_staggard($arg); 
	}

	public function get_staggard_list(){
		$arg = array(
					'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->staggard_setup_model->get_staggard_list($arg);

		$this->load->view('staggard_table_view',$data);
	}

	public function run_export(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('date_to')))
			);		
		
		$data['list'] = $this->staggard_setup_model->get_staggard_list($arg);

		$filename = "staggard_list_".$arg['datefrom']."_".$arg['dateto'];
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('staggard_table_view',$data);
	}

}