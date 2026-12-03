<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Adjustment extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('adjustment_model');
	}

	public function get_adjustment_list(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
		);

		$data['list'] = $this->adjustment_model->get_adjustment_list($arg);

		$this->load->view('adjustment_list_table_view',$data);
	}

	public function get_bills(){
		$id = $this->input->get('id');

		$result = $this->adjustment_model->get_bills($id);

		echo json_encode($result);
	}

	public function save(){
		$arg = array(
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'trans_usage' => str_replace(',','',$this->input->post('adjustment_usage')),
				'trans_amount' => str_replace(',','',$this->input->post('total_amount')),
				'customer_id' => $this->input->post('customer_id'),
				'reference_id' => $this->input->post('bill_id'),
				'reference_no' => $this->input->post('bill_no'),
				'reference_date' => date('Y-m-d',strtotime($this->input->post('bill_date'))),
				'reference_usage' => str_replace(',','',$this->input->post('bill_usage')),
				'reference_amount' => str_replace(',','',$this->input->post('bill_amount')),
				'previous_reading' => str_replace(',','',$this->input->post('previous_reading')),
				'current_reading' => str_replace(',','',$this->input->post('current_reading')),
				'new_reading' => str_replace(',','',$this->input->post('new_reading')),
				'usg' => str_replace(',','',$this->input->post('usg')),
				'bill_due_date' => date('Y-m-d',strtotime($this->input->post('bill_due_date'))),
				'bill_reading_date' => date('Y-m-d',strtotime($this->input->post('bill_reading_date'))),
				'bill_penalty_date' => date('Y-m-d',strtotime($this->input->post('bill_penalty_date')))
		);

		echo $this->adjustment_model->save($arg);
	}

}