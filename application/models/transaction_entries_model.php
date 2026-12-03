<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Transaction_entries_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_accountDescription(){

		$sql = "
			SELECT
				*
			FROM acctng_account
			WHERE status = 'ACTIVE'
			ORDER BY account_code,account_description
		";

		$result = $this->db->query($sql);
		return $result->result_array();

	}

	public function get_subsidiary($id){
		$this->db->select('*');
		$this->db->from('acctng_subsidiary');
		$this->db->where('status','ACTIVE');
		$this->db->where('account_id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function save($arg){
		$type = $arg['type'];
		$data = $arg['journal_details'];

		$insert = array();
		foreach($data as $key=>$row){
			$insert[$key] = array(
					'account_id' => $row['account_id'],
					'account_code' => $row['account_code'],
					'account_name' => $row['account_title'],
					'subsidiary_id' => $row['subsidiary_id'],
					'subsidiary_name' => $row['subsidiary'],
					'default' => $row['def'],
					'type' => $type 
			);
		}
		$this->db->insert_batch('transaction_entries_form',$insert);

		return true;
	}

	public function get_all_data(){
		$this->db->select('*');
		$this->db->from('transaction_entries_form');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_transaction_entries($type){
		$this->db->select('*');
		$this->db->from('transaction_entries_form');
		$this->db->where('status','ACTIVE');
		$this->db->where('type',$type);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function delete($arg){
		$update = array(
			'status' => 'INACTIVE'
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('transaction_entries_form',$update);

		return true;
	}

}