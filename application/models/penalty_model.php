<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Penalty_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//update penalty
	public function update_penalty($arg){
		$update = array(
			'penalty' => $arg['penalty']
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_penalty',$update);

		return true;
	}
}