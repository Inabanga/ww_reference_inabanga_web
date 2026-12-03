<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Transaction_entries extends CI_Controller{
	public function __construct(){
		parent::__construct();

		$this->load->model('transaction_entries_model');
	}
	
	public function get_account_title(){
		$data['accountDescription'] = $this->transaction_entries_model->get_accountDescription();

			$item_content = array();
			$item_value   = array();
			$cnt          = 0;
				
			foreach($data['accountDescription'] as $row){
				$item_value["_".$row['id']] = $row['account_description'];
				$item_content["_".$row['id']] = array(
							'account_description'=>$row['account_description'],
							'attr'=>array(
								'data-account_id'=>$row['id'],
								'data-ledger'=>'',
								'data-code'=>$row['account_code'],
								'data-taccount'=>$row['t_account']
								),
							);
			}

		echo json_encode($item_content);
	}

	public function get_subsidiary(){
		$id = $this->input->get('id');

		$result = $this->transaction_entries_model->get_subsidiary($id);

		echo json_encode($result);
	}

	//save transaction entries
	public function save(){
		$arg = array(
				'type' => $this->input->post('type'),
				'journal_details' => json_decode($this->input->post('journal_details'),true)
			);

		echo $this->transaction_entries_model->save($arg);
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->transaction_entries_model->get_all_data();

		$this->load->view('transaction_entries_form_setup_table_view',$data);
	}

	public function get_transaction_entries(){
		$type = $this->input->get('type');

		$result = $this->transaction_entries_model->get_transaction_entries($type);

		echo json_encode($result);
	}

	//delete transaction entries
	public function delete(){
		$arg = array(
			'id' => $this->input->post('id')
		);

		echo $this->transaction_entries_model->delete($arg);
	}
}