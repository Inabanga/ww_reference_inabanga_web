<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Project_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//display data
	public function get_all_data(){
		$sql = "SELECT * FROM setup_zone WHERE status = 'ACTIVE' ORDER BY project_name, book ASC";

		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//save zone
	public function save_project($arg){
		$this->db->trans_begin();

		$insert = array(
				'project_name' => $arg['project_name'],				
				'project_location' => $arg['location'],
				'book' => $arg['book']
			);
		$this->db->insert('setup_zone',$insert);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update zone
	public function update_project($arg){
		$this->db->trans_begin();

		$update = array(
				'project_name' => $arg['project_name'],				
				'project_location' => $arg['location'],
				'book' => $arg['book']
			);
		$this->db->where('project_id',$arg['id']);
		$this->db->update('setup_zone',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//delete zone
	public function delete_project($arg){
		$this->db->trans_begin();

		$this->db->where('project_id',$arg['id']);
		$this->db->delete('setup_zone');

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function check_zone($arg){
		$id = $arg['id'];
		$zone = $arg['zone'];
		$book = $arg['book'];

		$sql = "SELECT * FROM setup_zone WHERE project_name = '{$zone}' AND book = '{$book}' AND project_id <> '{$id}' AND status = 'ACTIVE'";
		$query = $this->db->query($sql);

		return $query->num_rows();
	}

	public function get_zones(){
		$this->db->select('*');
		$this->db->from('setup_zone');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		return $query->result_array();
	}
}