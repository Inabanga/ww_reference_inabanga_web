<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Billing_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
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

	public function trans_bill_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(trans_no,LOCATE('-',trans_no,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM transaction_billing 
		ORDER BY id DESC LIMIT 1;
		";
		$result = $this->db->query($sql);
				
		$year = $date[0];
		$month = $date[1];
		if($result->num_rows() > 0){
			$row = $result->row_array();
			return "TB-".$year."-".$month."-".$this->home_model->str_pad2($row['no']);
		}else{
			return "TB-".$year."-".$month."-".$this->home_model->str_pad2(1);
		}
		
	}

	//save meter reading
	public function save($arg){
		$customer_id = $arg['customer_id'];
		$trans_date = $arg['trans_date'];

		$sql = "SELECT
					setup_schedule.id,
					setup_schedule.reading_date,
					setup_schedule.due_date,
					setup_schedule.penalty_date,
					setup_schedule.disconnection_date
				FROM setup_application_installation
				INNER JOIN setup_schedule
				ON (setup_application_installation.zone_id = setup_schedule.zone_id)
				WHERE setup_application_installation.id = '{$customer_id}'
				AND MONTH(setup_schedule.reading_date) = MONTH('{$trans_date}')
				AND YEAR(setup_schedule.reading_date) = YEAR('{$trans_date}')
				AND setup_schedule.status = 'ACTIVE'";
		$query = $this->db->query($sql);

		$schedule_id = 0;
		$reading_date = "";
		$due_date = "";
		$penalty_date = "";
		$disconnection_date = "";
		foreach($query->result_array() as $row){
			$schedule_id = $row['id'];
			$reading_date = $row['reading_date'];
			$due_date = $row['due_date'];
			$penalty_date = $row['penalty_date'];
			$disconnection_date = $row['disconnection_date'];
		}

		$this->db->select('*');
		$this->db->from('meter_reading');
		$this->db->where('trans_date',$arg['trans_date']);
		$this->db->where('customer_id',$arg['customer_id']);
		$this->db->where('current_reading',$arg['cur_rdg']);
		$this->db->where('posted','UNPOSTED');
		$result = $this->db->get();

		if($result->num_rows() == '0'){
			$insert = array(
					'trans_no' => $this->billing_no(),
					'trans_date' => $arg['trans_date'],
					'customer_id' => $arg['customer_id'],
					'previous_reading' => $arg['prev_rdg'],
					'current_reading' => $arg['cur_rdg'],
					'usage_val' => $arg['usage_val'],
					'bill_amount' => $arg['bill_amount'],
					'reading_status' => $arg['reading_status'],
					'schedule_id' => $schedule_id,
					'reading_date' => date('Y-m-d',strtotime($reading_date)),
					'due_date' => date('Y-m-d',strtotime($due_date)),
					'penalty_date' => date('Y-m-d',strtotime($penalty_date)),
					'disconnection_date' => date('Y-m-d',strtotime($disconnection_date)),
					'posted' => $arg['posted'],
					'zone_id' => $arg['zone_id'],
					'book_id' => $arg['book_id'],
					'is_senior_citizen' => $arg['is_senior_citizen'],
					'is_pwd' => $arg['is_pwd'],
					'orig_bill_amount' => round($arg['orig_bill_amount'],2),
					'advance' => $arg['advance'],
					'discount_amount' => $arg['discount_amount'],
					'acct_no' => $arg['acct_no'],
					'curr_yr' => round($arg['curr_yr'],2),
					'prev_yr' => round($arg['prev_yr'],2),
					'advance_amount' => round($arg['advance_amount'],2),
					'rebates' => round($arg['rebates'],2)
				);
			$this->db->insert('meter_reading',$insert);

			$sql = "UPDATE setup_application_installation SET read_status = 'READ' WHERE id = '{$customer_id}'";
			$this->db->query($sql);
		}

		return true;
	}

	public function save_initial($arg){
		$trans_date = $arg['trans_date'];
		$data = $arg['data'];
		$uuid=$this->uuid->v4();

		foreach($data as $row){
			$insert = array(
				'trans_date' => $trans_date,
				'reading_date' => $trans_date,
				'customer_id' => $row['customer_id'],
				'current_reading' => $row['initial_reading'],
				'usage_val' => $row['initial_reading'],
				'posted' => 'POSTED',
				'posted_date' => $trans_date,
				'acct_no' => $row['account_no'],
				'zone_id' => $row['zone_id'],
				'book_id' => $row['book_id']
			); 
			$this->db->insert('meter_reading',$insert);

			$trans_id = $this->db->insert_id();

			$insert = array(
					'trans_date' => $trans_date,
					'trans_id' => $trans_id,
					'customer_id' => $row['customer_id'],
					'particulars' => 'WATERWORKS BILL - '.date('F Y',strtotime($trans_date)),
					'debit' => str_replace(',','',$row['bill_amount']),
					'credit' => '0',
					'balance' => str_replace(',','',$row['bill_amount']),
					'trans_type' => 'BILLING',
					'trans_balance' => '0',
					'user' => $this->session->userdata('fullname'),
					'user_id' => $this->session->userdata('id'),
					'type' => 'CURRENT',
					'batchId' => $uuid

			);
			$this->db->insert('ledger',$insert);
		}

		return true;
	}

	//filter meter reading list (unposted)
	public function get_billing_list($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$today = date('Y-m-d');
		$zone_id = $arg['zone_id'];
		$mode = $arg['mode'];

		$where = '';
		if($zone_id != ''){
			$where = "AND zone_id = '{$zone_id}'";
		}

		$where1 = "";
		if($mode == 'initial_reading'){
			$where1 = "AND trans_no IS NULL";
		}elseif($mode == 'meter_reading'){
			$where1 = "AND trans_no IS NOT NULL";
		}

		$sql = "SELECT 
					meter_reading.*,
					(SELECT account_no FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'account_no',
					(SELECT applicant FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'customer',
					(SELECT sequence_no FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'sequence_no',
					(SELECT SUM(reading)/3 FROM (SELECT reading,customer_id FROM ledger WHERE MONTH(trans_date) < MONTH('$today') AND YEAR(trans_date) <= YEAR('$today') LIMIT 3) a WHERE a.customer_id = meter_reading.customer_id) 'ave_usage'
				FROM meter_reading
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND status = 'ACTIVE'
				{$where}
				{$where1}
				-- AND reading_status = 'READ'
				AND posted = 'UNPOSTED'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//filter unread meters
	public function get_unread_meters($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$zone_id = $arg['zone_id'];
		$book_id = $arg['book_id'];

		$sql = "SELECT * FROM proplist WHERE STATUS = 'DOWNLOADED' AND present_reading_date BETWEEN '{$datefrom}' AND '{$dateto}' AND zone_id = '{$zone_id}' AND book_id = '{$book_id}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_billing_prooflist($arg){
		$zone_id = $arg['zone_id'];
		$book = $arg['book'];
		$date = $arg['read_date'];

		$sql = "SELECT 
				  sai.account_no,
				  sai.acct_no,
				  sai.applicant,
				  mr.current_reading,
				  mr.trans_no,
				  mr.usage_val,
				  mr.orig_bill_amount,
				  mr.discount_amount,
				  mr.advance_amount,
				  mr.rebates
				FROM
				  meter_reading mr 
				  INNER JOIN setup_application_installation sai 
				    ON mr.customer_id = sai.id 
				WHERE mr.zone_id = '{$zone_id}' 
				  AND mr.book_id = '{$book}' 
				  AND MONTH(mr.reading_date) = MONTH('{$date}')
				  AND YEAR(mr.reading_date) = YEAR('{$date}') 
				  AND mr.status = 'ACTIVE'
				  AND mr.posted = 'POSTED'
				ORDER BY sai.sequence_no";

		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//filter meter reading list (posted)
	public function get_billing_list1($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$today = date('Y-m-d');
		$zone_id = $arg['zone_id'];
		$mode = $arg['mode'];

		$where = '';
		if($zone_id != ''){
			$where = "AND zone_id = '{$zone_id}'";
		}

		$where1 = "";
		if($mode == 'initial_reading'){
			$where1 = "AND trans_no IS NULL";
		}elseif($mode == 'meter_reading'){
			$where1 = "AND trans_no IS NOT NULL";
		}

		$sql = "SELECT 
					meter_reading.*,
					(SELECT account_no FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'account_no',
					(SELECT applicant FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'customer',
					(SELECT sequence_no FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'sequence_no',
					(SELECT SUM(reading)/3 FROM (SELECT reading,customer_id FROM ledger WHERE MONTH(trans_date) < MONTH('$today') AND YEAR(trans_date) <= YEAR('$today') LIMIT 3) a WHERE a.customer_id = meter_reading.customer_id) 'ave_usage'
				FROM meter_reading
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND status = 'ACTIVE'
				{$where}
				{$where1}
				-- AND reading_status = 'READ'
				AND posted = 'POSTED'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//filter meter reading list (duplicate)
	public function get_billing_list2($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$today = date('Y-m-d');
		$zone_id = $arg['zone_id'];
		$mode = $arg['mode'];

		$where = '';
		if($zone_id != ''){
			$where = "AND zone_id = '{$zone_id}'";
		}

		$where1 = "";
		if($mode == 'initial_reading'){
			$where1 = "AND trans_no IS NULL";
		}elseif($mode == 'meter_reading'){
			$where1 = "AND trans_no IS NOT NULL";
		}

		$sql = "SELECT 
					meter_reading.*,
					(SELECT account_no FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'account_no',
					(SELECT applicant FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'customer',
					(SELECT sequence_no FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'sequence_no',
					(SELECT SUM(reading)/3 FROM (SELECT reading,customer_id FROM ledger WHERE MONTH(trans_date) < MONTH('$today') AND YEAR(trans_date) <= YEAR('$today') LIMIT 3) a WHERE a.customer_id = meter_reading.customer_id) 'ave_usage'
				FROM meter_reading
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND status = 'ACTIVE'
				{$where}
				{$where1}
				-- AND reading_status = 'READ'
				AND posted = 'DUPLICATE'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_billing($id){
		$sql = "SELECT 
					mr.id,
					(SELECT account_no FROM setup_application_installation sai WHERE mr.`customer_id` = sai.id) AS 'account_no',
					(SELECT acct_no FROM setup_application_installation sai WHERE mr.`customer_id` = sai.id) AS 'ref_no',
					(SELECT mtr_no FROM setup_application_installation sai WHERE mr.`customer_id` = sai.id) AS 'meter_no',
					(SELECT applicant FROM setup_application_installation sai WHERE mr.`customer_id` = sai.id) AS 'customer_name',
					(SELECT is_senior_citizen FROM setup_application_installation sai WHERE mr.`customer_id` = sai.id) AS 'is_sc',
					(SELECT is_pwd FROM setup_application_installation sai WHERE mr.`customer_id` = sai.id) AS 'is_pwd',
					(SELECT (SUM(debit) - SUM(credit)) FROM ledger l WHERE mr.customer_id = l.customer_id) AS 'promissory',
					(SELECT (SUM(debit) - SUM(credit)) FROM ledger l WHERE mr.customer_id = l.customer_id) AS 'arrear',
					mr.`previous_reading` AS 'prev_reading',
					mr.`current_reading` AS 'cur_reading',
					(SELECT sai.rate_id FROM setup_application_installation sai WHERE mr.customer_id = sai.id) AS 'rate_id',
					(SELECT sai.rate FROM setup_application_installation sai WHERE mr.customer_id = sai.id) AS 'rate',
					posted
				FROM meter_reading mr WHERE mr.status = 'ACTIVE' AND mr.id = '{$id}'";

		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//delete meter reading
	public function delete($id){
		$update = array(
					'status' => 'INACTIVE'
			);
		$this->db->where('id',$id);
		$this->db->update('meter_reading',$update);

		$update1 = array(
					'read_status' => 'UNREAD'
		);

		$this->db->where('id',$id);
		$this->db->update('meter_reading',$update);

		$count = $this->db->affected_rows();

		return true;
	}

	public function update_billing($arg){
		$update = array(
				'previous_reading' => $arg['prev_rdg'],
				'current_reading' => $arg['cur_rdg'],
				'usage_val' => $arg['usage'],
				'bill_amount' =>$arg['bill_amount'],
				'orig_bill_amount' => $arg['bill_amount']
			);

		$this->db->where('id',$arg['id']);
		$this->db->update('meter_reading',$update);


		if($arg['posted'] == 'POSTED'){
			// $this->db2 = $this->load->database('otherdb', TRUE);

			//if payment dli sa akong side
			$this->db->select('customer_id');
			$this->db->from('meter_reading');
			$this->db->where('id',$arg['id']);
			$result = $this->db->get();

			foreach($result->result_array() as $row){
				$customer_id = $row['customer_id'];
				
				$sql = "UPDATE setup_application_installation SET read_status = 'UNREAD' WHERE id = '{$customer_id}'";
				$this->db->query($sql);
			}

			$update = array(
				'trans_balance' => $arg['bill_amount'],
				'debit' => $arg['bill_amount'],
				'balance' => $arg['bill_amount'],
				'reading' => $arg['cur_rdg'],
				'usage' => $arg['usage']
			);
			$this->db->where('trans_type','BILLING');
			$this->db->where('trans_id',$arg['id']);
			$this->db->update('ledger',$update);

			// $update = array(
			// 	'bill_discount' => '0',
			// 	'net_amount' => $arg['bill_amount'],
			// 	'bill_amount' => $arg['bill_amount']
			// );
			// $this->db2->where('transaction_type','WATERWORKS');
			// $this->db2->where('ref_id',$arg['id']);
			// $this->db2->where('bill_id',$arg['id']);
			// $this->db2->update('qpsii_lgusystem.cto_general_billing',$update);
		}

		return true;
	}

	public function get_customer_code($arg){
		$id = $arg['customer_code'];
		$datem = $arg['date'];

		$sql = "SELECT
					setup_application_installation.*,
					(SELECT current_reading FROM meter_reading WHERE meter_reading.customer_id = setup_application_installation.id AND posted = 'POSTED' ORDER BY date_saved DESC LIMIT 1) 'current_reading',
					(SELECT (SUM(debit) - SUM(credit))   FROM ledger WHERE ledger.customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND MONTH(due_date) < MONTH('{$datem}') AND YEAR(due_date) = YEAR('{$datem}')) 'curr_yr',
					(SELECT (SUM(debit) - SUM(credit))  'FROM ledger WHERE ledger.customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND YEAR(due_date) < YEAR('{$datem}')) 'prev_yr',
					(SELECT 
						SUM(z.trans_balance)
					FROM (
						SELECT
							trans_type,
							(SUM(debit) - SUM(credit)) 'trans_balance',
							trans_date
						FROM customer_ledger
						WHERE customer_id = '{$id}'
						group by trans_type
						having trans_balance!=0) z) 'promissory'
				FROM setup_application_installation
				WHERE status = 'ACTIVE'
				AND id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_classification($arg){
		$code = $arg['class_code'];

		$sql = "SELECT * FROM setup_classification WHERE classification_code = '{$code}' AND status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}	

	public function get_rate($arg){
		$id = $arg['rate_id'];
		$code = $arg['rate'];

		$sql = "SELECT * FROM setup_rate WHERE classification_id = '{$id}' AND sizes_code = '{$code}' AND status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function save_posted($arg){
		$total_bill_amount = 0;
		$total_usage = 0;
		$uuid=$this->uuid->v4();

		//$this->db2 = $this->load->database('otherdb', TRUE);

		foreach($arg['data'] as $row){
			$id = $row['reading_id'];
			$date = date('Y-m-d');
			$amount = str_replace(',','',$row['amount']);
			$usage = str_replace(',','',$row['usage']);
			$sc_discount = 0;
			$free_discount = 0;

			$total_bill_amount += $amount;
			$total_usage += $usage;

			$sql = "SELECT
						meter_reading.*,
						setup_application_installation.applicant,
						setup_schedule.reading_date,
						setup_schedule.due_date,
						setup_schedule.penalty_date,
						setup_schedule.disconnection_date,
						setup_application_installation.acct_no,
						setup_application_installation.b_ref_id,
						setup_application_installation.b_type,
						setup_application_installation.rate,
						setup_application_installation.discount_usage
					FROM meter_reading
					INNER JOIN setup_application_installation
					ON (setup_application_installation.id = meter_reading.customer_id)
					INNER JOIN setup_schedule
					ON (setup_schedule.zone_id = setup_application_installation.zone_id)
					WHERE meter_reading.id = '{$id}'
					#AND MONTH(setup_schedule.reading_date) = MONTH(meter_reading.trans_date)
					AND setup_schedule.status = 'ACTIVE'
					GROUP BY meter_reading.id";
			$query = $this->db->query($sql);

			// print_r($sql);
			// exit();

			$trans_no = "";
			$trans_date = "";
			$customer_id = "";
			$customer_name = "";
			$reading = "";
			$usage = "";
			$reading_date = "";
			$due_date = "";
			$penalty_date = "";
			$disconnection_date = "";
			$advance = "";
			$bill_amount = "0";
			$orig_bill_amount = "0";
			$advance_amount = "0";
			$discount_amount = 0;
			$is_senior_citizen = "";
			$is_pwd = "";
			$rebates = 0;
			$acct_no = "";
			$balance = 0;
			$b_ref_id = 0;
			$b_type = 0;
			$rate = 0;
			$discount_usage = 0;
			if($query->num_rows() > 0){
				foreach($query->result_array() as $rw){
					$trans_no = $rw['trans_no'];
					$trans_date = $rw['trans_date'];
					$customer_id = $rw['customer_id'];
					$customer_name = $rw['applicant'];
					$reading = $rw['current_reading'];
					$usage = $rw['usage_val'];
					$reading_date = $rw['reading_date'];
					$due_date = $rw['due_date'];
					$penalty_date = $rw['penalty_date'];
					$disconnection_date = $rw['disconnection_date'];
					$advance = $rw['advance'];
					$bill_amount = $rw['bill_amount'];
					$orig_bill_amount = $rw['orig_bill_amount'];
					$discount_amount = round($rw['discount_amount'],2);
					$advance_amount = $rw['advance_amount'];
					$acct_no = $rw['acct_no'];
					$is_senior_citizen = $rw['is_senior_citizen'];
					$is_pwd = $rw['is_pwd'];
					$rebates = $rw['rebates'];
					$b_ref_id = $rw['b_ref_id'];
					$b_type = $rw['b_type'];
					$rate = $rw['rate'];
					$discount_usage = $rw['discount_usage'];
				}
			}

			$posted_by = $this->session->userdata('id');

			$this->db->select("*");
			$this->db->from("ledger");
			$this->db->where('customer_id',$customer_id);
			$this->db->where('trans_type','BILLING');
			$this->db->where('particulars','WATERWORKS BILL - '.date('F Y',strtotime($trans_date)));

			$query = $this->db->get();

			if($query->num_rows() == '0'){
				$this->db->select('*');
				$this->db->from('meter_reading');
				$this->db->where('customer_id',$customer_id);
				$this->db->where('trans_date',$trans_date);
				//$this->db->where('reading',$reading);
				$this->db->where('posted','POSTED');
				$rst = $this->db->get();

				if($rst->num_rows() == '0'){
					$sql = "UPDATE meter_reading SET posted = 'POSTED', posted_date = '{$date}', acct_no = '{$acct_no}', posted_by = '{$posted_by}' WHERE id = '{$id}'";
					$this->db->query($sql);

					$this->db->select('*');
					$this->db->from('proplist');
					$this->db->where('customer_id',$customer_id);
					$this->db->where('status','DOWNLOADED');
					$result = $this->db->get();

					if($result->num_rows() > 0){
						$sql = "UPDATE proplist SET status = 'READ' WHERE customer_id = '{$customer_id}' AND status = 'DOWNLOADED'";
						$this->db->query($sql);

						//if dli ang payment dri sa akoa
						$sql = "UPDATE setup_application_installation SET read_status = 'UNREAD' WHERE id = '{$customer_id}'";
						$this->db->query($sql);
					}

					$this->db->select('*');
					$this->db->from('proplist');
					$this->db->where('customer_id',$customer_id);
					$this->db->where('status','ACTIVE');
					$result = $this->db->get();

					if($result->num_rows() > 0){
						$sql = "UPDATE proplist SET status = 'READ' WHERE customer_id = '{$customer_id}' AND status = 'ACTIVE'";
						$this->db->query($sql);
					}

					$sql = "SELECT * FROM ledger WHERE trans_id = '{$id}' AND trans_no = '{$trans_no}' AND customer_id = '{$customer_id}' AND trans_status = 'UNPAID'";
					$result = $this->db->query($sql);

					if($result->num_rows() > 0){
						$sql = "DELETE FROM ledger WHERE trans_id = '{$id}' AND trans_no = '{$trans_no}' AND customer_id = '{$customer_id}'";
						$this->db->query($sql);
					}
					
					if($usage > '1' && $usage < '31'){
						if($is_senior_citizen == 'YES' || $is_pwd == 'YES'){
							$amount = $amount - $discount_amount;

							$sc_discount = $orig_bill_amount * (5/100);
						}
					}

					//for discounted usage
					/*$this->db->select("*");
					$this->db->from('setup_rate');
					$this->db->where('id',$rate);
					$result = $this->db->get();

					$min_ch = 0;
					$c_charge1120 = 0;
					$c_charge2130 = 0;
					$c_charge3140 = 0;
					$c_charge41up = 0;
					$c_chargeabove = 0;
					foreach($result->result_array() as $row1){
						$min_ch = $row1['minimum_charge'];
						$c_charge1120 = $row1['commodity_charge1120'];
						$c_charge2130 = $row1['commodity_charge2130'];
						$c_charge3140 = $row1['commodity_charge3140'];
						$c_charge41up = $row1['commodity_charge41up'];
						$c_chargeabove = $row1['commodity_chargeabove'];
					}

					if($discount_usage > '0'){
						$d_usage = $usage - $discount_usage;*/

						//new rate but not implemented
		                /*if($d_usage < 0){
							$amount = $min_ch;
		                }elseif($d_usage > 0 && $d_usage <= 10){
		                    $amount = $min_ch;
		                }else if($d_usage >= 11 && $d_usage <= 20){
		                    $amount = $d_usage * $c_charge1120;
		                }else if($d_usage >= 21 && $d_usage <= 30){
		                    $amount = $d_usage * $c_charge2130;
		                }else if($d_usage >= 31){
		                    $amount = $d_usage * $c_charge3140;
		                }
			
						if($discount_usage > 0 && $discount_usage <= 10){
		                    $free_discount = $min_ch;
		                }else if($discount_usage >= 11 && $discount_usage <= 20){
		                    $free_discount = $discount_usage * $c_charge1120;
		                }else if($discount_usage >= 21 && $discount_usage <= 30){
		                    $free_discount = $discount_usage * $c_charge2130;
		                }else if($discount_usage >= 31){
		                    $free_discount = $discount_usage * $c_charge3140;
		                }*/

		                //old rate
		                /*if($d_usage < 0){
		                	$amount = $min_ch;
		                }elseif($d_usage > 0 && $d_usage <= 5){
		                    $amount = $min_ch;
		                }else if($d_usage >= 6 && $d_usage <= 15){
		                    $amount = $d_usage * $c_charge1120;
		                }else if($d_usage >= 16 && $d_usage <= 25){
		                    $amount = $d_usage * $c_charge2130;
		                }else if($d_usage >= 26 && $d_usage <= 35){
		                    $amount = $d_usage * $c_charge3140;
		                }else if($d_usage >= 36 && $d_usage <= 50){
		                    $amount = $d_usage * $c_charge41up;
		                }else if($d_usage >= 51){
		                    $amount = $d_usage * $c_chargeabove;
		                }

		                if($discount_usage > 0 && $discount_usage <= 5){
		                    $free_discount = $min_ch;
		                }else if($discount_usage >= 6 && $discount_usage <= 15){
		                    $free_discount = $discount_usage * $c_charge1120;
		                }else if($discount_usage >= 16 && $discount_usage <= 25){
		                    $free_discount = $discount_usage * $c_charge2130;
		                }else if($discount_usage >= 26 && $discount_usage <= 35){
		                    $free_discount = $discount_usage * $c_charge3140;
		                }else if($discount_usage >= 36 && $discount_usage <= 50){
		                    $free_discount = $discount_usage * $c_charge41up;
		                }else if($discount_usage >= 51){
		                    $free_discount = $discount_usage * $c_chargeabove;
		                }

					}*/

					$trans_balance = ($advance == 'NO')? $amount:$amount - floatval($advance_amount);

					$discounts = $free_discount;

					//$sql = "UPDATE meter_reading SET balance = balance - '{$advance}' WHERE id = '{$id}'";
					//$this->db->query($sql);

					//insert to ledger
					$this->db->select('*');
					$this->db->from('ledger');
					$this->db->where('customer_id',$customer_id);
					//$this->db->where("trans_type NOT IN ('APPLICATION','PAYMENT APPLICATION','ACCOUNTS','PAYMENT ACCOUNTS','PROMISSORY','PAYMENT PROMISSORY','PENALTY')");
					//$this->db->where('type IS NULL');
					$this->db->order_by('id','DESC');
					$this->db->limit(1);
					$query = $this->db->get();

					if($query->num_rows() > 0){
						foreach($query->result_array() as $r){
							/*$balance = $r['balance'] + ($amount - $advance);
							$amount = $amount - $advance;*/
							$balance = $r['balance'] + $amount;


							$insert = array(
									'trans_no' => $trans_no,
									'trans_date' => $trans_date,
									'trans_id' => $id,
									'customer_id' => $customer_id,
									'customer_name' => $customer_name,
									'particulars' => 'WATERWORKS BILL - '.date('F Y',strtotime($trans_date)),
									'debit' => $trans_balance,
									'credit' => '0',
									'balance' => $balance,
									'trans_type' => 'BILLING',
									'trans_balance' => $trans_balance,
									'reading' => $reading,
									'usage' => $usage,
									'reading_date' => $reading_date,
									'penalty_date' => $penalty_date,
									'disconnection_date' => $disconnection_date,
									'user' => $this->session->userdata('fullname'),
									'user_id' => $this->session->userdata('id'),
									'due_date' => $due_date,
									'acct_no' => $acct_no,
									'type' => 'CURRENT',
									'batchId' => $uuid

							);
							$this->db->insert('ledger',$insert);

							// $ins = array(
							// 	'payer_type' => $b_type,
							// 	'payer_id' => $b_ref_id,
							// 	'bill_month' => $trans_date,
							// 	'business_application_id' => $b_ref_id,
							// 	'bill_date' => $trans_date,
							// 	'bill_description' => 'WATERWORKS BILL - '.date('F Y',strtotime($trans_date)),
							// 	'net_amount' => $trans_balance,
							// 	'bill_amount' => $trans_balance,
							// 	'bill_number' => $trans_no,
							// 	'ref_id' => $id,
							// 	'bill_id' => $id,
							// 	'bill_due' => $due_date,
							// 	'transaction_type' => 'WATERWORKS',
							// 	'account_code' => '1440'
							// );
							// $this->db2->insert('cto_general_billing',$ins);
						}
					}else{
						$insert = array(
								'trans_no' => $trans_no,
								'trans_date' => $trans_date,
								'trans_id' => $id,
								'customer_id' => $customer_id,
								'customer_name' => $customer_name,
								'particulars' => 'WATERWORKS BILL - '.date('F Y',strtotime($trans_date)),
								'debit' => $trans_balance,
								'credit' => '0',
								'balance' => $trans_balance,
								'trans_type' => 'BILLING',
								'trans_balance' => $trans_balance,
								'reading' => $reading,
								'usage' => $usage,
								'reading_date' => $reading_date,
								'penalty_date' => $penalty_date,
								'disconnection_date' => $disconnection_date,
								'user' => $this->session->userdata('fullname'),
								'user_id' => $this->session->userdata('id'),
								'due_date' => $due_date,
								'acct_no' => $acct_no,
								'type' => 'CURRENT',
								'batchId' => $uuid
						);
						$this->db->insert('ledger',$insert);


						// $ins = array(
						// 	'payer_type' => $b_type,
						// 	'payer_id' => $b_ref_id,
						// 	'bill_month' => $trans_date,
						// 	'business_application_id' => $b_ref_id,
						// 	'bill_date' => $trans_date,
						// 	'bill_description' => 'WATERWORKS BILL - '.date('F Y',strtotime($trans_date)),
						// 	'net_amount' => $trans_balance,
						// 	'bill_amount' => $trans_balance,
						// 	'bill_number' => $trans_no,
						// 	'ref_id' => $id,
						// 	'bill_id' => $id,
						// 	'bill_due' => $due_date,
						// 	'transaction_type' => 'WATERWORKS',
						// 	'account_code' => '1440'
						// );
						// $this->db2->insert('cto_general_billing',$ins);
					}

					// $update = array(
					// 	'type' => 'ARREAR'
					// );
					// $this->db->where('trans_date <',$trans_date);
					// $this->db->where('trans_type','BILLING');
					// $this->db->where('debit-credit !=','0');
					// $this->db->update('ledger',$update);

					/*if($advance == 'YES'){
						$insert = array(
								'trans_id' => '0',
								'trans_no' => '0',
								'trans_date' => $trans_date,
								'trans_type' => 'PAYMENT DISCOUNT',
								'trans_balance' => '0',
								'customer_id' => $customer_id,
								'customer_name' => $customer_name,
								'particulars' => 'DISCOUNT 5% EARLY PAYMENT',
								'debit' => '0',
								'credit' => $rebates,
								'balance' => ($balance - $rebates),
								'user_id' => $this->session->userdata('id'),
								'user' => $this->session->userdata('fullname'),
								'acct_no' => $acct_no
						);
						$this->db->insert('ledger',$insert);
					}*/

					//insert to customer_ledger
					/*$this->db->select('balance');
					$this->db->from('customer_ledger');
					$this->db->where('customer_id',$customer_id);
					$this->db->where("trans_type NOT IN ('APPLICATION','PAYMENT APPLICATION','ACCOUNTS','PAYMENT ACCOUNTS','PROMISSORY','PAYMENT PROMISSORY')");
					$this->db->order_by('id','DESC');
					$this->db->limit(1);
					$query = $this->db->get();

					if($query->num_rows() > 0){
						foreach($query->result_array() as $r){
							$balance = $r['balance'] + ($amount - $advance);
							$amount = $amount - $advance;
							
							$insert = array(
									'trans_no' => $trans_no,
									'trans_date' => $trans_date,
									'trans_id' => $id,
									'customer_id' => $customer_id,
									'particulars' => 'READING/BILLING DUE DATE('.$due_date.')',
									'debit' => $amount,
									'credit' => '0',
									'reading' => $reading,
									'usage' => $usage,
									'reading_date' => $reading_date,
									'balance' => $balance,
									'penalty_date' => $penalty_date,
									'disconnection_date' => $disconnection_date,
									'user' => $this->session->userdata('fullname'),
									'trans_type' => 'BILLING',
									'trans_balance' => $amount,
									'trans_status' => 'UNPAID'

							);
							$this->db->insert('customer_ledger',$insert);
						}
					}else{
						$amount = $amount - $advance;

						$insert = array(
								'trans_no' => $trans_no,
								'trans_date' => $trans_date,
								'trans_id' => $id,
								'customer_id' => $customer_id,
								'particulars' => 'READING/BILLING DUE DATE('.$due_date.')',
								'debit' => $amount,
								'credit' => '0',
								'reading' => $reading,
								'usage' => $usage,
								'reading_date' => $reading_date,
								'balance' => $amount,
								'penalty_date' => $penalty_date,
								'disconnection_date' => $disconnection_date,
								'user' => $this->session->userdata('fullname'),
								'trans_type' => 'BILLING',
								'trans_balance' => $amount,
								'trans_status' => 'UNPAID'
						);
						$this->db->insert('customer_ledger',$insert);
					}*/

					// if($advance == "YES"){
					// 	$advance_amount = $orig_bill_amount - $advance_amount;

					// 	if($advance_amount < 0){
					// 		$advance_amount = abs($advance_amount);

					// 		$sql = "UPDATE setup_application_installation SET advance = '{$advance_amount}',read_status = 'UNREAD' WHERE id = '{$customer_id}'";
					// 		$this->db->query($sql);
					// 	}
					// }else{
						$sql = "UPDATE setup_application_installation SET read_status = 'UNREAD' WHERE id = '{$customer_id}'";
						$this->db->query($sql);
					// }

					$sq = "UPDATE meter_reading SET posted = 'POSTED' WHERE id = '{$id}'";
					$this->db->query($sq);
				}
			}else{
				$sq = "UPDATE meter_reading SET posted = 'DUPLICATE' WHERE id = '{$id}'";
				$this->db->query($sq);
			}
		}

		// $insert = array(
		// 		'trans_no' => $this->trans_bill_no(),
		// 		'trans_date' => $date,
		// 		'total_amount' => $total_bill_amount,
		// 		'date_saved' => $date,
		// 		'total_usage' => $total_usage		
		// );
		// $this->db->insert('transaction_billing',$insert);
		
		// $id = $this->db->insert_id();

		// $debit = 0;
		// $credit = 0;
		// $sql = "SELECT 
		// 			id,
		// 			account_code,
		// 			account_description,
		// 			t_account
		// 		FROM acctng_account 
		// 		WHERE account_description IN ('Accounts Receivable','Sales Revenue') 
		// 		AND STATUS = 'ACTIVE' ";
		// $result = $this->db->query($sql);


		// if($result->num_rows() > 0){
		// 	foreach ($result->result_array() as $row) {
		// 		$debit = ($row['t_account'] == 'DEBIT')? $total_bill_amount: 0;
		// 		$credit = ($row['t_account'] == 'CREDIT')? $total_bill_amount: 0;

		// 		$insert = array(
		// 				'account_id' => $row['id'],
		// 				'account_code' => $row['account_code'],
		// 				'account_name' => $row['account_description'],
		// 				'debit' => $debit,
		// 				'credit' => $credit,
		// 				'type' => 'BILLING',
		// 				'trans_date' => $date,
		// 				'trans_id' => $id,
		// 				'project_id' => $this->session->userdata('project_code')
		// 		);
		// 		$this->db->insert('transaction_entries',$insert);
		// 	}
		// }

		return true;
	}

	public function multiple_delete($arg){
		foreach($arg['data'] as $row){
			$id = $row['reading_id'];

			$sql = "DELETE FROM meter_reading WHERE id = '{$id}'";
			$this->db->query($sql);
		}

		return true;
	}

	public function get_disconnected_list_bymonth($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];
 
		$sql = "SELECT 
				  aa.id,
				  account_no,
				  applicant,
				  address,
				  contact_no,
				  mtr_no,
				  is_disconnected,
				  status, 
				  (SELECT project_name FROM setup_zone WHERE zone_id = project_id) 'zone' ,
				 sum(debit-credit) as 'balance' 
				FROM setup_application_installation  aa
				left join ledger on customer_id=aa.id
				WHERE is_disconnected IN ('PERMANENT','DISCONNECTED')
				#AND date_disconnected BETWEEN '{$date_from}' AND '{$date_to}'
				group by aa.id
				";

		$result = $this->db->query($sql);
 
	


		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function get_disconnected_list_bymonth1($arg){

		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];
 
		$sql = "SELECT 
				  aa.id,
				  account_no,
				  applicant,
				  address,
				  contact_no,
				  mtr_no,
				  is_disconnected,
				  status, 
				  (SELECT project_name FROM setup_zone WHERE zone_id = project_id) 'zone' ,
				 sum(debit-credit) as 'balance' 
				FROM setup_application_installation  aa
				left join ledger on customer_id=aa.id
				WHERE is_disconnected IN ('TEMPORARY') 
				#AND date_disconnected BETWEEN '{$date_from}' AND '{$date_to}'
				group by aa.id
				";

		$result = $this->db->query($sql);
 
	


		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}

		// 0 as  'previous_reading',
		// 			0 as   'balance',
		// 			'' 'previous_payment_date',
		// 			0  'staggard_balance',
		// 			0 'application_fee',
		// 			0 'billing_fee',
		// 			0 'promissory_fee' 
	}

	public function get_disconnected_list($arg){
		$date = date('Y-m-d');
		$zone_id = $arg['zone_id'];
		$book_id = $arg['book_id'];

		$sql = "SELECT
					id,
					account_no,
					applicant,
					address,
					contact_no,
					mtr_no,
					(SELECT project_name FROM setup_zone WHERE zone_id = project_id) 'zone',
					(SELECT class_name FROM setup_rate WHERE id = rate_id) 'classification',
					(SELECT brand_name FROM setup_meter_brand WHERE id = mtr_brand) 'mtr_brand',
					(SELECT reading FROM ledger WHERE customer_id = setup_application_installation.id AND trans_type = 'BILLING' ORDER BY id DESC LIMIT 1) 'previous_reading',
					(SELECT (SUM(debit) - SUM(credit)) FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0') 'balance',
					(SELECT trans_date FROM payment_main WHERE customer_id = setup_application_installation.id AND status = 'ACTIVE' ORDER BY trans_date DESC LIMIT 1) 'previous_payment_date',
					(SELECT (SUM(debit) - SUM(credit)) FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND type = 'STAGGARD') 'staggard_balance',
					(SELECT particulars FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND trans_type = 'APPLICATION' ORDER BY id DESC LIMIT 1) 'application_fee',
					(SELECT particulars FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND trans_type = 'BILLING' ORDER BY id DESC LIMIT 1) 'billing_fee',
					(SELECT particulars FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND trans_type = 'PROMISSORY' ORDER BY id DESC LIMIT 1) 'promissory_fee',
					status
				FROM setup_application_installation
				WHERE status = 'DISCONNECTED'
				AND zone_id = '{$zone_id}'
				AND book_id = '{$book_id}'
				AND date_disconnected <= '{$date}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function get_disconnected_list1($arg){
		$date = date('Y-m-d');
		$zone_id = $arg['zone_id'];
		$book_id = $arg['book_id'];

		$sql = "SELECT
					id,
					account_no,
					applicant,
					address,
					contact_no,
					mtr_no,
					(SELECT project_name FROM setup_zone WHERE zone_id = project_id) 'zone',
					(SELECT class_name FROM setup_rate WHERE id = rate_id) 'classification',
					(SELECT brand_name FROM setup_meter_brand WHERE id = mtr_brand) 'mtr_brand',
					(SELECT reading FROM ledger WHERE customer_id = setup_application_installation.id AND trans_type = 'BILLING' ORDER BY id DESC LIMIT 1) 'previous_reading',
					(SELECT (SUM(debit) - SUM(credit)) FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0') 'balance',
					(SELECT trans_date FROM payment_main WHERE customer_id = setup_application_installation.id AND status = 'ACTIVE' ORDER BY trans_date DESC LIMIT 1) 'previous_payment_date',
					(SELECT (SUM(debit) - SUM(credit)) FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND type = 'STAGGARD') 'staggard_balance',
					(SELECT particulars FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND trans_type = 'APPLICATION' ORDER BY id DESC LIMIT 1) 'application_fee',
					(SELECT particulars FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND trans_type = 'BILLING' ORDER BY id DESC LIMIT 1) 'billing_fee',
					(SELECT particulars FROM ledger WHERE customer_id = setup_application_installation.id AND (SUM(debit) - SUM(credit)) <> '0' AND trans_type = 'PROMISSORY' ORDER BY id DESC LIMIT 1) 'promissory_fee',
					status
				FROM setup_application_installation
				WHERE status = 'TEMPORARY DISCONNECT'
				AND zone_id = '{$zone_id}'
				AND book_id = '{$book_id}'
				AND date_disconnected <= '{$date}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function get_meter_reading_form($arg){
		$zone_id = $arg['zone_id'];
		$book_id = $arg['book_id'];
		$datem = $arg['datem'];
		$year = $arg['year'];
		$month = $arg['month'];

		$date = $year.'-'.$month.'-01';
		
		$sql = "SELECT
					*,
					(SELECT brand_name FROM setup_meter_brand WHERE brand_code = mtr_brand AND status = 'ACTIVE') 'mtr_brand',
					(SELECT minimum_charge FROM setup_rate WHERE classification_id = (SELECT id FROM setup_classification WHERE classification_code = rate_id AND status = 'ACTIVE') AND sizes_code = rate AND status = 'ACTIVE') 'minimum_charge',
					(SELECT previous_reading FROM meter_reading WHERE customer_id = setup_application_installation.id AND posted = 'POSTED' AND YEAR(trans_date) = YEAR('{$date}') AND MONTH(trans_date) = MONTH('{$date}') AND status = 'ACTIVE' ORDER BY date_saved DESC LIMIT 1) 'previous_reading',
					(SELECT current_reading FROM meter_reading WHERE customer_id = setup_application_installation.id AND posted = 'POSTED' AND YEAR(trans_date) = YEAR('{$date}') AND MONTH(trans_date) = MONTH('{$date}') AND status = 'ACTIVE' ORDER BY date_saved DESC LIMIT 1) 'current_reading',
					(SELECT meter_reading.usage_val FROM meter_reading WHERE customer_id = setup_application_installation.id AND posted = 'POSTED' AND YEAR(trans_date) = YEAR('{$date}') AND MONTH(trans_date) = MONTH('{$date}') AND status = 'ACTIVE' ORDER BY date_saved DESC LIMIT 1) 'usage',
					(SELECT SUM(debit-credit) bal  FROM ledger WHERE ledger.customer_id = setup_application_installation.id   AND YEAR(trans_date) <= YEAR('{$date}') AND MONTH(trans_date) <= MONTH('{$date}') group by customer_id having bal!=0) 'amount'
				FROM setup_application_installation
				WHERE zone_id = '{$zone_id}' AND book_id = '{$book_id}'";
		

		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function get_penalty_list($arg){
		$zone_id = $arg['zone_id'];
		$book_id = $arg['book_id'];
		$datem = $arg['datem'];

		$sql = "SELECT
					*,
					(SELECT minimum_charge FROM setup_rate WHERE rate_id = id) 'minimum_charge',
					(SELECT class_name FROM setup_rate WHERE rate_id = id) 'classification',
					(SELECT previous_reading FROM meter_reading WHERE customer_id = id AND reading_status = 'READ' AND posted = 'POSTED' AND YEAR(trans_date) = YEAR('{$datem}') AND MONTH(trans_date) = MONTH('{$datem}') ORDER BY date_saved DESC LIMIT 1) 'previous_reading',
					(SELECT current_reading FROM meter_reading WHERE customer_id = id AND reading_status = 'READ' AND posted = 'POSTED' AND YEAR(trans_date) = YEAR('{$datem}') AND MONTH(trans_date) = MONTH('{$datem}') ORDER BY date_saved DESC LIMIT 1) 'current_reading',
					(SELECT meter_reading.usage_val FROM meter_reading WHERE customer_id = id AND reading_status = 'READ' AND posted = 'POSTED' AND YEAR(trans_date) = YEAR('{$datem}') AND MONTH(trans_date) = MONTH('{$datem}') ORDER BY date_saved DESC LIMIT 1) 'usage',
					(SELECT SUM(debit) - SUM(credit) 'bal' FROM ledger WHERE ledger.customer_id = setup_application_installation.id AND YEAR(trans_date) <= YEAR('{$datem}') AND MONTH(trans_date) <= MONTH('{$datem}') group by customer_id having bal!=0) 'amount',
					(SELECT trans_no FROM customer_ledger WHERE customer_id = id AND YEAR(penalty_date) = YEAR('{$datem}') AND MONTH(penalty_date) = MONTH('{$datem}') AND trans_type = 'PENALTY') 'trans_no',
					(SELECT debit FROM customer_ledger WHERE customer_id = id AND YEAR(penalty_date) = YEAR('{$datem}') AND MONTH(penalty_date) = MONTH('{$datem}') AND trans_type = 'PENALTY') 'penalty'
				FROM setup_application_installation
				WHERE zone_id = '{$zone_id}'
				AND book_id = '{$book_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}else{
			return $result->num_rows();
		}
	}

	public function get_acct_no($where){
		$sql = "SELECT
					*
				FROM setup_application_installation
				WHERE status = 'ACTIVE'
				AND read_status = 'UNREAD'
				{$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_ref_no($where){
		$sql = "SELECT
					*
				FROM setup_application_installation
				WHERE status = 'ACTIVE'
				AND read_status = 'UNREAD'
				{$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_disconnection_list($arg){
		$date = date('Y-m-d');
		$zone_id = $arg['zone_id'];
		$book_id = $arg['book_id'];

		$sql = "SELECT
					setup_application_installation.id,
					setup_application_installation.account_no,
					setup_application_installation.acct_no,
					setup_application_installation.applicant,
					setup_application_installation.address,
					setup_application_installation.zone_id 'zone',
					(SELECT class_name FROM setup_rate WHERE setup_classification.id = setup_rate.classification_id AND setup_application_installation.rate = setup_rate.sizes_code) 'classification',
					setup_application_installation.status,
					(SELECT (SUM(debit) - SUM(credit)) FROM ledger WHERE ledger.customer_id = setup_application_installation.id) 'balance',
					(SELECT SUM(trans_balance) FROM ledger WHERE customer_id = setup_application_installation.id AND trans_balance > '0' AND TYPE = 'STAGGARD') 'staggard_balance',
					(SELECT trans_date FROM ledger WHERE customer_id = setup_application_installation.id AND trans_type = 'PAYMENT BILLING' ORDER BY ledger.id DESC LIMIT 1) 'last_payment'
				FROM setup_application_installation
				LEFT JOIN setup_classification
					ON setup_application_installation.rate_id = setup_classification.classification_code
				WHERE (SELECT (SUM(debit) - SUM(credit)) FROM ledger WHERE customer_id = setup_application_installation.id) <> '0'
				#AND (SELECT disconnection_date FROM ledger WHERE customer_id = setup_application_installation.id ORDER BY id DESC LIMIT 1) < '{$date}'
				AND setup_application_installation.status = 'ACTIVE'
				AND setup_application_installation.is_disconnected = 'ACTIVE'
				AND setup_application_installation.zone_id = '{$zone_id}'
				AND setup_application_installation.book_id = '{$book_id}'
				GROUP BY setup_application_installation.id";
		$res = $this->db->query($sql);

		if($res->num_rows() > 0){
			return $res->result_array();
		}
	}

	public function manual_disconnect($arg){
		$update = array(
					'is_disconnected' => $arg['disconn_status'],
					'status' => $arg['status'],
					'date_disconnected' => date('Y-m-d')
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_application_installation',$update);

		return true;
	}

	public function check_schedule($date){
		$sql = "SELECT
					*
				FROM setup_schedule
				WHERE YEAR(reading_date) = YEAR('{$date}')
				AND MONTH(reading_date) = MONTH('{$date}')
				AND setup_schedule.status = 'ACTIVE'";
		$result = $this->db->query($sql);

		return $result->num_rows();
	}

	public function get_advance($customer_id){
		$this->db->select('advance');
		$this->db->from('setup_application_installation');
		$this->db->where('id',$customer_id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			return $row['advance'];
		}
	}

	public function check_proplist($date,$id){
		$sql = "SELECT * FROM proplist WHERE present_reading_date = '{$date}' AND status <> 'CANCELLED' AND customer_id = '{$id}'";
		$result = $this->db->query($sql);

		return ($result->num_rows() > 0)? true:false;
	}

	public function regenerate($arg){
		$zone_id = $arg['zone'];
		$date = $arg['date'];
		$where = "";

		if($arg['mode'] != 'all' || $arg['mode'] != '0'){
			$where = " AND zone_id = '{$zone_id}'";
		}

		$sql = "UPDATE proplist SET status = 'ACTIVE' WHERE status IN ('ACTIVE','DOWNLOADED') AND present_reading_date = '{$date}' {$where}";
		$this->db->query($sql);

		/*$update = array(
					'status' => 'ACTIVE'
		);
		$this->db->where('present_reading_date',$arg['date']);
		$this->db->where('status', 'DOWNLOADED');
		
		$this->db->update('proplist',$update);*/

		return true;
	}

	public function generate($arg){
		$mode = $arg['mode'];
		$date = $arg['date'];
		$zone = $arg['zone'];
		$book = $arg['book'];

		$where = "";
		if($mode != 'all' || $mode != '0'){
			$where = " AND zone_id = '{$zone}'";
		}

		$sql = "DELETE FROM proplist WHERE status = 'ACTIVE' AND present_reading_date = '{$date}' {$where}";
		$this->db->query($sql);
		
		$sql1 = "SELECT * FROM setup_schedule WHERE reading_date = '{$date}' {$where}";
		$res = $this->db->query($sql1);

		if($res->num_rows() > 0){
			foreach($res->result_array() as $row){

				$zone_id = $row['zone_id'];

				$sql = "SELECT 
  							sai.id,
  							sai.applicant,
  							sai.address,
  							sai.account_no,
  							sai.acct_no,
  							(SELECT 
    							(SELECT id FROM setup_rate sr WHERE sr.status = 'ACTIVE' AND sr.classification_id = sc.id AND sr.sizes_code = sai.rate) 
  							FROM setup_classification sc 
  							WHERE sc.status = 'ACTIVE' 
    						AND sc.classification_code = sai.rate_id) 'rate_id',
  							(SELECT 
    							(SELECT class_name FROM setup_rate sr WHERE sr.status = 'ACTIVE' AND sr.classification_id = sc.id AND sr.sizes_code = sai.rate) 
 							FROM setup_classification sc 
  							WHERE sc.status = 'ACTIVE' 
    						AND sc.classification_code = sai.rate_id) 'rate_name',
  							sai.mtr_no,
  							(SELECT brand_name FROM setup_meter_brand smb WHERE smb.status = 'ACTIVE' AND smb.brand_code = sai.mtr_brand) 'mtr_brand',
  							sai.sequence_no,
  							(SELECT SUM(reading)/3 FROM (SELECT reading,customer_id FROM ledger WHERE MONTH(trans_date) < MONTH('$date') AND YEAR(trans_date) <= YEAR('$date') LIMIT 3) a WHERE a.customer_id = sai.id) 'average_usage',
  							sai.care_of,
  							(SELECT id FROM setup_schedule ss WHERE ss.zone_id = sai.zone_id AND ss.reading_date = '{$date}' AND ss.status = 'ACTIVE') 'schedule_id',
  							(SELECT reading_date FROM setup_schedule ss WHERE ss.status = 'ACTIVE' AND ss.zone_id = sai.zone_id AND ss.reading_date < '{$date}' ORDER BY ss.reading_date DESC LIMIT 1) 'previous_reading_date',
  							(SELECT reading_date FROM setup_schedule ss WHERE ss.status = 'ACTIVE' AND ss.zone_id = sai.zone_id AND ss.reading_date = '{$date}') 'present_reading_date',
  							(SELECT due_date FROM setup_schedule ss WHERE ss.status = 'ACTIVE' AND ss.zone_id = sai.zone_id AND ss.reading_date = '{$date}') 'due_date',
  							(SELECT disconnection_date FROM setup_schedule ss WHERE ss.status = 'ACTIVE' AND ss.zone_id = sai.zone_id AND ss.reading_date = '{$date}') 'disconnection_date',
  							(SELECT 
    							penalty_date 
  							FROM setup_schedule ss 
  							WHERE ss.status = 'ACTIVE' 
    						AND ss.zone_id = sai.zone_id 
    						AND ss.reading_date = '{$date}') 'penalty_date',
  							#(SELECT current_reading FROM meter_reading mr WHERE mr.status = 'ACTIVE' AND mr.posted = 'POSTED' AND mr.reading_date < '{$date}' AND mr.customer_id = sai.id ORDER BY mr.reading_date DESC LIMIT 1) 'previous_reading',
  							(SELECT reading FROM ledger WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date < '{$date}' AND ledger.customer_id = sai.id ORDER BY ledger.trans_date DESC LIMIT 1) 'previous_reading',
  							#sai.advance,
							(SELECT (SUM(debit-credit)) 'bal' FROM ledger WHERE ledger.customer_id = sai.id group by customer_id having bal<0 ) 'advance',
  							(SELECT (SUM(debit-credit)) 'bal' FROM ledger WHERE ledger.customer_id = sai.id group by customer_id having bal>0 ORDER BY id DESC LIMIT 1 ) 'arrears',
  							#(SELECT SUM(trans_balance2) FROM ledger WHERE customer_id = sai.id AND trans_balance > '0' AND trans_type = 'BILLING') 'arrears',
						  	(SELECT IF(saidd.app_id = sai.id,discount_percentage,0) FROM setup_application_installation_discount_details saidd LIMIT 1) 'discount_percentage',
						  	(SELECT ledger.usage FROM ledger WHERE ledger.customer_id = sai.id AND trans_type = 'CHANGE METER' AND mode = 'ACTIVE') 'last_usage',
						  	sai.is_senior_citizen,
						  	sai.is_pwd,
						  	sai.zone_id,
						  	sai.book_id,
						  	sai.status,
						  	sai.penalty_exception
						FROM setup_application_installation sai 
						WHERE sai.status = 'ACTIVE' 
						AND sai.is_disconnected = 'ACTIVE'
						#AND sai.read_status = 'UNREAD'
						AND sai.zone_id = '{$zone_id}'";
				$result = $this->db->query($sql);

				if($result->num_rows() > 0){
					foreach($result->result_array() as $key=>$row){
						$id = $row['id'];

						if($row['last_usage'] == ''){
							$row['last_usage'] = '0';
						}

						if($row['previous_reading'] == ''){
							$row['previous_reading'] = '0';
						}

						if($row['arrears'] == ''){
							$row['arrears'] = '0';
						}

						$zoneid = $row['zone_id'];
						$customer_id = $row['id'];
						$present_reading_date = $row['present_reading_date'];
						$sql2 = "SELECT * FROM proplist WHERE customer_id = '{$customer_id}' AND status IN ('READ','DOWNLOADED') AND present_reading_date = '{$present_reading_date}' AND zone_id = '{$zoneid}'";
						$check2 = $this->db->query($sql2);

						if($check2->num_rows() == 0){
							$insert = array(
									'customer_id' => $row['id'],
									'customer_name' => $row['applicant'],
									'customer_address' => $row['address'],
									'account_no' => $row['account_no'],
									'acct_no' => $row['acct_no'],
									'rate_id' => $row['rate_id'],
									'rate_name' => $row['rate_name'],
									'meter_no' => $row['mtr_no'],
									'meter_brand' => $row['mtr_brand'],
									'sequence_no' => $row['sequence_no'],
									'average_usage' => round($row['average_usage'],2),
									'care_of' => $row['care_of'],
									'schedule_id' => $row['schedule_id'],
									'previous_reading_date' => $row['previous_reading_date'],
									'present_reading_date' => $row['present_reading_date'],
									'due_date' => $row['due_date'],
									'disconnection_date' => $row['disconnection_date'],
									'penalty_date' => $row['penalty_date'],
									'previous_reading' => $row['previous_reading'],
									'advance' => $row['advance'],
									'arrears' => $row['arrears'],
									'staggard' => $this->generate_staggard_total($row['id']),
									'discount_amount' => $row['discount_percentage'],
									'is_senior_citizen' => $row['is_senior_citizen'],
									'is_pwd' => $row['is_pwd'],
									'zone_id' => $row['zone_id'],
									'book_id' => $row['book_id'],
									'penalty_exception' => $row['penalty_exception'],
									'last_usage' => round($row['last_usage'],2)
							);
							$check = $this->check_proplist($date,$id);
							if(!$check){$this->db->insert('proplist',$insert);}
						}
					}
					
				}

			}

			/*$sql = "SELECT 
					  proplist.id,
					  proplist.customer_id,
					  customer_ledger.trans_id,
					  customer_ledger.trans_type,
					  customer_ledger.trans_balance,
					  proplist.zone_id,
					  proplist.book_id,
					  customer_ledger.particulars,
					  customer_ledger.trans_date
					FROM proplist 
					INNER JOIN customer_ledger 
					ON proplist.customer_id = customer_ledger.customer_id 
					WHERE customer_ledger.trans_balance > 0
					GROUP BY customer_ledger.customer_id, customer_ledger.trans_type
					ORDER BY customer_ledger.trans_date";
			$result = $this->db->query($sql);

			if($result->num_rows() > 0){

				$ins = array();

				foreach ($result->result_array() as $key => $row) {
					$ins[$key] = array(
						'proplist_id' => $row['id'],
						'customer_id' => $row['customer_id'],
						'trans_id' => $row['trans_id'],
						'trans_type' => $row['trans_type'],
						'amort_amount' => $row['trans_balance'],
						'zone_id' => $row['zone_id'],
						'book_id' => $row['book_id'],
						'particulars' => $row['particulars']
					); 
				}
				$this->db->insert_batch('proplist_staggard',$ins);
			}*/
		}
		
		return true;
	}

	public function generate_staggard_total($id){
		$sql = "SELECT 
					SUM(z.trans_balance) 'staggard'
				FROM (
					SELECT
						trans_type,
						(SUM(debit) - SUM(credit)) 'trans_balance',
						trans_date
					FROM customer_ledger
					WHERE customer_id = '{$id}'
					group by trans_type 
					having trans_balance!=0  ) z";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				return round($row['staggard'],2);
			}
		}
	}

	public function get_monthly_billing_byzone($month){

		$sql = "SELECT
					zone_id,
					SUM(usage_val) 'usage',
					ROUND(SUM(orig_bill_amount), 2) 'water_sales',
					ROUND(SUM((SELECT trans_balance FROM ledger WHERE meter_reading.customer_id = ledger.customer_id AND trans_balance > 0 AND meter_reading.penalty_date = ledger.trans_date)), 2) 'penalty',
					ROUND(SUM(discount_amount), 2) 'discount',
					ROUND(SUM(IF(is_senior_citizen = 'YES', orig_bill_amount, 0)), 2) 'senior_citizen',
					ROUND(SUM(IF(advance = 'YES', orig_bill_amount, 0)), 2) 'advance_paid',
					COUNT(customer_id) 'conn_billed',
					COUNT(customer_id) 'billed_issued'
				FROM meter_reading
				WHERE posted = 'POSTED'
				AND MONTH(trans_date) = MONTH('{$month}')
				AND YEAR(trans_date) = YEAR('{$month}')
				AND STATUS = 'ACTIVE'
				GROUP BY zone_id";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_monthly_billing_bydate($month){

		$sql = "SELECT 
					DAY(mr.trans_date) 'date',
					SUM(mr.usage_val) AS 'usage',
					SUM(mr.orig_bill_amount) AS 'water_sales',
					(SELECT IF(l.trans_type = 'PENALTY', SUM(l.debit), '0.00') FROM ledger l WHERE l.trans_type = 'PENALTY' AND MONTH(l.trans_date) = MONTH(mr.trans_date) AND YEAR(l.trans_date) = YEAR(mr.trans_date)) AS 'penalty',
					SUM(mr.discount_amount) AS 'discount',
					IF(mr.is_senior_citizen = 'YES', SUM(mr.orig_bill_amount), '0.00') AS 'senior_citizen',
					IF(mr.advance <> 'NO', SUM(mr.bill_amount), '0.00') AS 'advance_paid',
					COUNT(mr.id) AS 'conn_billed',
					COUNT(mr.id) AS 'billed_issued'
				FROM meter_reading mr
				WHERE MONTH(mr.trans_date) = MONTH('{$month}') 
				AND YEAR(mr.trans_date) = YEAR('{$month}')
				AND mr.status = 'ACTIVE'
				GROUP BY DAY(mr.trans_date)";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_monthly_billing_adjustment($month){

		$sql = "SELECT
					trans_date AS 'date',
					trans_no AS 'bam_no',
					(SELECT account_no FROM setup_application_installation sai WHERE sai.id = a.customer_id) AS 'account_no',
					(SELECT applicant FROM setup_application_installation sai where sai.id = a.customer_id) AS 'customer_name',
					trans_usage AS 'usage',
					trans_amount AS 'adjusted_amount',
					(SELECT SUM(debit) FROM ledger where ledger.customer_id = a.customer_id AND ledger.trans_type = 'PENALTY') AS 'penalty',
					(SELECT amount FROM payment_details pd WHERE pd.meter_reading_id = a.reference_id) AS 'amount_paid',
					(SELECT payment_id FROM payment_details pd WHERE pd.meter_reading_id = a.reference_id) AS 'payment_id',
					(SELECT SUM(credit) FROM ledger WHERE ledger.trans_id = payment_id AND ledger.trans_type IN ('ADVANCE','ADJUSTMENT')) AS 'rebates'
				FROM adjustment a 
				WHERE MONTH(a.trans_date) = MONTH('{$month}') AND YEAR(a.trans_date) = YEAR('{$month}')
				AND a.status = 'ACTIVE'
				GROUP BY a.trans_date";

		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}

	}

	public function get_proplist_byzone($arg){
		$zone_id = $arg['zone_id'];
		$book_id = $arg['book_id'];

		$sql = "SELECT 
  					*,
  					(SELECT read_status FROM setup_application_installation sai WHERE sai.id = proplist.customer_id) AS 'read_status',
  					(SELECT m_reader FROM setup_schedule WHERE setup_schedule.id = proplist.schedule_id) 'm_reader'
				FROM proplist 
				WHERE zone_id = '{$zone_id}'
  				AND book_id = '{$book_id}' 
  				AND STATUS = 'ACTIVE' 
  				AND (SELECT read_status FROM setup_application_installation sai WHERE sai.id = proplist.customer_id) = 'UNREAD'
  				ORDER BY sequence_no";

		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_prop($id){
		$sql = "SELECT *,(SELECT m_reader FROM setup_schedule WHERE setup_schedule.id = proplist.schedule_id) 'm_reader' FROM proplist WHERE id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function update_prop($arg){

		$present_reading_date = date('Y-m-d',strtotime($arg['cur_reading_date']));
		$due_date = date('Y-m-d',strtotime($arg['cur_reading_date'].'+15 days'));
		$penalty_date = date('Y-m-d',strtotime($due_date.'+1 day'));
		$disconnection_date = date('Y-m-d',strtotime($penalty_date.'+7 weekdays'));

		$update = array(
					'present_reading_date' => $present_reading_date,
					'due_date' => $due_date,
					'penalty_date' => $penalty_date,
					'disconnection_date' => $disconnection_date
					// 'm_reader' => $arg['m_reader']
		);

		$this->db->where('id',$arg['id']);
		$this->db->update('proplist',$update);

		return true;
	}

	public function get_aging_account_receivable_all($arg){
		$monthly = $arg['date'];


	 	$sql = "select 
			zone 'zone_id',  
			SUM(1630+6190+91120+`120+`) 'total_arrears',
			SUM(current+1630+6190+91120+`120+`) 'total_receivables',
			sum(current) 'current',
			sum(1630) '16-30',
			SUM(3160) '31-60',
			SUM(6190) '61-90',
			SUM(91120) '91-120',
			SUM(`120+`) 'over_120' ,
			SUM(IFNULL(cnt,0)) 'no_connections' 
			from( 
			 SELECT
				project_location  as  'zone',
				zone_id,  
				cnt,
				debit-credit 'total',
				IF(DATEDIFF('{$monthly}',IFNULL(due_date,trans_date)) <= 15,debit-credit,0) 'current' ,
				IF(DATEDIFF('{$monthly}',IFNULL(due_date,trans_date)) BETWEEN 16 AND 30,debit-credit,0) '1630', 
				IF(DATEDIFF('{$monthly}',IFNULL(due_date,trans_date)) BETWEEN 31 AND 60,debit-credit,0) '3160',
				IF(DATEDIFF('{$monthly}',IFNULL(due_date,trans_date)) BETWEEN 61 AND 90,debit-credit,0) '6190',
				IF(DATEDIFF('{$monthly}',IFNULL(due_date,trans_date)) BETWEEN 91 AND 120,debit-credit,0) '91120',
				IF(DATEDIFF('{$monthly}',IFNULL(due_date,trans_date))>120,debit-credit,0) '120+' 
			FROM ledger a
			inner join setup_application_installation aa on aa.id=customer_id 
			inner join setup_zone z on z.project_id=zone_id 
			LEFT JOIN (SELECT 1 'cnt',id FROM setup_application_installation WHERE STATUS='Active')app ON app.id=aa.id
			where a.trans_status='Active' 
			group by  a.id
			)xx GROUP BY zone,zone_id
		having (current>0  or `16-30`>0 or `31-60` or `61-90` or `16-30`)
		order by zone_id" ;

$result = $this->db->query($sql);	

		// $sql = "SELECT
		// 			project_location  as  'zone_id',
		// 		    aa.account_no as 'account_no', 
		// 		  	a.acct_no,
		// 		  	a.customer_name,
		// 			ROUND(SUM(debit-credit)) 'total_receivables' , 
		// 			IF(DATEDIFF(IFNULL(due_date,trans_date) ,'{$monthly}') <= 15,SUM(debit-credit),0) 'current' , 
		// 			IF(DATEDIFF(IFNULL(due_date,trans_date) ,'{$monthly}') >15,SUM(debit-credit),0) 'total_arrears' , 
		// 			if(DATEDIFF(IFNULL(due_date,trans_date) ,'{$monthly}') BETWEEN 16 AND 30 , ROUND(SUM(debit-credit)),0) '16-30',
		// 			if(DATEDIFF(IFNULL(due_date,trans_date) ,'{$monthly}') BETWEEN 31 AND 60 , ROUND(SUM(debit-credit)),0) '31-60',
		// 			if(DATEDIFF(IFNULL(due_date,trans_date) ,'{$monthly}') BETWEEN 61 AND 90 ,ROUND(SUM(debit-credit)),0) '61-90',
		// 			if(DATEDIFF(IFNULL(due_date,trans_date) ,'{$monthly}') BETWEEN 91 AND 120 ,ROUND(SUM(debit-credit)),0) '91-120',
		// 			if(DATEDIFF(IFNULL(due_date,trans_date) ,'{$monthly}')>120 ,ROUND(SUM(debit-credit)),0) 'over_120' ,
		// 			COUNT(DISTINCT customer_id) 'no_connections'
		// 		FROM ledger a
		// 		inner join setup_application_installation aa on aa.id=customer_id 
		// 		inner join setup_zone z on z.project_id=zone_id 
		// 		GROUP BY zone_id
		// 		having total_receivables!=0" ;
				
		// $result = $this->db->query($sql);


		// $sql = "SELECT 
		// 			(SELECT (SELECT project_location FROM setup_zone WHERE setup_zone.project_name = setup_application_installation.zone_id) FROM setup_application_installation WHERE setup_application_installation.id = ledger.customer_id) 'zone_id',
		// 			ROUND((SUM(debit) - SUM(credit)),2) 'total_receivables',
		// 			ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) <= 15,(SUM(debit) - SUM(credit)), 0)), 2) 'current',
		// 			ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 15,(SUM(debit) - SUM(credit)), 0)), 2) 'total_arrears',
		// 			ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 16 AND 30,(SUM(debit) - SUM(credit)), 0)), 2) '16-30',
		// 			ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 31 AND 60,(SUM(debit) - SUM(credit)), 0)), 2) '31-60',
		// 			ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 61 AND 90,(SUM(debit) - SUM(credit)), 0)), 2) '61-90',
		// 			ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 91 AND 120,(SUM(debit) - SUM(credit)), 0)), 2) '91-120',
		// 			ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 120,(SUM(debit) - SUM(credit)), 0)), 2) 'over_120',
		// 			COUNT(DISTINCT customer_id) 'no_connections'
		// 		FROM ledger
		// 		#WHERE trans_type = 'BILLING'
		// 		#AND (SELECT status FROM setup_application_installation WHERE setup_application_installation.id = ledger.customer_id) = 'ACTIVE'
		// 		GROUP BY (SELECT zone_id FROM setup_application_installation WHERE setup_application_installation.id = ledger.customer_id)";



		// $sql = "SELECT
		// 			project_name,
		// 			book,
		// 			project_location,
		// 			(IFNULL(receivables,0) - (IFNULL(collection,0) - IFNULL(current_collection,0))) 'total_receivables',
		// 			(IFNULL(current_billing,0) - IFNULL(current_collection,0)) 'current',
		// 			(IFNULL(receivables,0) + IFNULL(current_billing,0) - IFNULL(collection,0)) 'total_arrears',

		// 		FROM
		// 			(SELECT
		// 				project_name,
		// 				book,
		// 				project_location,
		// 				(SELECT ROUND(SUM(trans_balance),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date < '{$monthly}' AND ledger.trans_type = 'BILLING' AND trans_balance > '0' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'receivables',
		// 				#(SELECT ROUND(SUM(debit) - SUM(credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date < '{$monthly}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'receivables',
		// 				(SELECT ROUND(SUM(bill_amount),2) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND posted = 'POSTED' AND trans_date < '{$monthly}' AND meter_reading.zone_id = setup_zone.project_name) 'current_billing',
		// 				(SELECT ROUND(SUM(credit),2) FROM ledger INNER JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date < '{$monthly}' AND ledger.trans_type IN ('PAYMENT BILLING','Discount BILLING') AND setup_application_installation.zone_id = setup_zone.project_name AND LOCATE(DATE_FORMAT('{$monthly}', '%M %Y'),ledger.particulars) GROUP BY setup_application_installation.zone_id) 'current_collection',
		// 				(SELECT ROUND(SUM(credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date < '{$monthly}' AND ledger.trans_type IN ('PAYMENT BILLING','Discount BILLING') AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'collection'
		// 				#(SELECT ROUND(SUM(debit) - SUM(credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date <= '{$monthly}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'balance'
		// 			FROM setup_zone
		// 			WHERE setup_zone.status = 'ACTIVE') x";
		$result = $this->db->query($sql);
		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_aging_account_receivable_active($arg){
		$monthly = $arg['date'];

		$sql = "SELECT 
					(SELECT zone_id FROM setup_application_installation WHERE setup_application_installation.id = customer_id) 'zone_id',
					ROUND((SUM(debit) - SUM(credit)),2) 'total_receivables',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) <= 15,(SUM(debit) - SUM(credit)), 0)), 2) 'current',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 15,(SUM(debit) - SUM(credit)), 0)), 2) 'total_arrears',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 16 AND 30,(SUM(debit) - SUM(credit)), 0)), 2) '16-30',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 31 AND 60,(SUM(debit) - SUM(credit)), 0)), 2) '31-60',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 61 AND 90,(SUM(debit) - SUM(credit)), 0)), 2) '61-90',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 91 AND 120,(SUM(debit) - SUM(credit)), 0)), 2) '91-120',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 120,(SUM(debit) - SUM(credit)), 0)), 2) 'over_120',
					COUNT(DISTINCT customer_id) 'no_connections'
				FROM ledger 
				WHERE (SUM(debit) - SUM(credit)) <> '0' 
				AND (SELECT STATUS FROM setup_application_installation WHERE setup_application_installation.id = ledger.customer_id) = 'ACTIVE'
				GROUP BY (SELECT zone_id FROM setup_application_installation WHERE setup_application_installation.id = ledger.customer_id)";
		$result = $this->db->query($sql);
		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_aging_account_receivable_inactive($arg){
		$monthly = $arg['date'];

		$sql = "SELECT 
					(SELECT zone_id FROM setup_application_installation WHERE setup_application_installation.id = customer_id) 'zone_id',
					ROUND((SUM(debit) - SUM(credit)),2) 'total_receivables',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) <= 15,(SUM(debit) - SUM(credit)), 0)), 2) 'current',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 15,(SUM(debit) - SUM(credit)), 0)), 2) 'total_arrears',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 16 AND 30,(SUM(debit) - SUM(credit)), 0)), 2) '16-30',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 31 AND 60,(SUM(debit) - SUM(credit)), 0)), 2) '31-60',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 61 AND 90,(SUM(debit) - SUM(credit)), 0)), 2) '61-90',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) BETWEEN 91 AND 120,(SUM(debit) - SUM(credit)), 0)), 2) '91-120',
					ROUND(SUM(IF(DATEDIFF('{$monthly}',trans_date) > 120,(SUM(debit) - SUM(credit)), 0)), 2) 'over_120',
					COUNT(DISTINCT customer_id) 'no_connections'
				FROM ledger 
				WHERE (SUM(debit) - SUM(credit)) <> '0' 
				AND (SELECT STATUS FROM setup_application_installation WHERE setup_application_installation.id = ledger.customer_id) = 'INACTIVE'
				GROUP BY (SELECT zone_id FROM setup_application_installation WHERE setup_application_installation.id = ledger.customer_id)";
		$result = $this->db->query($sql);
		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function beg_balance($arg){
		$uuid=$this->uuid->v4();
		$insert = array(
            'trans_no' => $arg['trans_no'],
            'trans_date' => $arg['trans_date'],
            'trans_type' => 'BILLING',
            'trans_balance' => $arg['balance'],
            'customer_id' => $arg['customer_id'],
            'customer_name' => $arg['customer_name'],
            'particulars' => 'READING/BILLING DUE DATE ( '.$arg['due_date'].' )',
            'debit' => $arg['balance'],
            'balance' => $arg['balance'],
            'user_id' => $this->session->userdata('id'),
            'user' => $this->session->userdata('fullname'),
            'reading_date' => $arg['trans_date'],
			'acct_no' => $arg['ref_no'],
            'due_date' => $arg['due_date'],
            'batchId' => $uuid

		);

		$this->db->insert('ledger',$insert);

		$id = $this->db->insert_id();

		$update = array(
			'trans_id' => $id
		);

		$this->db->where('id', $id);
		$this->db->update('ledger', $update);

		return true;
	}

	public function get_aging_ar_details($arg){
		$date = $arg['date'];
		$zone_id = $arg['zone_id']=='' ? '%' : $arg['zone_id'];
		$project_id = $arg['project_id'];
		$where = '';
		// $book_id = $arg['book_id'];

		if($project_id != '0'){
			$where = "AND (SELECT zone_id FROM setup_application_installation WHERE setup_application_installation.id = a.customer_id) = '{$zone_id}'";

			$sql = "SELECT
					    aa.account_no as 'account_no', 
					  	a.acct_no,
					  	a.customer_name,
						ROUND(SUM(debit-credit)) 'total_receivables' , 
						IF(DATEDIFF(trans_date,'{$date}') < 16,SUM(debit-credit),0) 'current' , 
						if(DATEDIFF(trans_date,'{$date}') BETWEEN 16 AND 30 , ROUND(SUM(debit-credit)),0) '16-30',
						if(DATEDIFF(trans_date,'{$date}') BETWEEN 31 AND 60 , ROUND(SUM(debit-credit)),0) '31-60',
						if(DATEDIFF(trans_date,'{$date}') BETWEEN 61 AND 90 ,ROUND(SUM(debit-credit)),0) '61-90',
						if(DATEDIFF(trans_date,'{$date}') BETWEEN 91 AND 120 ,ROUND(SUM(debit-credit)),0) '91-120',
						if(DATEDIFF(trans_date,'{$date}')>120 ,ROUND(SUM(debit-credit)),0) 'over120'  
					FROM ledger a
					INNER JOIN setup_application_installation aa ON aa.id=customer_id
					WHERE zone_id LIKE '{$zone_id}'
					AND trans_date < '{$date}'
					GROUP BY customer_id
					having total_receivables!=0" ;
					
			$result = $this->db->query($sql);

			if($result->num_rows() > 0){
				return $result->result_array();
			}
		}else{
			$sql = "SELECT
					    setup_zone.project_name AS 'account_no', 
					  	'' AS 'acct_no',
					  	setup_zone.project_location 'customer_name',
						ROUND(SUM(debit-credit)) 'total_receivables' , 
						IF(DATEDIFF(trans_date,'{$date}') < 16,SUM(debit-credit),0) 'current' , 
						if(DATEDIFF(trans_date,'{$date}') BETWEEN 16 AND 30 , ROUND(SUM(debit-credit)),0) '16-30',
						if(DATEDIFF(trans_date,'{$date}') BETWEEN 31 AND 60 , ROUND(SUM(debit-credit)),0) '31-60',
						if(DATEDIFF(trans_date,'{$date}') BETWEEN 61 AND 90 ,ROUND(SUM(debit-credit)),0) '61-90',
						if(DATEDIFF(trans_date,'{$date}') BETWEEN 91 AND 120 ,ROUND(SUM(debit-credit)),0) '91-120',
						if(DATEDIFF(trans_date,'{$date}')>120 ,ROUND(SUM(debit-credit)),0) 'over120'  
					FROM ledger a
					INNER JOIN setup_application_installation aa ON aa.id=customer_id
					INNER JOIN setup_zone ON (aa.zone_id = setup_zone.project_name)
					WHERE trans_date < '{$date}'
					GROUP BY project_name
					HAVING total_receivables!=0" ;
					
			$result = $this->db->query($sql);

			if($result->num_rows() > 0){
				return $result->result_array();
			}
		}

		// $sql = "SELECT
		// 		  	(SELECT account_no FROM setup_application_installation WHERE setup_application_installation.id = a.customer_id) 'account_no',
		// 		  	a.acct_no,
		// 		  	a.customer_name,
		// 		  	(SELECT ROUND((SUM(b.debit) - SUM(b.credit)), 2) FROM ledger b WHERE a.customer_id = b.customer_id) 'total_receivables',
		// 		  	(SELECT ROUND((SUM(b.debit) - SUM(b.credit)),2) FROM ledger b WHERE a.customer_id = b.customer_id AND DATEDIFF('{$date}',b.trans_date) < 16) 'current',
		// 		  	(SELECT ROUND((SUM(b.debit) - SUM(b.credit)),2) FROM ledger b WHERE a.customer_id = b.customer_id AND DATEDIFF('{$date}',b.trans_date) BETWEEN 16 AND 30) '16-30',
		// 		  	(SELECT ROUND((SUM(b.debit) - SUM(b.credit)),2) FROM ledger b WHERE a.customer_id = b.customer_id AND DATEDIFF('{$date}',b.trans_date) BETWEEN 31 AND 60) '31-60',
		// 		  	(SELECT ROUND((SUM(b.debit) - SUM(b.credit)),2) FROM ledger b WHERE a.customer_id = b.customer_id AND DATEDIFF('{$date}',b.trans_date) BETWEEN 61 AND 90) '61-90',
		// 		  	(SELECT ROUND((SUM(b.debit) - SUM(b.credit)),2) FROM ledger b WHERE a.customer_id = b.customer_id AND DATEDIFF('{$date}',b.trans_date) BETWEEN 91 AND 120) '91-120',
		// 		  	(SELECT ROUND((SUM(b.debit) - SUM(b.credit)),2) FROM ledger b WHERE a.customer_id = b.customer_id AND DATEDIFF('{$date}',b.trans_date) > 120) 'over120'
		// 		FROM ledger a
		// 		WHERE a.trans_balance > 0 {$where}
		// 		GROUP BY customer_id,a.customer_name,a.acct_no";
		// $result = $this->db->query($sql);



		
	}

	public function check_reading_schedule($arg){
		$mode = $arg['mode'];
		$date = $arg['date'];
		$zone = $arg['zone'];
		$book = $arg['book'];

		$where = "";
		if($mode != 'all' || $mode != '0'){
			$where = " AND zone_id = '{$zone}'";
		}

		$sql = "SELECT * FROM setup_schedule WHERE reading_date = '{$date}' AND status <> 'CANCELLED' {$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return true;
		}else{
			return false;
		}
	}

	public function check_reading_schedule_duplicate($arg){
		$mode = $arg['mode'];
		$date = $arg['date'];
		$zone = $arg['zone'];
		$book = $arg['book'];

		$where = "";
		if($mode != 'all' || $mode != '0'){
			$where = " AND zone_id = '{$zone}'";
		}

		$sql = "SELECT * FROM setup_schedule WHERE YEAR(reading_date) = YEAR('{$date}') AND MONTH(reading_date) = MONTH('{$date}') AND status <> 'CANCELLED' {$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return true;
		}else{
			return false;
		}
	}

	public function get_delinquincy($arg){
		$date = $arg['date'];
		$zone_id = $arg['zone_id'];

		if($zone_id != '0'){
			$sql = "SELECT
						aa.id,
						aa.acct_no  AS  'reference_no',
						aa.account_no  AS  'account_no',
						customer_name,
						(SUM(debit) - SUM(credit)) 'amount',
						max(IFNULL(due_date,trans_date))  AS due_date
					FROM ledger
					LEFT JOIN setup_application_installation aa ON aa.id = customer_id
					WHERE trans_date < '{$date}'
					AND zone_id = '{$zone_id}'
					AND aa.status = 'ACTIVE'
					GROUP BY customer_id 
					HAVING amount > 0
					";
			$result = $this->db->query($sql);

			if($result->num_rows() > 0){
				return $result->result_array();
			}
		}else{
			$sql = "SELECT
						'' AS 'id',
						''  AS  'reference_no',
						''  AS  'account_no',
						setup_zone.project_location AS 'customer_name',
						(SUM(debit) - SUM(credit)) 'amount',
						max(IFNULL(due_date,trans_date))  AS due_date
					FROM ledger
					LEFT JOIN setup_application_installation aa ON aa.id = customer_id
					LEFT JOIN setup_zone ON aa.zone_id = setup_zone.project_name
					WHERE trans_date < '{$date}'
					AND aa.status = 'ACTIVE'
					GROUP BY aa.zone_id 
					HAVING amount > 0
					";
			$result = $this->db->query($sql);

			if($result->num_rows() > 0){
				return $result->result_array();
			}
		}
	}

	public function get_delinquency_details($id){
		$sql = "SELECT
						aa.id,
						aa.acct_no  AS  'reference_no',
						aa.account_no  AS  'account_no',
						customer_name,
						(SUM(debit) - SUM(credit)) 'amount',
						max(IFNULL(due_date,trans_date))  AS due_date
					FROM ledger
					LEFT JOIN setup_application_installation aa ON aa.id = customer_id
					WHERE aa.id = '{$id}'";
			$result = $this->db->query($sql);

			if($result->num_rows() > 0){
				return $result->result_array();
			}
	}

	public function deactivate_penalty(){
		$update = array(
			'penalty_exception' => 'YES'
		);
		$this->db->update('setup_application_installation',$update);

		return true;
	}

	public function get_delinquent($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];
		$zone = $arg['zone_id'];
		$date = date('Y-m-d');

		$where = '';
		if($zone != '0'){
			$where = "AND project_name = '{$zone}'";
		}

		$sql = "SELECT
					project_name,
					book,
					project_location,
					(SELECT COUNT(id) FROM setup_application_installation  aa WHERE aa.zone_id = setup_zone.project_name AND aa.status = 'ACTIVE' ) 'active_client',
					(SELECT COUNT(distinct customer_id) FROM ledger LEFT JOIN setup_application_installation aa ON (ledger.customer_id = aa.id) WHERE ledger.trans_date<='{$date_to}' AND aa.zone_id = setup_zone.project_name  and DATEDIFF('{$date_to}',IFNULL(due_date,trans_date))>0 GROUP BY aa.zone_id  having (SUM(debit-credit))>0   ) 'delinquent',
					(SELECT COUNT(id) FROM setup_application_installation aa WHERE aa.zone_id = setup_zone.project_name AND aa.status = 'ACTIVE' AND aa.is_disconnected IN ('PERMANENT','TEMPORARY','DISCONNECTED') AND aa.date_disconnected BETWEEN '{$date_from}' AND '{$date_to}') 'disconnected',
					(SELECT COUNT(id) FROM setup_application_installation aa WHERE aa.zone_id = setup_zone.project_name AND aa.status = 'ACTIVE' AND (SELECT SUM(trans_balance) FROM ledger WHERE ledger.customer_id = aa.id) > '0' AND (SELECT disconnection_date FROM ledger WHERE ledger.customer_id = aa.id ORDER BY id DESC LIMIT 1) < '{$date}')  'for_disconnection'
				FROM setup_zone
				WHERE status = 'ACTIVE'
				{$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_consumption($arg){
		// $date_from = $arg['date_from'];
		// $date_to = $arg['date_to'];
		// $zone = $arg['zone_id'];

		// $where = '';
		// if($zone != '0'){
		// 	$where = "AND project_name = '{$zone}'";
		// }

		// $sql = "SELECT
		// 			project_name,
		// 			book,
		// 			project_location,
		// 			(SELECT SUM(credit) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date BETWEEN '{$date_from}' AND '{$date_to}' AND ledger.trans_type IN ('PAYMENT BILLING','Discount BILLING') AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'collection',
		// 			(SELECT SUM(bill_amount) FROM meter_reading WHERE status = 'ACTIVE' AND posted = 'POSTED' AND trans_date BETWEEN '{$date_from}' AND '{$date_to}' AND zone_id = project_name) 'billing',
		// 			(SELECT SUM(debit)-SUM(credit) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date < '{$date_from}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'receivables',
		// 			(SELECT SUM(debit)-SUM(credit) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date <= '{$date_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'balance'
		// 		FROM setup_zone
		// 		WHERE status = 'ACTIVE'
		// 		{$where}";
		$year = $arg['year'];
		$month = date('m',strtotime($arg['month']));

		$start = $year.'-'.$month.'-01';
		$end = $year.'-'.$month.'-31';

		// $sql = "SELECT
		// 			project_name,
		// 			book,
		// 			project_location,
		// 			(SELECT ROUND(SUM(trans_balance),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date < '{$start}' AND ledger.trans_type = 'BILLING' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'beginning_balance',
		// 			(SELECT ROUND(SUM(bill_amount),2) FROM meter_reading WHERE status = 'ACTIVE' AND posted = 'POSTED' AND trans_date BETWEEN '{$start}' AND '{$end}' AND meter_reading.zone_id = setup_zone.project_name) 'billed',	
		// 			(SELECT ROUND(SUM(credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date BETWEEN '{$start}' AND '{$end}' AND ledger.trans_type IN ('PAYMENT BILLING','Discount BILLING') AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'collection'
		// 		FROM setup_zone
		// 		WHERE status = 'ACTIVE'
		// 		AND project_name NOT IN ('01','05','14')";
		$sql = "SELECT
					project_name,
					book,
					project_location,
					IFNULL(receivables,0) 'beginning_balance',
					IFNULL(current_billing,0) 'billed',
					IFNULL(current_collection,0) 'collection',
					((IFNULL(current_collection,0) / IFNULL(current_billing,0)) * 100) 'perc1',
					(IFNULL(current_billing,0) - IFNULL(current_collection,0)) 'balance',
					IFNULL(collection,0) 'total_collection',
					(IFNULL(receivables,0) + IFNULL(current_billing,0)) 'total_collectibles',
					((IFNULL(collection,0) / (IFNULL(receivables,0) + IFNULL(current_billing,0))) * 100) 'perc2',
					(IFNULL(receivables,0) + IFNULL(current_billing,0) - IFNULL(collection,0)) 'ending_balance'
					#IFNULL(`balance`,0) 'total_balance'
				FROM
					(SELECT
						project_name,
						book,
						project_location,
						(SELECT ROUND((SUM(debit) - SUM(credit)),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date < '{$start}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'receivables',
						#(SELECT ROUND(SUM(debit) - SUM(credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date < '{$start}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'receivables',
						(SELECT ROUND(SUM(bill_amount),2) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND posted = 'POSTED' AND trans_date BETWEEN '{$start}' AND '{$end}' AND meter_reading.zone_id = setup_zone.project_name) 'current_billing',
						(SELECT ROUND(SUM(credit),2) FROM ledger INNER JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date BETWEEN '{$start}' AND '{$end}' AND ledger.trans_type IN ('PAYMENT BILLING','Discount BILLING') AND setup_application_installation.zone_id = setup_zone.project_name AND LOCATE(DATE_FORMAT('{$start}', '%M %Y'),ledger.particulars) GROUP BY setup_application_installation.zone_id) 'current_collection',
						(SELECT ROUND(SUM(credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date BETWEEN '{$start}' AND '{$end}' AND ledger.trans_type IN ('PAYMENT BILLING','Discount BILLING') AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'collection'
						#(SELECT ROUND(SUM(debit) - SUM(credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date <= '{$end}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'balance'
					FROM setup_zone
					WHERE setup_zone.status = 'ACTIVE') x";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_consumption_yearly($year){
		$jan_start = $year.'-01-01';
		$jan_end = $year.'-01-31';

		$feb_start = $year.'-02-01';
		$feb_end = $year.'-02-29';

		$mar_start = $year.'-03-01';
		$mar_end = $year.'-03-31';

		$apr_start = $year.'-04-01';
		$apr_end = $year.'-04-30';

		$may_start = $year.'-05-01';
		$may_end = $year.'-05-31';

		$jun_start = $year.'-06-01';
		$jun_end = $year.'-06-30';

		$jul_start = $year.'-07-01';
		$jul_end = $year.'-07-31';

		$aug_start = $year.'-08-01';
		$aug_end = $year.'-08-31';

		$sep_start = $year.'-09-01';
		$sep_end = $year.'-09-30';

		$oct_start = $year.'-10-01';
		$oct_end = $year.'-10-31';

		$nov_start = $year.'-11-01';
		$nov_end = $year.'-11-30';

		$dec_start = $year.'-12-01';
		$dec_end = $year.'-12-31';

		$sql = "SELECT
					project_name,
					book,
					project_location,
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$jan_start}' AND '{$jan_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'jan_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$feb_start}' AND '{$feb_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'feb_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$mar_start}' AND '{$mar_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'mar_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$apr_start}' AND '{$apr_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'apr_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$may_start}' AND '{$may_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'may_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$jun_start}' AND '{$jun_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'jun_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$jul_start}' AND '{$jul_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'jul_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$aug_start}' AND '{$aug_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'aug_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$sep_start}' AND '{$sep_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'sep_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$oct_start}' AND '{$oct_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'oct_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$nov_start}' AND '{$nov_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'nov_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$dec_start}' AND '{$dec_end}' AND meter_reading.zone_id = setup_zone.project_name GROUP BY meter_reading.zone_id) 'dec_consumption'
				FROM setup_zone
				WHERE status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_previous_consumption_yearly($year){
		$year = $year - 1;

		$jan_start = $year.'-01-01';
		$jan_end = $year.'-01-31';

		$feb_start = $year.'-02-01';
		$feb_end = $year.'-02-29';

		$mar_start = $year.'-03-01';
		$mar_end = $year.'-03-31';

		$apr_start = $year.'-04-01';
		$apr_end = $year.'-04-30';

		$may_start = $year.'-05-01';
		$may_end = $year.'-05-31';

		$jun_start = $year.'-06-01';
		$jun_end = $year.'-06-30';

		$jul_start = $year.'-07-01';
		$jul_end = $year.'-07-31';

		$aug_start = $year.'-08-01';
		$aug_end = $year.'-08-31';

		$sep_start = $year.'-09-01';
		$sep_end = $year.'-09-30';

		$oct_start = $year.'-10-01';
		$oct_end = $year.'-10-31';

		$nov_start = $year.'-11-01';
		$nov_end = $year.'-11-30';

		$dec_start = $year.'-12-01';
		$dec_end = $year.'-12-31';

		$sql = "SELECT
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$jan_start}' AND '{$jan_end}') 'jan_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$feb_start}' AND '{$feb_end}') 'feb_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$mar_start}' AND '{$mar_end}') 'mar_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$apr_start}' AND '{$apr_end}') 'apr_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$may_start}' AND '{$may_end}') 'may_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$jun_start}' AND '{$jun_end}') 'jun_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$jul_start}' AND '{$jul_end}') 'jul_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$aug_start}' AND '{$aug_end}') 'aug_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$sep_start}' AND '{$sep_end}') 'sep_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$oct_start}' AND '{$oct_end}') 'oct_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$nov_start}' AND '{$nov_end}') 'nov_consumption',
					(SELECT SUM(usage_val) FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND meter_reading.posted = 'POSTED' AND meter_reading.trans_date BETWEEN '{$dec_start}' AND '{$dec_end}') 'dec_consumption'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_edit_manual($id){
		$sql = "SELECT
					*,
					(SELECT applicant FROM setup_application_installation WHERE id = customer_id) 'customer'
				FROM meter_reading
				WHERE id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function update_manual($arg){
		$update = array(
			'trans_date' => $arg['trans_date'],
			'current_reading' => $arg['reading'],
			'usage_val' => $arg['reading']
		);
		$this->db->where('id',$arg['meter_id']);
		$this->db->update('meter_reading',$update);

		return true;
	}

	public function generate_summary_report($arg){
		$year = $arg['year'];

		$jan_from = $year."-01-01";
		$jan_to = $year."-01-31";
		$feb_from = $year."-02-01";
		$feb_to = $year."-02-31";
		$mar_from = $year."-03-01";
		$mar_to = $year."-03-31";
		$apr_from = $year."-04-01";
		$apr_to = $year."-04-31";
		$may_from = $year."-05-01";
		$may_to = $year."-05-31";
		$jun_from = $year."-06-01";
		$jun_to = $year."-06-31";
		$jul_from = $year."-07-01";
		$jul_to = $year."-07-31";
		$aug_from = $year."-08-01";
		$aug_to = $year."-08-31";
		$sep_from = $year."-09-01";
		$sep_to = $year."-09-31";
		$oct_from = $year."-10-01";
		$oct_to = $year."-10-31";
		$nov_from = $year."-11-01";
		$nov_to = $year."-11-31";
		$dec_from = $year."-12-01";
		$dec_to = $year."-12-31";

		$sql = "TRUNCATE TABLE summary_report;";
		$this->db->query($sql);

		$sql = "SELECT 
					project_name,
					project_location,
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$jan_from}' AND '{$jan_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jan_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$jan_from}' AND '{$jan_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jan_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$jan_from}' AND '{$jan_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jan_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$feb_from}' AND '{$feb_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'feb_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$feb_from}' AND '{$feb_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'feb_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$feb_from}' AND '{$feb_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'feb_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$mar_from}' AND '{$mar_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'mar_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$mar_from}' AND '{$mar_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'mar_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$mar_from}' AND '{$mar_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'mar_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$apr_from}' AND '{$apr_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'apr_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$apr_from}' AND '{$apr_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'apr_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$apr_from}' AND '{$apr_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'apr_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$may_from}' AND '{$may_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'may_consumption',
					-- (SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$may_from}' AND '{$may_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'may_billing',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_date BETWEEN '{$may_from}' AND '{$may_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'may_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$may_from}' AND '{$may_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'may_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$jun_from}' AND '{$jun_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jun_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$jun_from}' AND '{$jun_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jun_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$jun_from}' AND '{$jun_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jun_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$jul_from}' AND '{$jul_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jul_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$jul_from}' AND '{$jul_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jul_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$jul_from}' AND '{$jul_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'jul_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$aug_from}' AND '{$aug_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'aug_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$aug_from}' AND '{$aug_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'aug_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$aug_from}' AND '{$aug_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'aug_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$sep_from}' AND '{$sep_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'sep_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$sep_from}' AND '{$sep_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'sep_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$sep_from}' AND '{$sep_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'sep_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$oct_from}' AND '{$oct_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'oct_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$oct_from}' AND '{$oct_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'oct_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$oct_from}' AND '{$oct_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'oct_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$nov_from}' AND '{$nov_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'nov_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$nov_from}' AND '{$nov_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'nov_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$nov_from}' AND '{$nov_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'nov_collection',
					(SELECT SUM(ledger.usage) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$dec_from}' AND '{$dec_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'dec_consumption',
					(SELECT ROUND(SUM(ledger.debit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'BILLING' AND ledger.trans_date BETWEEN '{$dec_from}' AND '{$dec_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'dec_billing',
					(SELECT ROUND(SUM(ledger.credit),2) FROM ledger LEFT JOIN setup_application_installation ON (ledger.customer_id = setup_application_installation.id) WHERE ledger.trans_type = 'PAYMENT BILLING' AND ledger.trans_date BETWEEN '{$dec_from}' AND '{$dec_to}' AND setup_application_installation.zone_id = setup_zone.project_name GROUP BY setup_application_installation.zone_id) 'dec_collection'
				FROM setup_zone
				WHERE setup_zone.status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				$running_billing = $row['jan_billing'] + $row['feb_billing'] + $row['mar_billing'] + $row['apr_billing'] + $row['may_billing'] + $row['jun_billing'] + $row['jul_billing'] + $row['aug_billing'] + $row['sep_billing'] + $row['oct_billing'] + $row['nov_billing'] + $row['dec_billing'];
            	$running_collection = $row['jan_collection'] + $row['feb_collection'] + $row['mar_collection'] + $row['apr_collection'] + $row['may_collection'] + $row['jun_collection'] + $row['jul_collection'] + $row['aug_collection'] + $row['sep_collection'] + $row['oct_collection'] + $row['nov_collection'] + $row['dec_collection'];

				$insert = array(
					'zone' => $row['project_location'],
					'jan_consumption' => $row['jan_consumption'],
					'jan_billing' => $row['jan_billing'],
					'jan_collection' => $row['jan_collection'],
					'feb_consumption' => $row['feb_consumption'],
					'feb_billing' => $row['feb_billing'],
					'feb_collection' => $row['feb_collection'],
					'mar_consumption' => $row['mar_consumption'],
					'mar_billing' => $row['mar_billing'],
					'mar_collection' => $row['mar_collection'],
					'apr_consumption' => $row['apr_consumption'],
					'apr_billing' => $row['apr_billing'],
					'apr_collection' => $row['apr_collection'],
					'may_consumption' => $row['may_consumption'],
					'may_billing' => $row['may_billing'],
					'may_collection' => $row['may_collection'],
					'jun_consumption' => $row['jun_consumption'],
					'jun_billing' => $row['jun_billing'],
					'jun_collection' => $row['jun_collection'],
					'jul_consumption' => $row['jul_consumption'],
					'jul_billing' => $row['jul_billing'],
					'jul_collection' => $row['jul_collection'],
					'aug_consumption' => $row['aug_consumption'],
					'aug_billing' => $row['aug_billing'],
					'aug_collection' => $row['aug_collection'],
					'sep_consumption' => $row['sep_consumption'],
					'sep_billing' => $row['sep_billing'],
					'sep_collection' => $row['sep_collection'],
					'oct_consumption' => $row['oct_consumption'],
					'oct_billing' => $row['oct_billing'],
					'oct_collection' => $row['oct_collection'],
					'nov_consumption' => $row['nov_consumption'],
					'nov_billing' => $row['nov_billing'],
					'nov_collection' => $row['nov_collection'],
					'dec_consumption' => $row['dec_consumption'],
					'dec_billing' => $row['dec_billing'],
					'dec_collection' => $row['dec_collection'],
					'running_billing' => $running_billing,
					'running_collection' => $running_collection
				);
				$this->db->insert('summary_report',$insert);
			}
		}

		return true;

	}

	public function get_summary(){
		$this->db->select("*");
		$this->db->from('summary_report');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_delinquent_period($id){
		$sql = "SELECT 
					(SELECT class_name FROM setup_rate WHERE setup_rate.classification_id = setup_application_installation.rate) 'class',
					(SELECT project_location FROM setup_zone WHERE setup_zone.project_id = setup_application_installation.brgy_id) 'barangay',
					(SELECT SUM(debit) - SUM(credit) FROM ledger WHERE ledger.customer_id = setup_application_installation.id LIMIT 1) 'amount_due',
					(SELECT usage_val FROM meter_reading WHERE meter_reading.customer_id = setup_application_installation.id AND meter_reading.posted = 'POSTED' ORDER BY meter_reading.trans_date DESC LIMIT 1) 'consumed',
					(SELECT trans_date FROM ledger WHERE ledger.customer_id = setup_application_installation.id AND trans_type = 'BILLING' ORDER BY trans_date DESC LIMIT 1) 'period'
				FROM setup_application_installation
				WHERE id = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

}

?>