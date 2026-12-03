<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Classification_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('classification_setup_model');
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->classification_setup_model->get_all_data();

		$this->load->view('classification_setup_table_view',$data);
	}

	//check duplicate
	public function check_classification_code(){
		$arg = array(
			'code' => $this->input->get('code'),
			'id' => $this->input->get('id')
		);
		$result = $this->classification_setup_model->check_classification_code($arg);

		echo json_encode($result);
	}

	//save classification
	public function save_classification(){
		$arg = array(
				'classification_name' => $this->input->post('classification_name'),
				'classification_code' => $this->input->post('classification_code')
			);

		echo $this->classification_setup_model->save_classification($arg);
	}

	//update classification
	public function update_classification(){
		$arg = array(
				'id' => $this->input->post('id'),
				'classification_name' => $this->input->post('classification_name'),
				'classification_code' => $this->input->post('classification_code')
			);

		echo $this->classification_setup_model->update_classification($arg);
	}

	//delete classification
	public function delete_classification(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->classification_setup_model->delete_classification($arg); 
	}

	public function get_classification_list(){
		$arg = array(
					'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->classification_setup_model->get_classification_list($arg);

		$this->load->view('classification_list_table_view',$data);
	}

	public function run_export(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('date_to')))
			);		
		
		$data['list'] = $this->classification_setup_model->get_classification_list($arg);

		$filename = "classification_list_".$arg['datefrom']."_".$arg['dateto'];
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('classification_list_table_view',$data);
	}

}