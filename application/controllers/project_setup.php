<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Project_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('project_setup_model');
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->project_setup_model->get_all_data();

		$this->load->view('project_setup_table_view',$data);
	}

	//save zone
	public function save_project(){
		$arg = array(
				'project_name' => $this->input->post('project_name'),
				'location' => $this->input->post('location'),
				'book' => $this->input->post('book_no')
			);

		echo $this->project_setup_model->save_project($arg);
	}

	//update project
	public function update_project(){
		$arg = array(
				'id' => $this->input->post('id'),
				'project_name' => $this->input->post('project_name'),
				'location' => $this->input->post('location'),
				'book' => $this->input->post('book')
			);

		echo $this->project_setup_model->update_project($arg);
	}

	//delete project
	public function delete_project(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->project_setup_model->delete_project($arg); 
	}

	public function get_project_list(){
		$arg = array(
					'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->project_setup_model->get_project_list($arg);

		$this->load->view('project_list_table_view',$data);
	}

	public function run_export(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('date_to')))
			);		
		
		$data['list'] = $this->project_setup_model->get_project_list($arg);

		$filename = "project_list_".$arg['datefrom']."_".$arg['dateto'];
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('project_list_table_view',$data);
	}

	public function check_zone(){
		$arg = array(
			'id' => $this->input->get('id'),
			'zone' => $this->input->get('zone'),
			'book' => $this->input->get('book')
		);

		$result = $this->project_setup_model->check_zone($arg);

		echo json_encode($result);
	}

	public function get_zones(){
		$result = $this->project_setup_model->get_zones();

		echo json_encode($result);
	}

}