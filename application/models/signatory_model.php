<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Signatory_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_signatory(){
		$this->db->select('*');
		$this->db->from('acctng_signatory');
		$result =  $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function signatory_save($arg){
		$insert = array(
					'signatory_type' => $arg['signatory_type'],
					'signatory_name' => $arg['signatory_name']
			);
		$this->db->insert('acctng_signatory',$insert);

		return true;
	}

	public function signatory_update($arg){
		$update = array(
				'signatory_type' => $arg['signatory_type'],
				'signatory_name' => $arg['signatory_name']
		);
		$this->db->where('id',$arg['signatory_id']);
		$this->db->update('acctng_signatory',$update);

		return true;
	}

	public function signatory_delete($arg){
		$this->db->where('id',$arg['id']);
		$this->db->delete('acctng_signatory');

		return true;
	}
}

?>
