<?php
defined('BASEPATH') or exit('No direct script access allowed');
 
class ETrack_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
       // $this->load->library('uuid');
    }

    public function find_uuid($date,$remittance)
    {
        $this->db->select('*');
		$this->db->from('uploaded_payment');
		$this->db->where('trans_date', $date);
		$this->db->where('remittance', $remittance);
		$query = $this->db->get();
		$row=$query->row(); 
        if(!empty($row)) return $row->batchId; 
        return $this->uuid->v4(); 
    }

      public function save($date)
    {

        $this->db->select('*');
		$this->db->from('uploaded_payment');
		$this->db->where('trans_date', $date);
		$query = $this->db->get();
		$row=$query->row(); 
        if(!empty($row)) return $row->batchId; 
        return $this->uuid->v4(); 
    }




    
}


/* End of file ETrack_model.php and path /application/models/ETrack_model.php */