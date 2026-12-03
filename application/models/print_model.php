<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Print_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_print(){
		$this->db->select('*');
		$this->db->from('setup_print');
		$this->db->limit(1);
		$result = $this->db->get();

		return $result->result_array();
	}

	public function get_customer($id){
		$sql = "SELECT
					*,
					(SELECT trans_no FROM meter_reading WHERE customer_id = '{$id}' AND status = 'ACTIVE' ORDER BY trans_date DESC LIMIT 1) 'trans_no',
					(SELECT trans_date FROM meter_reading WHERE customer_id = '{$id}' AND status = 'ACTIVE' ORDER BY trans_date DESC LIMIT 1) 'trans_date',
					(SELECT minimum_charge FROM setup_rate WHERE status = 'ACTIVE' AND setup_rate.id = rate_id) 'rate',
					(SELECT current_reading FROM meter_reading WHERE customer_id = '{$id}' AND status = 'ACTIVE' AND posted = 'POSTED' ORDER BY trans_date DESC LIMIT 1) 'reading',
					(SELECT SUM(balance) 'b' FROM meter_reading WHERE customer_id = '{$id}' AND status = 'ACTIVE' AND posted = 'POSTED' AND balance > '0' AND trans_date < (SELECT trans_date FROM meter_reading WHERE customer_id = '{$id}' AND status = 'ACTIVE' AND posted = 'POSTED' ORDER BY trans_date DESC LIMIT 1)) 'previous_balance',
					(SELECT balance FROM meter_reading WHERE customer_id = '{$id}' AND status = 'ACTIVE' AND posted = 'POSTED' ORDER BY trans_date DESC LIMIT 1) 'current_balance',
					(SELECT SUM(balance) 'bal' FROM meter_reading WHERE customer_id = '{$id}' AND status = 'ACTIVE' AND posted = 'POSTED') 'total_balance'
				FROM setup_application_installation
				WHERE id = '{$id}'
				AND status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_payment($id,$date_from,$date_to){
		$sql = "SELECT
					*
				FROM payment_main
				WHERE status = 'ACTIVE'
				AND customer_id = '{$id}'
				AND trans_date BETWEEN '{$date_from}' AND '{$date_to}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

}