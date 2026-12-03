<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller{
	
	public function __construct(){
		parent::__construct();

		if(!$this->session->userdata('username')){
			redirect('','refresh');
		}		
	}
	
	public function index(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Home";

			$date = date('Y-m-d');
			// $result = $this->home_model->get_num_rows("task_logs","WHERE rundate = '{$date}'");

			// if($result == 0){
			// 	$this->home_model->compute_penalty();
			// 	$this->home_model->activate();
			// }

			/*if($this->session->userdata('type_user') == 'ADMIN'){
				$this->home_model->compute_penalty();
				$this->home_model->set_disconnection();
				$this->home_model->activate();
				$this->home_model->set_full_staggard();
				$this->home_model->set_senior_citizen();
			}*/
			
			$this->load->view('home_view',$data);
			
		}
	}
	
	public function logout(){
		$username = $this->session->userdata('username');
		$id = $this->session->userdata('id');
		
		$this->session->unset_userdata('fullname');
		$this->session->unset_userdata('username');
		$this->session->unset_userdata('type_user');
		$this->session->unset_userdata('status');
		$this->session->unset_userdata('id');
		$this->session->sess_destroy();
		redirect('','refresh');
	}

	public function dashboard(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Dashboard";

			$data['projects'] = $this->home_model->get_profit_center();

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORTS'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('dashboard_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('dashboard_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//zone setup
	public function project_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Zone Setup";
			$data['brgy'] = $this->home_model->get_by('setup_brgy',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('project_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('project_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
			
		}
	}

	public function book_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Book Setup";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('book_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('book_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//brgy setup
	public function brgy_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Barangay Setup";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('brgy_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('brgy_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//application and installation setup
	public function application_installation_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Application and Installation Setup";
			$data['classification'] = $this->home_model->get_by('setup_classification',"WHERE status = 'ACTIVE'");
			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');
			//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");
			$data['users'] = $this->home_model->get_by('setup_users',"WHERE status = 'ACTIVE'");
			$data['rate'] = $this->home_model->get_by('setup_rate',"WHERE status = 'ACTIVE'");
			$data['discount'] = $this->home_model->get_by('setup_discount',"WHERE status = 'ACTIVE'");
			$data['brgy'] = $this->home_model->get_by('setup_brgy',"WHERE status = 'ACTIVE'");
			//other database
			//$data['brgy'] = $this->home_model->get_by2('lgu_brgy_setup',"WHERE stat = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('application_installation_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('application_installation_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}
	public function applicant_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Consumer";

			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' ORDER BY project_name, book");
			//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('applicant_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('applicant_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function application_form(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Application Form";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'FORM'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('application_form_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('application_form_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function ledger(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Ledger";

			//$data['customer'] = $this->home_model->get_by('setup_application_installation',"WHERE status = 'ACTIVE'");
			$data['id'] = $this->input->get('id');

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('ledger_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('ledger_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function customer_ledger(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Customer Ledger";

			$data['customer'] = $this->home_model->get_by('setup_application_installation',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('customer_ledger_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('customer_ledger_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//schedule setup
	public function schedule_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Reading Schedule";
			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' GROUP BY project_name");

			if(!$this->input->get('id')){
				$data['id'] = '';
				$data['list'] = '';
				$data['zone'] = '';
			}else{
				$data['id'] = $id = $this->input->get('id');
				$data['list'] = $this->home_model->get_by_row('setup_schedule',"WHERE id = '{$id}' AND status = 'ACTIVE'");
				$zone_id = $data['list']['zone_id'];
				$data['zone'] = $this->home_model->get_by_row('setup_zone',"WHERE project_name = '{$zone_id}' AND status = 'ACTIVE'");
			}

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'GENERATION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('schedule_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('schedule_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//water rate setup
	public function water_rate_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Water Rate Setup";
			$data['classification'] = $this->home_model->get_by('setup_classification',"WHERE status = 'ACTIVE'");

			if(!$this->input->get('id')){
				$data['id'] = '';
				$data['list'] = '';
			}else{
				$data['id'] = $id = $this->input->get('id');
				$data['list'] = $this->home_model->get_by_row('setup_rate',"WHERE id = '{$id}' AND status = 'ACTIVE'");
			}

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('water_rate_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('water_rate_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//meter brand setup
	public function meter_brand_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Meter Brand Setup";

			if(!$this->input->get('id')){
				$data['id'] = '';
				$data['list'] = '';
			}else{
				$data['id'] = $id = $this->input->get('id');
				$data['list'] = $this->home_model->get_by_row('setup_meter_brand',"WHERE id = '{$id}' AND status = 'ACTIVE'");
			}

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('meter_brand_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('meter_brand_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//classification setup
	public function classification_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Classification Setup";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('classification_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('classification_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//restriction setup
	public function restriction(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Restriction";

			$data['users'] = $this->home_model->get_users();
			$data['level'] = $this->site_model->get_result('setup_level', "status = 'ACTIVE' AND id > '1'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('restriction_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('restriction_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//user setup
	public function user_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			$id = $this->input->get('id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "User Setup";

			$data['projects'] = $this->home_model->get_profit_center();

			$data['modify'] = $this->home_model->get_by_row('setup_users',"WHERE status = 'ACTIVE' AND id ='{$id}'");
			$data['level'] = $this->home_model->get_by('setup_level',"WHERE status = 'ACTIVE' AND id <> '1'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('user_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('user_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//signatory print setup
	public function signatoryprint_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Signatory Print Setup";

			$data['users'] = $this->home_model->get_by('setup_users','WHERE status = "ACTIVE"');
			if(!$this->input->get('id')){
				$data['id'] = '';
				$data['list'] = '';
			}else{
				$data['id'] = $id = $this->input->get('id');
				$data['list'] = $this->home_model->get_by_row('setup_signatoryprint',"WHERE id = '{$id}' AND status = 'ACTIVE'");
			}

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('signatoryprint_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('signatoryprint_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//customer setup
	public function customer_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Customer Setup";
			$data['mode'] = $this->input->get('mode');

			if($this->input->get('mode') == 'UPDATE'){
				$id = $this->input->get('id');
				$data['list'] = $this->home_model->get_by_row("setup_customer","WHERE id = '{$id}'");
			}

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('customer_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('customer_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function change_password(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Change Password";

			$data['id'] = $this->session->userdata('id');
			$data['username'] = $this->session->userdata('username');
			$data['old'] = $this->home_model->get_user_old_password($this->session->userdata('id'));
			
			$this->load->view('change_password_view',$data);
			
		}
	}

	//meter reading list
	public function billing_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Downloaded Meter Reading";

			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' ORDER BY project_name, book");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('billing_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('billing_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//unread meter list 
	public function unread_billing_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "List of Unread Meters";

			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' ORDER BY project_name,book");


			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('unread_meter_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('unread_meter_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//list of applicants
	public function applicants_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "List of Applicants";


			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('applicants_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('applicants_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function billing_prooflist(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');
			$data['title'] = "Billing Prooflist";


			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('billing_prooflist_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('billing_prooflist_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function initial_reading(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Create Initial Reading";
			//$data['application'] = $this->home_model->get_by('setup_application_installation',"WHERE status = 'ACTIVE'");
			//$data['customer'] = $this->home_model->get_by('setup_customer',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('initial_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('initial_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function create_billing(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Create Meter Reading";
			//$data['application'] = $this->home_model->get_by('setup_application_installation',"WHERE status = 'ACTIVE'");
			//$data['customer'] = $this->home_model->get_by('setup_customer',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('billing_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('billing_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function update_billing(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$this->load->model('billing_model');

			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Update Meter Reading";

			$data['billing'] = $this->billing_model->get_billing($this->input->get('id'));
			//$data['application'] = $this->home_model->get_by('setup_application_installation',"WHERE status = 'ACTIVE'");
			//$data['customer'] = $this->home_model->get_by('setup_customer',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('update_billing_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('update_billing_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function payment_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Payment List";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('payment_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('payment_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function create_payment(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			$id = $this->session->userdata('id');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Create Payment";
			
			$data['accounts'] = $this->home_model->get_by('payment_accounts',"WHERE status = 'ACTIVE'");
			$data['materials'] = $this->home_model->get_by('setup_group_detail',"WHERE is_for_sale = 'YES'");
			$data['trans_date'] = $this->home_model->get_by_row('setup_payment_trans_date',"WHERE user_id = '{$id}'");

			// $data['or_no'] = $this->home_model->get_by_row('setup_orno',"WHERE status = 'ACTIVE' AND user_id = {$this->session->userdata('id')} LIMIT 1");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('payment_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('payment_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//create cashiering
	public function create_cashiering(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			$id = $this->session->userdata('id');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Create Cashiering";
			
			$data['accounts'] = $this->home_model->get_by('payment_accounts',"WHERE status = 'ACTIVE'");
			$data['materials'] = $this->home_model->get_by('setup_group_detail',"WHERE is_for_sale = 'YES'");
			// $data['or_no'] = $this->home_model->get_by_row('setup_orno',"WHERE status = 'ACTIVE' AND user_id = {$this->session->userdata('id')} ORDER BY id DESC LIMIT 1");
			$data['or_no'] = $this->home_model->get_by_row('setup_orno',"");
			$data['teller'] = $this->home_model->get_by('setup_users',"WHERE status = 'ACTIVE' AND type_user = 'TELLER'");
			$data['cash_flow'] = $this->home_model->get_by('acctng_cf_account',"WHERE status = 'ACTIVE'");
			$data['dept_code'] = $this->home_model->get_by_row('setup_users',"WHERE status = 'ACTIVE' AND id = '{$id}'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('cashiering_new_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('cashiering_new_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function billing_print(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Billing";

			$data['customer'] = $this->home_model->get_by('setup_application_installation',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'PRINT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('billing_print_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('billing_print_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//payment account setup
	public function payment_account_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Payment Account Setup";

			$data['accounts'] = $this->home_model->get_by('acctng_account',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('payment_account_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('payment_account_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function promissory_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Promissory List";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('promissory_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('promissory_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function create_promissory(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Create Promissory";
			
			$data['staggard'] = $this->home_model->get_by('setup_staggard',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('promissory_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('promissory_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function for_disconnection_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "For Disconnection List";

			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' ORDER BY project_name, book");
			//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('disconnection_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('disconnection_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function disconnected_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Disconnected List";

			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' ORDER BY project_name, book");
			//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('disconnected_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('disconnected_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function meter_reading_form(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Meter Reading Form";

			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' ORDER BY project_name, book");
			//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'FORM'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('meter_reading_form_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('meter_reading_form_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function penalty_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Penalty List";

			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' ORDER BY project_name,book");
			//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('penalty_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('penalty_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//discount setup
	public function discount_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Discount Setup";

			$data['accounts'] = $this->home_model->get_by('acctng_account',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('discount_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('discount_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function service_connections(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Service Connections";

			//$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE'");
			//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'DASHBOARD'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('service_connections_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('service_connections_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function get_service_connections(){
		$result = $this->home_model->get_service_connections();

		echo json_encode($result);
	}

	//staggard setup
	public function staggard_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Staggard Setup";

			$data['accounts'] = $this->home_model->get_by('acctng_account',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('staggard_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('staggard_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//sequence setup
	public function sequence_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Consumer Sequence";

			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');

			
			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('sequence_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('sequence_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//change name
	public function change_name(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Change Name/Address";

			$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE'");
			$data['brgy'] = $this->home_model->get_by('setup_brgy',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('change_name_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('change_name_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//change zone
	public function change_zone(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Change Zone/Book";

			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');
			//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('change_zone_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('change_zone_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//change rate
	public function change_rate(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
			$this->load->model('water_rate_setup_model');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Change Rate/Classification";

			$data['rate'] = $this->water_rate_setup_model->get_all_data();

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('change_rate_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('change_rate_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//change meter no
	public function change_meter(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Change Meter No/Meter Brand";

			$data['brand'] = $this->home_model->get_by('setup_meter_brand',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('change_meter_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('change_meter_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function adjustment_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Adjustment List";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'LIST'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('adjustment_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('adjustment_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function create_adjustment(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Create Adjustment";
			
			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('adjustment_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('adjustment_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function orno_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "OR No Setup";

			$data['users'] = $this->home_model->get_by('setup_users',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('orno_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('orno_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//payment trans date setup
	public function paymentsched_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Payment Trans Date Setup";

			if(!$this->input->get('id')){
				$data['id'] = '';
				$data['list'] = '';
			}else{
				$data['id'] = $id = $this->input->get('id');
				$data['list'] = $this->home_model->get_by_row('setup_payment_trans_date',"WHERE id = '{$id}'");
			}

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('paymentsched_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('paymentsched_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function daily_collection(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Daily Cash Collection";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('daily_collection_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('daily_collection_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//generate proplist
	public function proplist(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Generate Billing Statement";
			$data['scheduled_zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'GROUP BY project_name');
			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name, book');


			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'GENERATION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('prop_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('prop_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//downloaded proplist
	public function downloaded_list(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Syncronized Billing Statement";
			$data['scheduled_zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'GROUP BY project_name');
			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name, book');


			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'GENERATION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('downloaded_list_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('downloaded_list_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function get_downloadedlist_byzone(){
		$arg = array(
			'zone_id' => $this->input->post('zone_id'),
			'book_id' => $this->input->post('book_id')
		);

		$data['list'] = $this->home_model->get_downloadedlist_byzone($arg);

		$this->load->view('downloaded_list_table_view', $data);
	}

	public function update_status(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true)
			);

		echo $this->home_model->update_status($arg);
	}

	//update proplist
	public function update_prop(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$this->load->model('billing_model');

			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Update Prop";
			$data['prop'] = $this->billing_model->get_prop($this->input->get('id'));


			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'TRANSACTION'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('update_prop_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('update_prop_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function monthly_billing(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Monthly Billing Summary";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('monthly_billing_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('monthly_billing_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//transaction entries setup
	public function transaction_entries_form(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Transaction Entries Form Setup";

			$data['users'] = $this->home_model->get_by('setup_users',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('transaction_entries_form_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('transaction_entries_form_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function monthly_collection(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Monthly Collection Summary";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('monthly_collection_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('monthly_collection_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function monthly_billing_adjustment_summary(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Monthly Billing Adjustment Summary";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('monthly_billing_adjustment_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('monthly_billing_adjustment_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function daily_collectors_report(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Daily Collector's Report";
			$data['teller'] = $this->home_model->get_by('setup_users',"WHERE (type_user = 'TELLER' OR type_user = 'ADMIN' ) AND status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('daily_collectors_report_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('daily_collectors_report_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function ending_balance_report(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Ending Balance Report";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('ending_balance_report_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('ending_balance_report_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
			
		}
	}

	public function consumption_pattern(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Consumption Pattern";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('consumption_patter_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('consumption_patter_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function get_consumption_pattern(){
		$arg = array(
				'daily' => date('Y-m-d',strtotime($this->input->post('daily')))
		);

		$result = $this->home_model->get_consumption_pattern($arg);

		$a = array();
		foreach($result as $row){
			$a[$row['classification_name']][] = $row;
		}

		$data['content'] = $result;

		$this->load->view('consumption_patter_table_view',$data);
	}

	public function add_customer(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
			$this->load->model('water_rate_setup_model');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Add Consumer";

			$data['rate'] = $this->water_rate_setup_model->get_all_data();
			$data['brand'] = $this->home_model->get_by('setup_meter_brand',"WHERE status = 'ACTIVE'");
			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');
			$data['brgy'] = $this->home_model->get_by('setup_brgy',"WHERE status = 'ACTIVE'");
			//$data['brgy'] = $this->home_model->get_by2('lgu_brgy_setup',"WHERE stat = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('add_customer_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('add_customer_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function monthly_transaction_summary(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Monthly Transaction Summary";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('monthly_transaction_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('monthly_transaction_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function mlhuillier_collection(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "MLhuillier Collection Summary";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('mlhuillier_collection_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('mlhuillier_collection_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function bayad_center_collection(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "CIS Bayad Center Collection Summary";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('bayad_center_collection_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('bayad_center_collection_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function aging_account_receivable_summary(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Aging Account Receivable Summary By Zone";

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('aging_account_receivable_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('aging_account_receivable_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function aging_account_receivable_details(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Aging Account Receivable Details";
			$data['zone'] = $this->home_model->get_by('setup_zone', "WHERE status = 'ACTIVE' GROUP BY project_name");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('aging_ar_details_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('aging_ar_details_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function beg_balance(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
			$this->load->model('water_rate_setup_model');
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Beginning Balance";

			// $data['rate'] = $this->water_rate_setup_model->get_all_data();
			// $data['brand'] = $this->home_model->get_by('setup_meter_brand',"WHERE status = 'ACTIVE'");
			// $data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');
			// $data['brgy'] = $this->home_model->get_by('setup_brgy',"WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('beg_balance_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('beg_balance_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//truncate tables
	public function truncate_tables(){
		$result = $this->home_model->truncatetables();

		if($result == '1'){
			echo 'Successfully Truncated!';
		}
	}

	//penalty setup
	public function penalty_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Penalty Setup";
			$data['list'] = $this->home_model->get_by('setup_penalty'," WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('penalty_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('penalty_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	//connection fee setup
	public function connection_fee_setup(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Connection Fee Setup";
			$data['list'] = $this->home_model->get_by('setup_connection_fee'," WHERE status = 'ACTIVE'");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'SETUP'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('connection_fee_setup_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('connection_fee_setup_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function delinquincy_report(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Delinquency List";
			$data['zone'] = $this->home_model->get_by('setup_zone', "WHERE status = 'ACTIVE' GROUP BY project_name");


			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('delinquincy_report_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('delinquincy_report_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function delinquent_report(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Delinquency Report";
			$data['zone'] = $this->home_model->get_by('setup_zone', "WHERE status = 'ACTIVE' GROUP BY project_name");

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('delinquent_report_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('delinquent_report_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function consumption_report(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Consumption Report";
			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('consumption_report_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('consumption_report_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function collection_report(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Collection Report";
			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('collection_report_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('collection_report_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}

	public function summary_report(){
		if(!$this->session->userdata('id')){
			redirect('','refresh');
		}else{
			$username = $this->session->userdata('username');
			$session_id = $this->session->userdata('session_id');
			
				
			$data['fullname'] = $this->session->userdata('fullname');
			$data['username'] = $this->session->userdata('username');
			$data['type'] = $this->session->userdata('type_user');
			$data['status'] = $this->session->userdata('status');
			$data['title'] = "Summary Report";
			$data['zone'] = $this->home_model->get('setup_zone',"WHERE status = 'ACTIVE'",'ORDER BY project_name,book');

			$restrictions = $this->site_model->get_result('setup_restrictions',array('user_id' => $this->session->userdata('type_user'),'module' => 'REPORT'));

			if($this->session->userdata('type_user') == '1'){
				$this->load->view('summary_report_view', $data);
			}else{
				if(!empty($restrictions)){
					$this->load->view('summary_report_view', $data);
				}else{
					$this->load->view('restriction_module_view',$data);
				}
			}
		}
	}
	
}
	