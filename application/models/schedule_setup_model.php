<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Schedule_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//display data
	public function get_all_data($month){
		$month_year = date('Y-m-d',strtotime($month));

		$sql = "SELECT 
					*,
					(SELECT CONCAT(project_name,' (',project_location,')') FROM setup_zone WHERE zone_id = project_name GROUP BY project_name) 'zone'
				FROM setup_schedule
				WHERE STATUS = 'ACTIVE' 
				AND MONTH(reading_date) = MONTH('{$month_year}') 
				AND YEAR(reading_date) = YEAR('{$month_year}')";

		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//save compute date
	public function save_compute_date($reading_date){
		$sql = "SELECT * FROM setup_zone WHERE status = 'ACTIVE' GROUP BY project_name";
		$result = $this->db->query($sql);

		$insert = array();
		if($result->num_rows() > 0){
			foreach($result->result_array() as $key=>$row){
				$due_date = date('Y-m-d',strtotime($reading_date.'+5 days'));
				$penalty_date = date('Y-m-d',strtotime($due_date.'+1 day'));
				$disconnection_date = date('Y-m-d',strtotime($penalty_date.'+7 weekdays'));

				$insert[$key] = array(
									'zone_id' => $row['project_name'],
									'reading_date' => $reading_date,
									'due_date' => $due_date,
									'penalty_date' => $penalty_date,
									'disconnection_date' => $disconnection_date
							); 
			}
			$this->db->insert_batch('setup_schedule',$insert);
		}

		return true;
	}

	//display new schedule
	public function view_newly_schedule($month){
		$sql = "SELECT 
					*,
					(SELECT CONCAT(project_name,' (',project_location,')') FROM setup_zone WHERE project_name = zone_id GROUP BY project_name) 'project_name' 
				FROM setup_schedule 
				WHERE YEAR(reading_date) = YEAR('{$month}')
				AND MONTH(reading_date) = MONTH('{$month}')
				AND status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//save schedule
	public function save_schedule($arg){
		$this->db->trans_begin();

		$data = $arg['data'];

		foreach($data as $row){
			$zone_id = $row['zone_id'];

			if(empty($row['reading_date'])){
				$row['reading_date'] = date('Y-m-d');
			}else{
				$row['reading_date'] = $row['reading_date'];
			}

			if(empty($row['due_date'])){
				$row['due_date'] = date('Y-m-d');
			}else{
				$row['due_date'] = $row['due_date'];
			}

			if(empty($row['penalty_date'])){
				$row['penalty_date'] = date('Y-m-d');
			}else{
				$row['penalty_date'] = $row['penalty_date'];
			}

			if(empty($row['disconnection_date'])){
				$row['disconnection_date'] = date('Y-m-d');
			}else{
				$row['disconnection_date'] = $row['disconnection_date'];
			}

			$reading_date = date('Y-m-d',strtotime($row['reading_date']));
			$due_date = date('Y-m-d',strtotime($row['due_date']));
			$penalty_date = date('Y-m-d',strtotime($row['penalty_date']));
			$disconnection_date = date('Y-m-d',strtotime($row['disconnection_date']));
			$m_reader = $row['m_reader'];

			$update = array(
					'zone_id' => $zone_id,
					'reading_date' => $reading_date,
					'due_date' => $due_date,
					'penalty_date' => $penalty_date,
					'disconnection_date' => $disconnection_date,
					'm_reader' => $m_reader
				);
			$this->db->where('id',$row['id']);
			$this->db->update('setup_schedule',$update);
		}

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update schedule
	public function update_schedule($arg){
		$this->db->trans_begin();

		$data = $arg['data'];

		foreach($data as $row){
			$zone_id = $row['zone_id'];

			if(empty($row['reading_date'])){
				$row['reading_date'] = date('Y-m-d');
			}else{
				$row['reading_date'] = $row['reading_date'];
			}

			if(empty($row['due_date'])){
				$row['due_date'] = date('Y-m-d');
			}else{
				$row['due_date'] = $row['due_date'];
			}

			if(empty($row['penalty_date'])){
				$row['penalty_date'] = date('Y-m-d');
			}else{
				$row['penalty_date'] = $row['penalty_date'];
			}

			if(empty($row['disconnection_date'])){
				$row['disconnection_date'] = date('Y-m-d');
			}else{
				$row['disconnection_date'] = $row['disconnection_date'];
			}
			
			$reading_date = date('Y-m-d',strtotime($row['reading_date']));
			$due_date = date('Y-m-d',strtotime($row['due_date']));
			$penalty_date = date('Y-m-d',strtotime($row['penalty_date']));
			$disconnection_date = date('Y-m-d',strtotime($row['disconnection_date']));
			$m_reader = $row['m_reader'];
			
			$update = array(
					'zone_id' => $zone_id,
					'reading_date' => $reading_date,
					'due_date' => $due_date,
					'penalty_date' => $penalty_date,
					'disconnection_date' => $disconnection_date,
					'm_reader' => $m_reader		
				);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_schedule',$update);
		}

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//delete schedule
	public function delete_schedule($arg){
		$this->db->trans_begin();

		$this->db->where('id',$arg['id']);
		$this->db->delete('setup_schedule');

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function get_zones(){
		$this->db->select('*');
		$this->db->from('setup_zone');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//check schedule
	public function check_schedule($date){
		$sql = "SELECT * FROM setup_schedule WHERE MONTH(reading_date) = MONTH('{$date}') AND YEAR(reading_date) = YEAR('{$date}')";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return "YES";
		}else{
			return "NO";
		}
	}
}