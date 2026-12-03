<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Classification_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//display data
	public function get_all_data(){
		$this->db->select('*');
		$this->db->from('setup_classification');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//check duplicate
	public function check_classification_code($arg){
		$code = $arg['code'];
		$id = $arg['id'];

		$this->db->select('*');
		$this->db->from('setup_classification');
		$this->db->where('classification_code',$code);
		$this->db->where('id <>',$id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		return $result->num_rows();
	}

	//save classification
	public function save_classification($arg){
		$this->db->trans_begin();

		$insert = array(
				'classification_name' => $arg['classification_name'],				
				'classification_code' => $arg['classification_code']				
			);
		$this->db->insert('setup_classification',$insert);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update classificaition
	public function update_classification($arg){
		$this->db->trans_begin();

		$update = array(
				'classification_name' => $arg['classification_name'],
				'classification_code' => $arg['classification_code']				
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_classification',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//delete classification
	public function delete_classification($arg){
		$this->db->trans_begin();

		$this->db->where('id',$arg['id']);
		$this->db->delete('setup_classification');

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}
}