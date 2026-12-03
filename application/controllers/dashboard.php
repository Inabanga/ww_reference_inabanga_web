<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dashboard extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('balance_sheet_model');
		$this->load->model('dashboard_model');
	}

	public function get_income($arg){
		$operating_revenue = $this->balance_sheet_model->get_operating_revenue($arg);
		$less_operating_revenue = $this->balance_sheet_model->get_less_operating_revenue($arg);
		$non_operating_revenue = $this->balance_sheet_model->get_non_operating_revenue($arg);
		$less_non_operating_revenue = $this->balance_sheet_model->get_less_non_operating_revenue($arg);

		$income = ($operating_revenue['AMOUNT'] - $less_operating_revenue['AMOUNT']) + ($non_operating_revenue['AMOUNT'] - $less_non_operating_revenue['AMOUNT']);

		return $income;
	}

	public function get_expense($arg){
		$operating_expenses = $this->balance_sheet_model->get_operating_expenses($arg);
		$less_operating_expenses = $this->balance_sheet_model->get_less_operating_expenses($arg);
		$non_operating_expenses = $this->balance_sheet_model->get_non_operating_expenses($arg);
		$less_non_operating_expenses = $this->balance_sheet_model->get_less_non_operating_expenses($arg);

		$expense = ($operating_expenses['AMOUNT'] - $less_operating_expenses['AMOUNT']) + ($non_operating_expenses['AMOUNT'] - $less_non_operating_expenses['AMOUNT']);

		return $expense;
	}

	public function process_chart(){

		$date_to = strtotime($this->input->post('dateto'));
		$day_to = date('d', $date_to);
		$month_to = date('m', $date_to);
		$year_to = date('Y', $date_to);

		
		$incomes = array();
		$expenses = array();
		$net_income = array();
		for ( $i = 	1; $i <= 12; $i++ ) { 
			$ctr_income = 0;
			$ctr_expenses = 0;
			$ctr_net_income = 0;
			$ctr_month = $i;

			// date('Y-m-d',strtotime($date_to)
			if ( $ctr_month <= $month_to ) {
				$ctr_total_days = date('t', strtotime("$year_to-$ctr_month-$date_to"));
				$ctr_day = ( $ctr_month == $month_to ) ? $day_to : $ctr_total_days;
				$ctr_date_to = "$year_to-$ctr_month-$ctr_day";
				$args = array(
					'date_to' => $ctr_date_to,
					'location' => $this->input->post('location')
				);

				$ctr_income = $this->get_income($args);
				$ctr_expenses = $this->get_expense($args);
				$ctr_net_income = $ctr_income - $ctr_expenses;
			}

			array_push($incomes, $ctr_income);
			array_push($expenses, $ctr_expenses);
			array_push($net_income, $ctr_net_income);
		}

		
		$response = array(
			'income' => json_encode($incomes), 
			'expenses' => json_encode($expenses),
			'net_income' => json_encode($net_income)
		);

		echo json_encode($response);
	}

	public function get_accounts_payable($arg){
		$result = $this->dashboard_model->get_accounts_payable($arg);

		return $result['AMOUNT'];
	}

	public function get_accounts_receivable($arg){
		$result = $this->dashboard_model->get_accounts_receivable($arg);

		return $result['AMOUNT'];
	}

	public function account_balances(){
		$date_to = strtotime($this->input->post('dateto'));
		$day_to = date('d', $date_to);
		$month_to = date('m', $date_to);
		$year_to = date('Y', $date_to);

		$arg = array(
				'date_to' => date('Y-m-d'),
				'location' => $this->input->post('location')
			);

		$accounts_payable = $this->get_accounts_payable($arg);
		$accounts_receivable = $this->get_accounts_receivable($arg);

		$accounts_payable = round($accounts_payable,2);
		$accounts_receivable = round($accounts_receivable,2);

		$response = array(
				array(
					'Account' => 'Accounts Receivable',
					'Balance' => $accounts_receivable
					),
				array(
					'Account' => 'Accounts Payable',
					'Balance' => $accounts_payable
					)
			);

		echo json_encode($response);
	}

	public function payable(){
		//receivable
		$receivable = $this->dashboard_model->get_aged_receivables();

		$receivable_current = round($receivable['CURRENT'],2);
		$receivable_130 = round($receivable['1-30'],2);
		$receivable_3160 = round($receivable['31-60'],2);
		$receivable_6190 = round($receivable['61-90'],2);
		$receivable_90plus = round($receivable['90+'],2);
		
      	$response = array(
      			array(
      				'Due' => 'Current Due',
      				'Payable' => $receivable_current
      				),
      			array(
      				'Due' => '1-30 Days',
      				'Payable' => $receivable_130
      				),
      			array(
      				'Due' => '31-60 Days',
      				'Payable' => $receivable_3160
      				),
      			array(
      				'Due' => '61-90 Days',
      				'Payable' => $receivable_6190
      				),
      			array(
      				'Due' => '90+ Days',
      				'Payable' => $receivable_90plus
      				)
      	);

      	echo json_encode($response);

	}

	public function payable_total(){
		//receivable
		$receivable = $this->dashboard_model->get_aged_receivables();

		$receivable_total = round($receivable['TOTAL'],2);

		
      	$response = array(
      			array(
      				'Due' => 'Total',
      				'Payable' => $receivable_total
      				)
      	);

      	echo json_encode($response);

	}

	public function owing(){
		//payable
		$payable = $this->dashboard_model->get_aged_payables();

		$payable_current = round($payable['CURRENT'],2);
		$payable_130 = round($payable['1-30'],2);
		$payable_3160 = round($payable['31-60'],2);
		$payable_6190 = round($payable['61-90'],2);
		$payable_90plus = round($payable['90+'],2);

		$response = array(
      			array(
      				'Due' => 'Current Due',
      				'Owe' => $payable_current
      				),
      			array(
      				'Due' => '1-30 Days',
      				'Owe' => $payable_130
      				),
      			array(
      				'Due' => '31-60 Days',
      				'Owe' => $payable_3160
      				),
      			array(
      				'Due' => '61-90 Days',
      				'Owe' => $payable_6190
      				),
      			array(
      				'Due' => '90+ Days',
      				'Owe' => $payable_90plus
      				)
      	);

      	echo json_encode($response);
	}

	public function owing_total(){
		//payable
		$payable = $this->dashboard_model->get_aged_payables();

		$payable_total = round($payable['TOTAL'],2);

		$response = array(
				array(
      				'Due' => 'Total',
      				'Owe' => $payable_total
      				)
      	);

      	echo json_encode($response);
	}

	public function overdue_invoices(){
		//receivable
		$data['receivable'] = $this->dashboard_model->get_overdue_receivables();

		/*$response = array();
		foreach($receivable as $row){
			$arr = array(
					'Customer' => $row['CUSTOMER'],
					'Invoices' => round($row['TOTAL'],2)
				);
			array_push($response,$arr);
		}

      	echo json_encode($response);*/

      	$this->load->view('dashboard_view1',$data);
	}

	public function overdue_payables(){
		//payable
		$data['receivable'] = $this->dashboard_model->get_overdue_payables();

		/*$response = array();
		foreach($payable as $row){
			$arr = array(
					'Vendor' => $row['SUPPLIER'],
					'Bills' => round($row['TOTAL'],2)
				);
			array_push($response,$arr);
		}

      	echo json_encode($response);*/

      	$this->load->view('dashboard_view1',$data);
	}
}

