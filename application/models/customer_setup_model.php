<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Customer_setup_model extends CI_Model{

	public function get_all_data(){
		$this->db->select('*');
		$this->db->from('setup_customer');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function find_one_by_name($name){
		//  $sql = "SELECT * FROM setup_application_installation inner join  WHERE applicant = '{$name}' limit 1";
		//  $query = $this->db->query($sql);

		// if($query->num_rows() > 0){
		// 	return $query->result_array();
		// }

	$this->db->select('*');
		$this->db->from('setup_application_installation');
		$this->db->where('applicant', $name);

		$query = $this->db->get();
		$row=$query->row();
		return $row;
	}
	
	
	public function save($arg){
		$this->db->trans_begin();

		$insert = array(
				'code' => $arg['code'],
				'customer_name' => $arg['customer_name'],
				'address' => $arg['address'],
				'contact_no' => $arg['contact_no'],
				'email' => $arg['email']
			);
		$this->db->insert('setup_customer',$insert);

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
		$this->db->update('setup_customer',$update);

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

	public function update($arg){
		$this->db->trans_begin();

		$update = array(
				'code' => $arg['code'],
				'customer_name' => $arg['customer_name'],
				'address' => $arg['address'],
				'contact_no' => $arg['contact_no'],
				'email' => $arg['email']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_customer',$update);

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