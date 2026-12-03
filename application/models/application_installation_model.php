<?php  
//ini_set('memory_limit','1G');
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Application_installation_model extends CI_Model{

	public function __construct(){
		parent :: __construct();
	} 

	//get application data
	public function get_application_data(){
		$this->db->select('*'); 
		$this->db->from('setup_application_installation');
		$this->db->where("status IN ('PENDING','INSPECTED','APPROVED','INSTALLED','REJECTED','EXPIRED')");
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//get customer data
	public function get_customer_data($customer_id){
		$sql = "SELECT 
				  *,
				  (SELECT classification_name FROM setup_classification sc WHERE sc.classification_code = sai.rate_id) 'class_name',
				  (SELECT brand_name FROM setup_meter_brand smb WHERE smb.brand_code = sai.mtr_brand) 'meter_brand_name'
				FROM setup_application_installation sai 
				WHERE sai.id = '{$customer_id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//get active application
	public function get_active_application($arg){
		$zone_id = $arg['zone_id'];
		$book_id = $arg['book_id'];
		$type = $arg['type'];

		$sql = "SELECT 
				  setup_application_installation.*,
				  (SELECT class_name FROM setup_rate WHERE setup_classification.id = setup_rate.classification_id AND setup_application_installation.rate = setup_rate.sizes_code) 'class_name',
				  (SELECT brand_name FROM setup_meter_brand WHERE setup_application_installation.mtr_brand = setup_meter_brand.brand_code) 'mtr_brand'
				FROM setup_application_installation 
				LEFT JOIN setup_classification 
					ON setup_application_installation.rate_id = setup_classification.classification_code
				WHERE setup_application_installation.zone_id = '{$zone_id}'
					AND setup_application_installation.book_id = '{$book_id}'
					AND setup_application_installation.status = 'ACTIVE'
					AND setup_application_installation.b_type = '{$type}'
				ORDER BY setup_application_installation.sequence_no";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//get customer application
	public function get_customer_application($customer_id){
		$sql = "SELECT 
				  setup_application_installation.*,
				  (SELECT class_name FROM setup_rate WHERE setup_classification.id = setup_rate.classification_id AND setup_application_installation.rate = setup_rate.sizes_code) 'class_name',
				  (SELECT brand_name FROM setup_meter_brand WHERE setup_application_installation.mtr_brand = setup_meter_brand.brand_code) 'mtr_brand'
				FROM setup_application_installation 
				LEFT JOIN setup_classification 
					ON setup_application_installation.rate_id = setup_classification.classification_code
				WHERE setup_application_installation.id = '{$customer_id}'
				AND setup_application_installation.status = 'ACTIVE'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_last_ap_no(){
		$sql = "SELECT app_no 'maxap'
				FROM setup_application_installation
				ORDER BY id DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){

			return $query->result_array();
		}
	}

	public function get_last_seq_no($zone_id){
		$sql = "SELECT
					sequence_no
				FROM setup_application_installation
				WHERE zone_id = '{$zone_id}'
				ORDER BY sequence_no DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				return $row['sequence_no'];
			}
		}
	}

	public function get_acct_no($zone,$book){
		$sql = "SELECT
					acct_no
				FROM setup_application_installation
				WHERE zone_id = '{$zone}'
				AND book_id = '{$book}'
				ORDER BY SUBSTRING(acct_no, 9) DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_account_no(){
		$sql = "SELECT
					account_no
				FROM setup_application_installation
				ORDER BY account_no DESC
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_item_enter($where){

		$sql = "SELECT
					*
				FROM setup_group_detail
				WHERE item_status = 'ACTIVE'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}
	
	//save application and installation setup
	public function save($arg){
		$today = date('Y-m-d');
		$expiry_date = date('Y-m-d',strtotime($today.'+30 days'));

		//$this->db2 = $this->load->database('otherdb', TRUE);

		/*echo '<pre>';
		print_r($this->db);
		echo '</pre>';
		exit();*/

		$is_senior_citizen = 'NO';
		if($arg['is_senior_citizen'] == 'true'){
			$is_senior_citizen = 'YES';
		}

		$is_pwd = 'NO';
		if($arg['is_pwd'] == 'true'){
			$is_pwd = 'YES';
		}

		if($arg['settings'] == 'OLD'){
			$arg['applicant'] = $arg['applicant_old'];
		}

		if($arg['non_revenue'] == 'true'){
			$arg['non_revenue'] = 'YES';
		}else{
			$arg['non_revenue'] = 'NO';
		}

		$insert = array(
				'applicant' => $arg['applicant'],
				'address' => $arg['address'],
				'brgy_id' => $arg['brgy_id'],
				'contact_no' => $arg['contact_no'],
				'near'  => $arg['near'],
				//'application_date' => $arg['application_date'],
				'senior_citizen' => $is_senior_citizen,
				'senior_citizen_expiry' => $arg['senior_citizen_expiry'],
				'is_pwd' => $is_pwd,
				'orient_date' => $arg['orient_date'],
				'orient_tstart' => $arg['orient_tstart'],
				'orient_tfinish' => $arg['orient_tfinish'],
				'oriented_by' => $arg['oriented_by'],
				'expiry_date' => $expiry_date,
				'b_type' => $arg['business_type'],
				'non_revenue' => $arg['non_revenue']
			);
		$this->db->insert('setup_application_installation',$insert);

		$id = $this->db->insert_id();

		$ref_id = "0";
		// $this->db2->reconnect();
		// if($arg['business_type'] == 'BUSINESS'){
		// 	$insert = array(
		// 		'business_name' => $arg['applicant'],
		// 		'trade_name' => $arg['applicant'],
		// 		'brgy_id' => $arg['brgy_id'],
		// 		'business_address_temp' => $arg['address'],
		// 		'business_contact_no_temp' => $arg['contact_no'],
		// 		'reference_owner' => '0',
		// 		'type_entry' => 'Waterworks',
		// 		'type_ref_id' => $id,
		// 		'senior_citizen' => $is_senior_citizen
		// 	);
		// 	$this->db2->insert('qpsii_lgusystem.ebplo_business_list',$insert);

		// 	$bus_id = $this->db2->insert_id();

		// 	$insert = array(
		// 		'business_app_id' => $bus_id,
		// 		'business_number' => $bus_id,
		// 		'tax_year' => date('Y'),
		// 		'application_date' => date('Y-m-d'),
		// 		'release_date' => date('Y-m-d'),
		// 		'business_name' => $arg['applicant'],
		// 		'trade_name' => $arg['applicant'],
		// 		'transaction_type' => 'Others',
		// 		'application_type' => 'NEW',
		// 		'business_address' => $arg['address'],
		// 		'owners_address' => $arg['address']
		// 	);
		// 	$this->db2->insert('qpsii_lgusystem.ebplo_business_application',$insert);

		// 	$this->db2->select('business_number');
		// 	$this->db2->from('qpsii_lgusystem.ebplo_business_list');
		// 	$this->db2->where('type_entry','Waterworks');
		// 	if($arg['settings'] == 'NEW'){
		// 		$this->db2->where('type_ref_id',$id);
		// 	}else{
		// 		$this->db2->where('business_number',$arg['applicant_old_id']);
		// 	}
		// 	$res = $this->db2->get();

		// 	if($res->num_rows() > 0){
		// 		foreach($res->result_array() as $rw){
		// 			$ref_id = $rw['business_number'];
		// 		}
		// 	}
		// }else{
		// 	$applicant = explode(',',$arg['applicant']);

		// 	$insert = array(
		// 		'SysPK_PP' => '0',
		// 		'pp_lastname' => $applicant[0],
		// 		'pp_firstname' => $applicant[1],
		// 		'pp_fullname' => $arg['applicant'],
		// 		'pp_Address1' => $arg['address'],
		// 		'pp_Address1_id' => $arg['brgy_id'],
		// 		'pp_cell_no' => $arg['contact_no'],
		// 		'type_entry' => 'Waterworks',
		// 		'type_ref_id' => $id,
		// 		'senior_citizen' => $is_senior_citizen
		// 	);
		// 	$this->db2->insert('qpsii_lgusystem.hr_person_profile',$insert);

		// 	$this->db2->select('pp_person_code');
		// 	$this->db2->from('qpsii_lgusystem.hr_person_profile');
		// 	$this->db2->where('type_entry','Waterworks');
		// 	if($arg['settings'] == 'NEW'){
		// 		$this->db2->where('type_ref_id',$id);
		// 	}else{
		// 		$this->db2->where('pp_person_code',$arg['applicant_old_id']);
		// 	}
		// 	$res = $this->db2->get();

		// 	if($res->num_rows() > 0){
		// 		foreach($res->result_array() as $rw){
		// 			$ref_id = $rw['pp_person_code'];
		// 		}
		// 	}
		// }
		// $this->db2->close();

		$update = array(
			'b_ref_id' => $ref_id
		);
		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);

		$lastapno = 'AP-'.date('Y').'-'.date('m').'-'.str_pad($id, 6, '0', STR_PAD_LEFT);

		$update = array(
				'app_no' => $lastapno
		);
		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);

		$insert_addr_details = array(
				'customer_id' => $id,
				'house_no' => $arg['house_no'],
				'street_name' => $arg['street_name'],
				'sitio' => $arg['sitio'],
				'town' => $arg['town'],
				'province' => $arg['province']
			);
		$this->db->insert('address_details',$insert_addr_details);

		$data2 = $arg['data2'];

		foreach($data2 as $row_data){
			$insert = array(
				'app_id' => $id,
				'discount_id' => $row_data['discount_id'],
				'discount_name' => $row_data['discount_name'],
				'discount_percentage' => str_replace('%','',$row_data['discount_percentage'])
			);
			$this->db->insert('setup_application_installation_discount_details',$insert);
		}

		return true;
	}

	//get details
	public function get_main_id($id){
		$this->db->select("
							*,
							(SELECT brand_name FROM setup_meter_brand WHERE brand_code = mtr_brand) 'meter_brand',
							(SELECT brgy_name FROM setup_brgy WHERE brgy_code = brgy_id AND STATUS = 'ACTIVE') 'brgy',
							(SELECT user_fullname FROM setup_users WHERE id = oriented_by) 'orientedBy',
							(SELECT classification_name FROM setup_classification WHERE classification_code = rate_id AND status = 'ACTIVE') 'class_name',
							(SELECT sizes FROM setup_rate WHERE sizes_code = rate AND status = 'ACTIVE' GROUP BY sizes) 'size',
						");
		$this->db->from('setup_application_installation');
		$this->db->where('id',$id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_detail_id($id){
		$sql = "SELECT
					*
				FROM setup_application_installation_details
				WHERE app_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_discount_detail_id($id){
		$sql = "SELECT
					*,
					(SELECT discount_name FROM setup_discount WHERE id = discount_id) AS 'discount_name',
					(SELECT discount_percentage FROM setup_discount WHERE id = discount_id) AS 'discount_percentage'
				FROM setup_application_installation_discount_details
				WHERE app_id = '{$id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//update reject
	public function rejected_status($arg){
		$this->db->trans_begin();

		$update = array(
					'status' => 'REJECTED'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}
	public function billing_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(trans_no,LOCATE('-',trans_no,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM meter_reading 
		ORDER BY id DESC LIMIT 1;
		";
		$result = $this->db->query($sql);
				
		$year = $date[0];
		$month = $date[1];
		if($result->num_rows() > 0){
			$row = $result->row_array();
			return "BL-".$year."-".$month."-".$this->home_model->str_pad2($row['no']);
		}else{
			return "BL-".$year."-".$month."-".$this->home_model->str_pad2(1);
		}
		
	}

	//update inspect
	public function update_inspect($arg){
		$this->db->trans_begin();

		$update = array(
				'status' => $arg['status'],
				'no_mat' => $arg['no_mat'],
				'no_row' => $arg['no_row'],
				'no_expe' => $arg['no_expe'],
				'insp_date' => $arg['insp_date'],
				'insp_tstart' => $arg['insp_tstart'],
				'insp_tfinish' => $arg['insp_tfinish'],
				'remark' => $arg['remark'],
				'insp_by' => $arg['insp_by']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update approve
	public function update_approve($arg){
		$this->db->trans_begin();

		$update = array(
				'status' => $arg['status'],
				'app_amount' => $arg['app_amount'],
				'paid_date' => $arg['paid_date'],
				'or_no' => $arg['or_no'],
				'approved_date' => $arg['approved_date']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		$this->db->select("amount");
		$this->db->from("setup_connection_fee");
		$this->db->where("status","ACTIVE");
		$this->db->where('id','1');
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			if($row['amount'] > '0'){
				$this->db->select('*');
				$this->db->from('ledger');
				$this->db->where('customer_id',$arg['id']);
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$query = $this->db->get();

				if($query->num_rows() > 0){
					foreach($query->result_array() as $rw){
						$balance = $rw['balance'] + $row['amount'];

						$insert = array(
							'trans_id' => '0',
							'trans_no' => $arg['or_no'],
							'trans_date' => $arg['paid_date'],
							'trans_type' => 'NEW CONNECTION',
							'trans_balance' => $row['amount'],
							'customer_id' => $arg['id'],
							'customer_name' => '',
							'particulars' => 'NEW CONNECTION'.$arg['paid_date'],
							'debit' => $row['amount'],
							'credit' => '0',
							'balance' => $balance
						);
						$this->db->insert('ledger',$insert);
					}
				}else{
					$insert = array(
						'trans_id' => '0',
						'trans_no' => $arg['or_no'],
						'trans_date' => $arg['paid_date'],
						'trans_type' => 'NEW CONNECTION',
						'trans_balance' => $row['amount'],
						'customer_id' => $arg['id'],
						'customer_name' => '',
						'particulars' => 'NEW CONNECTION'.$arg['paid_date'],
						'debit' => $row['amount'],
						'credit' => '0',
						'balance' => $row['amount']
					);
					$this->db->insert('ledger',$insert);
				}
			}
		}

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update application and installation setup
	public function update($arg){
		$this->db->trans_begin();

		$activation_date = date('Y-m-d',strtotime($arg['inst_date'].' + 15 day'));

		$seq_no = $this->get_last_seq_no($arg['zone']);

		$seq_no = $seq_no + 1;

		$last_acct_no = $this->get_acct_no($arg['zone'],$arg['book_id']);

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_acct_no['acct_no']."',9,LENGTH('".$last_acct_no['acct_no']."') - 7) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'acct_no'";
		$query = $this->db->query($sql);

		$lastacctno = "";
		$acctno = "";
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$lastacctno = $arg['zone'].$arg['book_id'].'-'.$arg['class_code'].$arg['sizes_code'].'-'.$row['acct_no'].'';
				$acctno = $row['acct_no'];
			}
		}else{
			$lastacctno =$arg['zone'].$arg['book_id'].'-'.$arg['class_code'].$arg['sizes_code'].'-001';
			$acctno = '001';
		}

		/*$lastaccountno = date('Y',strtotime($arg['inst_date'])).date('m',strtotime($arg['inst_date'])).str_pad($arg['id'],6,'0',STR_PAD_LEFT);*/
		$lastaccountno = $arg['zone'].str_pad($arg['id'],6,'0',STR_PAD_LEFT);

		$update = array(
				'acct_no' => $lastacctno,
				'status' => $arg['status'],
				'rate_id' => $arg['class_code'],
				'rate' => $arg['sizes_code'],
				'mtr_no' => $arg['mtr_no'],
				'mtr_brand' => $arg['mtr_brand'],
				'init_rdg' => $arg['init_rdg'],
				'nearest_wmno' => $arg['nearest_wmno'],
				'inst_date' => $arg['inst_date'],
				'inst_tstart' => $arg['inst_tstart'],
				'inst_tfinish' => $arg['inst_tfinish'],
				'zone_id' => $arg['zone'],
				'book_id' => $arg['book_id'],
				'conformed' => $arg['conformed'],
				'activation_date' => $activation_date,
				'sequence_no' => $seq_no,
				'znacct_no' => $arg['zone'].$arg['book_id'].$acctno,
				'account_no' => $lastaccountno,
				'care_of' => $arg['care_of']
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		$data = $arg['data'];

		foreach($data as $row_data){
			$insert = array(
				'app_id' => $arg['id'],
				'plum_name' => $row_data['desc']
			);
			$this->db->insert('setup_application_installation_plumber_details',$insert);
		}

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function get_details($id){
		$this->db->select('*');
		$this->db->from('customer_ledger');
		$this->db->where('customer_id',$id);
		$this->db->where("trans_type IN ('APPLICATION','PAYMENT APPLICATION')");
		$this->db->order_by('trans_date','ASC');
		$this->db->order_by('id','ASC');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function test(){
		$this->db->select('*');
		$this->db->from('setup_application_installation');
		$this->db->where('id',$arg['id']);
		$result = $this->db->get();

		$app_no = "";
		foreach($result->result_array() as $row){
			$app_no = $row['app_no'];
		}

		//insert to ledger
		$app_amount = $arg['app_amount'];
		$paid_date = date('Y-m-d',strtotime($arg['paid_date']));

		$insert = array(
				'trans_no' => $app_no,
				'trans_date' => $paid_date,
				'trans_id' => $arg['id'],
				'customer_id' => $arg['id'],
				'particulars' => 'APPLICATION FEE '.$paid_date,
				'debit' => $app_amount,
				'credit' => '0',
				'balance' => $app_amount,
				'trans_type' => 'APPLICATION',
				'trans_balance' => $app_amount

		);
		$this->db->insert('ledger',$insert);
		

		//insert to customer_ledger
		$app_amount = $arg['app_amount'];
		$paid_date = date('Y-m-d',strtotime($arg['paid_date']));
		$maturity_date = date('Y-m-d',strtotime($arg['paid_date'].' +'.$arg['app_amount_month'].' month'));
		$a = 0;
		$amort = round((round($arg['app_amount'],2) / $arg['app_amount_month']),2);

		for($i = 0; $i < $arg['app_amount_month']; $i++){
			$a = $a + 1;

			$balance = $app_amount;

			if($a == $arg['app_amount_month']){
				$amort = $balance;
				if($amort == 0){
					$amort = round((round($arg['app_amount'],2) / $arg['app_amount_month']),2);
				}
				$balance = $amort;
			}

			$insert = array(
					'trans_no' => $app_no,
					'trans_date' => $paid_date,
					'particulars' => 'APPLICATION FEE '.$paid_date,
					'debit' => $amort,
					'credit' => '0',
					'balance' => $balance,
					'user' => $this->session->userdata('fullname'),
					'trans_id' => $arg['id'],
					'customer_id' => $arg['id'],
					'trans_type' => 'APPLICATION',
					'trans_balance' => $amort,
					'trans_status' => 'UNPAID'
			);
			$this->db->insert('customer_ledger',$insert);

			$balance = $app_amount - $amort;
			$app_amount = $balance;

			/*$this->db->select('balance');
			$this->db->from('customer_ledger');
			$this->db->where('trans_type','APPLICATION');
			$this->db->or_where('trans_type','PAYMENT APPLICATION');
			$this->db->where('customer_id',$arg['id']);
			$this->db->order_by('id','DESC');
			$this->db->limit(1);
			$result = $this->db->get();

			if($result->num_rows() == 0){
				$insert = array(
						'trans_no' => $app_no,
						'trans_date' => $paid_date,
						'particulars' => 'APPLICATION FEE '.$paid_date,
						'debit' => $amort,
						'credit' => 0,
						'balance' => $app_amount,
						'user' => $this->session->userdata('fullname'),
						'trans_id' => $arg['id'],
						'customer_id' => $arg['id'],
						'trans_type' => 'APPLICATION',
						'trans_balance' => $amort,
						'trans_status' => 'UNPAID'
				);
				$this->db->insert('customer_ledger',$insert);
			}else{
				foreach($result->result_array() as $r){
					$balance = $app_amount - $amort;

					if($a == $arg['app_amount_month']){
						$amort = $balance;
						if($amort == 0){
							$amort = round((round($arg['app_amount'],2) / $arg['app_amount_month']),2);
						}
						$balance = '0';
					}

					$insert = array(
							'trans_no' => $app_no,
							'trans_date' => $paid_date,
							'particulars' => 'APPLICATION FEE '.$paid_date,
							'debit' => $amort,
							'credit' => '0',
							'balance' => $balance,
							'user' => $this->session->userdata('fullname'),
							'trans_id' => $arg['id'],
							'customer_id' => $arg['id'],
							'trans_type' => 'APPLICATION',
							'trans_balance' => $amort,
							'trans_status' => 'UNPAID'
					);
					$this->db->insert('customer_ledger',$insert);

					$app_amount = $balance;
				}
			}*/

			$paid_date = date('Y-m-d',strtotime($paid_date.' +1 month'));
		}
	}

	public function edit($arg){
		$this->db->trans_begin();

		$data = $arg['data2'];

		$update = array(
				'acct_no' => $arg['acct_no'],
				'contact_no' => $arg['contact_no'],
				'near' => $arg['near'],
				'nearest_wmno' => $arg['nearest_wmno'],
				'care_of' => $arg['care_of'],
				'system_id' => $arg['system_id'], 
				'flow_meter' => $arg['flow_meter'],
				'tap_stand' => $arg['tap_stand'],
				'x' => $arg['x'],
				'y' => $arg['y'],
				'elevation' => $arg['elevation'],
				'modify_date' => date('Y-m-d')

				// 'remark' => $arg['remark'],
				// 'rate_id' => $arg['class_id'],
				// 'rate' => $arg['class'],
				// 'mtr_no' => $arg['mtr_no'],
				// 'mtr_brand' => $arg['mtr_brand'],
				// 'zone_id' => $arg['zone_id'],
				// 'book_id' => $arg['book_id'],
				
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		if(!empty($data)){
			$this->db->where('app_id',$arg['id']);
			$this->db->delete('setup_application_installation_discount_details');

			foreach($data2 as $row_data){
				$insert = array(
					'app_id' => $id,
					'discount_id' => $row_data['discount_id'],
					'discount_name' => $row_data['discount_name'],
					'discount_percentage' => str_replace('%','',$row_data['discount_percentage'])
				);
				$this->db->insert('setup_application_installation_discount_details',$insert);
			}
		}

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}


	public function get_acct_nos($where){
		$sql = "SELECT
					*
				FROM setup_application_installation
				{$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//manual activation
	public function manual_activation($arg){
		$today = date('Y-m-d');

		$update = array(
					'status' => 'ACTIVE',
					'activation_date' => $today
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		return true;
	}

	//get accounts
	public function get_accounts($where){
		$sql = "SELECT
					*
				FROM setup_application_installation
				WHERE status = 'ACTIVE'
				{$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicant($id){
		$sql = "SELECT 
					sai.*,
					(SELECT brand_name FROM setup_meter_brand WHERE sai.mtr_brand = setup_meter_brand.id) AS 'meter_brand'
				FROM setup_application_installation sai";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//get applicants list (default)
	public function get_applicants_list_default($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE DATE(application_date) <= '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_default_inspection($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE insp_date <= '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_default_approved($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE approved_date <= '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_default_installed($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE inst_date <= '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_default_activation($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE activation_date <= '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_default_expired($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE expiry_date <= '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//get applicants list (filter)
	public function get_applicants_list($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE DATE(application_date) BETWEEN '{$date_from}' AND '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_inspection($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE insp_date BETWEEN '{$date_from}' AND '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_approved($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE approved_date BETWEEN '{$date_from}' AND '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_installed($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE inst_date BETWEEN '{$date_from}' AND '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_activation($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE activation_date BETWEEN '{$date_from}' AND '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_applicants_list_expired($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM setup_application_installation WHERE expiry_date BETWEEN '{$date_from}' AND '{$date_to}' ORDER BY status";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//update expire
	public function update_expire_applicant(){
		$this->db->trans_begin();

		$update = array(
				'status' => 'EXPIRED'
			);
		$this->db->where('expiry_date',date('Y-m-d'));
		$this->db->update('setup_application_installation',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function reconnect($arg){
		$date = date('Y-m-d');

		$insert = array(
			'trans_date' => $date,
			'trans_type' => 'RECONNECTION',
			'customer_id' => $arg['id'],
			'customer_name' => $arg['name'],
			'particulars' => 'RECONNECTION '.$date,
			'user_id' => $this->session->userdata('id'),
			'user' => $this->session->userdata('fullname')
		);

		$this->db->insert('ledger',$insert);

		$update = array(
			'status' => 'ACTIVE',
			'is_disconnected' => 'ACTIVE',
			'date_reconnection' => $date
		);

		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		$this->db->select("amount");
		$this->db->from("setup_connection_fee");
		$this->db->where("status","ACTIVE");
		$this->db->where('id','1');
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			if($row['amount'] > '0'){
				$this->db->select('*');
				$this->db->from('ledger');
				$this->db->where('customer_id',$arg['id']);
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$query = $this->db->get();

				if($query->num_rows() > 0){
					foreach($query->result_array() as $rw){
						$balance = $rw['balance'] + $row['amount'];

						$insert = array(
							'trans_id' => '0',
							'trans_no' => '',
							'trans_date' => $date,
							'trans_type' => 'RECONNECTION',
							'trans_balance' => $row['amount'],
							'customer_id' => $arg['id'],
							'customer_name' => '',
							'particulars' => 'RECONNECTION '.$date,
							'debit' => $row['amount'],
							'credit' => '0',
							'balance' => $balance
						);
						$this->db->insert('ledger',$insert);
					}
				}else{
					$insert = array(
						'trans_id' => '0',
						'trans_no' => '',
						'trans_date' => $date,
						'trans_type' => 'RECONNECTION',
						'trans_balance' => $row['amount'],
						'customer_id' => $arg['id'],
						'customer_name' => '',
						'particulars' => 'RECONNECTION '.$date,
						'debit' => $row['amount'],
						'credit' => '0',
						'balance' => $row['amount']
					);
					$this->db->insert('ledger',$insert);
				}
			}
		}

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function add_customer($arg){
		$inst_date = explode("-", $arg['inst_date']);

		//$this->db2 = $this->load->database('otherdb', TRUE);

		$is_senior_citizen = 'NO';
		if($arg['is_senior_citizen'] == 'true'){
			$is_senior_citizen = 'YES';
		}

		$is_pwd = 'NO';
		if($arg['is_pwd'] == 'true'){
			$is_pwd = 'YES';
		}

		$insert = array(
            'applicant' => $arg['customer_name'],
            'address' => $arg['addr'],
            'contact_no' => $arg['contact_no'],
            'status' => 'ACTIVE',
            'rate_id'=> $arg['rate_id'],
            'rate'=> $arg['rate'],
            'mtr_no' => $arg['mtr_no'],
            'mtr_brand' => $arg['mtr_brand'],
            'inst_date' => $arg['inst_date'],
            'zone_id' => $arg['zone_id'],
            'book_id'=> $arg['book_id'],
            'is_senior_citizen' => $is_senior_citizen,
			'senior_citizen_expiry' => $arg['senior_citizen_expiry'],
			'is_pwd' => $is_pwd,
			'sequence_no' => $arg['sequence_no'],
			'znacct_no' => '',
			'brgy_id' => $arg['brgy'],
			'status' => 'INSTALLED'
		);
		$this->db->insert('setup_application_installation',$insert);

		$id = $this->db->insert_id();

		$ref_id = "0";
		//$this->db2->reconnect();
		// if($arg['business_type'] == 'BUSINESS'){
		// 	$insert = array(
		// 		'business_name' => $arg['customer_name'],
		// 		'trade_name' => $arg['customer_name'],
		// 		'brgy_id' => $arg['brgy'],
		// 		'business_address_temp' => $arg['addr'],
		// 		'business_contact_no_temp' => $arg['contact_no'],
		// 		'reference_owner' => '0',
		// 		'type_entry' => 'Waterworks',
		// 		'type_ref_id' => $id
		// 	);
		// 	$this->db2->insert('qpsii_lgusystem.ebplo_business_list',$insert);

		// 	$bus_id = $this->db2->insert_id();

		// 	$insert = array(
		// 		'business_app_id' => $bus_id,
		// 		'business_number' => $bus_id,
		// 		'tax_year' => date('Y'),
		// 		'application_date' => date('Y-m-d'),
		// 		'release_date' => date('Y-m-d'),
		// 		'business_name' => $arg['applicant'],
		// 		'trade_name' => $arg['applicant'],
		// 		'transaction_type' => 'Others',
		// 		'application_type' => 'NEW',
		// 		'business_address' => $arg['address'],
		// 		'owners_address' => $arg['address']
		// 	);
		// 	$this->db2->insert('qpsii_lgusystem.ebplo_business_application',$insert);

		// 	$this->db2->select('business_number');
		// 	$this->db2->from('qpsii_lgusystem.ebplo_business_list');
		// 	$this->db2->where('type_entry','Waterworks');
		// 	$this->db2->where('type_ref_id',$id);
		// 	$res = $this->db2->get();

		// 	if($res->num_rows() > 0){
		// 		foreach($res->result_array() as $rw){
		// 			$ref_id = $rw['business_number'];
		// 		}
		// 	}
		// }else{
		// 	$applicant = explode(',',$arg['customer_name']);

		// 	$insert = array(
		// 		'SysPK_PP' => '0',
		// 		'pp_lastname' => $applicant[0],
		// 		'pp_firstname' => $applicant[1],
		// 		'pp_fullname' => $arg['customer_name'],
		// 		'pp_Address1' => $arg['addr'],
		// 		'pp_Address1_id' => $arg['brgy'],
		// 		'pp_cell_no' => $arg['contact_no'],
		// 		'type_entry' => 'Waterworks',
		// 		'type_ref_id' => $id
		// 	);
		// 	$this->db2->insert('qpsii_lgusystem.hr_person_profile',$insert);

		// 	$this->db2->select('pp_person_code');
		// 	$this->db2->from('qpsii_lgusystem.hr_person_profile');
		// 	$this->db2->where('type_entry','Waterworks');
		// 	$this->db2->where('type_ref_id',$id);
		// 	$res = $this->db2->get();

		// 	if($res->num_rows() > 0){
		// 		foreach($res->result_array() as $rw){
		// 			$ref_id = $rw['pp_person_code'];
		// 		}
		// 	}
		// }
		// $this->db2->close();

		$update = array(
			'b_ref_id' => $ref_id
		);
		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);

		$lastaccountno = $arg['zone_id'].str_pad($id,6,'0',STR_PAD_LEFT);

		$update = array(
				'account_no' => $lastaccountno,
				'acct_no' => $arg['zone_id'].$arg['book_id'].'-'.$arg['rate_id'].$arg['rate'].'-'.$id,
				'status' => 'ACTIVE'
		);
		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);


		$insert_addr_details = array(
				'customer_id' => $id,
				'house_no' => $arg['house_no'],
				'street_name' => $arg['street_name'],
				'sitio' => $arg['sitio'],
				'town' => $arg['town'],
				'province' => $arg['province']
			);
		$this->db->insert('address_details',$insert_addr_details);

		return true;
	}

	//mabual activate
	public function manual_activate($arg){
		$update = array('status' => 'ACTIVE','activation_date' => date('Y-m-d'));
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		return true;
	}

	public function get_old_accounts($business_type){
		// $this->db2 = $this->load->database('otherdb', TRUE);
		
		// $sql = "";
		// if($business_type == 'BUSINESS'){
		// 	$sql = "SELECT
		// 				business_number 'customer_id',
		// 				business_name 'customer_name'
		// 			FROM ebplo_business_list
		// 			WHERE status = 'ACTIVE'
		// 			AND type_entry = 'Waterworks'";
		// }else{
		// 	$sql = "SELECT
		// 				pp_person_code 'customer_id',
		// 				pp_fullname 'customer_name'
		// 			FROM hr_person_profile
		// 			WHERE status = 'ACTIVE'
		// 			AND type_entry = 'Waterworks'";
		// }
		// $result = $this->db2->query($sql);

		// if($result->num_rows() > 0){
		// 	return $result->result_array();
		// }
	}

	public function update_name($arg){
		$update = array(
			'applicant' => $arg['customer_name'],
			'address' => $arg['address'],
			'rate_id' => $arg['rate'],
			'rate' => $arg['rate_id'],
			'zone_id' => $arg['zone_id'],
			'book_id' => $arg['book_id']
		);
		$this->db->where('id',$arg['customer_id']);
		$this->db->update('setup_application_installation',$update);

		// $this->db2 = $this->load->database('otherdb', TRUE);
		// $this->db2->reconnect();
		// if($arg['business_type'] == 'BUSINESS'){
		// 	$update = array(
		// 		'business_name' => $arg['customer_name'],
		// 		'trade_name' => $arg['customer_name'],
		// 		'business_address_temp' => $arg['address']
		// 	);
		// 	$this->db2->where('type_ref_id',$arg['customer_id']);
		// 	$this->db2->where('type_entry','Waterworks');
		// 	$this->db2->update('qpsii_lgusystem.ebplo_business_list',$update);

		// 	$this->db2->select('business_number');
		// 	$this->db2->from('qpsii_lgusystem.ebplo_business_list');
		// 	$this->db2->where('type_ref_id',$arg['customer_id']);
		// 	$this->db2->where('type_entry','Waterworks');
		// 	$res = $this->db2->get();

		// 	foreach($res->result_array() as $rw){
		// 		$update = array(
		// 			'business_name' => $arg['customer_name'],
		// 			'trade_name' => $arg['customer_name'],
		// 			'business_address' => $arg['address'],
		// 			'owners_address' => $arg['address']
		// 		);
		// 		$this->db2->where('business_number',$rw['business_number']);
		// 		$this->db2->update('qpsii_lgusystem.ebplo_business_application',$update);
		// 	}
		// }else{
		// 	$customer_name = explode(',',$arg['customer_name']);

		// 	$update = array(
		// 		'pp_fullname' => $arg['customer_name'],
		// 		'pp_lastname' => trim($customer_name[0],''),
		// 		'pp_firstname' => trim($customer_name[1],''),
		// 		'pp_Address1' => $arg['address']
		// 	);
		// 	$this->db2->where('type_ref_id',$arg['customer_id']);
		// 	$this->db2->where('type_entry','Waterworks');
		// 	$this->db2->update('qpsii_lgusystem.hr_person_profile',$update);
		// }
		// $this->db2->close();

		return true;
	}

	public function update_discount_usage($arg){
		$update = array(
			'discount_usage' => $arg['discount_usage']
		);
		$this->db->where('id',$arg['customer_id']);
		$this->db->update('setup_application_installation',$update);

		return true;
	}

	public function delete_customer($id){
		$update = array('status' => 'INACTIVE');
		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);

		// $this->db2 = $this->load->database('otherdb', TRUE);
		// $this->db->select('*');
		// $this->db->from('setup_application_installation');
		// $this->db->where('id',$id);
		// $result = $this->db->get();

		// foreach($result as $row){
		// 	if($row['b_type'] == 'BUSINESS'){
		// 		$update = array('status' => 'CANCELLED');
		// 		$this->db2->where('business_number',$row['b_ref_id']);
		// 		$this->db2->where('type_entry','Waterworks');
		// 		$this->db2->update('qpsii_lgusystem.ebplo_business_list',$update);
				
		// 		$update = array('status' => 'CANCELLED');
		// 		$this->db2->where('business_number',$rw['business_number']);
		// 		$this->db2->update('qpsii_lgusystem.ebplo_business_application');
		// 	}else{
		// 		$update = array('status' => 'CANCELLED');
		// 		$this->db2->where('pp_person_code',$row['b_ref_id']);
		// 		$this->db2->where('type_entry','Waterworks');
		// 		$this->db2->update('qpsii_lgusystem.hr_person_profile',$update);
		// 	}
		// }

		return true;
	}

	public function hard_delete_customer($id){
		$this->db->where('id',$id);
		$this->db->delete('setup_application_installation');

		return true;
	}

	public function reopen_customer($id){
		$update = array('status' => 'ACTIVE','is_disconnected' => 'ACTIVE');
		$this->db->where('id',$id);
		$this->db->update('setup_application_installation',$update);

		return true;
	}

	public function manual_pay($arg){
		$amount = $arg['amount'];
		$customer_id = $arg['customer_id'];

		$this->db->select('*');
		$this->db->from('ledger');
		$this->db->where('customer_id',$arg['customer_id']);
		$this->db->where('trans_type','BILLING');
		$this->db->where('trans_balance >','0');
		$this->db->order_by('id','ASC');
		$this->db->limit(1);
		$result = $this->db->get();

		$balance = 0;
		foreach($result->result_array() as $row){
			$ledger_id = $row['id'];
			$balance = $row['balance'];

			$sql = "UPDATE ledger SET trans_balance = trans_balance - {$amount} WHERE customer_id = '{$customer_id}' AND id = '{$ledger_id}'";
			$this->db->query($sql);
		}

		$customer = $this->site_model->get_row('setup_application_installation', array('status' =>  'ACTIVE','id' => $customer_id));
		$user = $this->site_model->get_row('setup_users', array('status' =>  'ACTIVE','id' => $this->session->userdata('id')));

		$balance = $balance - $amount;

		$insert = array(
			'trans_id' => '0',
			'trans_no' => $arg['or_no'],
			'or_no' => $arg['or_no'],
			'trans_date' => $arg['date'],
			'trans_type' => 'PAYMENT BILLING',
			'trans_balance' => '0',
			'customer_id' => $customer_id,
			'customer_name' => $customer->applicant,
			'particulars' => $arg['particulars'],
			'debit' => '0',
			'credit' => $amount,
			'balance' => $balance,
			'user_id' => $this->session->userdata('id'),
			'user' => $user->user_fullname
		);
		$this->db->insert('ledger',$insert);

		return true;
	}

	public function get_reading($id){
		$sql = "SELECT  
					MONTHNAME(ledger.trans_date) 'mnt',
					MONTH(ledger.trans_date) 'MonthIndex',
					YEAR(ledger.trans_date) 'yr',  
					(SELECT current_reading FROM meter_reading WHERE meter_reading.customer_id = ledger.customer_id AND meter_reading.id = ledger.trans_id AND meter_reading.posted = 'POSTED' AND meter_reading.status = 'ACTIVE') 'reading',
					(SELECT usage_val FROM meter_reading WHERE meter_reading.customer_id = ledger.customer_id AND meter_reading.id = ledger.trans_id AND meter_reading.posted = 'POSTED' AND meter_reading.status = 'ACTIVE') 'consume',
					ledger.debit 'Amount'
				FROM  ledger 
				WHERE ledger.trans_type = 'BILLING'
				AND ledger.customer_id = '{$id}'
				GROUP BY MONTH(ledger.trans_date),YEAR(ledger.trans_date)
				ORDER BY ledger.trans_date ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
}
?>