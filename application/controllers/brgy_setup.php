<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Brgy_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('brgy_setup_model');
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->brgy_setup_model->get_all_data();

		$this->load->view('brgy_setup_table_view',$data);
	}

	//check for duplication
	public function check_brgy(){
		$brgy_code = $this->input->get('brgy_code');

		$result = $this->brgy_setup_model->check_brgy($brgy_code);

		echo json_encode($result);
	}

	//save brgy
	public function save_brgy(){
		$arg = array(
				'brgy_name' => $this->input->post('brgy_name'),
				'brgy_code' => $this->input->post('brgy_code')
			);

		echo $this->brgy_setup_model->save_brgy($arg);
	}

	//update brgy
	public function update_brgy(){
		$arg = array(
				'id' => $this->input->post('id'),
				'brgy_name' => $this->input->post('brgy_name'),
				'brgy_code' => $this->input->post('brgy_code')
			);

		echo $this->brgy_setup_model->update_brgy($arg);
	}

	//delete brgy
	public function delete_brgy(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->brgy_setup_model->delete_brgy($arg); 
	}

	public function get_brgy_list(){
		$arg = array(
					'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->brgy_setup_model->get_brgy_list($arg);

		$this->load->view('brgy_list_table_view',$data);
	}

	public function run_export(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('date_to')))
			);		
		
		$data['list'] = $this->brgy_setup_model->get_brgy_list($arg);

		$filename = "brgy_list_".$arg['datefrom']."_".$arg['dateto'];
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('brgy_list_table_view',$data);
	}

}