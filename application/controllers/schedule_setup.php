<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Schedule_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('schedule_setup_model');
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->schedule_setup_model->get_all_data($this->input->post('month'));

		$this->load->view('schedule_setup_table_view',$data);
	}

	//save compute date per zone
	public function save_compute_date(){
		$reading_date = date('Y-m-d',strtotime($this->input->post('reading_date')));

		$result = $this->schedule_setup_model->save_compute_date($reading_date);

		if($result == '1'){
			$data['new_schedule'] = $this->schedule_setup_model->view_newly_schedule(date('Y-m-d',strtotime($this->input->post('reading_date'))));
			$this->load->view('schedule_setup_table_new_view',$data);
		}
	}

	//compute due date per zone
	public function get_due_date(){
		$reading_date = date('Y-m-d',strtotime($this->input->post('reading_date')));

		$due_date = date('m/d/Y',strtotime($reading_date.'+5 days'));

		echo $due_date;
	}

	//compute penalty date per zone
	public function get_penalty_date(){
		$reading_date = date('Y-m-d',strtotime($this->input->post('reading_date')));

		$due_date = date('m/d/Y',strtotime($reading_date.'+5 days'));

		$penalty_date = date('m/d/Y',strtotime($due_date.'+1 day'));

		echo $penalty_date;
	}

	//compute disconnection date per zone
	public function get_disconnection_date(){
		$reading_date = date('Y-m-d',strtotime($this->input->post('reading_date')));

		$due_date = date('m/d/Y',strtotime($reading_date.'+5 days'));

		$penalty_date = date('m/d/Y',strtotime($due_date.'+1 day'));

		$disconnection_date = date('m/d/Y',strtotime($penalty_date.'+7 weekdays'));

		echo $disconnection_date;
	}

	//save schedule
	public function save_schedule(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true)
			);

		echo $this->schedule_setup_model->save_schedule($arg);
	}

	//update schedule
	public function update_schedule(){
		$arg = array(
				'id' => $this->input->post('id'),
				'data' => json_decode($this->input->post('data'),true)
			);

		echo $this->schedule_setup_model->update_schedule($arg);
	}

	//delete schedule
	public function delete_schedule(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->schedule_setup_model->delete_schedule($arg); 
	}

	public function get_schedule_list(){
		$arg = array(
					'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->schedule_setup_model->get_schedule_list($arg);

		$this->load->view('schedule_list_table_view',$data);
	}

	public function run_export(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('date_to')))
			);		
		
		$data['list'] = $this->schedule_setup_model->get_schedule_list($arg);

		$filename = "schedule_list_".$arg['datefrom']."_".$arg['dateto'];
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('schedule_list_table_view',$data);
	}

	public function get_zones(){
		$result = $this->schedule_setup_model->get_zones();

		echo json_encode($result);
	}

	//check schedule
	public function check_schedule(){
		$date = date('Y-m-d',strtotime($this->input->get('reading_date')));

		$result = $this->schedule_setup_model->check_schedule($date);

		echo json_encode($result);
	}

}