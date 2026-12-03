<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Orno_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_all_data(){
		$id = $this->session->userdata('id');
		
		$this->db->select("*, (SELECT user_fullname FROM setup_users WHERE setup_users.id = setup_orno.user_id) 'user'");
		$this->db->from('setup_orno');
		$this->db->where('status','ACTIVE');
		$this->db->where('user_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_orno($arg){
		$this->db->trans_begin();

		$start = $arg['orno_start'];
        $end = $arg['orno_end'];
        $loop = $end - $start;

        for($i = 0; $i <= $loop; $i++){
            $insert = array(
					'or_no' => $start + $i,
					'user_id' => $arg['user_id']
				);
			$this->db->insert('setup_orno',$insert);
        }

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}
}