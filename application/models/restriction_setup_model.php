<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Restriction_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_all_restriction_active(){
		$sql = "SELECT
					*,
					(SELECT level_name FROM setup_level WHERE setup_level.id = user_id AND setup_level.status = 'ACTIVE') AS 'fullname'
				FROM setup_restrictions";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//display restriction
	public function get_all_data(){
		$sql = "SELECT
					*,
					(SELECT level_name FROM setup_level WHERE setup_level.id = user_id AND setup_level.status = 'ACTIVE') AS 'fullname'
				FROM setup_restrictions";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//save restriction
	public function save_restriction($arg){
		$insert = array(
				'user_id' => $arg['user_id'],
				'module' => $arg['module']
			);
		$this->db->insert('setup_restrictions',$insert);

		$id = $this->db->insert_id();

		//event logs
		$arg = array(
				'1' => $id,
				'2' => $arg['module'],
				'3' => date('Y-m-d'),
				'4' => 'RESTRICTION SETUP',
				'5' => 'SAVE',
				'6' => $this->session->userdata('fullname'),
				'7' => $this->session->userdata('userid')
			);
		$this->site_m->create_event_logs($arg);

		return true;
	}

	//delete restriction
	public function delete_restriction($arg){
		$this->db->where('id',$arg['id']);
		$this->db->delete('setup_restrictions');
		
	    return true;
		
	}

}