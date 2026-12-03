<?php 
defined('BASEPATH') OR exit('No direct script access allowed.');

class Collateral_model extends CI_Model {
	
	public function get_loan_data($loan_id) { 
		
		$this->db->where('a.id', $loan_id);
		$this->db->select('a.*, b.first_name, b.last_name');
		$this->db->from('loan AS a');
		$this->db->join('borrower AS b', 'b.id = a.borrower_id', 'LEFT');
		
		return $this->db->get()->row(0);
	}
	
	public function get_collaterals() { 
		$this->db->select('a.*, c.first_name, c.last_name, d.type_name AS collateral_type, e.status_description AS collateral_status_name');
		$this->db->from('collateral AS a');
		$this->db->join('loan AS b', 'b.id = a.loan_id', 'LEFT');
		$this->db->join('borrower AS c', 'c.id = b.borrower_id', 'LEFT');
		$this->db->join('collateral_types AS d', 'd.id = a.collateral_type_id', 'LEFT');
		$this->db->join('collateral_status AS e', 'e.id = a.collateral_status_id', 'LEFT');
		
		return $this->db->get()->result();
	}
	
	public function get_collateral_data($collateral_id) { 
		$this->db->select('a.*, b.principal_amount, b.status AS loan_status, b.loan_duration, b.loan_duration_per, c.first_name, c.last_name');
		$this->db->from('collateral AS a');
		$this->db->join('loan AS b', 'b.id = a.loan_id', 'LEFT');
		$this->db->join('borrower AS c', 'c.id = b.borrower_id', 'LEFT');
		
		return $this->db->get()->row(0);
	}
	
}