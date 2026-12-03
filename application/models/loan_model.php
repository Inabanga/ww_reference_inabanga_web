<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Loan_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function loan_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(loan_no,LOCATE('-',loan_no,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM loan 
		ORDER BY id DESC LIMIT 1;
		";
		$result = $this->db->query($sql);
				
		$year = $date[0];
		$month = $date[1];
		if($result->num_rows() > 0){
			$row = $result->row_array();
			return "LN-".$year."-".$month."-".$this->home_model->str_pad2($row['no']);
		}else{
			return "LN-".$year."-".$month."-".$this->home_model->str_pad2(1);
		}
		
	}

	public function payment_no(){
		$date = date('Y-m-d');
		$date = explode('-',$date);

		$sql = "
		SELECT CAST(SUBSTRING(repayment_no,LOCATE('-',repayment_no,'10')+1,5) AS DECIMAL(25)) + 1 AS no 
		FROM loan_repayment 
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

	public function save($arg){
		$principal_amount = $arg['principal_amount'];
		$interest_type = $arg['interest_type'];
		$loan_interest = $arg['loan_interest'];
		$loan_duration = $arg['loan_duration'];
		$loan_duration_per = $arg['loan_duration_per'];
		$loan_date = $arg['loan_date'];
		$repayment_cycle = $arg['repayment_cycle'];
		$no_repayments = $arg['no_repayments'];
		$interest = 0;

		switch($interest_type){
			case 'PERCENTAGE':
				$interest = (($loan_interest / 100) * $loan_duration) * $principal_amount;
				break;
			case 'AMOUNT':
				$interest = ($loan_interest * $loan_duration) * $principal_amount;
				break;
		}

		$due = $principal_amount + $interest;
		$balance = $principal_amount + $interest;

		$maturity_date = date('Y-m-d',strtotime($loan_date.' + '.$no_repayments.' '.$loan_duration_per));

		$insert = array(
					'product_id' => $arg['product_id'],
					'borrower_id' => $arg['borrower_id'],
					'loan_no' => $this->loan_no(),
					'disbursed_by' => $arg['disbursed_by'],
					'principal_amount' => $principal_amount,
					'release_date' => $loan_date,
					'maturity_date' => $maturity_date,
					'interest_method' => $arg['interest_method'],
					'interest_type' => $interest_type,
					'interest' => round($interest,2),
					'loan_interest' => $loan_interest,
					'loan_interest_per' => $arg['loan_interest_per'],
					'loan_duration' => $loan_duration,
					'loan_duration_per' => $loan_duration_per,
					'repayment_cycle' => $repayment_cycle,
					'no_repayments' => $arg['no_repayments'],
					'guarantor_id' => $arg['guarantor_id'],
					'description' => $arg['description'],
					'due' => $due,
					'balance' => $balance,
					'status' => $arg['loan_status']
			);
		$this->db->insert('loan',$insert);

		$id = $this->db->insert_id();

		$loan_date = date('Y-m-d',strtotime($loan_date.' +1 '.$loan_duration_per));
		$amort_amount = round($principal_amount,2) / $no_repayments;
		$loan_interest = ($principal_amount * ($loan_interest / 100));
		$a = 0;
		$principal_balance = 0;
		for($i = 0; $i < $no_repayments; $i++){
			$a = $a + 1;
			$due_ = $pending_due = $total_due = round($amort_amount,2) + $loan_interest;

			if($a >= 2){
				$pending_due = round($due_,2) * $a;
				$total_due = round($due_,2) * $a;
			}

			$description = "REPAYMENT";
			if($a == $no_repayments){
				$description = "MATURITY";
				$amort_amount = round($principal_balance,2);
				$due_ = round($amort_amount,2) + $loan_interest;
				$pending_due = round($due,2);
				$total_due = round($due,2);
			}

			$principal_balance = round($principal_amount,2) - round($amort_amount,2);

			/*$loan_date = date('Y-m-d',strtotime($loan_date.' +1 '.$loan_duration_per));*/

			$insert = array(
						'loan_id' => $id,
						'no' => $a,
						'date' => $loan_date,
						'description' => $description,
						'principal' => round($amort_amount,2),
						'interest' => round($loan_interest,2),
						'due' => round($due_,2),
						'pending_due' => round($pending_due,2),
						'total_due' => round($total_due,2),
						'principal_balance' => round($principal_balance,2)
				);
			$this->db->insert('loan_schedule',$insert);

			$principal_amount = round($principal_balance,2);

			$loan_date = date('Y-m-d',strtotime($loan_date.' +1 '.$loan_duration_per));
		}

		$update = array(
					'loan_status' => $arg['loan_status']
			);
		$this->db->where('id',$arg['borrower_id']);
		$this->db->update('borrower',$update);

		$count = $this->db->affected_rows();

		return true;
	}

	public function get_loan_list($arg){
		$datefrom = $arg['datefrom'];
		$dateto = $arg['dateto'];

		$sql = "SELECT 
					loan.*,
					(SELECT CONCAT(first_name,' ',last_name) AS 'fullname' FROM borrower WHERE borrower_id = id AND borrower.status = 'ACTIVE') AS 'fullname',
					(SELECT MAX(collection_date) FROM loan_repayment WHERE loan.id = loan_repayment.loan_id) 'collection_date'
				FROM loan
				WHERE release_date BETWEEN '{$datefrom}' AND '{$dateto}'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}


	public function delete($id){
		$update = array(
					'status' => 'DENIED'
			);
		$this->db->where('id',$id);
		$this->db->update('loan',$update);

		$count = $this->db->affected_rows();

		return true;
	}

	public function get_details($id){
		$this->db->select('*');
		$this->db->from('loan');
		$this->db->where('id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_borrower_details($id){
		$this->db->select('*');
		$this->db->from('borrower');
		$this->db->where('id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_loan_schedule($id){
		$this->db->select('*');
		$this->db->from('loan_schedule');
		$this->db->where('loan_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function save_repayments($arg){
		$id = $arg['loan_id'];
		$repayment_amount = $arg['repayment_amount'];
		$no_payments = $arg['no_payments'];

		$sql = "UPDATE loan SET balance = balance - '{$repayment_amount}' WHERE id = '{$id}'";
		$this->db->query($sql);

		$insert = array(
					'loan_id' => $id,
					'repayment_no' => $this->payment_no(),
					'repayment_amount' => $repayment_amount,
					'repayment_method' => $arg['repayment_method'],
					'collection_date' => $arg['collection_date'],
					'collected_by' => $arg['collection_by']
			);
		$this->db->insert('loan_repayment',$insert);

		if($arg['no_payments'] == '1'){
			$this->db->select('pending_due');
			$this->db->from('loan_schedule');
			$this->db->where('loan_id',$id);
			$this->db->where('paid','0');
			$this->db->order_by('id','ASC');
			$this->db->limit(1);
			$result = $this->db->get();

			$excess_amount = 0;
			$pending_due = 0;
			foreach($result->result_array() as $row){
				$excess_amount = $repayment_amount - $row['pending_due'];
				$pending_due = $row['pending_due'];
			}

			if($pending_due > 0){
				$sql = "UPDATE loan_schedule SET pending_due = ROUND(pending_due - '{$repayment_amount}',2),paid = '{$repayment_amount}' WHERE loan_id = '{$id}' AND paid = '0' ORDER BY id ASC LIMIT 1";
				$this->db->query($sql);
			}else{
				$sql = "UPDATE loan_schedule SET pending_due = ROUND(pending_due - '{$excess_amount}',2),paid = '{$repayment_amount}' WHERE loan_id = '{$id}' AND paid = '0' ORDER BY id ASC LIMIT 1";
				$this->db->query($sql);
			}

			$this->db->select('*');
			$this->db->from('loan_excess');
			$this->db->where('loan_id',$id);
			$result = $this->db->get();

			if($result->num_rows() == 0){
				$insert = array(
							'loan_id' => $id,
							'excess_amount' => $excess_amount
					);
				$this->db->insert('loan_excess',$insert);
			}elseif($result->num_rows() > 0){
				$sql = "UPDATE loan_excess SET excess_amount = '{$excess_amount}' WHERE loan_id = '{$id}'";
				$this->db->query($sql);
			}
		}elseif($arg['no_payments'] > '1'){
			$paid_times = $repayment_amount / $arg['no_payments'];

			for($i = 1; $i <= $arg['no_payments']; $i++){
				$this->db->select('excess_amount');
				$this->db->from('loan_excess');
				$this->db->where('loan_id',$id);
				$result = $this->db->get();

				$excess_amount = 0;
				foreach($result->result_array() as $row){
					$excess_amount = $row['excess_amount'];
				}

				$total_amount = $repayment_amount + $excess_amount;

				$this->db->select('*');
				$this->db->from('loan_schedule');
				$this->db->where('loan_id',$id);
				$this->db->where('paid','0');
				$this->db->order_by('id','ASC');
				$this->db->limit(1);
				$result = $this->db->get();

				$ids = 0;
				$excess = 0;
				foreach($result->result_array() as $row){
					$ids = $row['id'];
					$excess = $total_amount - $row['due'];
					$exc = $excess_amount - $row['due'];
				}

				if($i == 1){
					$sq = "UPDATE loan_schedule SET pending_due = ROUND(due - '{$total_amount}',2), paid = '{$paid_times}' WHERE loan_id = '{$id}' AND paid = '0' ORDER BY id ASC LIMIT 1";
					$this->db->query($sq);

					$sq = "UPDATE loan_excess SET excess_amount = '{$excess}' WHERE loan_id = '{$id}'";
					$this->db->query($sq);
				}elseif($i > 1){
					$sq = "UPDATE loan_schedule SET pending_due = ROUND(due - '{$excess_amount}',2), paid = '{$paid_times}' WHERE loan_id = '{$id}' AND paid = '0' ORDER BY id ASC LIMIT 1";
					$this->db->query($sq);

					$sq = "UPDATE loan_excess SET excess_amount = '{$exc}' WHERE loan_id = '{$id}'";
					$this->db->query($sq);
				}
			}
		}

		$sql = "SELECT SUM(repayment_amount) 'sum' FROM loan_repayment WHERE loan_id = '{$id}'";
		$result = $this->db->query($sql);

		$amount = 0;
		foreach($result->result_array() as $row){
			$amount = $row['sum'];
		}

		$this->db->select('*');
		$this->db->from('loan_schedule');
		$this->db->where('loan_id',$id);
		$this->db->where('paid','0');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				$ls_id = $row['id'];

				$sq = "UPDATE loan_schedule SET pending_due = ROUND(total_due - '{$amount}',2) WHERE id = '{$ls_id}' LIMIT 1";
				$this->db->query($sq);
			}
		}

		return true;
	}

	public function get_payment($id){
		$this->db->select('*');
		$this->db->from('loan_repayment');
		$this->db->where('loan_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}
	
}

?>