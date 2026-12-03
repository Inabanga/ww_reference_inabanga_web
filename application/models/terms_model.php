<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Terms_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_terms(){
		$this->db->select('*');
		$this->db->from('acctng_terms');
		$result =  $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function terms_save($arg){
		$insert = array(
					'term_name' => $arg['term_name'],
					'term_days' => $arg['term_days']
			);
		$this->db->insert('acctng_terms',$insert);

		return true;
	}

	public function terms_update($arg){
		$update = array(
				'term_name' => $arg['term_name'],
				'term_days' => $arg['term_days']
		);
		$this->db->where('id',$arg['term_id']);
		$this->db->update('acctng_terms',$update);

		return true;
	}

	public function terms_delete($arg){
		$this->db->where('id',$arg['id']);
		$this->db->update('acctng_terms');

		return true;
	}
}

?>
