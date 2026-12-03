<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Adjustment_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function adjustment_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(trans_no,LOCATE('-',trans_no,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM adjustment 
		ORDER BY id DESC LIMIT 1;
		";
		$result = $this->db->query($sql);
				
		$year = $date[0];
		$month = $date[1];
		if($result->num_rows() > 0){
			$row = $result->row_array();
			return "AJ-".$year."-".$month."-".$this->home_model->str_pad2($row['no']);
		}else{
			return "AJ-".$year."-".$month."-".$this->home_model->str_pad2(1);
		}
		
	}

	public function get_adjustment_list($arg){
		$this->db->select("*,(SELECT applicant FROM setup_application_installation WHERE id = customer_id) 'customer'");
		$this->db->from('adjustment');
		$this->db->where('trans_date >=',$arg['datefrom']);
		$this->db->where('trans_date <=',$arg['dateto']);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_bills($id){
		$sql = "SELECT
					*,
					(SELECT orig_bill_amount FROM meter_reading WHERE meter_reading.id = ledger.trans_id) 'reference_amount',
					(SELECT discount_amount FROM meter_reading WHERE meter_reading.id = ledger.trans_id) 'reference_discount',
					(SELECT previous_reading FROM meter_reading WHERE meter_reading.id = ledger.trans_id) 'previous_reading',
					(SELECT current_reading FROM meter_reading WHERE meter_reading.id = ledger.trans_id) 'current_reading'
				FROM ledger
				WHERE trans_type = 'BILLING'
				AND customer_id = '{$id}'";
		$result = $this->db->query($sql);

		// $this->db->select("*,(SELECT previous_reading FROM meter_reading WHERE id = trans_id) 'previous',(SELECT current_reading FROM meter_reading WHERE id = trans_id) 'current'");
		// $this->db->from('ledger');
		// $this->db->where('customer_id',$id);
		// $this->db->where('trans_type','BILLING');
		// $result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save($arg){
		$this->db2 = $this->load->database('otherdb', TRUE);

		$trans_no = $this->adjustment_no();

		$insert = array(
				'trans_no' => $trans_no,
				'trans_date' => $arg['trans_date'],
				'trans_usage' => $arg['trans_usage'],
				'trans_amount' => $arg['trans_amount'],
				'customer_id' => $arg['customer_id'],
				'reference_id' => $arg['reference_id'],
				'reference_no' => $arg['reference_no'],
				'reference_date' => $arg['reference_date'],
				'reference_usage' => $arg['reference_usage'],
				'reference_amount' => $arg['reference_amount'],
				'previous_reading' => $arg['previous_reading'],
				'current_reading' => $arg['current_reading'],
				'new_reading' => $arg['new_reading']
		);
		$this->db->insert('adjustment',$insert);

		$id = $this->db->insert_id();
		$reference_id = $arg['reference_id'];
		$reference_no = $arg['reference_no'];
		$reference_usage = $arg['reference_usage'];
		$new_usage = $arg['new_reading'] - $arg['previous_reading'];
		$customer_id = $arg['customer_id'];
		$amount = $arg['trans_amount'] - $arg['reference_amount'];

		$update = array(
			'current_reading' => $arg['new_reading'],
			'usage_val' => $new_usage,
			'bill_amount' => $arg['trans_amount']
		);
		$this->db->where('id',$reference_id);
		$this->db->update('meter_reading',$update);

		$update = array(
			'net_amount' => $arg['trans_amount'],
			'bill_amount' => $arg['trans_amount']
		);
		$this->db2->where('transaction_type','WATERWORKS');
		$this->db2->where('ref_id',$reference_id);
		$this->db2->where('bill_id',$reference_id);
		$this->db2->update('cto_general_billing',$update);


		$reference_amount = 0;
		$this->db->select('*');
		$this->db->from('meter_reading');
		$this->db->where('id',$reference_id);
		$result = $this->db->get();

		foreach($result->result_array() as $row){
			$reference_amount = $row['orig_bill_amount'];
		}

		//insert to ledger
		$this->db->select('balance');
		$this->db->from('ledger');
		$this->db->where('customer_id',$arg['customer_id']);
		//$this->db->where("trans_type NOT IN ('APPLICATION','PAYMENT APPLICATION','ACCOUNTS','PAYMENT ACCOUNTS','PROMISSORY','PAYMENT PROMISSORY','PAYMENT DISCOUNT','PENALTY','CHANGE')");
		//$this->db->where('type IS NULL');
		$this->db->order_by('id','DESC');
		$this->db->limit(1);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result_array() as $r){
				if($arg['trans_usage'] < 0){
					
					$balance = $r['balance'] - abs($amount);

					if($balance < 0){
						if($r['balance'] == '0' && abs($amount) == $reference_amount){
							$insert = array(
									'trans_no' => $trans_no,
									'trans_date' => $arg['trans_date'],
									'trans_id' => $id,
									'customer_id' => $arg['customer_id'],
									'particulars' => 'ADJUSTMENT BILL NO ('.$reference_no.')',
									'debit' => '0',
									'credit' => $amount,
									'balance' => '0',
									'trans_type' => 'ADJUSTMENT',
									'trans_balance' => '0',
									'reading' => $arg['new_reading'],
									'usage' => $arg['trans_usage'],
									'due_date' => $arg['bill_due_date'],
									'reading_date' => $arg['bill_reading_date'],
									'penalty_date' => $arg['bill_penalty_date'],
									'disconnection_date' => '',
									'user' => $this->session->userdata('fullname'),
									'user_id' => $this->session->userdata('id')

							);
							$this->db->insert('ledger',$insert);
						}else{
							$insert = array(
									'trans_no' => $trans_no,
									'trans_date' => $arg['trans_date'],
									'trans_id' => $id,
									'customer_id' => $arg['customer_id'],
									'particulars' => 'ADJUSTMENT BILL NO ('.$reference_no.')/ADVANCE',
									'debit' => '0',
									'credit' => $amount,
									'balance' => $balance,
									'trans_type' => 'ADJUSTMENT',
									'trans_balance' => '0',
									'reading' => $arg['new_reading'],
									'usage' => $arg['trans_usage'],
									'due_date' => $arg['bill_due_date'],
									'reading_date' => $arg['bill_reading_date'],
									'penalty_date' => $arg['bill_penalty_date'],
									'disconnection_date' => '',
									'user' => $this->session->userdata('fullname'),
									'user_id' => $this->session->userdata('id')

							);
							$this->db->insert('ledger',$insert);
						}	
					}else{
						$insert = array(
								'trans_no' => $trans_no,
								'trans_date' => $arg['trans_date'],
								'trans_id' => $id,
								'trans_balance' => $amount,
								'customer_id' => $arg['customer_id'],
								'particulars' => 'ADJUSTMENT BILL NO ('.$reference_no.')',
								'debit' => '0',
								'credit' => $amount,
								'balance' => $balance,
								'trans_type' => 'ADJUSTMENT',
								'trans_balance' => '0',
								'reading' => $arg['new_reading'],
								'usage' => $arg['trans_usage'],
								'due_date' => $arg['bill_due_date'],
								'reading_date' => $arg['bill_reading_date'],
								'penalty_date' => $arg['bill_penalty_date'],
								'disconnection_date' => '',
								'user' => $this->session->userdata('fullname'),
								'user_id' => $this->session->userdata('id')

						);
						$this->db->insert('ledger',$insert);
					}

					$this->db->select('*');
					$this->db->from('ledger');
					$this->db->where('trans_type','BILLING');
					$this->db->where('trans_id',$arg['reference_id']);
					$this->db->where('customer_id',$arg['customer_id']);
					$result = $this->db->get();

					foreach($result->result_array() as $row){
						if($amount != 0){
							$amt = abs($amount);
							if($row['trans_balance'] > 0){
								$sql = "UPDATE ledger SET trans_balance = trans_balance - '{$amt}' WHERE trans_id = '{$reference_id}' AND customer_id = '{$customer_id}'";
								$this->db->query($sql);
							}else{
								if($amt != $row['debit']){
									$sql = "UPDATE setup_application_installation SET advance = advance + '{$amt}' WHERE id = '{$customer_id}'";
									$this->db->query($sql);
								}
							}
						}
					}
				}else{
					$balance = $r['balance'] + $amount;

					$insert = array(
							'trans_no' => $trans_no,
							'trans_date' => $arg['trans_date'],
							'trans_id' => $id,
							'trans_balance' => $amount,
							'customer_id' => $arg['customer_id'],
							'particulars' => 'ADJUSTMENT BILL NO ('.$reference_no.')',
							'debit' => $amount,
							'credit' => '0',
							'balance' => $balance,
							'trans_type' => 'ADJUSTMENT',
							'trans_balance' => '0',
							'reading' => $arg['new_reading'],
							'usage' => $arg['trans_usage'],
							'due_date' => $arg['bill_due_date'],
							'reading_date' => $arg['bill_reading_date'],
							'penalty_date' => $arg['bill_penalty_date'],
							'disconnection_date' => '',
							'user' => $this->session->userdata('fullname'),
							'user_id' => $this->session->userdata('id')

					);
					$this->db->insert('ledger',$insert);

					$this->db->select('*');
					$this->db->from('ledger');
					$this->db->where('trans_type','BILLING');
					$this->db->where('trans_id',$arg['reference_id']);
					$this->db->where('customer_id',$arg['customer_id']);
					$result = $this->db->get();

					foreach($result->result_array() as $row){
						if($amount != 0){
							if($row['trans_balance'] > 0){
								$sql = "UPDATE ledger SET trans_balance = trans_balance + '{$amount}' WHERE trans_id = '{$reference_id}' AND customer_id = '{$customer_id}'";
								$this->db->query($sql);
							}
						}
					}
				}
			}
		}else{
			$insert = array(
					'trans_no' => $trans_no,
					'trans_date' => $arg['trans_date'],
					'trans_id' => $id,
					'customer_id' => $arg['customer_id'],
					'particulars' => 'ADJUSTMENT MANUAL ENTRY',
					'debit' => '0',
					'credit' => $amount,
					'balance' => $amount,
					'trans_type' => 'ADJUSTMENT',
					'trans_balance' => $amount,
					'reading' => $arg['new_reading'],
					'usage' => $arg['trans_usage'],
					'due_date' => $arg['bill_due_date'],
					'reading_date' => $arg['bill_reading_date'],
					'penalty_date' => $arg['bill_penalty_date'],
					'disconnection_date' => '',
					'user' => $this->session->userdata('fullname'),
					'user_id' => $this->session->userdata('id')

			);
			$this->db->insert('ledger',$insert);
		}

		return true;
	}

	public function get_adjustment($arg){
		$id = $arg['id'];

		$this->db->select("*,(SELECT applicant FROM setup_application_installation WHERE setup_application_installation.id = adjustment.customer_id) 'applicant', (SELECT account_no FROM setup_application_installation WHERE setup_application_installation.id = adjustment.customer_id) 'account_no'");
		$this->db->from('adjustment');
		$this->db->where('id', $id);

		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}
}