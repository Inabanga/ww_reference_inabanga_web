<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Change_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//update customer name
	public function update_name($arg){
		if($arg['orig_name'] != $arg['name']){
			$insert = array(
						'trans_no' => '',
						'trans_type' => 'CHANGE',
						'trans_date' => date('Y-m-d'),
						'customer_id' => $arg['id'],
						'customer_name' => $arg['name'],
						'particulars' => 'CHANGE NAME FROM'.$arg['orig_name'].' TO '.$arg['name'],
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'acct_no' => $arg['ref_no']
			);
			$this->db->insert('ledger',$insert);

			$update = array(
						'applicant' => $arg['name']
			);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_application_installation',$update);
		}

		if($arg['orig_address'] != $arg['address']){
			$insert = array(
						'trans_no' => '',
						'trans_type' => 'CHANGE',
						'trans_date' => date('Y-m-d'),
						'customer_id' => $arg['id'],
						'customer_name' => $arg['name'],
						'particulars' => 'CHANGE ADDRESS FROM '.$arg['orig_address'].' TO '.$arg['address'],
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'acct_no' => $arg['ref_no']
			);
			$this->db->insert('ledger',$insert);

			$update = array(
						'address' => $arg['address'],
						'brgy_id' => $arg['brgy']

			);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_application_installation',$update);

			$customer_id = $arg['id'];

			$sql = "SELECT * FROM address_details WHERE customer_id = '{$customer_id}'";
			$result = $this->db->query($sql);
			if($result->num_rows() > 0){
				$update = array(
					'customer_id' => $arg['id'],
					'house_no' => $arg['house_no'],
					'street_name' => $arg['street_name'],
					'sitio' => $arg['sitio'],
					'town' => $arg['town'],
					'province' => $arg['province']

				);
				$this->db->where('customer_id',$customer_id);
				$this->db->update('address_details',$update);
			}else{
				$insert_addr_details = array(
					'customer_id' => $arg['id'],
					'house_no' => $arg['house_no'],
					'street_name' => $arg['street_name'],
					'sitio' => $arg['sitio'],
					'town' => $arg['town'],
					'province' => $arg['province']
				);
				$this->db->insert('address_details', $insert_addr_details);
			}

		}

		return true;
	}

	//update customer zone
	public function update_zone($arg){
		if($arg['orig_zone'] != $arg['zone']){
			// $this->db->select('*');
			// $this->db->from('setup_zone');
			// $this->db->where('project_id',$arg['orig_zone']);
			// $result = $this->db->get();

			// $zone = "";
			// foreach($result->result_array() as $row){
			// 	$zone = $row['project_name'];
			// }

			// $this->db->select('*');
			// $this->db->from('setup_zone');
			// $this->db->where('project_id',$arg['zone']);
			// $result = $this->db->get();

			// $zones = "";
			// foreach($result->result_array() as $row){
			// 	$zones = $row['project_name'];
			// }

			$insert = array(
						'trans_no' => '',
						'trans_type' => 'CHANGE',
						'trans_date' => date('Y-m-d'),
						'customer_id' => $arg['id'],
						'customer_name' => $arg['name'],
						'particulars' => 'CHANGE ZONE FROM '.$arg['orig_zone'].' TO '.$arg['zone'],
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'acct_no' => $arg['ref_no']
			);
			$this->db->insert('ledger',$insert);

			$update = array(
						'zone_id' => $arg['zone']
			);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_application_installation',$update);
		}

		if($arg['orig_book'] != $arg['book']){
			// $this->db->select('*');
			// $this->db->from('setup_book');
			// $this->db->where('id',$arg['orig_book']);
			// $result = $this->db->get();

			// $book = "";
			// foreach($result->result_array() as $row){
			// 	$book = $row['book_name'];
			// }

			// $this->db->select('*');
			// $this->db->from('setup_book');
			// $this->db->where('id',$arg['book']);
			// $result = $this->db->get();

			// $books = "";
			// foreach($result->result_array() as $row){
			// 	$books = $row['book_name'];
			// }

			$insert = array(
						'trans_no' => '',
						'trans_type' => 'CHANGE',
						'trans_date' => date('Y-m-d'),
						'customer_id' => $arg['id'],
						'customer_name' => $arg['name'],
						'particulars' => 'CHANGE BOOK FROM '.$arg['orig_book'].' TO '.$arg['book'],
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'acct_no' => $arg['ref_no']
			);
			$this->db->insert('ledger',$insert);

			$update = array(
						'book_id' => $arg['book']
			);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_application_installation',$update);
		}

		return true;
	}

	//update customer rate
	public function update_rate($arg){
		if($arg['orig_rate'] != $arg['rate']){
			// $this->db->select('*');
			// $this->db->from('setup_rate');
			// $this->db->where('id',$arg['orig_rate']);
			// $result = $this->db->get();

			// $rate = "";
			// foreach($result->result_array() as $row){
			// 	$rate = $row['class_name'];
			// }

			// $this->db->select('*');
			// $this->db->from('setup_rate');
			// $this->db->where('id',$arg['rate']);
			// $result = $this->db->get();

			// $rates = "";
			// foreach($result->result_array() as $row){
			// 	$rates = $row['class_name'];
			// }

			$insert = array(
						'trans_no' => '',
						'trans_type' => 'CHANGE',
						'trans_date' => date('Y-m-d'),
						'customer_id' => $arg['id'],
						'customer_name' => $arg['name'],
						'particulars' => 'CHANGE CLASSIFICATION FROM '.$arg['orig_rate'].' TO '.$arg['rate'],
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'acct_no' => $arg['ref_no']
			);
			$this->db->insert('ledger',$insert);

			$update = array(
						'rate_id' => $arg['rate']
			);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_application_installation',$update);
		}

		if($arg['orig_size'] != $arg['size']){
			// $this->db->select('*');
			// $this->db->from('setup_rate');
			// $this->db->where('id',$arg['orig_rate']);
			// $result = $this->db->get();

			// $rate = "";
			// foreach($result->result_array() as $row){
			// 	$rate = $row['class_name'];
			// }

			// $this->db->select('*');
			// $this->db->from('setup_rate');
			// $this->db->where('id',$arg['rate']);
			// $result = $this->db->get();

			// $rates = "";
			// foreach($result->result_array() as $row){
			// 	$rates = $row['class_name'];
			// }

			$insert = array(
						'trans_no' => '',
						'trans_type' => 'CHANGE',
						'trans_date' => date('Y-m-d'),
						'customer_id' => $arg['id'],
						'customer_name' => $arg['name'],
						'particulars' => 'CHANGE SIZE FROM '.$arg['orig_size'].' TO '.$arg['size'],
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'acct_no' => $arg['ref_no']
			);
			$this->db->insert('ledger',$insert);

			$update = array(
						'rate' => $arg['size']
			);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_application_installation',$update);
		}

		return true;
	}

	//update customer meter no
	public function update_meter($arg){
		if($arg['orig_brand'] != $arg['brand']){
			$usage = (!($arg['orig_meter_no'] != $arg['meter_no']))? $arg['usage']:'0';

			$this->db->select('*');
			$this->db->from('setup_meter_brand');
			$this->db->where('id',$arg['orig_brand']);
			$result = $this->db->get();

			$brand = "";
			foreach($result->result_array() as $row){
				$brand = $row['brand_name'];
			}

			$this->db->select('*');
			$this->db->from('setup_meter_brand');
			$this->db->where('id',$arg['brand']);
			$result = $this->db->get();

			$brands = "";
			$brand_code = "";
			foreach($result->result_array() as $row){
				$brands = $row['brand_name'];
				$brand_code = $row['brand_code'];
			}

			$insert = array(
						'trans_no' => '',
						'trans_type' => 'CHANGE METER',
						'trans_date' => date('Y-m-d',strtotime($arg['trans_date'])),
						'customer_id' => $arg['id'],
						'customer_name' => $arg['name'],
						'particulars' => 'CHANGE METER BRAND FROM '.$brand.' TO '.$brands,
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'acct_no' => $arg['ref_no'],
						'usage' => $usage
			);
			$this->db->insert('ledger',$insert);

			$update = array(
						'mtr_brand' => $brand_code
			);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_application_installation',$update);
		}

		if($arg['orig_meter_no'] != $arg['meter_no']){
			$usage = ($arg['usage'] != '')? $arg['usage']:'0';
			$insert = array(
						'trans_no' => '',
						'trans_type' => 'CHANGE METER',
						'trans_date' => date('Y-m-d',strtotime($arg['trans_date'])),
						'customer_id' => $arg['id'],
						'customer_name' => $arg['name'],
						'particulars' => 'CHANGE METER NO FROM '.$arg['orig_meter_no'].' TO '.$arg['meter_no'],
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'acct_no' => $arg['ref_no'],
						'usage' => $usage
			); 
			$this->db->insert('ledger',$insert);

			$update = array(
						'mtr_no' => $arg['meter_no']
			);
			$this->db->where('id',$arg['id']);
			$this->db->update('setup_application_installation',$update);
		}

		return true;
	}

	//get address
	public function get_addr_details($id){
		$sql = "SELECT * FROM address_details WHERE customer_id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

}