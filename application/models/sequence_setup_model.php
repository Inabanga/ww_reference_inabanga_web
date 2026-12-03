<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sequence_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//get available customers per zones
	public function get_customers($arg){
		$zone = $arg['zone'];
		$book = $arg['book'];

		$sql = "SELECT * FROM setup_application_installation 
				WHERE zone_id = '{$zone}' 
				AND book_id = '{$book}' 
				AND STATUS IN ('ACTIVE','APPROVED','DISCONNECTED') 
				ORDER BY sequence_no ASC";

		$result = $this->db->query($sql);
		

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//save sequence
	public function save($arg){
		$data = $arg['data'];

		$cnt = 1;
		foreach($data as $row_data){
			$customer_id = $row_data['customer_id'];

			$sql = "UPDATE setup_application_installation SET sequence_no = '{$cnt}' WHERE id = '{$customer_id}'";
			$this->db->query($sql);

			$cnt = $cnt + 1;
		}

		return true;
	}
}