<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Auto_compute extends CI_Controller{
	
	public function index(){
		$penalty = $this->home_model->compute_penalty();
		/*$disconnection = $this->home_model->set_disconnection();*/
		$activation = $this->home_model->activate();
		$full_staggard = $this->home_model->set_full_staggard();
		$senior_citizen = $this->home_model->set_senior_citizen();

		echo '<pre>';
		if($penalty == '1'){
			echo 'Penalty: Done!<br/>';
			$insert = array(
					'status_name' => 'Penalty: Done!',
					'rundate' => date('Y-m-d')
			);
			$this->db->insert('task_logs',$insert);
		}else{
			echo $penalty;
		}

		/*if($disconnection == '1'){
			echo 'Disconnection: Done!<br/>';
			$insert = array(
					'status_name' => 'Disconnection: Done!',
					'rundate' => date('Y-m-d')
			);
			$this->db->insert('task_logs',$insert);
		}else{
			echo $disconnection;
		}*/

		if($activation == '1'){
			echo 'Activation: Done!<br/>';
			$insert = array(
					'status_name' => 'Activation: Done!',
					'rundate' => date('Y-m-d')
			);
			$this->db->insert('task_logs',$insert);
		}else{
			echo $activation;
		}

		if($full_staggard == '1'){
			echo 'Full Staggard: Done!<br/>';
			$insert = array(
					'status_name' => 'Full Staggard: Done!',
					'rundate' => date('Y-m-d')
			);
			$this->db->insert('task_logs',$insert);
		}else{
			echo $full_staggard;
		}

		if($senior_citizen == '1'){
			echo 'Senior Citizen: Done!<br/>';
			$insert = array(
					'status_name' => 'Senior Citizen: Done!',
					'rundate' => date('Y-m-d')
			);
			$this->db->insert('task_logs',$insert);
		}else{
			echo $senior_citizen;
		}
		echo '</pre>';
	}
}