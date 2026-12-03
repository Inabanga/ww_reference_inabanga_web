<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Staggard_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//display data
	public function get_all_data(){
		$this->db->select('*');
		$this->db->from('setup_staggard');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//save staggard
	public function save_staggard($arg){
		$this->db->trans_begin();

		$insert = array(
				'staggard_name' => $arg['staggard_name'],
				'account_id' => $arg['account_id'],
				'account_code' => $arg['account_code']				
			);
		$this->db->insert('setup_staggard',$insert);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update staggard
	public function update_staggard($arg){
		$this->db->trans_begin();

		$update = array(
				'staggard_name' => $arg['staggard_name'],
				'account_id' => $arg['account_id'],
				'account_code' => $arg['account_code']				
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_staggard',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//delete staggard
	public function delete_staggard($arg){
		$this->db->trans_begin();

		$this->db->where('id',$arg['id']);
		$this->db->delete('setup_staggard');

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}
}