<?php 
defined('BASEPATH') OR exit('No direct script access allowed.');

class Site_model extends CI_Model {
	
	public function insert($table, $data) { 
		$this->db->insert($table, $data);
		return $this->db->insert_id();
	}
	
	public function insert_batch($table, $data) { 
		$this->db->insert_batch($table, $data);
	}
	
	public function update($table, $data, $where) { 
		$this->db->update($table, $data, $where);
		
		return $this->db->affected_rows();
	}
	
	public function delete($table, $where) { 
		$this->db->delete($table, $where);
		
		return $this->db->affected_rows();
	}
	
	public function get_row($table, $where) { 
		$this->db->where($where);
		return $this->db->get($table)->row(0);
	}
	
	public function get_result( $table, $where = array() ) { 
		if ( !empty($where) ) $this->db->where($where); 
		return $this->db->get($table)->result();
	}
	
	public function get_query_result($query) { 
		return $this->db->query($query)->result();
	}
	
	public function url_encode_format($string) { 
		$url_string = str_replace(' ', '-', $string);
		$url_string = strtolower($url_string);
		$url_string = urlencode($url_string);
		
		return $url_string;
	}
	
}