<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User_model extends CI_Model{

	public function login($username,$password){
		$this->db->select('*');
		$this->db->from('setup_users');
		$this->db->where('username',$username);
		$this->db->where('password',$password);
		$this->db->where('status','ACTIVE');
		$this->db->limit('1');
		$result = $this->db->get();
		
		if($result->num_rows() == 1){
			return $result->result();
		}else{
			return false;
		}
	}

	//display data
	public function get_all_data(){
		$this->db->select("*,(SELECT level_name FROM setup_level WHERE id = type_user) 'type_user'");
		$this->db->from('setup_users');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}
	
	//save user
	public function save_user($arg){
		$this->db->trans_begin();

		$insert = array(
				'user_fullname' => $arg['fullname'],				
				'proj_code' => $arg['project_id'],
				'proj_main' => '1',
				'username' => $arg['username'],
				'password' => $arg['password'],
				'type_user' => $arg['type_user'],
				'dept_code' => $arg['dept_code']
			);
		$this->db->insert('setup_users',$insert);

		$id = $this->db->insert_id();

		$update = array(
					'employee_id' => $id
		);
		$this->db->where('id',$id);
		$this->db->update('setup_users',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function delete_user($arg){
		$this->db->trans_begin();

		$update = array(
					'status' => 'INACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_users',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function update_user($arg){
		$this->db->trans_begin();

		$update = array(
				'user_fullname' => $arg['fullname'],				
				'proj_code' => $arg['project_id'],
				'proj_main' => '1',
				'username' => $arg['username'],
				'password' => $arg['password'],
				'type_user' => $arg['type_user'],
				'dept_code' => $arg['dept_code']
			);

		$this->db->where('id',$arg['id']);
		$this->db->update('setup_users',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function update_password($arg){
		$this->db->trans_begin();

		$update = array(
					'password' => $arg['new_password']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_users',$update);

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