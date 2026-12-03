<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Discount_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//display data discount
	public function get_all_data(){
		$this->db->select('*');
		$this->db->from('setup_discount');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//save discount
	public function save_discount($arg){
		$this->db->trans_begin();

		$insert = array(
				'discount_name' => $arg['discount_name'],
				'discount_percentage' => $arg['discount_percentage'],
				'account_id' => $arg['account_id'],
				'account_code' => $arg['account_code']				
			);
		$this->db->insert('setup_discount',$insert);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update discount
	public function update_discount($arg){
		$this->db->trans_begin();

		$update = array(
				'discount_name' => $arg['discount_name'],
				'discount_percentage' => $arg['discount_percentage'],
				'account_id' => $arg['account_id'],
				'account_code' => $arg['account_code']				
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_discount',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//delete discount
	public function delete_discount($arg){
		$this->db->trans_begin();

		$this->db->where('id',$arg['id']);
		$this->db->delete('setup_discount');

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}
}