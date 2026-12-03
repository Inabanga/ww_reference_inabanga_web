<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Promissory_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function promissory_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(trans_no,LOCATE('-',trans_no	,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM promissory_main 
		ORDER BY id DESC LIMIT 1;
		";
		$result = $this->db->query($sql);
				
		$year = $date[0];
		$month = $date[1];
		if($result->num_rows() > 0){
			$row = $result->row_array();
			return "PM-".$year."-".$month."-".$this->home_model->str_pad2($row['no']);
		}else{
			return "PM-".$year."-".$month."-".$this->home_model->str_pad2(1);
		}
		
	}

	//generate promissory
	public function generate($arg){
		$amount = $arg['amount'];
		$terms = $arg['terms'];
		$customer_id = $arg['customer_id'];
		$trans_date = $arg['trans_date'];
		$billing_id = $arg['billing_id'];

		$trans_no = $this->promissory_no();

		$insert = array(
				'trans_no' => $trans_no,
				'trans_date' => date('Y-m-d'),
				'customer_id' => $arg['customer_id'],
				'promissory_amount' => $arg['amount'],
				'terms' => $arg['terms'],
				'billing_id' => $arg['billing_id'],
				'status' => 'INACTIVE'
			);
		$this->db->insert('promissory_main',$insert);

		$id = $this->db->insert_id();

		//insert to customer_ledger
		$amort = $amount / $terms;
		$a = 0;
		$b = "";
		for($i = 0; $i < $terms; $i++){
			$a = $a + 1;

			$balance = $amount;

			if($a == $terms){
				$amort = $balance;
				if($amort == 0){
					$amort = round((round($amount,2) / $terms),2);
				}
				$balance = $amort;
			}

			$insert = array(
						'promissory_id' => $id,
						'term_date' => $trans_date,
						'amort' => round($amort,2),
						'payment_status' => 'UNPAID',
						'balance' => round($balance, 2)
			);
			$this->db->insert('promissory_details',$insert);

			$balance = $amount - $amort;
			$amount = $balance;

			$trans_date = date('Y-m-d',strtotime($trans_date.' +1 month'));
		}

		return $id;
	}

	//save promissory
	public function save($arg){
		$amount = $arg['amount'];
		$terms = $arg['terms'];
		$customer_id = $arg['customer_id'];
		$trans_date = $arg['trans_date'];
		$billing_id = $arg['billing_id'];
		$staggard = $arg['staggard'];
		$data = $arg['data'];

		$trans_no = $this->promissory_no();

		$update = array(
				'status' => 'ACTIVE'
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('promissory_main',$update);

		$id = $this->db->insert_id();

		$staggard_type = "";

		if(!empty($data)){
			foreach($data as $row){
				$update = array('payment_status' => 'CANCELLED');
				$this->db->where('promissory_id',$row['trans_id']);
				$this->db->where('term_date',$row['trans_date']);
				$this->db->update('promissory_details',$update);

				$update = array('trans_balance' => '0','trans_status' => 'CANCELLED');
				$this->db->where('trans_id',$row['trans_id']);
				$this->db->where('trans_date',$row['trans_date']);
				$this->db->where('customer_id',$customer_id);
				$this->db->where('id',$row['id']);
				$this->db->where('trans_type','PROMISSORY');
				$this->db->update('ledger',$update);
			}
		}
		

		//insert to ledger
		$this->db->select('balance');
		$this->db->from('ledger');
		$this->db->where('customer_id',$arg['customer_id']);
		$this->db->order_by('id','DESC');
		$this->db->limit(1);
		$res = $this->db->get();

		$bal = 0;
		foreach($res->result_array() as $row){
			$bal = $row['balance'];
		}

		if(!empty($billing_id)){
			$this->db->select('*');
			$this->db->from('ledger');
			$this->db->where('trans_id',$billing_id);
			$this->db->where('trans_type','BILLING');
			$this->db->where('customer_id',$customer_id);
			$res = $this->db->get();

			foreach($res->result_array() as $row){
				$amount = $bal - $arg['amount'];

				$insert = array(
							'trans_no' =>  $row['trans_no'],
							'trans_date' => $row['trans_date'],
							'trans_id' => $billing_id,
							'trans_status' => 'PAID',
							'customer_id' => $row['customer_id'],
							'customer_name' => $row['customer_name'],
							'particulars' => $row['particulars'].' (converted promissory)',
							'credit' => $arg['amount'],
							'debit' => '0',
							'balance' => $amount,
							'trans_type' => $row['trans_type'],
							'trans_balance' => '0',
							'type' => 'ARREAR',
							'user' => $this->session->userdata('fullname'),
							'user_id' => $this->session->userdata('id'),
							'staggard_type' => $row['staggard_type'],
							'acct_no' => $row['acct_no']
				);
				$this->db->insert('ledger',$insert);

				$sq = "UPDATE ledger SET trans_balance = '0', type = 'ARREAR', trans_status = 'PAID' WHERE trans_id = '{$billing_id}' AND trans_type = 'BILLING' AND trans_balance > '0' ORDER BY id ASC LIMIT 1";
				$this->db->query($sq);
			}
		}

		if(!empty($data)){
			foreach($data as $row){
				$this->db->select('*');
				$this->db->from('ledger');
				$this->db->where('trans_id',$row['trans_id']);
				$this->db->where('trans_date',$row['trans_date']);
				$this->db->where('customer_id',$customer_id);
				$this->db->where('trans_type','PROMISSORY');
				$rs = $this->db->get();

				foreach($rs->result_array() as $rw){
					$amount = $bal - $rw['debit'];

					$insert = array(
								'trans_no' =>  $rw['trans_no'],
								'trans_date' => $row['trans_date'],
								'trans_id' => $row['trans_id'],
								'trans_status' => 'PAID',
								'customer_id' => $rw['customer_id'],
								'customer_name' => $rw['customer_name'],
								'particulars' => $rw['particulars'].' (converted promissory)',
								'credit' => $rw['debit'],
								'debit' => '0',
								'balance' => $amount,
								'trans_type' => $rw['trans_type'],
								'trans_balance' => '0',
								'type' => '',
								'user' => $this->session->userdata('fullname'),
								'user_id' => $this->session->userdata('id'),
								'staggard_type' => $rw['staggard_type'],
								'acct_no' => $rw['acct_no']
					);
					$this->db->insert('ledger',$insert);

					$this->db->select('balance');
					$this->db->from('ledger');
					$this->db->where('customer_id',$arg['customer_id']);
					$this->db->order_by('id','DESC');
					$this->db->limit(1);
					$r = $this->db->get();

					foreach($r->result_array() as $rd){
						$bal = $rd['balance'];
					}
				}
			}
		}

		$this->db->select('*');
		$this->db->from('promissory_details');
		$this->db->where('promissory_id',$arg['id']);
		$res = $this->db->get();

		foreach($res->result_array() as $row){
			$this->db->select('balance');
			$this->db->from('ledger');
			$this->db->where('customer_id',$arg['customer_id']);
			$this->db->order_by('id','DESC');
			$this->db->limit(1);
			$r = $this->db->get();

			$balance = 0;
			foreach($r->result_array() as $r){
				$balance = $r['balance'];
			}

			if($arg['staggard'] == 'BILLING'){
				$amount = $row['amort'];
				$arg['staggard'] = 'PROMISSORY';

				$staggard_type = "BILLING";
			}

			$balance = $balance + $row['amort'];

			$insert = array(
						'trans_no' =>  $trans_no,
						'trans_date' => $row['term_date'],
						'trans_id' => $arg['id'],
						'customer_id' => $arg['customer_id'],
						'customer_name' => $arg['customer_name'],
						'particulars' => $arg['staggard'].' '.$row['term_date'],
						'credit' => '0',
						'debit' => $row['amort'],
						'balance' => round($balance,2),
						'trans_type' => $arg['staggard'],
						'trans_balance' => $row['amort'],
						'type' => 'STAGGARD',
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'staggard_type' => $staggard_type,
						'acct_no' => $arg['acct_no'],
						'due_date' => $row['term_date']
			);
			$this->db->insert('ledger',$insert);
		}

		return true;
	}

	//promissory list
	public function get_promissory_list($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];

		$sql = "SELECT 
					promissory_main.*,
					(SELECT applicant FROM setup_application_installation WHERE customer_id = id AND setup_application_installation.status = 'ACTIVE') AS 'customer'
				FROM promissory_main
				WHERE trans_date BETWEEN '{$datefrom}' AND '{$dateto}'
				AND status = 'ACTIVE'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_promissory($arg){
		$id = $arg['id'];

		$sql = "SELECT
					ledger.id,
					ledger.trans_id,
					ledger.trans_no,
					ledger.trans_date,
					promissory_details.amort
				FROM ledger
				LEFT JOIN promissory_details
				ON (ledger.trans_id = promissory_details.promissory_id AND ledger.trans_date = promissory_details.term_date)
				WHERE ledger.trans_type = 'PROMISSORY'
				AND ledger.trans_balance > '0'
				AND ledger.customer_id = '{$id}'
				ORDER BY ledger.id ASC";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_details_id($id){
		$this->db->select("*,(SELECT trans_no FROM promissory_main WHERE id = promissory_id) 'trans_no',(SELECT trans_date FROM promissory_main WHERE id = promissory_id) 'trans_date'");
		$this->db->from('promissory_details');
		$this->db->where('promissory_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}


	public function delete($id){
		$update = array(
					'status' => 'CANCELLED'
			);
		$this->db->where('id',$id);
		$this->db->update('promissory_main',$update);

		// $this->db->select('*');
		// $this->db->from('payment_details');
		// $this->db->where('payment_id',$id);
		// $result = $this->db->get();

		// foreach($result->result_array() as $row){
		// 	$reading_id = $row['meter_reading_id'];
		// 	$amount_paid = $row['amount_paid'];

		// 	$sql = "UPDATE meter_reading SET balance = balance + '{$amount_paid}' WHERE customer_id = '{$reading_id}'";
		// 	$this->db->query($sql);

		// 	$this->db->select('*');
		// 	$this->db->from('meter_reading');
		// 	$this->db->where('id',$reading_id);
		// 	$res = $this->db->get();

		// 	foreach($res->result_array() as $rw){
		// 		if($rw['balance'] == $rw['total_amount']){
		// 			$sq = "UPDATE meter_reading SET payment_status = 'UNPAID' WHERE customer_id = '{$reading_id}'";
		// 			$this->db->query($sq);
		// 		}elseif($rw['total_amount'] > $rw['balance']){
		// 			$sq = "UPDATE meter_reading SET payment_status = 'PARTIAL' WHERE customer_id = '{$reading_id}'";
		// 			$this->db->query($sq);
		// 		}
		// 	}
		// }

		return true;
	}

	public function get_billing_customer($customer_id){
		$today = date('Y-m-d');

		$sql = "SELECT
					*,
					IF(trans_type = 'BILLING',(SELECT due_date FROM meter_reading WHERE trans_id = id),'') AS 'due_date'
				FROM customer_ledger
				WHERE customer_id = '{$customer_id}'
				AND trans_balance > '0'
				AND trans_date <= '{$today}'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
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

	public function delete_setup(){
		$update = array(
				'status' => 'INACTIVE'
		);
		$this->db->update('payment_accounts',$update);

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
		$this->db->update('payment_accounts');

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

	public function get_details($id,$customer_id){
		$this->db->select('*');
		$this->db->from('ledger');
		$this->db->where('customer_id',$customer_id);
		$this->db->where('trans_id',$id);
		$this->db->where("type",'STAGGARD');
		$this->db->order_by('trans_date','ASC');
		$this->db->order_by('id','ASC');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_bills($id){
		$this->db->select("*");
		$this->db->from('ledger');
		$this->db->where('trans_balance >','0');
		$this->db->where('customer_id',$id);
		$this->db->where("trans_status IN ('UNPAID','PARTIAL')");
		$this->db->where('trans_type','BILLING');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function update_term_date($arg){
		$term_date = $arg['term_date'];
		$id = $arg['id'];
		$trans_id = $arg['trans_id'];
		$trans_date = $arg['trans_date'];
		$customer_id = $arg['customer_id'];

		$this->db->select('balance');
		$this->db->from('ledger');
		$this->db->where('customer_id',$customer_id);
		$this->db->order_by('id','ASC');
		$this->db->limit(1);
		$result = $this->db->get();

		$balance = 0;
		foreach($result->result_array() as $row){
			$balance = $row['balance'];
		}

		$this->db->select('*');
		$this->db->from('ledger');
		$this->db->where('id',$id);
		$this->db->where('trans_id',$trans_id);
		$this->db->where('trans_date',$trans_date);
		$this->db->where('trans_type','PROMISSORY');
		$this->db->where('customer_id',$customer_id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$balance = $balance - $row['debit'];

			$insert = array(
						'trans_no' =>  $row['trans_no'],
						'trans_date' => $row['trans_date'],
						'trans_id' => $row['trans_id'],
						'trans_status' => 'PAID',
						'customer_id' => $row['customer_id'],
						'customer_name' => $row['customer_name'],
						'particulars' => $row['particulars'].' (converted promissory)',
						'credit' => $row['debit'],
						'debit' => '0',
						'balance' => round($balance,2),
						'trans_type' => $row['trans_type'],
						'trans_balance' => '0',
						'type' => '',
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'staggard_type' => $row['type'],
						'acct_no' => $row['acct_no']
			);
			$this->db->insert('ledger',$insert);

			$sql = "UPDATE ledger SET trans_balance = '0',trans_status = 'PAID' WHERE id = '{$id}' AND trans_id = '{$trans_id}' AND trans_type = 'PROMISSORY' AND trans_date = '{$trans_date}'";
			$this->db->query($sql);

			$sql = "UPDATE promissory_details SET term_date = '{$term_date}' WHERE promissory_id = '{$trans_id}' AND term_date = '{$trans_date}'";
			$this->db->query($sql);

			$balance = $balance + $row['debit'];

			$insert = array(
						'trans_no' =>  $row['trans_no'],
						'trans_date' => $term_date,
						'trans_id' => $trans_id,
						'customer_id' => $row['customer_id'],
						'customer_name' => $row['customer_name'],
						'particulars' => 'PROMISSORY '.$term_date.' (changed term date)',
						'credit' => '0',
						'debit' => $row['debit'],
						'balance' => round($balance,2),
						'trans_type' => 'PROMISSORY',
						'trans_balance' => $row['debit'],
						'type' => 'STAGGARD',
						'user' => $this->session->userdata('fullname'),
						'user_id' => $this->session->userdata('id'),
						'staggard_type' => $row['type'],
						'acct_no' => $row['acct_no'],
						'due_date' => $term_date
			);
			$this->db->insert('ledger',$insert);
		}

		return true;
	}
	
}

?>