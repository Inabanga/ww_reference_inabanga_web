<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_header(){
		$header['logo']     = "<img style='width:200px;height:200px;' src='".site_url('images/carcar-water-district2.png')."' />";
		$header['title']    = "INABANGA WATER DISTRICT";
		$header['address']  = "INABANGA, BOHOL";
		$header['contact']  = "Tel No.";
		
		return $header;
	}

	public function get_last_trans_no(){
		$sql = "SELECT 
				  trans_no 'max' 
				FROM
				  ledger 
				WHERE trans_type = 'PENALTY'
				ORDER BY id DESC 
				LIMIT 1";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_user_old_password($id){
		$this->db->select('*');
		$this->db->from('setup_users');
		$this->db->where('id',$id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			return $row['password'];
		}
	}

	public function get($table,$where,$order_by){
		$sql = "SELECT * FROM {$table} {$where} {$order_by}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_by($table,$where){
		$sql = "SELECT * FROM {$table} {$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//other database
	public function get_by2($table,$where){
		// $this->db2 = $this->load->database('otherdb', TRUE);

		// $sql = "SELECT * FROM {$table} {$where}";
		// $result = $this->db2->query($sql);

		// if($result->num_rows() > 0){
		// 	return $result->result_array();
		// }
	}

	public function get_by_row($table,$where){
		$sql = "SELECT * FROM {$table} {$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_num_rows($table,$where){
		$sql = "SELECT * FROM {$table} {$where}";
		$result = $this->db->query($sql);

		return $result->num_rows();
	}

	public function insert($table,$data){
		$this->db->insert($table,$data);

		$ids = $this->db->insert_id();

		echo $ids;
	}

	public function update($table,$data,$primary,$value){
		$res = $this->db->where($primary,$value)->set($data)->update($table);
		
		echo $res;
	}

	public function delete($table,$primary,$value){
		$res = $this->db->where($primary,$value)->delete($table);
	}

	public function get_profit_center($id = null){
		$sql = "SELECT CONCAT(project_name,' - ',project_location) as 'project_full_name',project_location,title_id,project_id,project,CONCAT(project,' - ',project_name,' - ',project_location) AS 'project_full',project_no,CONCAT('(',project,') - ',project_location) AS location,project_effectivity FROM setup_project";

		if(!empty($id)){
			$sql .=" WHERE title_id = '".$id."'";
		}		
		$sql.=" ORDER BY project_name ASC";
			$result=$this->db->query($sql);
		if ($result)
			return $result->result_array();
		else 
			return false;
	}

	public function signatory4($params){		
		$arg['form'] = $params['type'];		

		if(isset($params['prepared_by'])){					
			if($params['prepared_by'] =='web_signatory'){				
				$arg['signatory'] = 'prepared_by';				
				$data['prepared_by']  = $this->get_websignatory($arg);				
			}else{				
				$data['prepared_by']  = $this->signatory1($params['prepared_by']);					
			}					
		}		
		if(!empty($params['recommended_by'])){			
			if(isset($params['recommended_by'])){				
				$arg['signatory'] = 'recommended_by';				
				$data['recommended_by'] = $this->get_websignatory($arg);			
			}		
		}		
		if(!empty($params['approved_by'])){			
			if(isset($params['approved_by'])){				
				$arg['signatory'] = 'approved_by';				
				$data['approved_by'] = $this->get_websignatory($arg);			
			}		
		}		
		if(!empty($params['requested_by'])){			
			$arg['signatory'] = 'requested_by';			
			$data['requested_by'] =  $this->get_websignatory($arg);		
		}		
		if(!empty($params['issued_by'])){			
			$arg['signatory'] = 'issued_by';			
			$data['issued_by'] = $this->get_websignatory($arg);		
		}		
		if(!empty($params['noted_by'])){			
			$arg['signatory'] = 'noted_by';			
			$data['noted_by'] = $this->get_websignatory($arg);		
		}		
		if(!empty($params['received_by'])){			
			$arg['signatory'] = 'received_by';			
			$data['received_by'] = $this->get_websignatory($arg);		
		}		
		if(!empty($params['checked_by'])){			
			$arg['signatory'] = 'checked_by';			
			$data['checked_by'] = $this->get_websignatory($arg);		
		}											
		return $data;	
	}

	public function get_websignatory($arg){

		$sql = 
		"
			SELECT 
			* 
			FROM web_signatory
			 INNER JOIN (	
				SELECT
				    `hr_employee`.`emp_number`
				    , `hr_person_profile`.`pp_person_code`
				    , CONCAT(`hr_person_profile`.`pp_lastname`,', ', `hr_person_profile`.`pp_firstname`,' ', `hr_person_profile`.`pp_middlename`) 'Person Name'   
				FROM
				    `hr_employee`
				    INNER JOIN `hr_person_profile` 
					ON (`hr_employee`.`person_profile_no` = `hr_person_profile`.`pp_person_code`)
			   ) signatory
			 ON (signatory.emp_number = web_signatory.employee_id)
			 WHERE form = '".$arg['form']."' AND signatory = '".$arg['signatory']."' AND project_id = '".$this->session->userdata('project_code')."' AND title_id = '".$this->session->userdata('project_main')."'
 		";
 		
 		$result = $this->db->query($sql); 		
 		return $result->result_array();
 		
	}

	public function signatory1(){
		$sql = "CALL display_person_signatory1(?)";
		$result = $this->db->query($sql,array($this->session->userdata('employee_id')));
		$this->db->close();
		return $result->result_array();
	}

	public function get_project_category($arg = ""){
		$sql = "select * from project_category ";
		if(gettype($arg) == 'string'){
			$sql .= $arg;
		}
		
		$result = $this->db->query($sql);
		return $result->result_array();
	}

	public function get_bank_setup(){

		$sql = "SELECT bank_id,bank_name,bank_address FROM bank_setup;";
		$result = $this->db->query($sql);
		return $result->result_array();

	}

	public function get_supplier(){
		$sql = "
			SELECT business_number,business_name,address,tin_number FROM business_list WHERE `status` = 'ACTIVE' AND type = 'BUSINESS' ORDER BY business_name ASC 
		";
		$result = $this->db->query($sql);
		return $result->result_array();

	}

	public function get_customer(){
		$sql = "
			SELECT business_number,business_name,address,tin_number FROM business_list WHERE `status` = 'ACTIVE' AND type = 'CUSTOMER' ORDER BY business_name ASC 
		";
		$result = $this->db->query($sql);
		return $result->result_array();

	}

	public function str_pad2($num){
		 return str_pad($num, 4, '0', STR_PAD_LEFT);
	}

	public function get_users(){
		$this->db->select('*');
		$this->db->from('setup_users');
		$this->db->where('employee_id <>','1');
		$this->db->where('status','ACTIVE');
		$this->db->group_by('employee_id');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_employee(){
		$this->db->select('*');
		$this->db->from('acctng_employee');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_prepared(){
		$this->db->select('*');
		$this->db->from('setup_signatory');
		$this->db->where('signatory_type','PREPARED BY');
		$this->db->order_by('date_saved','DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_checked(){
		$this->db->select('*');
		$this->db->from('setup_signatory');
		$this->db->where('signatory_type','CHECKED BY');
		$this->db->order_by('date_saved','DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_approved(){
		$this->db->select('*');
		$this->db->from('setup_signatory');
		$this->db->where('signatory_type','APPROVED BY');
		$this->db->order_by('date_saved','DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_loan_products(){
		$this->db->select('*');
		$this->db->from('setup_loan_product');
		$this->db->where('status','ACTIVE');
		$query = $this->db->get();

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function compute_penalty(){
		$date = date('Y-m-d');

		//$this->db2 = $this->load->database('otherdb', TRUE);

		$last_trans_no = $this->get_last_trans_no();

		$sql = "SELECT IF((@r:=CAST(SUBSTRING('".$last_trans_no[0]['max']."',8,LENGTH('".$last_trans_no[0]['max']."') - 12) AS UNSIGNED) + 1) < 1000,LPAD(@r,3,'0'),@r) AS 'trans_no'";
		$query = $this->db->query($sql);

		$lastno = "";
		if($query->num_rows() > 0){
			foreach($query->result_array() as $row){
				$lastno = 'PN-'.date('m').'-'.$row['trans_no'].'-'.date('Y');
			}
		}else{
			$lastno = 'PN-'.date('m').'-001-'.date('Y');
		}

		$this->db->select('penalty');
		$this->db->from('setup_penalty');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		$penalty = 0;
		foreach($result->result_array() as $row){
			$penalty = $row['penalty'];
		}

		$this->db->select('*');
		$this->db->from('setup_schedule');
		$this->db->where('penalty_date <=',$date);
		$this->db->where('penalty_generated','NO');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				$zone = $row['zone_id'];

				$this->db->select('*');
				$this->db->from('setup_application_installation');
				$this->db->where('zone_id',$zone);
				$this->db->where('penalty_exception','NO');
				$this->db->where('status','ACTIVE');
				$this->db->where('is_disconnected <>','DISCONNECTED');
				$res = $this->db->get();

				if($res->num_rows() > 0){
					foreach($res->result_array() as $rw){
						$customer_id = $rw['id'];
						$customer_name = $rw['applicant'];
						$ref_no = $rw['acct_no'];
						$b_ref_id = $rw['b_ref_id'];
						$b_type = $rw['b_type'];

						//customer ledger main
						$sql = "SELECT * FROM ledger WHERE customer_id = '{$customer_id}' AND trans_type IN ('BILLING','ADJUSTMENT') AND trans_balance > 0 ORDER BY id DESC LIMIT 1";
						$result = $this->db->query($sql);

						if($result->num_rows() > 0){
							foreach($result->result_array() as $r){
								$amount = $r['trans_balance'] * ($penalty/100);

								$this->db->select('*');
								$this->db->from('ledger');
								$this->db->where('customer_id',$customer_id);
								$this->db->order_by('id','DESC');
								$this->db->limit(1);
								$r = $this->db->get();

								$balance = 0;
								foreach($r->result_array() as $a){
									$balance = $a['balance'];
								}

								$balance = $balance + $amount;

								$datefrom = date('Y-m-01');
								$dateto = date('Y-m-31');

								$sq = "SELECT * FROM ledger WHERE customer_id = '{$customer_id}' AND trans_type = 'PENALTY' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}'";
								$res = $this->db->query($sq);

								if($res->num_rows() == 0){
									$insert = array(
											'trans_no' => $lastno,
											'trans_date' => $date,
											'trans_id' => '0',
											'customer_id' => $customer_id,
											'customer_name' => $customer_name,
											'particulars' => 'PENALTY DUE DATE('.$date.')',
											'debit' => $amount,
											'credit' => '0',
											'balance' => $balance,
											'trans_type' => 'PENALTY',
											'trans_balance' => $amount,
											'user_id' => '1',
											'user' => 'ADMINISTRATOR',
											'acct_no' => $ref_no,
											'due_date' => $date
									);
									$this->db->insert('ledger',$insert);

									$ids = $this->db->insert_id();

									// $ins = array(
									// 		'bill_number' => $lastno,
									// 		'bill_date' => $date,
									// 		'bill_month' => $date,
									// 		'ref_id' => $ids,
									// 		'bill_id' => $ids,
									// 		'payer_id' => $b_ref_id,
									// 		'payer_type' => $b_type,
									// 		'business_application_id' => $b_ref_id,
									// 		'bill_description' => 'PENALTY DUE DATE('.$date.')('.$ref_no.')',
									// 		'penalty' => $amount,
									// 		'net_amount' => $amount,
									// 		'bill_amount' => $amount,
									// 		'transaction_type' => 'WATERWORKS',
									// 		'account_code' => '1444'
									// );
									// $this->db2->insert('cto_general_billing',$ins);
								}
							}
						}

					}
				}

				$update = array(
							'penalty_generated' => 'YES'
				);
				$this->db->where('zone_id',$zone);
				$this->db->where('penalty_generated','NO');
				$this->db->where('penalty_date',$date);
				$this->db->update('setup_schedule',$update);
			}
		}

		$insert = array(
				'status_name' => 'Penalty: Done!',
				'rundate' => date('Y-m-d')
		);
		$this->db->insert('task_logs',$insert);

		return true;
	}

	public function set_disconnection(){
		$date = date('Y-m-d');

		$this->db->select('*');
		$this->db->from('setup_application_installation');
		$this->db->where('status','ACTIVE');
		$this->db->where('is_disconnected','DISCONNECTED');
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$customer_id = $row['id'];
			$customer_name = $row['applicant'];

			$this->db->select('*');
			$this->db->from('ledger');
			$this->db->where('customer_id',$customer_id);
			$this->db->where('trans_type','BILLING');
			$this->db->where('trans_balance >','0');
			$this->db->where('trans_status','UNPAID');
			$this->db->where('disconnection_date',$date);
			$res = $this->db->get();

			if($res->num_rows() > 0){
				$sql = "UPDATE setup_application_installation SET status = 'DISCONNECTED', date_disconnected = '{$date}' WHERE id = '{$customer_id}'";
				$this->db->query($sql);

				$insert = array(
						'trans_no' => '',
						'trans_date' => $date,
						'trans_id' => '0',
						'customer_id' => $customer_id,
						'customer_name' => $customer_name,
						'particulars' => 'DISCONNECTED ('.$date.')',
						'debit' => '0',
						'credit' => '0',
						'balance' => '0',
						'trans_type' => 'DISCONNECTION',
						'trans_balance' => '0',
						'user_id' => '1',
						'user' => 'ADMINISTRATOR'
				);
				$this->db->insert('ledger',$insert);
			}
		}

		return true;
	}

	public function get_service_connections(){
		$today = date('Y-m-d');

		$sql = "SELECT
					(SELECT COUNT(*) FROM setup_application_installation WHERE status IN ('ACTIVE','APPROVED','DISCONNECTED')) AS 'total_services',
					(SELECT COUNT(*) FROM setup_application_installation WHERE status = 'ACTIVE') AS 'total_active',
					(SELECT COUNT(*) FROM setup_application_installation WHERE mtr_no <> '') AS 'total_metered',
					(SELECT COUNT(*) FROM meter_reading WHERE posted = 'POSTED') AS 'total_billed',
					(SELECT COUNT(*) FROM meter_reading WHERE posted = 'UNPOSTED') AS 'total_unbilled',
					(SELECT COUNT(*) FROM setup_application_installation WHERE status = 'ACTIVE') AS 'total_population_served',
					(SELECT COUNT(*) FROM setup_application_installation WHERE status = 'ACTIVE' AND YEAR(DATE(application_date)) >= YEAR('{$today}') AND MONTH(DATE(application_date)) >= MONTH('{$today}')) AS 'total_new',
					'0' AS 'total_reopened',
					(SELECT COUNT(*) FROM setup_application_installation WHERE status IN ('PERMANENT','DISCONNECTED')) AS 'total_disconnected',
					(SELECT COUNT(*) FROM ledger WHERE trans_balance > '0') AS 'total_arrears'
				FROM setup_application_installation
				WHERE status IN ('ACTIVE','APPROVED','DISCONNECTED')
				LIMIT 1";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function activate(){
		$date_today = date('Y-m-d');

		$sql = "UPDATE setup_application_installation SET status = 'ACTIVE' WHERE activation_date <= '{$date_today}' AND applicant IS NOT NULL";
		$this->db->query($sql);

		$insert = array(
				'status_name' => 'Activation: Done!',
				'rundate' => date('Y-m-d')
		);
		$this->db->insert('task_logs',$insert);

		return true;
	}

	public function set_full_staggard(){
		$sql = "UPDATE ledger SET trans_status = 'FULL' WHERE trans_status = 'PARTIAL' AND trans_balance = '0' AND type = 'STAGGARD'";
		$this->db->query($sql);

		return true;
	}

	public function set_senior_citizen(){
		$date_today = date('Y-m-d');

		$sql = "UPDATE setup_application_installation SET is_senior_citizen = 'NO' WHERE senior_citizen_expiry <= '{$date_today}' AND applicant IS NOT NULL";
		$this->db->query($sql);

		return true;
	}

	public function convert_number_to_words($number) {

	    $hyphen      = '-';
	    $conjunction = ' ';
	    $separator   = ', ';
	    $negative    = 'negative ';
	    $decimal     = ' and ';
	    $dictionary  = array(
	        0                   => 'zero',
	        1                   => 'one',
	        2                   => 'two',
	        3                   => 'three',
	        4                   => 'four',
	        5                   => 'five',
	        6                   => 'six',
	        7                   => 'seven',
	        8                   => 'eight',
	        9                   => 'nine',
	        10                  => 'ten',
	        11                  => 'eleven',
	        12                  => 'twelve',
	        13                  => 'thirteen',
	        14                  => 'fourteen',
	        15                  => 'fifteen',
	        16                  => 'sixteen',
	        17                  => 'seventeen',
	        18                  => 'eighteen',
	        19                  => 'nineteen',
	        20                  => 'twenty',
	        30                  => 'thirty',
	        40                  => 'fourty',
	        50                  => 'fifty',
	        60                  => 'sixty',
	        70                  => 'seventy',
	        80                  => 'eighty',
	        90                  => 'ninety',
	        100                 => 'hundred',
	        1000                => 'thousand',
	        1000000             => 'million',
	        1000000000          => 'billion',
	        1000000000000       => 'trillion',
	        1000000000000000    => 'quadrillion',
	        1000000000000000000 => 'quintillion'
	    );

	    if (!is_numeric($number)) {
	        return false;
	    }

	    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
	        // overflow
	        trigger_error(
	            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
	            E_USER_WARNING
	        );
	        return false;
	    }

	    if ($number < 0) {
	        return $negative . $this->convert_number_to_words(abs($number));
	    }

	    $string = $fraction = null;

	    if (strpos($number, '.') !== false) {
	        list($number, $fraction) = explode('.', $number);
	    }

	    switch (true) {
	        case $number < 21:
	            $string = $dictionary[$number];
	            break;
	        case $number < 100:
	            $tens   = ((int) ($number / 10)) * 10;
	            $units  = $number % 10;
	            $string = $dictionary[$tens];
	            if ($units) {
	                $string .= $hyphen . $dictionary[$units];
	            }
	            break;
	        case $number < 1000:
	            $hundreds  = $number / 100;
	            $remainder = $number % 100;
	            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
	            if ($remainder) {
	                $string .= $conjunction . $this->convert_number_to_words($remainder);
	            }
	            break;
	        default:
	            $baseUnit = pow(1000, floor(log($number, 1000)));
	            $numBaseUnits = (int) ($number / $baseUnit);
	            $remainder = $number % $baseUnit;
	            $string = $this->convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
	            if ($remainder) {
	                $string .= $remainder < 100 ? $conjunction : ' ';
	                $string .= $this->convert_number_to_words($remainder);
	            }
	            break;
	    }

	    if (null !== $fraction && is_numeric($fraction)) {
	        $string .= $decimal; 

	        $fraction = str_pad($fraction,2,'0',STR_PAD_RIGHT);

	       	if($fraction < 10){
	       		$string .= $dictionary[abs($fraction)];
	        }elseif($fraction < 21){
            	$string .= $dictionary[$fraction];
            }elseif($fraction < 100){
            	$tens   = ((int) ($fraction / 10)) * 10;
	            $units  = $fraction % 10;
	            $string .= $dictionary[$tens];
	            if ($units) {
	                $string .= $hyphen . $dictionary[$units];
	            }
            }
			$string .= ' cents';
	        /*$string .= $this->convert_number_to_words(abs($fraction));*/

	        
	    }

	    return $string;
	}

	public function get_consumption_pattern($arg){
		$daily = $arg['daily'];

		$sql = "SELECT
					setup_classification.id,
					classification_name,
					COUNT(*) 'connections',
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '0' AND '10') 'connections0-10',
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '11' AND '20') 'connections11-20',
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '21' AND '30') 'connections21-30',
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '31' AND '40') 'connections31-40',
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val >= '41') 'connections41-up',
					(SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code) 'consumption',
					(SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '0' AND '10') 'consumption0-10',
					(SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '11' AND '20') 'consumption11-20',
					(SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '21' AND '30') 'consumption21-30',
					(SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '31' AND '40') 'consumption31-40',
					(SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val >= '41') 'consumption41-up',
					(SELECT 
						SUM(ROUND(bill_amount,2)) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code) 'billing',
					(SELECT 
						SUM(ROUND(bill_amount,2)) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '0' AND '10') 'billing0-10',
					(SELECT 
						SUM(ROUND(bill_amount,2)) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '11' AND '20') 'billing11-20',
					(SELECT 
						SUM(ROUND(bill_amount,2)) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '21' AND '30') 'billing21-30',
					(SELECT 
						SUM(ROUND(bill_amount,2)) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '31' AND '40') 'billing31-40',
					(SELECT 
						SUM(ROUND(bill_amount,2)) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val >= '41') 'billing41-up',
					(ROUND((SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code) / COUNT(*),2)) 'average_consumption',
					(ROUND((SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '0' AND '10') 
					/ 
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '0' AND '10'),2)) 'average_consumption0-10',
					(ROUND((SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '11' AND '20') 
					/ 
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '11' AND '20'),2)) 'average_consumption11-20',
					(ROUND((SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '21' AND '30') 
					/ 
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '21' AND '30'),2)) 'average_consumption21-30',
					(ROUND((SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '31' AND '40') 
					/ 
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val BETWEEN '31' AND '40'),2)) 'average_consumption31-40',
					(ROUND((SELECT 
						SUM(usage_val) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val >= '41') 
					/ 
					(SELECT 
						COUNT(*) 
					FROM meter_reading 
					LEFT JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					WHERE YEAR(trans_date) = YEAR('{$daily}') 
					AND MONTH(trans_date) = MONTH('{$daily}') 
					AND meter_reading.status = 'ACTIVE' 
					AND meter_reading.posted = 'POSTED'
					AND setup_application_installation.rate_id = setup_classification.classification_code
					AND meter_reading.usage_val >= '41'),2)) 'average_consumption41-up'
				FROM setup_classification
				LEFT JOIN setup_application_installation
				ON (setup_application_installation.rate_id = setup_classification.classification_code)
				WHERE setup_classification.status = 'ACTIVE'
				AND setup_application_installation.applicant IS NOT NULL
				AND setup_application_installation.status = 'ACTIVE'
				GROUP BY setup_classification.id";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//truncate tables
	public function truncatetables(){
		$arg = array('adjustment','cashiering_details','cashiering_item_details','cashiering_journal_details','cashiering_main','customer_ledger','ledger','meter_reading','payment_details','payment_main','promissory_details','promissory_main','proplist','proplist_staggard','setup_orno','setup_payment_trans_date','setup_schedule','task_logs','transaction_billing','transaction_entries');

		for($i = 0; $i < count($arg); $i++){
			$table = $arg[$i];

			$sql = "TRUNCATE TABLE {$table}";
			$this->db->query($sql);
		}

		$sql = "UPDATE setup_application_installation SET advance = '0' WHERE advance > '0'";
		$this->db->query($sql);

		$sql = "UPDATE setup_application_installation SET read_status = 'UNREAD' WHERE read_status = 'READ'";
		$this->db->query($sql);

		return true;
	}

	public function get_downloadedlist_byzone($arg){
		$zone_id = $arg['zone_id']=='' ? '%' : $arg['zone_id'];
		$book_id = $arg['book_id']=='' ? '%' : $arg['book_id'];

		$sql = "SELECT 
  					*,
  					(SELECT read_status FROM setup_application_installation sai WHERE sai.id = proplist.customer_id) AS 'read_status',
  					(SELECT m_reader FROM setup_schedule WHERE setup_schedule.id = proplist.schedule_id) 'm_reader'
				FROM proplist 
				WHERE zone_id  like '{$zone_id}'
  				AND book_id  like  '{$book_id}' 
  				AND status = 'DOWNLOADED' 
  				AND (SELECT read_status FROM setup_application_installation sai WHERE sai.id = proplist.customer_id) = 'UNREAD'
  				ORDER BY sequence_no";

		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function update_status($arg){
		$data = $arg['data'];

		foreach($data as $row){
			$update = array('status' => 'ACTIVE');
			$this->db->where('id',$row['id']);
			$this->db->update('proplist',$update);
		}

		return true;
	} 

}

?>