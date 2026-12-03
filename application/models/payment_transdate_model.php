<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Payment_transdate_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//display data
	public function get_all_data($id){
		$this->db->select("*");
		$this->db->from('setup_payment_trans_date');
		$this->db->where('user_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//check trans date if exist
	public function check_data($id){
		$this->db->select("*");
		$this->db->from('setup_payment_trans_date');
		$this->db->where('user_id',$id);
		$result = $this->db->get();

		return $result->num_rows();
	}

	//save payment trans date
	public function save_payment_transdate($arg){
		$this->db->trans_begin();

        $insert = array(
				'trans_date' => $arg['date'],
				'user_id' => $arg['user_id']
			);
		$this->db->insert('setup_payment_trans_date',$insert);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function get_transdate(){
		$this->db->select("*");
		$this->db->from('setup_payment_trans_date');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}

		return $result->num_rows();
	}

	//update payment trans date
	public function update_payment_transdate($arg){
		$this->db->trans_begin();

        $update = array(
				'trans_date' => $arg['date'],
				'user_id' => $arg['user_id']
			);
        $this->db->where('id',$arg['id']);
		$this->db->update('setup_payment_trans_date',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//delete payment trans date
	public function delete($arg){
		$this->db->trans_begin();

        $this->db->where('id', $arg['id']);
		$this->db->delete('setup_payment_trans_date');

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}
}