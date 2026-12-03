<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Signatoryprint_model extends CI_Model{

	public function get_all_data(){
		$this->db->select('*');
		$this->db->from('setup_signatoryprint');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}
	
	public function save_signatoryprint($arg){
		$this->db->trans_begin();

		$insert = array(
				'form' => $arg['form'],
				'form_name' => $arg['form_name'],
	            'user_id' => $arg['id'],
	            'user_fullname' => $arg['name'],
	            'signatory' => $arg['signatory'],
	            'signatory_name' => $arg['signatory_name']
			);
		$this->db->insert('setup_signatoryprint',$insert);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function delete($arg){
		$this->db->trans_begin();

		$update = array(
					'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_signatoryprint',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function update($arg){
		$this->db->trans_begin();

		$update = array(
				'form' => $arg['form'],
				'form_name' => $arg['form_name'],
	            'user_id' => $arg['id'],
	            'user_fullname' => $arg['name'],
	            'signatory' => $arg['signatory'],
	            'signatory_name' => $arg['signatory_name']
	        );
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_signatoryprint',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}


}

?>