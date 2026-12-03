<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Water_rate_setup extends CI_Controller{
	
	public function __construct(){
		parent::__construct();
		$this->load->model('water_rate_setup_model');
	}

	//display data
	public function get_all_data(){
		$data['list'] = $this->water_rate_setup_model->get_all_data();

		$this->load->view('water_rate_setup_table_view',$data);
	}

	//check class sizecode
	public function check_class_sizescode(){
		$arg = array(
			'id' => $this->input->get('id'),
			'classification_id' => $this->input->get('class_id'),
			'sizes_code' => $this->input->get('sizes_code')
		);

		$result = $this->water_rate_setup_model->check_class_sizescode($arg);

		echo json_encode($result);
	}

	//save water rate
	public function save_water_rate(){
		$arg = array(
				'classification_id' => $this->input->post('classification'),
				'sizes_code' => $this->input->post('sizes_code'),
				'sizes' => $this->input->post('sizes'),
				'class_name' => $this->input->post('class_name'),
				'minimum_charge' => str_replace(',','',$this->input->post('minimum_charge')),
				'commodity_charge1120' => str_replace(',','',$this->input->post('rate_interval')),
				'commodity_charge2130' => str_replace(',','',$this->input->post('commodity_charge2130')),
				'commodity_charge3140' => str_replace(',','',$this->input->post('commodity_charge3140')),
				'commodity_charge41up' => str_replace(',','',$this->input->post('commodity_charge41up')),
				'commodity_chargeabove' => str_replace(',','',$this->input->post('commodity_chargeabove')),
				'rate_interval' => str_replace(',','',$this->input->post('rate_interval'))
			);

		echo $this->water_rate_setup_model->save_water_rate($arg);
	}

	//update water rate
	public function update_water_rate(){
		$arg = array(
				'id' => $this->input->post('id'),
				'classification_id' => $this->input->post('classification'),
				'sizes_code' => $this->input->post('sizes_code'),
				'sizes' => $this->input->post('sizes'),
				'minimum_charge' => str_replace(',','',$this->input->post('minimum_charge')),
				'commodity_charge1120' => str_replace(',','',$this->input->post('commodity_charge1120')),
				'commodity_charge2130' => str_replace(',','',$this->input->post('commodity_charge2130')),
				'commodity_charge3140' => str_replace(',','',$this->input->post('commodity_charge3140')),
				'commodity_chargeabove' => str_replace(',','',$this->input->post('commodity_chargeabove')),
				'rate_interval' => str_replace(',','',$this->input->post('rate_interval'))
			);

		echo $this->water_rate_setup_model->update_water_rate($arg);
	}

	//delete water rate
	public function delete_water_rate(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->water_rate_setup_model->delete_water_rate($arg); 
	}

	public function get_water_rate_list(){
		$arg = array(
					'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
					'dateto' => date('Y-m-d',strtotime($this->input->post('dateto')))
			);

		$data['list'] = $this->water_rate_setup_model->get_water_rate_list($arg);

		$this->load->view('water_rate_list_table_view',$data);
	}

	public function rate_details(){
		$data['list_main'] = $this->water_rate_setup_model->get_main_id($this->input->post('id'));
		$data['list_detail'] = $this->water_rate_setup_model->get_detail_id($this->input->post('id'));

		$this->load->view('water_rate_details_view',$data);
	}

	public function run_export(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'dateto' => date('Y-m-d',strtotime($this->input->get('date_to')))
			);		
		
		$data['list'] = $this->water_rate_setup_model->get_water_rate_list($arg);

		$filename = "water_rate_list_".$arg['datefrom']."_".$arg['dateto'];
		
		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('water_rate_list_table_view',$data);
	}

	//display data meter brand
	public function get_all_brand_data(){
		$data['list'] = $this->water_rate_setup_model->get_all_brand_data();

		$this->load->view('meter_brand_table_setup_view',$data);
	}

	//save meter brand
	public function save_meter_brand(){
		$arg = array(
				'meter_brand' => $this->input->post('meter_brand'),
				'meter_brand_code' => $this->input->post('meter_brand_code')
			);

		echo $this->water_rate_setup_model->save_meter_brand($arg);
	}

	//update meter brand
	public function update_meter_brand(){
		$arg = array(
				'id' => $this->input->post('id'),
				'meter_brand' => $this->input->post('meter_brand'),
				'meter_brand_code' => $this->input->post('meter_brand_code')
			);

		echo $this->water_rate_setup_model->update_meter_brand($arg);
	}

	//delete meter brand
	public function delete_meter_brand(){
		$arg = array(
				'id' => $this->input->post('id')
			);

		echo $this->water_rate_setup_model->delete_meter_brand($arg); 
	}

	//check duplicate meter brand code
	public function check_duplicate_code(){
		$arg = array(
			'id' => $this->input->get('id'),
			'code' => $this->input->get('code')
		);
		$result = $this->water_rate_setup_model->check_duplicate_code($arg);

		echo json_encode($result);
	}

}