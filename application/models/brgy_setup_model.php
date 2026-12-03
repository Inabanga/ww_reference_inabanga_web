<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Brgy_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//display data
	public function get_all_data(){
		$this->db->select('*');
		$this->db->from('setup_brgy');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//check duplicate
	public function check_brgy($brgy_code){
		$sql = "SELECT * FROM setup_brgy WHERE brgy_code = '{$brgy_code}' AND STATUS = 'ACTIVE'";
		$query = $this->db->query($sql);

		return $query->num_rows();
	}

	//save brgy
	public function save_brgy($arg){
		$this->db->trans_begin();

		$insert = array(
				'brgy_name' => $arg['brgy_name'],				
				'brgy_code' => $arg['brgy_code']				
			);
		$this->db->insert('setup_brgy',$insert);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update brgy
	public function update_brgy($arg){
		$this->db->trans_begin();

		$update = array(
				'brgy_name' => $arg['brgy_name'],
				'brgy_code' => $arg['brgy_code']		
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_brgy',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//delete brgy
	public function delete_brgy($arg){
		$this->db->trans_begin();

		$update = array(
				'status' => 'INACTIVE'				
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_brgy',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}
}