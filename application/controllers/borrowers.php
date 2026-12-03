<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Borrowers extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('borrowers_model');
	}

	public function save(){
		$arg = array(
				'first_name' => $this->input->post('first_name'),
				'last_name' => $this->input->post('last_name'),
				'business_name' => $this->input->post('business_name'),
				'unique_no' => $this->input->post('unique_no'),
				'gender' => $this->input->post('gender'),
				'address' => $this->input->post('address'),
				'city' => $this->input->post('city'),
				'province' => $this->input->post('province'),
				'mobile_no' => $this->input->post('mobile_no'),
				'email' => $this->input->post('email'),
				'birthdate' => date('Y-m-d',strtotime($this->input->post('birthdate'))),
				'zipcode' => $this->input->post('zipcode'),
				'landline_no' => $this->input->post('landline_no'),
				'working_status' => $this->input->post('working_status')
			);

		echo $this->borrowers_model->save($arg);
	}

	public function get_borrowers_list(){
		$data['list_table'] = $this->borrowers_model->get_borrowers_list();

		$this->load->view('borrowers_list_table_view',$data);
	}

	public function delete(){
		$id = $this->input->post('id');

		echo $this->borrowers_model->delete($id);

	}

	public function update(){
		$arg = array(
				'id' => $this->input->post('id'),
				'first_name' => $this->input->post('first_name'),
				'last_name' => $this->input->post('last_name'),
				'business_name' => $this->input->post('business_name'),
				'unique_no' => $this->input->post('unique_no'),
				'gender' => $this->input->post('gender'),
				'address' => $this->input->post('address'),
				'city' => $this->input->post('city'),
				'province' => $this->input->post('province'),
				'mobile_no' => $this->input->post('mobile_no'),
				'email' => $this->input->post('email'),
				'birthdate' => date('Y-m-d',strtotime($this->input->post('birthdate'))),
				'zipcode' => $this->input->post('zipcode'),
				'landline_no' => $this->input->post('landline_no'),
				'working_status' => $this->input->post('working_status')
			);

		echo $this->borrowers_model->update($arg);
	}

	public function save_group(){
		$arg = array(
				'leader_id' => $this->input->post('leader_id'),
				'group_name' => $this->input->post('group_name'),
				'collector_name' => $this->input->post('collectory_name'),
				'meeting_schedule' => $this->input->post('meeting_schedule'),
				'description' => $this->input->post('description'),
				'data' => json_decode($this->input->post('data'),true)
			);
		echo $this->borrowers_model->save_group($arg);
	}

	public function get_borrowers_group_list(){
		$data['list_table'] = $this->borrowers_model->get_borrowers_group_list();
		$data['list'] = $this->borrowers_model->get_borrowers_list();

		$this->load->view('borrowers_group_list_table_view',$data);
	}

	public function update_group(){
		$arg = array(
				'borrower_group_id' => $this->input->post('id'),
				'leader_id' => $this->input->post('leader_id'),
				'group_name' => $this->input->post('group_name'),
				'collector_name' => $this->input->post('collectory_name'),
				'meeting_schedule' => $this->input->post('meeting_schedule'),
				'description' => $this->input->post('description'),
				'data' => json_decode($this->input->post('data'),true)
			);
		echo $this->borrowers_model->update_group($arg);
	}

	public function delete_group(){
		$id = $this->input->post('id');

		echo $this->borrowers_model->delete_group($id);

	}

}

?>
