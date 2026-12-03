<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Book_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_all_data(){
		$this->db->select('*');
		$this->db->from('setup_book');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_book($arg){
		$this->db->trans_begin();

		$insert = array(
				'book_name' => $arg['book_name']				
			);
		$this->db->insert('setup_book',$insert);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function update_book($arg){
		$this->db->trans_begin();

		$update = array(
				'book_name' => $arg['book_name']				
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_book',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function delete_book($arg){
		$this->db->trans_begin();

		$this->db->where('id',$arg['id']);
		$this->db->delete('setup_book');

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}
}