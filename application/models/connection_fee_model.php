<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Connection_fee_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//update connection fee
	public function update_connection_fee($arg){
		$update = array(
			'amount' => $arg['amount']
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_connection_fee',$update);

		return true;
	}
}