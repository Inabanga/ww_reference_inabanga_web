<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Payment_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function payment_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(trans_no,LOCATE('-',trans_no	,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM payment_main 
		ORDER BY id DESC LIMIT 1;
		";
		$result = $this->db->query($sql);
				
		$year = $date[0];
		$month = $date[1];
		if($result->num_rows() > 0){
			$row = $result->row_array();
			return "PY-".$year."-".$month."-".$this->home_model->str_pad2($row['no']);
		}else{
			return "PY-".$year."-".$month."-".$this->home_model->str_pad2(1);
		}
		
	}

	public function cashier_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(trans_no,LOCATE('-',trans_no	,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM cashiering_main 
		ORDER BY id DESC LIMIT 1;
		";
		$result = $this->db->query($sql);
				
		$year = $date[0];
		$month = $date[1];
		if($result->num_rows() > 0){
			$row = $result->row_array();
			return "CS-".$year."-".$month."-".$this->home_model->str_pad2($row['no']);
		}else{
			return "CS-".$year."-".$month."-".$this->home_model->str_pad2(1);
		}
		
	}

	//save payment
	public function save($arg){
		$data = $arg['data'];
		$data1 = $arg['data1'];
		$total_amount = $arg['total_amount'];
		$amount_paid = $arg['total_amount_paid'];
		$customer_id = $arg['customer_id'];
		$advance = $arg['advance'];
		$discount = $arg['discount'];
		$advance_payment = $arg['advance_payment'];
		$or_no = $arg['or_no'];
		$user = $this->session->userdata('id');
		$penalty = $arg['penalty'];
		$uuid =$this->uuid->v4();  

		$payment_no = $this->payment_no();

		$insert = array(
				'trans_no' => $payment_no,
				'trans_date' => $arg['trans_date'],
				'customer_id' => $arg['customer_id'],
				'customer_name' => $arg['customer_name'],
				'address' => $arg['address'],
				'total_amount' => $arg['total'],
				'total_amount_paid' => $arg['total_amount_paid'],
				'total_discount' => $arg['discount'],
				'or_no' => $arg['or_no'],
				'mode' => 'PAYMENT',
				'particulars' => $arg['particulars'],
				'branch_id' => $arg['zone_id'],
				'prepared_by' => $user,
				'advance' => $advance,
				'acct_no' => $arg['reference_no'],
				'penalty' => $penalty,
				'curr_yr' => $arg['curr_yr'],
				'prev_yr' => $arg['prev_yr'],
				'others' => $arg['others'],
				'batchId' => $uuid 
			);
		$this->db->insert('payment_main',$insert);

		$id = $this->db->insert_id();

		$sql = "UPDATE setup_orno SET status = 'USED' WHERE or_no = '{$or_no}'";
		$this->db->query($sql);

		foreach($data as $row){
			$amount = str_replace(',','',$row['amount']);
			$paid = $row['paid'] ;
			$reading_id = $row['reading_id'];
			$trans_date =  date('Y-m-d',strtotime($row['trans_date']));
			$type = $row['typ'];

			$insert = array(
					'payment_id' => $id,
					'payment_date' => $arg['trans_date'],
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'address' => $arg['address'],
					'meter_reading_id' => $row['reading_id'],
					'meter_reading_date' => $trans_date,
					'amount' => str_replace(',','',$row['amount']),
					'or_no' => $arg['or_no'],
					'type' => $type,
					'particulars' => $row['particulars'],
					'trans_type' => $row['trans_type'],
					'payment_account_id' => $row['id'],
					'mode' => 'PAYMENT',
					'batchId' => $uuid 
				);
			$this->db->insert('payment_details',$insert);
		}

 


		//insert to ledger
		if(!empty($data)){
			$insert = array(
					'trans_no' =>  $payment_no,
					'trans_date' => $arg['trans_date'],
					'trans_id' => $id,
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'particulars' => $arg['particulars'],
					'credit' => '0',
					'debit' => $arg['total'],
					'balance' => '0',
					'trans_type' => 'BILLING',
					'trans_balance' => '0',
					'or_no' => $arg['or_no'],
					'user_id' => $this->session->userdata('id'),
					'user' => $this->session->userdata('fullname'),
					'acct_no' => $arg['reference_no'],
					'batchId' => $uuid 
			);
			$this->db->insert('ledger',$insert);
		}else{
			$insert = array(
					'payment_id' => $id,
					'payment_date' => $arg['trans_date'],
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'address' => $arg['address'],
					'amount' => str_replace(',','',$arg['total']),
					'or_no' => $arg['or_no'],
					'type' => 'ARREARS',
					'particulars' => $arg['particulars'],
					'trans_type' => 'BILLING',
					'payment_account_id' => '0',
					'mode' => 'PAYMENT',
					'batchId' => $uuid 
				);
			$this->db->insert('payment_details',$insert);

			$insert = array(
					'trans_no' =>  $payment_no,
					'trans_date' => $arg['trans_date'],
					'trans_id' => $id,
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'particulars' => 'PAYMENT '.$arg['particulars'],
					'credit' => $amount_paid,
					'debit' => '0',
					'balance' => '0',
					'trans_type' => 'PAYMENT',
					'trans_balance' => '0',
					'or_no' => $arg['or_no'],
					'user_id' => $this->session->userdata('id'),
					'user' => $this->session->userdata('fullname'),
					'acct_no' => $arg['reference_no'],
					'batchId' => $uuid 
			);
			$this->db->insert('ledger',$insert);
		}

		return $id;
	}

	

	public function save_uploaded_payment($arg){
		$batchId = $arg['batchId'];
		$data = $arg['data'];
		$data1 = $arg['data1'];
		$total_amount = $arg['total_amount'];
		$amount_paid = $arg['total_amount_paid'];
		$customer_id = $arg['customer_id'];
		$advance = $arg['advance'];
		$discount = $arg['discount'];
		$advance_payment = $arg['advance_payment'];
		$or_no = $arg['or_no'];
		$user = $this->session->userdata('id');
		$penalty = $arg['penalty'];

		$payment_no = $this->payment_no();

		$insert = array(
				'trans_no' => $payment_no,
				'trans_date' => $arg['trans_date'],
				'customer_id' => $arg['customer_id'],
				'customer_name' => $arg['customer_name'],
				'address' => $arg['address'],
				'total_amount' => $arg['total'],
				'total_amount_paid' => $arg['total_amount_paid'],
				'total_discount' => $arg['discount'],
				'or_no' => $arg['or_no'],
				'mode' => 'PAYMENT',
				'particulars' => $arg['particulars'],
				'branch_id' => $arg['zone_id'],
				'prepared_by' => $user,
				'advance' => $advance,
				'acct_no' => $arg['reference_no'],
				'batchId' => $batchId ,
				'penalty' => $penalty,
				'curr_yr' => $arg['curr_yr'],
				'prev_yr' => $arg['prev_yr'],
				'others' => $arg['others']
			);
		$this->db->insert('payment_main',$insert);

		$id = $this->db->insert_id();

		$sql = "UPDATE setup_orno SET status = 'USED' WHERE or_no = '{$or_no}'";
		$this->db->query($sql);

		foreach($data as $row){
			 $amount = str_replace(',','',$row['amount']);
			$paid = $row['paid'] ;
			$reading_id = $row['reading_id'];
			$trans_date =  date('Y-m-d',strtotime($row['trans_date']));
			$type = $row['typ'];

			$insert = array(
					'payment_id' => $id,
					'payment_date' => $arg['trans_date'],
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'address' => $arg['address'],
					'meter_reading_id' => $row['reading_id'],
					'meter_reading_date' => $trans_date,
					'amount' => str_replace(',','',$row['amount']),
					'or_no' => $arg['or_no'],
					'type' => $type,
					'batchId' => $batchId ,
					'particulars' => $row['particulars'],
					'trans_type' => $row['trans_type'],
					'payment_account_id' => $row['id'],
					'mode' => 'PAYMENT'
				);
			$this->db->insert('payment_details',$insert);
		} 
		
		return $id;
	}

	//save cashiering
	public function save_cashiering($arg){
		$item_details = $arg['item_details'];
		$cashiering_details = $arg['cashiering_details'];
		/*$journal_details = $arg['journal_details'];*/
		$total_amount = $arg['total_amount'];
		$customer_id = $arg['customer_id'];
		$or_no = $arg['or_no'];
		$user = $this->session->userdata('id');

		$cashier_no = $this->cashier_no();

		$insert = array(
				'trans_no' => $cashier_no,
				'trans_date' => $arg['trans_date'],
				'customer_id' => $arg['customer_id'],
				'customer_name' => $arg['customer_name'],
				'address' => $arg['address'],
				'total_amount' => $arg['total_amount'],
				'or_no' => $arg['or_no'],
				'particulars' => $arg['particulars'],
				'prepared_by' => $user,
				'branch_id' => $this->session->userdata('project_code'),
				// 'total_amount_paid' => $arg['amount_paid']
			);
		$this->db->insert('cashiering_main',$insert);

		$id = $this->db->insert_id();

		$sql = "UPDATE setup_orno SET status = 'USED' WHERE or_no = '{$or_no}'";
		$this->db->query($sql);

		foreach($cashiering_details as $row){
			$amount = str_replace(',','',$row['amount']);
			$current = str_replace(',','',$row['current']);
			$acy = str_replace(',','',$row['acy']);
			$apy = str_replace(',','',$row['apy']);
			$penalty = str_replace(',','',$row['penalty']);
			$rebates = str_replace(',','',$row['rebates']);
			$due = str_replace(',','',$row['due']);
			$deposit = str_replace(',','',$row['deposit']);
			$sundries = str_replace(',','',$row['sundries']);

			$insert = array(
					'cashiering_id' => $id,
					'cashiering_date' => $arg['trans_date'],
					'customer_id' => $arg['customer_id'],
					'customer_name' => $arg['customer_name'],
					'address' => $arg['address'],
					'or_no' => $arg['or_no'],
					'amount' => $amount,
					'current' => $current,
					'acy' => $acy,
					'apy' => $apy,
					'penalty' => $penalty,
					'rebates' => $rebates,
					'due' => $due,
					'deposit' => $deposit,
					'sundries' => $sundries,
					'account_id' => $row['account_id'],
					'account_code' => $row['account_code'],
					'account_name' => $row['account_title'],
					'subsidiary_id' => $row['subsidiary_id'],
					'subsidiary_name' => $row['subsidiary']
				);
			$this->db->insert('cashiering_details',$insert);
		}

		if(!empty($item_details)){
			foreach($item_details as $row){
				$amount = str_replace(',','',$row['amount']);

				$insert = array(
						'cashiering_id' => $id,
						'payment_account_id' => $row['payment_account_id'],
						'payment_account_name' => $row['particulars'],
						'amount' => $amount
				);
				$this->db->insert('cashiering_item_details',$insert);
			}
		}

		if(!empty($cashiering_details)){
			foreach($cashiering_details as $row){
				$debit_amount = "0";
				$credit_amount = "0";

				if($row['def'] == 'DEBIT'){
					$debit_amount = str_replace(',','',$row['amount']);
				}else{
					$credit_amount = str_replace(',','',$row['amount']);
				}

				$insert = array(
						'cashiering_id' => $id,
						'account_code' => $row['account_code'],
						'account_id' => $row['account_id'],
						'account_title' => $row['account_title'],
						'debit' => $debit_amount,
						'credit' => $credit_amount,
						'subsidiary_id' => $row['subsidiary_id'],
						'subsidiary_name' => $row['subsidiary']
				);
				$this->db->insert('cashiering_journal_details',$insert);
			}

			foreach($cashiering_details as $row){
				$debit_amount = "0";
				$credit_amount = "0";

				if($row['def'] == 'DEBIT'){
					$debit_amount = str_replace(',','',$row['amount']);
				}else{
					$credit_amount = str_replace(',','',$row['amount']);
				}

				$insert = array(
						'account_code' => $row['account_code'],
						'account_id' => $row['account_id'],
						'account_name' => $row['account_title'],
						'debit' => $debit_amount,
						'credit' => $credit_amount,
						'subsidiary_id' => $row['subsidiary_id'],
						'subsidiary_code' => '',
						'subsidiary_name' => $row['subsidiary'],
						'type' => 'CASHIERING',
						'trans_id' => $id,
						'trans_date' => $arg['trans_date'],
						'cash_flow' => $arg['cash_flow'],
						'project_id' => $this->session->userdata('project_code')
				);
				$this->db->insert('transaction_entries',$insert);
			}
		}

		return $id;
	}

	//payment list
	public function get_payment_list($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$user = $this->session->userdata('id');

		// $sql = "SELECT * FROM payment_main WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'";
		 
		 $sql = "SELECT * FROM ledger WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}' and credit!=0 and trans_status='Active'";
		// $sql = "SELECT * FROM payment_main WHERE prepared_by = '{$user}' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//cashiering list
	public function get_cashiering_list($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];
		$user = $this->session->userdata('id');

		$sql = "SELECT * FROM cashiering_main WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'";
		// $sql = "SELECT * FROM cashiering_main WHERE prepared_by = '{$user}' AND trans_date BETWEEN '{$datefrom}' AND '{$dateto}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	//delete payment
	public function delete($id){
		$update = array(
					'status' => 'CANCELLED'
			);
		$this->db->where('id',$id);
		$this->db->update('payment_main',$update);

		// $update = array(
		// 		'status' => 'CANCELLED'
		// );
		// $this->db->where('payment_id',$id);
		// $this->db->update('payment_details',$update);

		$today = date('Y-m-d');

		// $sql = "DELETE FROM ledger WHERE trans_id = '{$id}' AND trans_type IN ('PAYMENT DISCOUNT','PAYMENT BILLING','ADVANCE','PAYMENT ACCOUNTS') AND trans_date = '{$today}'";
		// $this->db->query($sql);

		// $sql = "DELETE FROM customer_ledger WHERE trans_id = '{$id}' AND type = 'STAGGARD' AND trans_date = '{$today}'";
		// $this->db->query($sql);

		// $this->db->select('*');
		// $this->db->from('payment_main');
		// $this->db->where('id',$id);
		// $result = $this->db->get();
		

		$this->db->select('*');
		$this->db->from('payment_details');
		$this->db->where('payment_id',$id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$reading_id = $row['meter_reading_id'];
			$customer_id = $row['customer_id'];
			$amount_paid = $row['amount'];
			$trans_type = $row['trans_type'];
			$payment_account_id = $row['payment_account_id'];

			if($trans_type == 'BILLING'){
				$sql = "UPDATE ledger SET trans_balance = '{$amount_paid}', trans_status = 'UNPAID' WHERE customer_id = '{$customer_id}' AND trans_id = '{$reading_id}'";
				$this->db->query($sql);

				$sql = "DELETE FROM ledger WHERE trans_id = '{$id}' AND trans_type IN ('PAYMENT DISCOUNT','PAYMENT BILLING', 'ADVANCE') AND customer_id = '{$customer_id}'";
				$this->db->query($sql);
			}else{
				$sql = "UPDATE ledger SET trans_balance = trans_balance + '{$amount_paid}',balance = balance + '{$amount_paid}' WHERE trans_id = '{$reading_id}' AND customer_id = '{$customer_id}'";
				$this->db->query($sql);

				/*$sql = "UPDATE customer_ledger SET trans_balance = $amount_paid, trans_status = 'UNPAID' WHERE id = '{$payment_account_id}' AND customer_id = '{$customer_id}'";
				$this->db->query($sql);

				$sql = "DELETE FROM customer_ledger WHERE trans_id = '{$id}' AND customer_id = '{$customer_id}'";
				$this->db->query($sql);*/
			}
		}

		return true;
	}

	//get billing customer
	public function get_billing_customer($customer_id){
		$today = date('Y-m-d');

		$sql = "SELECT
					id,
					trans_id,
					due_date,
					(SELECT COUNT(*) FROM ledger WHERE customer_id = '{$customer_id}' AND trans_type IN ('BILLING','PAYMENT') AND trans_status = 'PARTIAL') 'count_billing_balance',
					trans_type,
					trans_no,
					trans_date,
					trans_balance,
					type,
					particulars,
					customer_id,
					(SELECT account_no FROM setup_application_installation WHERE id = customer_id) AS 'account_no',
					staggard_type
				FROM ledger
				WHERE customer_id = '{$customer_id}'
				AND trans_balance > '0'
				AND trans_date <= '{$today}'
				AND trans_type IN ('BILLING','ACCOUNTS','ADJUSTMENT','PENALTY','PROMISSORY')";

		/*$sql = "SELECT
					id,
					trans_id,
					due_date,
					count_billing_balance,
					trans_type,
					trans_no,
					trans_date,
					trans_balance,
					type,
					particulars,
					customer_id,
					account_no,
					staggard_type
				FROM (SELECT
						b.id,
						b.trans_id,
						b.due_date,
						b.count_billing_balance,
						b.trans_type,
						b.trans_no,
						b.trans_date,
						b.trans_balance,
						b.type,
						b.particulars,
						b.customer_id,
						b.account_no,
						b.staggard_type
					FROM (SELECT
								id,
								trans_id,
								due_date,
								(SELECT COUNT(*) FROM ledger WHERE customer_id = '{$customer_id}' AND trans_type IN ('BILLING','PAYMENT') AND trans_status = 'PARTIAL') 'count_billing_balance',
								trans_type,
								trans_no,
								trans_date,
								trans_balance,
								type,
								particulars,
								customer_id,
								(SELECT account_no FROM setup_application_installation WHERE id = customer_id) AS 'account_no',
								staggard_type
						FROM ledger
						WHERE customer_id = '{$customer_id}'
						AND trans_balance > '0'
						AND trans_date <= '{$today}'
						AND trans_type IN ('BILLING','ACCOUNTS','ADJUSTMENT','PENALTY','PROMISSORY')) b

					UNION
					
					SELECT
						id,
						trans_id,
						due_date,
						count_billing_balance,
						trans_type,
						trans_no,
						trans_date,
						trans_balance,
						type,
						particulars,
						customer_id,
						account_no,
						staggard_type
					FROM (SELECT
							c.id,
							c.trans_id,
							c.due_date,
							c.count_billing_balance,
							c.trans_type,
							c.trans_no,
							c.trans_date,
							c.trans_balance,
							c.type,
							c.particulars,
							c.customer_id,
							c.account_no,
							c.staggard_type
						FROM (SELECT
								id,
								trans_id,
								trans_date 'due_date',
								'0' AS 'count_billing_balance',
								trans_type,
								trans_no,
								trans_date,
								trans_balance,
								type,
								particulars,
								customer_id,
								(SELECT account_no FROM setup_application_installation WHERE id = customer_id) AS 'account_no',
								(SELECT staggard_type FROM ledger WHERE customer_ledger.customer_id = ledger.customer_id AND customer_ledger.trans_id = ledger.trans_id AND customer_ledger.trans_type = ledger.trans_type) 'staggard_type'
							FROM customer_ledger
							WHERE customer_id = '{$customer_id}'
							AND trans_balance > '0'
							GROUP BY trans_type) c
					) d
				) a ORDER BY trans_date DESC";*/
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_customer_arrears($customer_id){
		$sql = "SELECT
					customer_id,
					(SUM(debit) - SUM(credit)) 'arrears'
				FROM ledger
				WHERE customer_id = '{$customer_id}'
				GROUP BY customer_id";
		$result = $this->db->query($sql);

		if($result->num_rows()  > 0){
			foreach($result->result_array() as $row){
				return $row['arrears'];
			}
		}else{
			$arrears = 0;
			return $arrears;
		}
	}

	public function get_payment_account(){
		$this->db->select('*');
		$this->db->from('payment_accounts');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_setup($arg){
		$insert = array(
				'payment_account' => $arg['payment_account'],
				'account_id' => $arg['account_id'],
				'account_code' => $arg['account_code'],
				'amount' => $arg['amount']
		);
		$this->db->insert('payment_accounts',$insert);

		return true;
	}

	public function get_payment_account_id($arg){
		$this->db->select('*');
		$this->db->from('payment_accounts');
		$this->db->where('id',$arg['id']);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function update_setup($arg){
		$update = array(
				'payment_account' => $arg['payment_account'],
				'account_id' => $arg['account_id'],
				'account_code' => $arg['account_code'],
				'amount' => $arg['amount']
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('payment_accounts',$update);

		return true;
	}

	public function delete_setup($arg){
		$update = array(
					'status' => 'INACTIVE'
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('payment_accounts',$update);

		return true;
	}

	public function get_accounts($where){
		$sql = "SELECT
					*
				FROM payment_accounts
				WHERE status = 'ACTIVE'
		        {$where}";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_discount($customer_id){
		$this->db->select('*');
		$this->db->from('setup_application_installation_discount_details');
		$this->db->where('app_id',$customer_id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
	
	//insert payment to ledger (full payment or advance payment)
	public function insert_ledger($arg,$payment_no,$id){
		$data = $arg['data'];
		$data1 = $arg['data1'];
		$total_amount = $arg['total_amount'];
		$amount_paid = $arg['total_amount_paid'];
		$customer_id = $arg['customer_id'];
		$advance = $arg['advance'];
		$discount = $arg['discount'];
		$advance_payment = $arg['advance_payment'];
		//$penalty = $arg['penalty'];

		//insert to ledger
		foreach($data as $row_data){
			$trans_type = $row_data['trans_type'];
			$amt = str_replace(',','',$row_data['amount']);
			$disc = str_replace(',','',$row_data['disc']);

			if($trans_type == 'PENALTY'){
				$this->db->select('balance');
				$this->db->from('ledger');
				$this->db->where('customer_id',$arg['customer_id']);
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$q = $this->db->get();

				foreach($q->result_array() as $r){
					$balance = round($r['balance'] - $amt,2);

					$insert = array(
							'trans_no' =>  $payment_no,
							'trans_date' => $arg['trans_date'],
							'trans_id' => $id,
							'customer_id' => $arg['customer_id'],
							'customer_name' => $arg['customer_name'],
							'particulars' => 'PAYMENT PENALTY'.'('.$row_data['trans_no'].')',
							'credit' => $amt,
							'balance' => $balance,
							'trans_type' => 'PAYMENT PENALTY',
							'trans_balance' => '0',
							'or_no' => $arg['or_no'],
							'user_id' => $this->session->userdata('id'),
							'user' => $this->session->userdata('fullname'),
							'acct_no' => $arg['reference_no']
					);
					$this->db->insert('ledger',$insert);
				}
			}else if($trans_type == 'PROMISSORY'){
				$this->db->select('balance');
				$this->db->from('ledger');
				$this->db->where('customer_id',$arg['customer_id']);
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$q = $this->db->get();

				foreach($q->result_array() as $r){
					$balance = round($r['balance'] - $amt,2);

					$insert = array(
							'trans_no' =>  $payment_no,
							'trans_date' => $arg['trans_date'],
							'trans_id' => $id,
							'customer_id' => $arg['customer_id'],
							'customer_name' => $arg['customer_name'],
							'particulars' => 'PAYMENT PROMISSORY'.'('.$row_data['trans_no'].')',
							'credit' => $amt,
							'balance' => $balance,
							'trans_type' => 'PAYMENT PROMISSORY',
							'trans_balance' => '0',
							'or_no' => $arg['or_no'],
							'user_id' => $this->session->userdata('id'),
							'user' => $this->session->userdata('fullname'),
							'acct_no' => $arg['reference_no']
					);
					$this->db->insert('ledger',$insert);
				}
			}else if($trans_type == 'BILLING'){
				if($discount > 0 && $trans_type == 'BILLING'){
					//insert to ledger
					$this->db->select('balance');
					$this->db->from('ledger');
					$this->db->where('customer_id',$arg['customer_id']);
					//$this->db->where("trans_type NOT IN ('APPLICATION','PAYMENT APPLICATION','ACCOUNTS','PAYMENT ACCOUNTS','PROMISSORY','PAYMENT PROMISSORY','PENALTY','CHANGE')");
					$this->db->order_by('id','DESC');
					$this->db->limit(1);
					$query = $this->db->get();

					if($query->num_rows() > 0){
						foreach($query->result_array() as $row){
							$balance = $row['balance'] - $disc;

							//early discount
							$insert = array(
									'trans_no' =>  $payment_no,
									'trans_date' => $arg['trans_date'],
									'trans_id' => $id,
									'customer_id' => $arg['customer_id'],
									'customer_name' => $arg['customer_name'],
									'particulars' => 'DISCOUNT 5% EARLY PAYMENT',
									'credit' => $disc,
									'debit' => '0',
									'balance' => $balance,
									'trans_type' => 'PAYMENT DISCOUNT',
									'trans_balance' => '0',
									'or_no' => $arg['or_no'],
									'user_id' => $this->session->userdata('id'),
									'user' => $this->session->userdata('fullname'),
									'acct_no' => $arg['reference_no']
							);
							$this->db->insert('ledger',$insert);

							//dynamic discount
							$this->db->select('balance');
							$this->db->from('ledger');
							$this->db->where('customer_id',$arg['customer_id']);
							//$this->db->where("trans_type NOT IN ('APPLICATION','PAYMENT APPLICATION','ACCOUNTS','PAYMENT ACCOUNTS','PROMISSORY','PAYMENT PROMISSORY','PENALTY','CHANGE')");
							//$this->db->where('type IS NULL');
							$this->db->order_by('id','DESC');
							$this->db->limit(1);
							$q = $this->db->get();

							if($q->num_rows() > 0){
								foreach($q->result_array() as $r){
									foreach($data1 as $row_data1){
										$discount_name = $row_data1['discount_name'];
										$disc = str_replace(',','',$row_data1['discount_amount']);
										$total_amount = str_replace(',','',$row_data1['total_amount']);
										$balance = $r['balance'] - $disc;

										$insert = array(
												'trans_no' =>  $payment_no,
												'trans_date' => $arg['trans_date'],
												'trans_id' => $id,
												'customer_id' => $arg['customer_id'],
												'customer_name' => $arg['customer_name'],
												'particulars' => 'DISCOUNT 5% '.$discount_name,
												'credit' => $disc,
												'debit' => '0',
												'balance' => $total_amount,
												'trans_type' => 'PAYMENT DISCOUNT',
												'trans_balance' => '0',
												'or_no' => $arg['or_no'],
												'user_id' => $this->session->userdata('id'),
												'user' => $this->session->userdata('fullname'),
												'acct_no' => $arg['reference_no']
										);
										$this->db->insert('ledger',$insert);
									}
								}
							}
						}
					}
				}
				
				//insert to ledger
				$this->db->select('balance');
				$this->db->from('ledger');
				$this->db->where('customer_id',$arg['customer_id']);
				//$this->db->where("trans_type NOT IN ('APPLICATION','PAYMENT APPLICATION','ACCOUNTS','PAYMENT ACCOUNTS','PROMISSORY','PAYMENT PROMISSORY','PENALTY','CHANGE')");
				//$this->db->where('type IS NULL');
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$query = $this->db->get();

				if($query->num_rows() > 0){
					foreach($query->result_array() as $r){
						$amt = $amt - $discount;
						
						$balance = round(($r['balance'] - $amt),2);
						
						$insert = array(
								'trans_no' =>  $payment_no,
								'trans_date' => $arg['trans_date'],
								'trans_id' => $id,
								'customer_id' => $arg['customer_id'],
								'customer_name' => $arg['customer_name'],
								'particulars' => 'PAYMENT '.$row_data['trans_no'],
								'credit' => $amt,
								'debit' => '0',
								'balance' => $balance,
								'trans_type' => 'PAYMENT '.$trans_type,
								'trans_balance' => '0',
								'or_no' => $arg['or_no'],
								'user_id' => $this->session->userdata('id'),
								'user' => $this->session->userdata('fullname'),
								'acct_no' => $arg['reference_no']
						);
						$this->db->insert('ledger',$insert);
					}
				}
			}else if($trans_type == 'ACCOUNTS'){
				//insert to ledger
				$insert = array(
						'trans_no' =>  $payment_no,
						'trans_date' => $arg['trans_date'],
						'trans_id' => $id,
						'customer_id' => $arg['customer_id'],
						'customer_name' => $arg['customer_name'],
						'particulars' => 'PAYMENT '.$row_data['trans_no'],
						'credit' => $amt,
						'balance' => '0',
						'trans_type' => 'PAYMENT ACCOUNTS',
						'trans_balance' => '0',
						'or_no' => $arg['or_no'],
						'user_id' => $this->session->userdata('id'),
						'user' => $this->session->userdata('fullname'),
						'acct_no' => $arg['reference_no']
				);
				$this->db->insert('ledger',$insert);

				//reconnection
				if($row_data['trans_no'] == 'RECONNECTION FEE'){
					$update = array('status' => 'ACTIVE','date_reconnection' => date('Y-m-d'));
					$this->db->where('id',$arg['customer_id']);
					$this->db->update('setup_application_installation',$update);

					$update = array('date_disconnected' => '');
					$this->db->where('id',$arg['customer_id']);
					$this->db->update('setup_application_installation',$update);
				}
			}
		}

		if($advance_payment == 'true'){
			//insert to ledger
			$this->db->select('balance');
			$this->db->from('ledger');
			$this->db->where('customer_id',$arg['customer_id']);
			//$this->db->where("trans_type NOT IN ('APPLICATION','PAYMENT APPLICATION','ACCOUNTS','PAYMENT ACCOUNTS','PROMISSORY','PAYMENT PROMISSORY','PENALTY','CHANGE')");
			//$this->db->where('type IS NULL');
			$this->db->order_by('id','DESC');
			$this->db->limit(1);
			$query = $this->db->get();

			if($query->num_rows() > 0){
				foreach($query->result_array() as $row){
					$balance = $row['balance'] - $advance;

					$insert = array(
							'trans_no' =>  $payment_no,
							'trans_date' => $arg['trans_date'],
							'trans_id' => $id,
							'customer_id' => $arg['customer_id'],
							'customer_name' => $arg['customer_name'],
							'particulars' => 'ADVANCE PAYMENT',
							'credit' => $advance,
							'debit' => '0',
							'balance' => $balance,
							'trans_type' => 'ADVANCE',
							'trans_balance' => '0',
							'or_no' => $arg['or_no'],
							'user_id' => $this->session->userdata('id'),
							'user' => $this->session->userdata('fullname'),
							'acct_no' => $arg['reference_no']
					);
					$this->db->insert('ledger',$insert);
				}
			}

			$advance = abs($advance);
			$customerid = $arg['customer_id'];

			$sql = "UPDATE setup_application_installation SET advance = advance + '{$advance}' WHERE id = '{$customerid}'";
			$this->db->query($sql);
		}

		return true;
	}

	//insert payment to ledger (partial payment)
	public function insert_ledger_partial($arg,$payment_no,$id){
		$data = $arg['data'];
		$data1 = $arg['data1'];
		$total_amount = $arg['total_amount'];
		$amount_paid = $arg['total_amount_paid'];
		$customer_id = $arg['customer_id'];
		$advance = $arg['advance'];
		$discount = $arg['discount'];
		$advance_payment = $arg['advance_payment'];

		//insert to ledger
		foreach($data as $row_data){
			$trans_type = $row_data['trans_type'];
			$amt = str_replace(',','',$row_data['amount']);
			$disc = str_replace(',','',$row_data['disc']);
			$paid = str_replace(',','',$row_data['paid']);

			if($trans_type == 'PENALTY'){
				$this->db->select('balance');
				$this->db->from('ledger');
				$this->db->where('customer_id',$arg['customer_id']);
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$q = $this->db->get();

				foreach($q->result_array() as $r){
					$balance = round($r['balance'] - $paid,2);

					$insert = array(
							'trans_no' =>  $payment_no,
							'trans_date' => $arg['trans_date'],
							'trans_id' => $id,
							'customer_id' => $arg['customer_id'],
							'customer_name' => $arg['customer_name'],
							'particulars' => 'PAYMENT PENALTY'.'('.$row_data['trans_no'].')',
							'debit' => '0',
							'credit' => $paid,
							'balance' => $balance,
							'trans_type' => 'PAYMENT PENALTY',
							'trans_balance' => '0',
							'or_no' => $arg['or_no'],
							'user_id' => $this->session->userdata('id'),
							'user' => $this->session->userdata('fullname'),
							'acct_no' => $arg['reference_no']
					);
					$this->db->insert('ledger',$insert);
				}
			}else if($trans_type == 'PROMISSORY'){
				$this->db->select('balance');
				$this->db->from('ledger');
				$this->db->where('customer_id',$arg['customer_id']);
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$q = $this->db->get();

				foreach($q->result_array() as $r){
					$balance = round($r['balance'] - $paid,2);

					$insert = array(
							'trans_no' =>  $payment_no,
							'trans_date' => $arg['trans_date'],
							'trans_id' => $id,
							'customer_id' => $arg['customer_id'],
							'customer_name' => $arg['customer_name'],
							'particulars' => 'PAYMENT PROMISSORY'.'('.$row_data['trans_no'].')',
							'debit' => '0',
							'credit' => $paid,
							'balance' => $balance,
							'trans_type' => 'PAYMENT PROMISSORY',
							'trans_balance' => '0',
							'or_no' => $arg['or_no'],
							'user_id' => $this->session->userdata('id'),
							'user' => $this->session->userdata('fullname'),
							'acct_no' => $arg['reference_no']
					);
					$this->db->insert('ledger',$insert);
				}
			}else if($trans_type == 'BILLING'){
				//insert to ledger
				$this->db->select('balance');
				$this->db->from('ledger');
				$this->db->where('customer_id',$arg['customer_id']);
				//$this->db->where("trans_type NOT IN ('APPLICATION','PAYMENT APPLICATION','ACCOUNTS','PAYMENT ACCOUNTS','PROMISSORY','PAYMENT PROMISSORY','PENALTY','CHANGE')");
				$this->db->order_by('id','DESC');
				$this->db->limit(1);
				$query = $this->db->get();

				if($query->num_rows() > 0){
					foreach($query->result_array() as $r){
						$balance = round(($r['balance'] - $paid),2);
						
						$insert = array(
								'trans_no' =>  $payment_no,
								'trans_date' => $arg['trans_date'],
								'trans_id' => $id,
								'customer_id' => $arg['customer_id'],
								'customer_name' => $arg['customer_name'],
								'particulars' => 'PAYMENT '.$row_data['trans_no'],
								'credit' => $paid,
								'debit' => '0',
								'balance' => $balance,
								'trans_type' => 'PAYMENT '.$trans_type,
								'trans_balance' => '0',
								'or_no' => $arg['or_no'],
								'user_id' => $this->session->userdata('id'),
								'user' => $this->session->userdata('fullname'),
								'acct_no' => $arg['reference_no']
						);
						$this->db->insert('ledger',$insert);
					}
				}
			}else if($trans_type == 'ACCOUNTS'){
				//insert to ledger
				$insert = array(
						'trans_no' =>  $payment_no,
						'trans_date' => $arg['trans_date'],
						'trans_id' => $id,
						'customer_id' => $arg['customer_id'],
						'customer_name' => $arg['customer_name'],
						'particulars' => 'PAYMENT '.$row_data['particulars'],
						'credit' => $paid,
						'balance' => '0',
						'trans_type' => 'PAYMENT ACCOUNTS',
						'trans_balance' => '0',
						'or_no' => $arg['or_no'],
						'user_id' => $this->session->userdata('id'),
						'user' => $this->session->userdata('fullname'),
						'acct_no' => $arg['reference_no']
				);
				$this->db->insert('ledger',$insert);

				//reconnection
				if($row_data['particulars'] == 'RECONNECTION FEE'){
					$update = array('status' => 'ACTIVE','date_reconnection' => date('Y-m-d'));
					$this->db->where('id',$arg['customer_id']);
					$this->db->update('setup_application_installation',$update);

					$update = array('date_disconnected' => '');
					$this->db->where('id',$arg['customer_id']);
					$this->db->update('setup_application_installation',$update);
				}
			}
		}

		return true;
	}

	public function insert_customer_ledger($arg,$payment_no,$id){
		$data = $arg['data'];
		$data1 = $arg['data1'];
		$total_amount = $arg['total_amount'];
		$amount_paid = $arg['total_amount_paid'];
		$customer_id = $arg['customer_id'];
		$advance = $arg['advance'];
		$discount = $arg['discount'];
		$advance_payment = $arg['advance_payment'];

		//insert to customer ledger
		foreach($data as $row_data){
			$trans_type = $row_data['trans_type'];
			$amt = str_replace(',','',$row_data['amount']);
			$disc = str_replace(',','',$row_data['disc']);
			$type = $row_data['type'];

			if($type == 'STAGGARD'){
				//insert to customer_ledger
				$insert = array(
						'trans_no' =>  $payment_no,
						'trans_date' => $arg['trans_date'],
						'trans_id' => $id,
						'customer_id' => $arg['customer_id'],
						'customer_name' => $arg['customer_name'],
						'particulars' => 'PAYMENT '.$row_data['trans_no'],
						'credit' => $amt,
						'debit' => '0',
						'reading_date' => '',
						'balance' => '0',
						'penalty_date' => '',
						'disconnection_date' => '',
						'user' => $this->session->userdata('fullname'),
						'trans_type' => 'PAYMENT '.$trans_type,
						'trans_balance' => '0',
						'trans_status' => 'PAID',
						'type' => 'STAGGARD'
				);
				$this->db->insert('customer_ledger',$insert);
			}
		}

		return true;
	}

	public function insert_customer_ledger_partial($arg,$payment_no,$id){
		$data = $arg['data'];
		$data1 = $arg['data1'];
		$total_amount = $arg['total_amount'];
		$amount_paid = $arg['total_amount_paid'];
		$customer_id = $arg['customer_id'];
		$advance = $arg['advance'];
		$discount = $arg['discount'];
		$advance_payment = $arg['advance_payment'];

		//insert to customer ledger
		foreach($data as $row_data){
			$trans_type = $row_data['trans_type'];
			$amt = str_replace(',','',$row_data['amount']);
			$disc = str_replace(',','',$row_data['disc']);
			$type = $row_data['type'];

			if($type == 'STAGGARD'){
				//insert to customer_ledger
				$insert = array(
						'trans_no' =>  $payment_no,
						'trans_date' => $arg['trans_date'],
						'trans_id' => $id,
						'customer_id' => $arg['customer_id'],
						'customer_name' => $arg['customer_name'],
						'particulars' => 'PAYMENT '.$row_data['trans_no'],
						'credit' => $amt,
						'debit' => '0',
						'reading_date' => '',
						'balance' => '0',
						'penalty_date' => '',
						'disconnection_date' => '',
						'user' => $this->session->userdata('fullname'),
						'trans_type' => 'PAYMENT '.$trans_type,
						'trans_balance' => '0',
						'trans_status' => 'PAID',
						'type' => 'STAGGARD'
				);
				$this->db->insert('customer_ledger',$insert);
			}
		}

		return true;
	}

	public function get_ref_no($where){
		$datem = date('Y-m-d');

		$sql = "SELECT
					*,(SELECT id FROM setup_meter_brand WHERE mtr_brand = brand_code) 'brand',
					(SELECT current_reading FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND posted = 'POSTED' AND meter_reading.customer_id = setup_application_installation.id ORDER BY trans_date DESC LIMIT 1) 'prev_reading'
				FROM setup_application_installation
				WHERE status IN ('ACTIVE','DISCONNECTED','INSTALLED')
				{$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_acct_no($where){
		$datem = date('Y-m-d');

		$sql = "SELECT
					*,(SELECT id FROM setup_meter_brand WHERE mtr_brand = brand_code) 'brand',
					(SELECT current_reading FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND posted = 'POSTED' AND meter_reading.customer_id = setup_application_installation.id ORDER BY trans_date DESC LIMIT 1) 'prev_reading'
				FROM setup_application_installation
				WHERE status IN ('ACTIVE','DISCONNECTED','INSTALLED')
				{$where}";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_acct_name($where){
		$datem = date('Y-m-d');

		$sql = "SELECT
					*,(SELECT id FROM setup_meter_brand WHERE mtr_brand = brand_code) 'brand',
					IFNULL((SELECT current_reading FROM meter_reading WHERE meter_reading.status = 'ACTIVE' AND posted = 'POSTED' AND meter_reading.customer_id = setup_application_installation.id ORDER BY trans_date DESC LIMIT 1),0) 'prev_reading'
				FROM setup_application_installation
				 WHERE status IN ('ACTIVE','DISCONNECTED','INSTALLED')
			   {$where}
				";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function check_orno($or_no){
		$user = $this->session->userdata('id');

		$this->db->select('*');
		$this->db->from('payment_main');
		$this->db->where('or_no',$or_no);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return 'USED';
		}
	}

	public function get_orno(){
		$user_id = $this->session->userdata('id');

		$sql = "SELECT id, (or_no + 1) 'or_no' FROM payment_main WHERE prepared_by = '{$user_id}' 
				UNION
				SELECT id, (or_no + 1) 'or_no' FROM cashiering_main WHERE prepared_by = '{$user_id}' 
				ORDER BY or_no DESC LIMIT 1";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_max_orno($arg){
		$date = $arg['daily'];
		$user = $arg['teller'];

		$where = ($user == '0')? '':" AND prepared_by = '{$user}'";

		$sql = "SELECT max(or_no) 'from' FROM payment_main WHERE trans_date = '$date' {$where}";
		$result = $this->db->query($sql);

		foreach($result->result_array() as $row){
			return $row['from'];
		}
	}

	public function get_min_orno($arg){
		$date = $arg['daily'];
		$user = $arg['teller'];

		$where = ($user == '0')? '':" AND prepared_by = '{$user}'";

		$sql = "SELECT min(or_no) 'to' FROM payment_main WHERE trans_date = '$date' {$where}";
		$result = $this->db->query($sql);

		foreach($result->result_array() as $row){
			return $row['to'];
		}
	}

	public function get_daily_collection($datefrom,$dateto){
		$sql = "SELECT 
					or_no,
					customer_name 'payor',
					particulars 'explanation',
					total_amount_paid 'amount',
					IF(customer_id <> '0',(SELECT SUM(amount) FROM payment_details WHERE payment_details.customer_id = pd.customer_id AND meter_reading_date BETWEEN '{$datefrom}' AND '{$dateto}' AND payment_details.type = 'CURRENT' AND status ='ACTIVE' AND mode = 'PAYMENT'),(SELECT SUM(amount) FROM payment_details WHERE customer_id = '0' AND payment_details.or_no = pd.or_no AND payment_date BETWEEN '{$datefrom}' AND '{$dateto}' AND status = 'ACTIVE' AND mode = 'CASHIERING')) 'current',
					IF(customer_id <> '0',(SELECT SUM(amount) FROM payment_details WHERE payment_details.customer_id = pd.customer_id AND YEAR(meter_reading_date) = YEAR('{$datefrom}') AND payment_details.type = 'ARREAR' AND status ='ACTIVE' AND mode = 'PAYMENT'),'0') 'current_arrear',
					IF(customer_id <> '0',(SELECT SUM(amount) FROM payment_details WHERE payment_details.customer_id = pd.customer_id AND YEAR(meter_reading_date) < YEAR('{$datefrom}') AND payment_details.type = 'ARREAR' AND status ='ACTIVE' AND mode = 'PAYMENT'),'0') 'previous_arrear',
					IF(customer_id <> '0',(SELECT SUM(debit) FROM ledger WHERE customer_id = pd.customer_id AND MONTH(trans_date) BETWEEN MONTH('{$datefrom}') AND MONTH('{$dateto}') AND trans_type = 'PENALTY'),'0') 'penalty',
					IF(customer_id <> '0',(SELECT SUM(total_discount) FROM payment_main WHERE payment_main.customer_id = pd.customer_id AND payment_main.trans_date BETWEEN '{$datefrom}' AND '{$dateto}' AND status ='ACTIVE'),'0') 'discount',
					IF(customer_id <> '0',(SELECT SUM(credit) FROM ledger WHERE customer_id = pd.customer_id AND MONTH(trans_date) BETWEEN MONTH('{$datefrom}') AND MONTH('{$dateto}') AND trans_type IN ('ADVANCE','ADJUSTMENT')),'0') 'advadj'
				FROM payment_main pd
				WHERE pd.trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND pd.status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_main_cashiering_id($id){
		$sql = "SELECT
					pm.*,
					(SELECT account_no FROM setup_application_installation sai WHERE pm.customer_id = sai.id) AS 'account_no',
					(SELECT acct_no FROM setup_application_installation sai WHERE pm.customer_id = sai.id) AS 'acct_no'
				FROM cashiering_main pm 
				WHERE pm.id = '{$id}'";

		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_detail_cashiering_id($id){
		$this->db->select('*');
		$this->db->from('cashiering_details');
		$this->db->where('cashiering_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_item_detail_cashiering_id($id){
		$this->db->select('*');
		$this->db->from('cashiering_item_details');
		$this->db->where('cashiering_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_main_id($id){
		$sql = "SELECT
					pm.*,
					(SELECT account_no FROM setup_application_installation sai WHERE pm.customer_id = sai.id) AS 'account_no',
					(SELECT acct_no FROM setup_application_installation sai WHERE pm.customer_id = sai.id) AS 'acct_no'
				FROM payment_main pm 
				WHERE pm.id = '{$id}'";

		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_detail_id($id){
		$this->db->select('*');
		$this->db->from('payment_details');
		$this->db->where('payment_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_item_detail_id($id){
		$this->db->select('*');
		$this->db->from('payment_item_details');
		$this->db->where('payment_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_monthly_collection_byzone($month){
		$sql = "SELECT 
					(SELECT zone_id FROM setup_application_installation sai WHERE sai.id = pm.customer_id) AS 'zone_id',
					SUM(total_amount) AS 'payment',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) = MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) = MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'current',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) < MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) < MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'cur_yr',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE YEAR(pd.payment_date) < YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE YEAR(pd.payment_date) < YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'prev_yr',
					IF(pm.`customer_id` <> 0, (SELECT SUM(debit) FROM ledger WHERE MONTH(ledger.`trans_date`) = MONTH('{$month}') AND YEAR(ledger.`trans_date`) = YEAR('{$month}') AND ledger.`trans_type` = 'PENALTY'),'0') AS 'penalty',
					SUM(total_discount) AS 'discount',
					IF(pm.`customer_id` <> 0, (SELECT SUM(credit) FROM ledger WHERE MONTH(ledger.`trans_date`) = MONTH('{$month}') AND YEAR(ledger.`trans_date`) = YEAR('{$month}') AND ledger.`trans_type` IN ('ADVANCE','ADJUSTMENT')),'0') AS 'advances',
					IF(pm.`mode` = 'PAYMENT', COUNT(pm.id),'0') AS 'bills_coll'
				FROM payment_main pm 
				WHERE MONTH(pm.`trans_date`) = MONTH('{$month}') AND YEAR(pm.`trans_date`) = YEAR('{$month}') AND pm.`status` = 'ACTIVE'
				GROUP BY zone_id";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
	public function get_monthly_collection_byteller($month){
		$sql = "SELECT 
					(SELECT user_fullname FROM setup_users WHERE setup_users.id = pm.prepared_by) AS 'teller',
					SUM(total_amount) AS 'payment',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) = MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) = MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'current',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) < MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) < MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'cur_yr',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE YEAR(pd.payment_date) < YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE YEAR(pd.payment_date) < YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'prev_yr',
					IF(pm.`customer_id` <> 0, (SELECT SUM(debit) FROM ledger WHERE MONTH(ledger.`trans_date`) = MONTH('{$month}') AND YEAR(ledger.`trans_date`) = YEAR('{$month}') AND ledger.`trans_type` = 'PENALTY'),'0') AS 'penalty',
					SUM(total_discount) AS 'discount',
					IF(pm.`customer_id` <> 0, (SELECT SUM(credit) FROM ledger WHERE MONTH(ledger.`trans_date`) = MONTH('{$month}') AND YEAR(ledger.`trans_date`) = YEAR('{$month}') AND ledger.`trans_type` IN ('ADVANCE','ADJUSTMENT')),'0') AS 'advances',
					IF(pm.`mode` = 'PAYMENT', COUNT(pm.id),'0') AS 'bills_coll'
				FROM payment_main pm 
				WHERE MONTH(pm.`trans_date`) = MONTH('{$month}') AND YEAR(pm.`trans_date`) = YEAR('{$month}') AND pm.`status` = 'ACTIVE'
				GROUP BY teller";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_monthly_collection_bydate($month){
		$sql = "SELECT 
					DAY(pm.trans_date) AS 'day',
					SUM(total_amount) AS 'payment',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) = MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) = MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'current',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) < MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE MONTH(pd.payment_date) < MONTH('{$month}') AND YEAR(pd.payment_date) = YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'cur_yr',
					IF(pm.customer_id <> 0, (SELECT SUM(amount) FROM payment_details pd WHERE YEAR(pd.payment_date) < YEAR('{$month}') AND pd.type = 'CURRENT' AND pd.mode = 'PAYMENT'), (SELECT SUM(amount) FROM payment_details pd WHERE YEAR(pd.payment_date) < YEAR('{$month}') AND pd.mode = 'CASHIERING')) AS 'prev_yr',
					IF(pm.`customer_id` <> 0, (SELECT SUM(debit) FROM ledger WHERE MONTH(ledger.`trans_date`) = MONTH('{$month}') AND YEAR(ledger.`trans_date`) = YEAR('{$month}') AND ledger.`trans_type` = 'PENALTY'),'0') AS 'penalty',
					SUM(total_discount) AS 'discount',
					IF(pm.`customer_id` <> 0, (SELECT SUM(credit) FROM ledger WHERE MONTH(ledger.`trans_date`) = MONTH('{$month}') AND YEAR(ledger.`trans_date`) = YEAR('{$month}') AND ledger.`trans_type` IN ('ADVANCE','ADJUSTMENT')),'0') AS 'advances',
					IF(pm.`mode` = 'PAYMENT', COUNT(pm.id),'0') AS 'bills_coll'
				FROM payment_main pm 
				WHERE MONTH(pm.`trans_date`) = MONTH('{$month}') AND YEAR(pm.`trans_date`) = YEAR('{$month}') AND pm.`status` = 'ACTIVE'
				GROUP BY day";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_daily_report($arg){
		$daily = $arg['daily'];
		$teller = $arg['teller'];

		$where = ($teller == 0)? '':"AND user_id = '{$teller}'";

		$sql = "SELECT 
					*,
					(SUM(credit)) 'amount_paid',
					(SELECT account_no FROM setup_application_installation WHERE setup_application_installation.id = ledger.customer_id) 'account_no'
				FROM ledger
				WHERE trans_date = '{$daily}'
				AND trans_type = 'PAYMENT BILLING'
				{$where}
				GROUP BY customer_id
				ORDER BY or_no ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_ending_balance_report($daily){
		$sql = "SELECT
					*,
					(SELECT  sum(debit-credit)  'balance' FROM ledger WHERE aa.id = ledger.customer_id  AND ledger.trans_date <= '{$daily}' ) 'arrears',
					(SELECT  sum(debit-credit) FROM ledger WHERE aa.id = ledger.customer_id   AND ledger.trans_date <= '{$daily}' group by customer_id) 'staggard'
				FROM setup_application_installation aa
				#WHERE status = 'ACTIVE'
				"; 
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
		 return $result->result_array();
		}

	}

	public function get_payment_tellers($id){
		$sql = "SELECT
					*,
					(SELECT user_fullname FROM setup_users WHERE setup_users.id = prepared_by) 'teller_name'
				FROM payment_main
				WHERE status = 'ACTIVE'
				AND prepared_by = '{$id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_next_term($id){
		$sql = "SELECT * FROM customer_ledger WHERE customer_id = '{$id}' AND trans_balance > 0";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_term($term_id){
		$sql = "SELECT * FROM customer_ledger WHERE id = '{$term_id}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_customer_byznacctno($search){
		$sql = "SELECT * FROM setup_application_installation WHERE acct_no LIKE '%{$search}%' AND status IN ('ACTIVE','DISCONNECTED','INACTIVE','INSTALLED')";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_customer_byaccountno($search){
		$sql = "SELECT * FROM setup_application_installation WHERE account_no LIKE '%{$search}%' AND status <> 'REJECTED'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_collection($date){
		$user = $this->session->userdata('id');
		$sql = "SELECT 
				  SUM(a.total_amount + a.w_tax + a.advance + a.curr_yr + a.prev_yr + a.penalty + a.others) 'total_amount_collected',
				  COUNT(DISTINCT or_no) 'total_or' 
				FROM
				  (SELECT 
				    ROUND(total_amount - total_discount, 2) 'total_amount',
				    w_tax,
				    advance,
				    curr_yr,
				    prev_yr,
				    penalty,
				    others,
				    or_no 
				  FROM payment_main 
				  WHERE trans_date = '{$date}'
				  AND prepared_by = '{$user}'
				  AND status = 'ACTIVE') a ";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function remove_penalty($id){
		$sql = "DELETE FROM ledger WHERE id = '{$id}'";
		$result = $this->db->query($sql);

		return true;
	}

	public function get_monthly_transaction($arg){
		$monthly = $arg['monthly'];

		$sql = "SELECT 
					project_location as  'zone_id',
					(SELECT ROUND(SUM(orig_bill_amount),2) FROM meter_reading WHERE meter_reading.zone_id = setup_application_installation.zone_id GROUP BY meter_reading.zone_id) 'water_bill',
					ROUND(SUM(payment_main.penalty),2) 'penalty',
					ROUND(SUM(payment_main.total_discount),2) 'discount',
					ROUND(SUM(payment_main.total_amount),2) 'payment',
					IF(setup_application_installation.is_senior_citizen = 'YES',ROUND(SUM(payment_main.total_amount),2),0.00) 'senior_citizen',
					ROUND(SUM(payment_main.w_tax),2) 'w_tax',
					(SELECT ROUND(SUM(trans_amount)) FROM adjustment WHERE (SELECT zone_id FROM setup_application_installation WHERE adjustment.customer_id = setup_application_installation.id) = setup_application_installation.zone_id) 'adjustment'
				FROM payment_main 
				INNER JOIN setup_application_installation  ON payment_main.customer_id = setup_application_installation.id
				inner join setup_zone on project_name=zone_id
				WHERE MONTH(payment_main.trans_date) = MONTH('{$monthly}') AND YEAR(payment_main.trans_date) = YEAR('{$monthly}')
				GROUP BY setup_application_installation.zone_id";
 
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_mlhuillier_collection($arg){
		$monthly = $arg['monthly'];
		$user = $this->session->userdata('id');

		$sql = "SELECT 
					trans_date, 
					or_no, 
					ROUND(SUM(total_amount_paid),2) 'amount', 
					('TELLER') 'status' 
				FROM payment_main 
				WHERE prepared_by = '{$user}'
				AND (SELECT dept_code FROM setup_users WHERE setup_users.id = payment_main.prepared_by) = 'ML'
				AND MONTH(trans_date) = MONTH('{$monthly}') AND YEAR(trans_date) = YEAR('{$monthly}')
				GROUP BY trans_date
				UNION
				SELECT 
					trans_date, 
					or_no, 
					ROUND(SUM(total_amount),2) 'amount', 
					('CASHIER') 'status' 
				FROM cashiering_main 
				WHERE prepared_by = '{$user}'
				AND (SELECT dept_code FROM setup_users WHERE setup_users.id = cashiering_main.prepared_by) = 'ML'
				AND MONTH(trans_date) = MONTH('{$monthly}') AND YEAR(trans_date) = YEAR('{$monthly}')
				GROUP BY trans_date
				ORDER BY trans_date";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_bayad_center_collection($arg){
		$monthly = $arg['monthly'];
		$user = $this->session->userdata('id');

		$sql = "SELECT 
					trans_date, 
					or_no, 
					ROUND(SUM(total_amount_paid),2) 'amount', 
					('TELLER') 'status' 
				FROM payment_main 
				WHERE (SELECT dept_code FROM setup_users WHERE setup_users.id = payment_main.prepared_by) = 'BC'
				AND MONTH(trans_date) = MONTH('{$monthly}') AND YEAR(trans_date) = YEAR('{$monthly}')
				AND prepared_by = '{$user}'
				GROUP BY trans_date
				UNION
				SELECT 
					trans_date, 
					or_no, 
					ROUND(SUM(total_amount),2) 'amount', 
					('CASHIER') 'status' 
				FROM cashiering_main 
				WHERE (SELECT dept_code FROM setup_users WHERE setup_users.id = cashiering_main.prepared_by) = 'BC' 
				AND MONTH(trans_date) = MONTH('{$monthly}') AND YEAR(trans_date) = YEAR('{$monthly}')
				AND prepared_by = '{$user}'
				GROUP BY trans_date
				ORDER BY trans_date";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function compute($arg){
		$date_from = $arg['date_from'];
		$date_to = $arg['date_to'];

		$sql = "SELECT * FROM payment_main WHERE trans_date BETWEEN '{$date_from}' AND '{$date_to}' AND status = 'ACTIVE'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				$payment_id = $row['id'];
				$payment_date = $row['trans_date'];
				$customer_id = $row['customer_id'];
				$customer_name = $row['customer_name'];
				$payment_discount = $row['total_discount'];
				$payment_trans_no = $row['trans_no'];
				$payment_acct_no = $row['acct_no'];
				$payment_advance = $row['advance'];
				$payment_penalty = $row['penalty'];

				$sql = "SELECT * FROM ledger WHERE customer_id = '{$customer_id}' AND trans_balance > 0 ORDER BY id DESC";
				$result = $this->db->query($sql);

				if($result->num_rows() > 0){

					foreach($result->result_array() as $row1){
						$ledger_id = $row1['id'];
						$balance = $row1['balance'];

						if($payment_discount > 0){
							$balance = $balance - $payment_discount;

							$insert = array(
								'trans_id' => $payment_id,
								'trans_no' => $payment_trans_no,
								'trans_date' => $payment_date,
								'trans_type' => 'PAYMENT DISCOUNT',
								'trans_balance' => '0',
								'customer_id' => $customer_id,
								'customer_name' => $customer_name,
								'particulars' => 'DISCOUNT 5% EARLY PAYMENT',
								'debit' => '0',
								'credit' => $payment_discount,
								'balance' => $balance,
								'user_id' => $this->session->userdata('id'),
								'user' => $this->session->userdata('fullname'),
								'acct_no' => $payment_acct_no
							);
							$this->db->insert('ledger',$insert);
						}

						$amount = $row['total_amount'] + $row['curr_yr'] + $row['prev_yr'] + $row['penalty'];
						if($amount <= $row1['trans_balance']){
							$balance = $balance - ($amount - $payment_discount);
							$insert = array(
								'trans_id' => $payment_id,
								'trans_no' => $payment_trans_no,
								'trans_date' => $payment_date,
								'trans_type' => 'PAYMENT BILLING',
								'trans_balance' => '0',
								'customer_id' => $customer_id,
								'customer_name' => $customer_name,
								'particulars' => 'PAYMENT',
								'debit' => '0',
								'credit' => ($amount - $payment_discount),
								'balance' => round($balance,2),
								'user_id' => $this->session->userdata('id'),
								'user' => $this->session->userdata('fullname'),
								'acct_no' => $payment_acct_no
							);
							$this->db->insert('ledger',$insert);
							$trans_status = (($row1['trans_balance'] - $amount) > 0)? 'PARTIAL':'FULL';

							$sql = "UPDATE ledger SET trans_balance = ROUND(trans_balance - '{$amount}',2), trans_status = '{$trans_status}' WHERE id = '{$ledger_id}' AND customer_id = '{$customer_id}'";
							$this->db->query($sql);

						}else{
							$balance = $balance + $row['penalty'];

							if($row['penalty'] > 0){

								$insert = array(
									'trans_id' => '0',
									'trans_date' => $payment_date,
									'trans_type' => 'PENALTY',
									'trans_balance' => '0',
									'customer_id' => $customer_id,
									'customer_name' => $customer_name,
									'particulars' => 'PENALTY DUE DATE ('.$payment_date.')',
									'debit' => $row['penalty'],
									'credit' => '0',
									'balance' => round($balance,2),
									'user_id' => $this->session->userdata('id'),
									'user' => $this->session->userdata('fullname'),
									'acct_no' => $payment_acct_no
								);
								$this->db->insert('ledger',$insert);
							}

							$balance = $balance - $amount;
							$insert = array(
								'trans_id' => $payment_id,
								'trans_no' => $payment_trans_no,
								'trans_date' => $payment_date,
								'trans_type' => 'PAYMENT BILLING',
								'trans_balance' => '0',
								'customer_id' => $customer_id,
								'customer_name' => $customer_name,
								'particulars' => 'PAYMENT',
								'debit' => '0',
								'credit' => $amount,
								'balance' => round($balance,2),
								'user_id' => $this->session->userdata('id'),
								'user' => $this->session->userdata('fullname'),
								'acct_no' => $payment_acct_no
							);
							$this->db->insert('ledger',$insert);
							$trans_status = (($row1['trans_balance'] - $amount) > 0)? 'PARTIAL':'FULL';

							$amount = $amount - $row['penalty'];
							$sql = "UPDATE ledger SET trans_balance = ROUND(trans_balance - '{$amount}',2), trans_status = '{$trans_status}' WHERE id = '{$ledger_id}' AND customer_id = '{$customer_id}'";
							$this->db->query($sql);
						}

						if($payment_advance > 0){
							$insert = array(
								'trans_id' => $payment_id,
								'trans_no' => $payment_trans_no,
								'trans_date' => $payment_date,
								'trans_type' => 'ADVANCE',
								'trans_balance' => '0',
								'customer_id' => $customer_id,
								'customer_name' => $customer_name,
								'particulars' => 'ADVANCE PAYMENT',
								'debit' => '0',
								'credit' => $payment_advance,
								'balance' => round($balance - $payment_advance,2),
								'user_id' => $this->session->userdata('id'),
								'user' => $this->session->userdata('fullname'),
								'acct_no' => $payment_acct_no
							);
							$this->db->insert('ledger',$insert);
						}
					}
				}
			}
		}

		return true;
	}
}

?>