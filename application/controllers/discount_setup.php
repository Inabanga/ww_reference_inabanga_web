<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Discount_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('discount_setup_model');
	}

	//display data discount
	public function get_all_data(){
		$data['list'] = $this->discount_setup_model->get_all_data();

		$this->load->view('discount_setup_table_view',$data);
	}

	//save discount
	public function save_discount(){
		$arg = array(
				'discount_name' => $this->input->post('discount_name'),
				'discount_percentage' => str_replace(',','',$this->input->post('discount_percentage')),
				'account_id' => $this->input->post('account_id'),
				'account_code' => $this->input->post('account_code')
			);

		echo $this->discount_setup_model->save_discount($arg);
	}

	//update discount
	public function update_discount(){
		$arg = array(
				'id' => $this->input->post('id'),
				'discount_name' => $this->input->post('discount_name'),
				'discount_percentage' => str_replace(',','',$this->input->post('discount_percentage')),
				'account_id' => $this->input->post('account_id'),
				'account_code' => $this->input->post('account_code')
			);

		echo $this->discount_setup_model->update_discount($arg);
	}

	//delete discount
	public function delete_discount(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->discount_setup_model->delete_discount($arg); 
	}

	public function get_discount_list(){
		$arg = array(
					'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->discount_setup_model->get_discount_list($arg);

		$this->load->view('discount_list_table_view',$data);
	}

	public function run_export(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('date_to')))
			);		
		
		$data['list'] = $this->discount_setup_model->get_discount_list($arg);

		$filename = "discount_list_".$arg['datefrom']."_".$arg['dateto'];
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('discount_list_table_view',$data);
	}

}