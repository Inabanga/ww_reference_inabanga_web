<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Collateral extends CI_Controller {
	
	public function __construct(){
		parent::__construct();
		
		if(!$this->session->userdata('username')){
			redirect('','refresh');
		}	
		
		$this->load->model('collateral_model', 'collateral_m');
	}
	
	public function index() { 
		$data['fullname'] = $this->session->userdata('fullname');
		$data['username'] = $this->session->userdata('username');
		$data['type'] = $this->session->userdata('type_user');
		$data['status'] = $this->session->userdata('status');
		$data['title'] = "Collaterals";
		
		$data['collaterals'] = $this->collateral_m->get_collaterals();
		
		$this->load->view('collateral_view', $data);
	}

	public function add($loan_id='') { 
		$data['fullname'] = $this->session->userdata('fullname');
		$data['username'] = $this->session->userdata('username');
		$data['type'] = $this->session->userdata('type_user');
		$data['status'] = $this->session->userdata('status');
		$data['title'] = "Add Collaterals";
		
		$data['loan_data'] = $loan_data = $this->collateral_m->get_loan_data($loan_id);
		$data['collateral_types'] = $this->site_model->get_result('collateral_types');
		$data['collateral_status'] = $this->site_model->get_result('collateral_status');
		
		if ( count((array)$loan_data) ) { 
			$ctr = FALSE;
			$msg = '';
			$errors = array();
		
			if ( $this->input->post() ) { 
				$collateral_type = trim($this->input->post('collateral_type'));
				$product_name = trim($this->input->post('product_name'));
				$register_date = trim($this->input->post('register_date'));
				$value = trim($this->input->post('value'));
				$collateral_status = trim($this->input->post('collateral_status'));
				$collateral_status_date = trim($this->input->post('collateral_status_date'));
				$serial_no = trim($this->input->post('serial_no'));
				$model_name = trim($this->input->post('model_name'));
				$model_no = trim($this->input->post('model_no'));
				$color = trim($this->input->post('color'));
				$date_of_manufacture = trim($this->input->post('date_of_manufacture'));
				$condition = trim($this->input->post('condition'));
				$address = trim($this->input->post('address'));
				$description = trim($this->input->post('description'));
				$registeration_no = trim($this->input->post('registeration_no'));
				$mileage = trim($this->input->post('mileage'));
				$engine_no = trim($this->input->post('engine_no'));
				
				// FORM VALIDATION
				if ( $collateral_type == '' ) { array_push($errors, 'Please specify collateral type.'); }
				if ( $product_name == '' ) { array_push($errors, 'Please specify product name.'); }
				if ( $register_date == '' ) { array_push($errors, 'Please specify register date.'); }
				if ( !doubleval($value) ) { array_push($errors, 'Please enter a valid collateral "Value".'); }
				if ( $collateral_status == '' ) { array_push($errors, 'Please specify collateral status.'); }
				if ( $collateral_status_date == '' ) { array_push($errors, 'Please specify collateral status date.'); }
				
				if ( !count($errors) ) { 
					$insert_data = array( 
						'loan_id' => $loan_data->id, 
						'collateral_type_id' => $collateral_type, 
						'product_name' => $product_name, 
						'register_date' => $register_date, 
						'value' => $value, 
						'collateral_status_id' => $collateral_status, 
						'collateral_status_date' => $collateral_status_date, 
						'serial_no' => $serial_no, 
						'model_name' => $model_name, 
						'model_no' => $model_no, 
						'color' => $color, 
						'date_of_manufacture' => $date_of_manufacture, 
						'condition' => $condition, 
						'address' => $address, 
						'description' => $description, 
						'registeration_no' => $registeration_no, 
						'mileage' => $mileage, 
						'engine_no' => $engine_no, 
						'date_added' => strtotime('now')
					);
					
					$this->site_model->insert('collateral', $insert_data);
					$ctr = TRUE;
					$msg = 'Collateral has been successfully added.';
					$this->session->set_flashdata('success_msg', $msg);
					
					redirect(base_url().'index.php/collateral/add/'.$loan_data->id, 'refresh');
				}
			}
			
			$data['errors'] = $errors;
			$this->load->view('collateral_add_view', $data);
		}
		else { 
			show_404();
		}
	}
	
	public function edit($collateral_id) { 
		$data['fullname'] = $this->session->userdata('fullname');
		$data['username'] = $this->session->userdata('username');
		$data['type'] = $this->session->userdata('type_user');
		$data['status'] = $this->session->userdata('status');
		$data['title'] = "Edit Collateral";
		
		$data['loan_data'] = $loan_data = $this->collateral_m->get_collateral_data($collateral_id);
		$data['collateral_types'] = $this->site_model->get_result('collateral_types');
		$data['collateral_status'] = $this->site_model->get_result('collateral_status');
		
		if ( count((array)$loan_data) ) { 
			$ctr = FALSE;
			$msg = '';
			$errors = array();
		
			if ( $this->input->post() ) { 
				$data['collateral_type_id'] 	= $collateral_type = trim($this->input->post('collateral_type'));
				$data['product_name'] 		= $product_name = trim($this->input->post('product_name'));
				$data['register_date']		= $register_date = trim($this->input->post('register_date'));
				$data['value']				= $value = trim($this->input->post('value'));
				$data['collateral_status_id'] 	= $collateral_status = trim($this->input->post('collateral_status'));
				$data['collateral_status_date'] = $collateral_status_date = trim($this->input->post('collateral_status_date'));
				$data['serial_no']			= $serial_no = trim($this->input->post('serial_no'));
				$data['model_name']			= $model_name = trim($this->input->post('model_name'));
				$data['model_no']			= $model_no = trim($this->input->post('model_no'));
				$data['color']				= $color = trim($this->input->post('color'));
				$data['date_of_manufacture'] = $date_of_manufacture = trim($this->input->post('date_of_manufacture'));
				$data['condition']			= $condition = trim($this->input->post('condition'));
				$data['address']			= $address = trim($this->input->post('address'));
				$data['description']		= $description = trim($this->input->post('description'));
				$data['registeration_no']	= $registeration_no = trim($this->input->post('registeration_no'));
				$data['mileage']			= $mileage = trim($this->input->post('mileage'));
				$data['engine_no']			= $engine_no = trim($this->input->post('engine_no'));
				
				// FORM VALIDATION
				if ( $collateral_type == '' ) { array_push($errors, 'Please specify collateral type.'); }
				if ( $product_name == '' ) { array_push($errors, 'Please specify product name.'); }
				if ( $register_date == '' ) { array_push($errors, 'Please specify register date.'); }
				if ( !doubleval($value) ) { array_push($errors, 'Please enter a valid collateral "Value".'); }
				if ( $collateral_status == '' ) { array_push($errors, 'Please specify collateral status.'); }
				if ( $collateral_status_date == '' ) { array_push($errors, 'Please specify collateral status date.'); }
				
				if ( !count($errors) ) { 
					$update_data = array( 
						'collateral_type_id' => $collateral_type, 
						'product_name' => $product_name, 
						'register_date' => $register_date, 
						'value' => $value, 
						'collateral_status_id' => $collateral_status, 
						'collateral_status_date' => $collateral_status_date, 
						'serial_no' => $serial_no, 
						'model_name' => $model_name, 
						'model_no' => $model_no, 
						'color' => $color, 
						'date_of_manufacture' => $date_of_manufacture, 
						'condition' => $condition, 
						'address' => $address, 
						'description' => $description, 
						'registeration_no' => $registeration_no, 
						'mileage' => $mileage, 
						'engine_no' => $engine_no, 
						'date_updated' => strtotime('now')
					);
					$where = array( 
						'id' => $collateral_id 
					);
					
					$this->site_model->update('collateral', $update_data, $where);
					$ctr = TRUE;
					$msg = 'Collateral has been successfully updated.';
					$this->session->set_flashdata('success_msg', $msg);
					
					redirect(base_url().'index.php/collateral/edit/'.$collateral_id, 'refresh');
				}
			}
			else { 
				$data['collateral_type_id'] 	= $loan_data->collateral_type_id;
				$data['product_name'] 		= $loan_data->product_name;
				$data['register_date']		= $loan_data->register_date;
				$data['value']				= $loan_data->value;
				$data['collateral_status_id'] 	= $loan_data->collateral_status_id;
				$data['collateral_status_date'] = $loan_data->collateral_status_date;
				$data['serial_no']			= $loan_data->serial_no;
				$data['model_name']			= $loan_data->model_name;
				$data['model_no']			= $loan_data->model_no;
				$data['color']				= $loan_data->color;
				$data['date_of_manufacture'] = $loan_data->date_of_manufacture;
				$data['condition']			= $loan_data->condition;
				$data['address']			= $loan_data->address;
				$data['description']		= $loan_data->description;
				$data['registeration_no']	= $loan_data->registeration_no;
				$data['mileage']			= $loan_data->mileage;
				$data['engine_no']			= $loan_data->engine_no;
			}
			
			$data['errors'] = $errors;
			$this->load->view('collateral_edit_view', $data);
		}
		else { 
			show_404();
		}
	}
}