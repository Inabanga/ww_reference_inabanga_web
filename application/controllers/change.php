<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Change extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->model('change_model');
	}

	//update customer name
	public function update_name(){
		$arg = array(
				'id' => $this->input->post('id'),
				'orig_name' => $this->input->post('orig_name'),
				'name' => $this->input->post('name'),
				'orig_address' => $this->input->post('orig_address'),
				'address' => $this->input->post('address'),
				'ref_no' => $this->input->post('ref_no'),
				'house_no' => $this->input->post('house_no'),
				'street_name' => $this->input->post('street_name'),
				'sitio' => $this->input->post('sitio'),
				'brgy' => $this->input->post('brgy'),
				'town' => $this->input->post('town'),
				'province' => $this->input->post('province')
		);
		echo $this->change_model->update_name($arg);
	}

	//update customer zone
	public function update_zone(){
		$arg = array(
				'id' => $this->input->post('id'),
				'orig_zone' => $this->input->post('orig_zone'),
				'zone' => $this->input->post('zone'),
				'orig_book' => $this->input->post('orig_book'),
				'book' => $this->input->post('book'),
				'ref_no' => $this->input->post('ref_no'),
				'name' => $this->input->post('name')
		);
		echo $this->change_model->update_zone($arg);
	}

	//update customer rate
	public function update_rate(){
		$arg = array(
				'id' => $this->input->post('id'),
				'orig_rate' => $this->input->post('orig_rate'),
				'rate' => $this->input->post('rate'),
				'orig_size' => $this->input->post('orig_size'),
				'size' => $this->input->post('size'),
				'name' => $this->input->post('name'),
				'ref_no' => $this->input->post('ref_no')
		);
		echo $this->change_model->update_rate($arg);
	}

	//update customer meter no
	public function update_meter(){
		$arg = array(
				'id' => $this->input->post('id'),
				'orig_brand' => $this->input->post('orig_brand'),
				'brand' => $this->input->post('brand'),
				'orig_meter_no' => $this->input->post('orig_meter_no'),
				'meter_no' => $this->input->post('meter_no'),
				'name' => $this->input->post('name'),
				'ref_no' => $this->input->post('ref_no'),
				'usage' => $this->input->post('usage'),
				'trans_date' => $this->input->post('trans_date')
		);
		echo $this->change_model->update_meter($arg);
	}

	//get address
	public function get_addr_details(){
		$id = $this->input->get('id');

		$result = $this->change_model->get_addr_details($id);

		echo json_encode($result);
	}
}