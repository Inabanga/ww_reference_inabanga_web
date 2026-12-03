<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Borrowers_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function invoice_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(trans_no,LOCATE('-',trans_no,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM acctng_journalmain 		
		WHERE journal_type = 'INVOICE' 
		ORDER BY id DESC LIMIT 1;
		";
		$result = $this->db->query($sql);
				
		$year = $date[0];
		$month = $date[1];
		if($result->num_rows() > 0){
			$row = $result->row_array();
			return "IV-".$year."-".$month."-".$this->home_model->str_pad2($row['no']);
		}else{
			return "IV-".$year."-".$month."-".$this->home_model->str_pad2(1);
		}
		
	}

	public function save($arg){
		$insert = array(
					'first_name' => $arg['first_name'],
					'last_name' => $arg['last_name'],
					'business_name' => $arg['business_name'],
					'unique_no' => $arg['unique_no'],
					'gender' => $arg['gender'],
					'address' => $arg['address'],
					'city' => $arg['city'],
					'province' => $arg['province'],
					'mobile_no' => $arg['mobile_no'],
					'email' => $arg['email'],
					'birthdate' => $arg['birthdate'],
					'zip_code' => $arg['zipcode'],
					'landline_no' => $arg['landline_no'],
					'working_status' => $arg['working_status']
			);
		$this->db->insert('borrower',$insert);

		$id = $this->db->insert_id();

		return $id;
	}

	public function get_borrowers_list(){
		$this->db->select('*,(SELECT group_name FROM borrower_group WHERE group_id = id AND borrower_group.status = "ACTIVE") AS "group_name"');
		$this->db->from('borrower');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_data($id){
		$this->db->select('*');
		$this->db->from('borrower');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function delete($id){
		$update = array(
					'status' => 'INACTIVE'
			);
		$this->db->where('id',$id);
		$this->db->update('borrower',$update);

		$count = $this->db->affected_rows();

		return $count;
	}

	public function update($arg){
		$update = array(
					'first_name' => $arg['first_name'],
					'last_name' => $arg['last_name'],
					'business_name' => $arg['business_name'],
					'unique_no' => $arg['unique_no'],
					'gender' => $arg['gender'],
					'address' => $arg['address'],
					'city' => $arg['city'],
					'province' => $arg['province'],
					'mobile_no' => $arg['mobile_no'],
					'email' => $arg['email'],
					'birthdate' => $arg['birthdate'],
					'zip_code' => $arg['zipcode'],
					'landline_no' => $arg['landline_no'],
					'working_status' => $arg['working_status']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('borrower',$update);

		$count = $this->db->affected_rows();

		return $count;
	}

	public function save_group($arg){
		$insert = array(
					'group_name' => $arg['group_name'],
					'collector_name' => $arg['collector_name'],
					'meeting_schedule' => $arg['meeting_schedule'],
					'description' => $arg['description'],
					'group_leader' => $arg['leader_id']
			);
		$this->db->insert('borrower_group',$insert);

		$id = $this->db->insert_id();

		foreach($data as $row){
			$update = array(
						'group_id' => $id
				);
			$this->db->where('id',$row['borrowers']);
			$this->db->update('borrower',$update);
		}

		$count = $this->db->affected_rows();

		return $count;
	}

	public function get_borrowers_group_list(){
		$this->db->select("*,(SELECT CONCAT(first_name,' ',last_name) AS 'fullname' FROM borrower WHERE leader_id = id AND borrower.status = 'ACTIVE') AS 'fullname'");
		$this->db->from('borrower_group');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_data_group($id){
		$this->db->select('*');
		$this->db->from('borrower_group');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_data_group_details($id){
		$this->db->select('*');
		$this->db->from('borrower');
		$this->db->where('group_id',$id);
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function update_group($arg){
		$update = array(
					'group_name' => $arg['group_name'],
					'collector_name' => $arg['collector_name'],
					'meeting_schedule' => $arg['meeting_schedule'],
					'description' => $arg['description'],
					'group_leader' => $arg['leader_id']
			);
		$this->db->where('id',$arg['borrower_group_id']);
		$this->db->update('borrower_group',$update);

		$update = array(
					'group_id' => '0'
			);
		$this->db->where('group_id',$arg['borrower_group_id']);
		$this->db->update('borrower',$update);

		foreach($data as $row){
			$update = array(
						'group_id' => $arg['borrower_group_id']
				);
			$this->db->where('id',$row['borrowers']);
			$this->db->update('borrower',$update);
		}

		$count = $this->db->affected_rows();

		return $count;
	}

	public function delete_group($id){
		$update = array(
					'status' => 'INACTIVE'
			);
		$this->db->where('id',$id);
		$this->db->update('borrower_group',$update);

		$update = array(
					'group_id' => '0'
			);
		$this->db->where('group_id',$id);
		$this->db->update('borrower',$update);

		$count = $this->db->affected_rows();

		return $count;
	}
	
}

?>