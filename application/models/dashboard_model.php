<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	public function get_accounts_payable($arg){
		$dateto = $arg['date_to'];
		$location = $arg['location'];

		switch($location){
			case 'all':
					$sql = "SELECT
								account_id,
								`ACCOUNT CODE`,
								`DESCRIPTION`,
								`AMOUNT`,
								t_account,
								type_name,
								sub_type_name,
								classification_name,
								classification_id,
								LESS
							FROM 
								(SELECT
									  z.account_id,
									  z.account_code 'ACCOUNT CODE',
									  z.account_description 'DESCRIPTION',
									  SUM(z.AMOUNT) 'AMOUNT',  
									  z.t_account,
									  type_name,
									  sub_type_name,
									  classification_name,
									  classification_id,
									  LESS
								FROM  
									  (SELECT 
										    acctng_account.id 'account_id',
										    acctng_account.account_code,
										    acctng_account.account_description,
										    (CASE
												WHEN SUM(acctng_journaldetails.debit_amount) > SUM(acctng_journaldetails.credit_amount) THEN (SUM(acctng_journaldetails.debit_amount - acctng_journaldetails.credit_amount))
												WHEN SUM(acctng_journaldetails.credit_amount) > SUM(acctng_journaldetails.debit_amount) THEN (SUM(acctng_journaldetails.credit_amount - acctng_journaldetails.debit_amount))
										    END) 'AMOUNT',
										    #IF(acctng_account.t_account = 'DEBIT',(SUM(acctng_journaldetails.debit_amount - acctng_journaldetails.credit_amount)),(SUM(acctng_journaldetails.credit_amount - acctng_journaldetails.debit_amount))) 'AMOUNT',
										    acctng_account.t_account,
										    acctng_account.type_name,
										    acctng_account.sub_type_name,
										    acctng_account.classification_name,
										    acctng_account.classification_id,
										    acctng_classification.less
									  FROM acctng_journaldetails  
									  INNER JOIN acctng_account 
									  ON (acctng_account.id = acctng_journaldetails.account_id)
									  INNER JOIN acctng_classification
									  ON (acctng_account.classification_id = acctng_classification.id)
									  WHERE acctng_journaldetails.trans_date <= '{$dateto}' 
									  AND acctng_account.type_name IN ('LIABILITIES')
									  AND acctng_classification.id = '13'
									  GROUP BY acctng_journaldetails.account_id) z 
								GROUP BY type_name 
								) b";
				break;
			default:
					$sql = "SELECT
								account_id,
								`ACCOUNT CODE`,
								`DESCRIPTION`,
								`AMOUNT`,
								t_account,
								type_name,
								sub_type_name,
								classification_name,
								classification_id,
								LESS
							FROM 
								(SELECT
									  z.account_id,
									  z.account_code 'ACCOUNT CODE',
									  z.account_description 'DESCRIPTION',
									  SUM(z.AMOUNT) 'AMOUNT',  
									  z.t_account,
									  type_name,
									  sub_type_name,
									  classification_name,
									  classification_id,
									  LESS
								FROM  
									  (SELECT 
										    acctng_account.id 'account_id',
										    acctng_account.account_code,
										    acctng_account.account_description,
										    (CASE
												WHEN SUM(acctng_journaldetails.debit_amount) > SUM(acctng_journaldetails.credit_amount) THEN (SUM(acctng_journaldetails.debit_amount - acctng_journaldetails.credit_amount))
												WHEN SUM(acctng_journaldetails.credit_amount) > SUM(acctng_journaldetails.debit_amount) THEN (SUM(acctng_journaldetails.credit_amount - acctng_journaldetails.debit_amount))
										    END) 'AMOUNT',
										    #IF(acctng_account.t_account = 'DEBIT',(SUM(acctng_journaldetails.debit_amount - acctng_journaldetails.credit_amount)),(SUM(acctng_journaldetails.credit_amount - acctng_journaldetails.debit_amount))) 'AMOUNT',
										    acctng_account.t_account,
										    acctng_account.type_name,
										    acctng_account.sub_type_name,
										    acctng_account.classification_name,
										    acctng_account.classification_id,
										    acctng_classification.less
									  FROM acctng_journaldetails  
									  INNER JOIN acctng_account 
									  ON (acctng_account.id = acctng_journaldetails.account_id)
									  INNER JOIN acctng_classification
									  ON (acctng_account.classification_id = acctng_classification.id)
									  WHERE acctng_journaldetails.trans_date <= '{$dateto}' 
									  AND acctng_account.type_name IN ('LIABILITIES')
									  AND acctng_journaldetails.project_id = '{$location}'
									  AND acctng_classification.id = '13'
									  GROUP BY acctng_journaldetails.account_id) z 
								GROUP BY type_name 
								) b";
				break;
		}

		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}


	}

	public function get_accounts_receivable($arg){
		$dateto = $arg['date_to'];
		$location = $arg['location'];

		switch($location){
			case 'all':
					$sql = "SELECT
								account_id,
								`ACCOUNT CODE`,
								`DESCRIPTION`,
								`AMOUNT`,
								t_account,
								type_name,
								sub_type_name,
								classification_name,
								classification_id,
								LESS
							FROM 
								(SELECT
									  z.account_id,
									  z.account_code 'ACCOUNT CODE',
									  z.account_description 'DESCRIPTION',
									  SUM(z.AMOUNT) 'AMOUNT',  
									  z.t_account,
									  type_name,
									  sub_type_name,
									  classification_name,
									  classification_id,
									  LESS
								FROM  
									  (SELECT 
										    acctng_account.id 'account_id',
										    acctng_account.account_code,
										    acctng_account.account_description,
										    (CASE
												WHEN SUM(acctng_journaldetails.debit_amount) > SUM(acctng_journaldetails.credit_amount) THEN (SUM(acctng_journaldetails.debit_amount - acctng_journaldetails.credit_amount))
												WHEN SUM(acctng_journaldetails.credit_amount) > SUM(acctng_journaldetails.debit_amount) THEN (SUM(acctng_journaldetails.credit_amount - acctng_journaldetails.debit_amount))
										    END) 'AMOUNT',
										    #IF(acctng_account.t_account = 'DEBIT',(SUM(acctng_journaldetails.debit_amount - acctng_journaldetails.credit_amount)),(SUM(acctng_journaldetails.credit_amount - acctng_journaldetails.debit_amount))) 'AMOUNT',
										    acctng_account.t_account,
										    acctng_account.type_name,
										    acctng_account.sub_type_name,
										    acctng_account.classification_name,
										    acctng_account.classification_id,
										    acctng_classification.less
									  FROM acctng_journaldetails  
									  INNER JOIN acctng_account 
									  ON (acctng_account.id = acctng_journaldetails.account_id)
									  INNER JOIN acctng_classification
									  ON (acctng_account.classification_id = acctng_classification.id)
									  WHERE acctng_journaldetails.trans_date <= '{$dateto}' 
									  AND acctng_account.type_name IN ('ASSETS')
									  AND acctng_classification.id = '4'
									  GROUP BY acctng_journaldetails.account_id) z 
								GROUP BY type_name 
								) b";
				break;
			default:
					$sql = "SELECT
								account_id,
								`ACCOUNT CODE`,
								`DESCRIPTION`,
								`AMOUNT`,
								t_account,
								type_name,
								sub_type_name,
								classification_name,
								classification_id,
								LESS
							FROM 
								(SELECT
									  z.account_id,
									  z.account_code 'ACCOUNT CODE',
									  z.account_description 'DESCRIPTION',
									  SUM(z.AMOUNT) 'AMOUNT',  
									  z.t_account,
									  type_name,
									  sub_type_name,
									  classification_name,
									  classification_id,
									  LESS
								FROM  
									  (SELECT 
										    acctng_account.id 'account_id',
										    acctng_account.account_code,
										    acctng_account.account_description,
										    (CASE
												WHEN SUM(acctng_journaldetails.debit_amount) > SUM(acctng_journaldetails.credit_amount) THEN (SUM(acctng_journaldetails.debit_amount - acctng_journaldetails.credit_amount))
												WHEN SUM(acctng_journaldetails.credit_amount) > SUM(acctng_journaldetails.debit_amount) THEN (SUM(acctng_journaldetails.credit_amount - acctng_journaldetails.debit_amount))
										    END) 'AMOUNT',
										    #IF(acctng_account.t_account = 'DEBIT',(SUM(acctng_journaldetails.debit_amount - acctng_journaldetails.credit_amount)),(SUM(acctng_journaldetails.credit_amount - acctng_journaldetails.debit_amount))) 'AMOUNT',
										    acctng_account.t_account,
										    acctng_account.type_name,
										    acctng_account.sub_type_name,
										    acctng_account.classification_name,
										    acctng_account.classification_id,
										    acctng_classification.less
									  FROM acctng_journaldetails  
									  INNER JOIN acctng_account 
									  ON (acctng_account.id = acctng_journaldetails.account_id)
									  INNER JOIN acctng_classification
									  ON (acctng_account.classification_id = acctng_classification.id)
									  WHERE acctng_journaldetails.trans_date <= '{$dateto}' 
									  AND acctng_account.type_name IN ('ASSETS')
									  AND acctng_classification.id = '4'
									  AND acctng_journaldetails.project_id = '{$location}'
									  GROUP BY acctng_journaldetails.account_id) z 
								GROUP BY type_name 
								) b";
				break;
		}

		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->row_array();
		}

	}

	public function get_aged_receivables(){
		$sql = "
			SELECT 
				z.id,
				z.journal_type,
				SUM(z.CURRENT) 'CURRENT',
				SUM(z.`1-30`) '1-30',
				SUM(z.`31-60`) '31-60',
				SUM(z.`61-90`) '61-90',
				SUM(z.`90+`) '90+',
				SUM(z.`TOTAL`) 'TOTAL'
			FROM (
				SELECT
					main.id,
					main.journal_type,
					main.trans_date 'DATE',
					due_date AS 'DUE DATE',
					IF(main.journal_status = 'OPEN','UNPAID','PAID') 'STATUS',
					IF((DATEDIFF(CURDATE(),main.trans_date) = 0),SUM(main.balance),0) 'CURRENT',  
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 1 AND 30),SUM(main.balance),0) '1-30',
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 30 AND 60),SUM(main.balance),0) '31-60',
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 61 AND 90),SUM(main.balance),0) '61-90',
					IF((DATEDIFF(CURDATE(),main.trans_date) >= 91),SUM(main.balance),0) '90+',
					SUM(main.balance) 'TOTAL'
				FROM
					acctng_journalmain AS main
				WHERE					
					main.journal_status IN ('OPEN','PARTIAL')
					AND journal_type = 'INVOICE'
					AND main.status = 'ACTIVE'
				  )z";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_aged_payables(){
		$sql = "
			SELECT 
				z.id,
				z.journal_type,
				SUM(z.CURRENT) 'CURRENT',
				SUM(z.`1-30`) '1-30',
				SUM(z.`31-60`) '31-60',
				SUM(z.`61-90`) '61-90',
				SUM(z.`90+`) '90+',
				SUM(z.`TOTAL`) 'TOTAL'
			FROM (
				SELECT
					main.id,
					main.journal_type,
					main.trans_date 'DATE',
					due_date AS 'DUE DATE',
					IF(main.journal_status = 'OPEN','UNPAID','PAID') 'STATUS',
					IF((DATEDIFF(CURDATE(),main.trans_date) = 0),SUM(main.balance),0) 'CURRENT',  
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 1 AND 30),SUM(main.balance),0) '1-30',
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 30 AND 60),SUM(main.balance),0) '31-60',
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 61 AND 90),SUM(main.balance),0) '61-90',
					IF((DATEDIFF(CURDATE(),main.trans_date) >= 91),SUM(main.balance),0) '90+',
					SUM(main.balance) 'TOTAL'
				FROM
					acctng_journalmain AS main
				WHERE					
					main.journal_status IN ('OPEN','PARTIAL')
					AND journal_type = 'BILLS'
					AND main.status = 'ACTIVE'
				  )z";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->row_array();
		}
	}

	public function get_overdue_receivables(){
		$sql = "SELECT
					main.id,
					main.trans_no,
					main.journal_type,
					(SELECT business_name FROM business_list WHERE business_number = main.customer_id AND TYPE = 'CUSTOMER') 'CUSTOMER',
					main.trans_date 'DATE',
					due_date AS 'DUE DATE',
					main.journal_status 'STATUS',
					IF((DATEDIFF(CURDATE(),main.trans_date) = 0),main.balance,0) 'CURRENT',  
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 1 AND 30),main.balance,0) '1-30',
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 30 AND 60),main.balance,0) '31-60',
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 61 AND 90),main.balance,0) '61-90',
					IF((DATEDIFF(CURDATE(),main.trans_date) >= 91),main.balance,0) '90+',
					main.balance
				FROM
					acctng_journalmain AS main
				WHERE					
					main.journal_status IN ('OPEN','PARTIAL')
					AND journal_type = 'INVOICE'
					AND main.status = 'ACTIVE'
				ORDER BY main.trans_date DESC";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_overdue_payables(){
		$sql = "SELECT
					main.id,
					main.trans_no,
					main.journal_type,
					(SELECT business_name FROM business_list WHERE business_number = main.supplier_id AND TYPE = 'BUSINESS') 'CUSTOMER',
					main.trans_date 'DATE',
					due_date AS 'DUE DATE',
					main.journal_status 'STATUS',
					IF((DATEDIFF(CURDATE(),main.trans_date) = 0),main.balance,0) 'CURRENT',  
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 1 AND 30),main.balance,0) '1-30',
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 30 AND 60),main.balance,0) '31-60',
					IF((DATEDIFF(CURDATE(),main.trans_date) BETWEEN 61 AND 90),main.balance,0) '61-90',
					IF((DATEDIFF(CURDATE(),main.trans_date) >= 91),main.balance,0) '90+',
					main.balance
				FROM
					acctng_journalmain AS main
				WHERE					
					main.journal_status IN ('OPEN','PARTIAL')
					AND journal_type = 'BILLS'
					AND main.status = 'ACTIVE'
				ORDER BY main.trans_date DESC";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

}