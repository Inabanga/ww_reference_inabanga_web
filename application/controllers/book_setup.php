<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Book_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('book_setup_model');
	}

	public function get_all_data(){
		$data['list'] = $this->book_setup_model->get_all_data();

		$this->load->view('book_setup_table_view',$data);
	}

	public function save_book(){
		$arg = array(
				'book_name' => $this->input->post('book_name')
			);

		echo $this->book_setup_model->save_book($arg);
	}

	public function update_book(){
		$arg = array(
				'id' => $this->input->post('id'),
				'book_name' => $this->input->post('book_name')
			);

		echo $this->book_setup_model->update_book($arg);
	}

	public function delete_book(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->book_setup_model->delete_book($arg); 
	}

	public function get_book_list(){
		$arg = array(
					'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->book_setup_model->get_book_list($arg);

		$this->load->view('book_list_table_view',$data);
	}

	public function run_export(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('date_to')))
			);		
		
		$data['list'] = $this->book_setup_model->get_book_list($arg);

		$filename = "book_list_".$arg['datefrom']."_".$arg['dateto'];
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('book_list_table_view',$data);
	}

}