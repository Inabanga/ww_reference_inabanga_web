<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Prints extends CI_Controller {

	var $head;

	public function __construct(){
		parent :: __construct();

		$this->load->model('print_model');
		$this->load->model('billing_model');
		$this->load->model('home_model');
		$this->load->model('customer_ledger_model');

		$result = $this->print_model->get_print();

		foreach($result as $row){
			$header['title']     = $row['title'];
			$header['sub_title'] = $row['sub_title'];
			$header['address']   = $row['address'];
			$header['contact']   = $row['contact_no'];
			$header['fax_no']    = $row['fax_no'];
			$header['website']   = $row['website'];
			$header['email']     = $row['email'];			 
			
			$header['full_name'] = $row['full_name'];
		}	

		$this->head = $header;	
	}

	public function unread_meter_list(){
		$data['header'] = $this->head;

		$arg = array(
			'datefrom' => date('Y-m-d',strtotime($this->input->get('date_from'))),
			'dateto' => date('Y-m-d',strtotime($this->input->get('date_to'))),
			'zone_id' => $this->input->get('zone_id'),
			'book_id' => $this->input->get('book_id')
		);

		$this->load->model('billing_model');

		$data['title'] = "List of Unread Meters";
		$data['date'] = $this->input->get('date_from').'-'.$this->input->get('date_to');
		$data['list'] = $this->billing_model->get_unread_meters($arg);

		$this->load->view('print/unread_meter_list_print_view',$data);
	}

	public function billing_print(){
		$data['header']		= $this->head;

		$id = $this->input->get('id');
		$date_from = date('Y-m-d',strtotime($this->input->get('date_from')));
		$date_to = date('Y-m-d',strtotime($this->input->get('date_to')));

		$data['title'] = "Billing Statement";
		$data['customer'] = $this->print_model->get_customer($this->input->get('id'));
		$data['payment'] = $this->print_model->get_payment($id,$date_from,$date_to);
		
		$this->load->view('print/billing_print_view',$data);
	}

	public function application_form_print(){
		$data['header']		= $this->head;

		$id = $this->input->get('id');
		$this->load->model('application_installation_model');

		$data['title'] = "Service Application and Installation Order";
		$data['customer'] = $this->application_installation_model->get_customer_data($id);
		$data['plumbers'] = $this->home_model->get_by('setup_application_installation_plumber_details',"WHERE app_id = '{$id}'");
		$data['signatory'] = $this->home_model->get_by('setup_signatoryprint',"WHERE status = 'ACTIVE' AND form = 'application_form'");
		
		$this->load->view('print/application_form_print_view',$data);
	}

	public function meter_reading_form_print(){
		$data['header']		= $this->head;

		$arg = array(
				'zone_id' => $this->input->get('zone_id'),
				'book_id' => $this->input->get('book_id'),
				'datem' => date('Y-m-d',strtotime($this->input->get('datem'))),
				'year' => date('Y',strtotime($this->input->get('year'))),
				'month' => date('m',strtotime($this->input->get('month')))
		);

		$zone_id = $this->input->get('zone_id');
		$book_id = $this->input->get('book_id');
		$data['datem'] = date('F',strtotime($this->input->get('month'))).", ".$this->input->get('year');

		$data['title'] = "Meter Reading Form";
		$data['list'] = $this->billing_model->get_meter_reading_form($arg);
		$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' AND project_name = '{$zone_id}' AND book = '{$book_id}'");
		//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE' AND id = '{$book_id}'");
		
		$this->load->view('print/meter_reading_print_view',$data);
	}

	public function customer_ledger_print(){
	 
		$data['header']		= $this->head;



		$id = $this->input->get('id');

		$arg = array(
				'applicant' => $id
			);

		$data['title'] = "Customer Ledger";
		$data['customer'] = $this->home_model->get_by('setup_application_installation',"WHERE id = '{$id}'");
		
		$data['list'] = $this->customer_ledger_model->get_customer_ledger_list($arg);

		$this->load->view('print/customer_ledger_print_view',$data);
	}

	public function ledger_print(){
		$data['header']		= $this->head;

		$id = $this->input->get('id');

		$arg = array(
				'applicant' => $id,
				'view_all' => false
			);

		$data['title'] = "Ledger";
		$data['customer'] = $this->home_model->get_by('setup_application_installation',"WHERE id = '{$id}'");
		$data['list'] = $this->customer_ledger_model->get_ledger_list($arg);
		$data['customer_ledger'] = $this->customer_ledger_model->get_customer_ledger_list($arg);

		$this->load->view('print/ledger_print_view',$data);
	}

	public function for_disconnection_print(){
		$data['header'] = $this->head;

		$arg = array(
				'zone_id' => $this->input->get('zone_id'),
				'book_id' => $this->input->get('book_id')
		);

		$data['title'] = "For Disconnection List";
		$data['list'] = $this->billing_model->get_disconnection_list($arg);
		$data['date'] = date('F j, Y');
		// $data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' AND project_id = '{$zone_id}'");
		// $data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE' AND id = '{$book_id}'");
		
		$this->load->view('print/for_disconnection_print_view',$data);
	}

	public function disconnected_print(){
		$data['header'] = $this->head;

		$arg = array(
				'date_from' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'date_to' => date('Y-m-d',strtotime($this->input->get('date_to')))
		);

		$date_from = date('Y-m-d',strtotime($this->input->get('date_from')));
		$date_to = date('Y-m-d',strtotime($this->input->get('date_to')));

		$data['title'] = "Disconnected List";
		$data['permanent'] = $this->billing_model->get_disconnected_list_bymonth($arg);
		$data['temporary'] = $this->billing_model->get_disconnected_list_bymonth1($arg);
		$data['date'] = date('F j, Y');
		// $data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' AND project_id = '{$zone_id}'");
		// $data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE' AND id = '{$book_id}'");
		
		$this->load->view('print/disconnected_print_view',$data);
	}

	public function penalty_print(){
		$data['header']		= $this->head;

		$arg = array(
				'zone_id' => $this->input->get('zone_id'),
				'book_id' => $this->input->get('book_id'),
				'datem' => date('Y-m-d',strtotime($this->input->get('datem')))
		);

		$zone_id = $this->input->get('zone_id');
		$book_id = $this->input->get('book_id');
		$data['datem'] = date('F j, Y',strtotime($this->input->get('datem')));

		$data['title'] = "Penalty List";
		$data['list'] = $this->billing_model->get_penalty_list($arg);
		$data['zone'] = $this->home_model->get_by('setup_zone',"WHERE status = 'ACTIVE' AND project_name = '{$zone_id}' AND book = '{$book_id}'");
		//$data['book'] = $this->home_model->get_by('setup_book',"WHERE status = 'ACTIVE' AND id = '{$book_id}'");
		
		$this->load->view('print/penalty_print_view',$data);
	}

	public function daily_collection_print(){
		$data['header']		= $this->head;

		$this->load->model('payment_model');

		$datefrom = date('Y-m-d',strtotime($this->input->get('datefrom')));
		$dateto = date('Y-m-d',strtotime($this->input->get('dateto')));
		$data['datefrom'] = date('F j, Y',strtotime($this->input->get('datefrom')));
		$data['dateto'] = date('F j, Y',strtotime($this->input->get('dateto')));

		$data['title'] = "Daily Cash Collection";
		$data['list'] = $this->payment_model->get_daily_collection($datefrom,$dateto);
		
		$this->load->view('print/daily_collection_print_view',$data);
	}

	public function monthly_billing_adjustment(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$monthly = date('Y-m-d',strtotime($this->input->get('month')));

		$data['title'] = "Monthly Billing Adjustment Summary";
		$data['list'] = $this->billing_model->get_monthly_billing_adjustment($monthly);
		
		$this->load->view('print/monthly_billing_adjustment_print_view',$data);
	}

	public function daily_collectors_report_print(){
		$data['header'] = $this->head;

		$this->load->model('payment_model');

		$teller_id = $this->input->get('teller');

		$where = ($teller_id == '0')? '':" AND id = '{$teller_id}'";

		$arg = array(
			'daily' => date('Y-m-d',strtotime($this->input->get('date'))),
			'teller' => $this->input->get('teller')
		);

		$data['title'] = "DAILY COLLECTOR'S REPORT (C.O.R.)";
		$data['list'] = $this->payment_model->get_daily_report($arg);
		$data['max'] = $this->payment_model->get_max_orno($arg);
		$data['min'] = $this->payment_model->get_min_orno($arg);
		$data['teller'] = $this->home_model->get_by_row('setup_users',"WHERE status = 'ACTIVE' {$where}");
		$data['verified'] = $this->home_model->get_by_row('setup_signatoryprint',"WHERE status = 'ACTIVE' AND form = 'daily_collectors_print' AND signatory = 'verified_by'");
		$data['received'] = $this->home_model->get_by_row('setup_signatoryprint',"WHERE status = 'ACTIVE' AND form = 'daily_collectors_print' AND signatory = 'received_by'");
		
		$this->load->view('print/daily_collectors_report_print_view',$data);
	}

	public function applicants_list_print(){
		$data['header'] = $this->head;

		$this->load->model('application_installation_model');

		$arg = array(
				'zone_id' => $this->input->get('zone_id'),
				'book' => $this->input->get('book')
		);

		$data['title'] = "List of Applicants";
		$data['list'] = $this->billing_model->get_billing_prooflist($arg);
		
		$this->load->view('print/billing_prooflist_print_view',$data);
	}

	public function billing_prooflist_print(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array(
				'zone_id' => $this->input->get('zone_id'),
				'book' => $this->input->get('book'),
				'read_date' => date('Y-m-d',strtotime($this->input->get('date')))
		);

		$data['title'] = "Billing Prooflist";
		$data['list'] = $this->billing_model->get_billing_prooflist($arg);
		
		$this->load->view('print/billing_prooflist_print_view',$data);
	}

	public function monthly_billing_byzone_print(){
		$data['header'] = $this->head;
		$id = $this->session->userdata('id');

		$this->load->model('billing_model');

		$month = date('Y-m-d',strtotime($this->input->get('month')));

		$data['title'] = "Monthly Billing Summary (By Zone)";
		$data['list'] = $this->billing_model->get_monthly_billing_byzone($month);
		$data['signatory'] = $this->home_model->get_by_row('setup_signatoryprint','WHERE status = "ACTIVE" AND form = "billing_print"');
		$data['prepared'] = $this->home_model->get_by_row('setup_users',"WHERE status = 'ACTIVE' AND id = '{$id}'");
		
		$this->load->view('print/monthly_billing_byzone_print_view',$data);
	}

	public function monthly_billing_bydate_print(){
		$data['header'] = $this->head;
		$id = $this->session->userdata('id');

		$this->load->model('billing_model');

		$month = date('Y-m-d',strtotime($this->input->get('month')));

		$data['title'] = "Monthly Billing Summary (By Date)";
		$data['list'] = $this->billing_model->get_monthly_billing_bydate($month);
		$data['signatory'] = $this->home_model->get_by_row('setup_signatoryprint','WHERE status = "ACTIVE" AND form = "billing_print"');
		$data['prepared'] = $this->home_model->get_by_row('setup_users',"WHERE status = 'ACTIVE' AND id = '{$id}'");
		
		$this->load->view('print/monthly_billing_bydate_print_view',$data);
	}

	public function applicants_list(){
		$data['header'] = $this->head;

		$this->load->model('application_installation_model');

		$arg = array(
				'date_from' => date('Y-m-d',strtotime($this->input->get('date_from'))),
				'date_to' => date('Y-m-d',strtotime($this->input->get('date_to')))
		);


		$data['title'] = "List of Applicants";
		$data['list'] = $this->application_installation_model->get_applicants_list($arg);
		
		$this->load->view('print/applicants_list_print_view',$data);
	}

	public function monthly_transaction_summary(){
		$data['header'] = $this->head;

		$this->load->model('payment_model');

		$arg = array(
			'monthly' => date('Y-m-d',strtotime($this->input->get('month')))
		);

		$data['title'] = "Monthly Transaction Summary";
		$data['list'] = $this->payment_model->get_monthly_transaction($arg);
		
		$this->load->view('print/monthly_transaction_summary_print_view',$data);
	}

	public function mlhuillier_collection(){
		$data['header'] = $this->head;

		$this->load->model('payment_model');
		
		$id = $this->session->userdata('id');
		$arg = array(
			'monthly' => date('Y-m-d',strtotime($this->input->get('month')))
		);

		$data['title'] = "MLhuillier Collection Summary";
		$data['list'] = $this->payment_model->get_mlhuillier_collection($arg);
		$data['prepared_by'] = $this->home_model->get_by_row('setup_users', "WHERE id = '{$id}' AND status = 'ACTIVE'");
		
		$this->load->view('print/mlhuillier_collection_print_view',$data);
	}

	public function bayad_center_collection(){
		$data['header'] = $this->head;

		$this->load->model('payment_model');

		$id = $this->session->userdata('id');
		$arg = array(
			'monthly' => date('Y-m-d',strtotime($this->input->get('month')))
		);

		$data['title'] = "CIS Bayad Center Collection Summary";
		$data['list'] = $this->payment_model->get_bayad_center_collection($arg);
		$data['prepared_by'] = $this->home_model->get_by_row('setup_users', "WHERE id = '{$id}' AND status = 'ACTIVE'");
		
		$this->load->view('print/bayad_center_collection_print_view',$data);
	}

	public function convert_number_to_words($number) {

	    $hyphen      = '-';
	    $conjunction = ' ';
	    $separator   = ', ';
	    $negative    = 'negative ';
	    $decimal     = ' point ';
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
	                $string .= $remainder < 100 ? $conjunction : $separator;
	                $string .= $this->convert_number_to_words($remainder);
	            }
	            break;
	    }

	    if (null !== $fraction && is_numeric($fraction)) {
	        $string .= $decimal;
	        /*$words = array();

	        foreach (str_split((string) $fraction) as $number) {
	            $words[] = $dictionary[$number];
	        }
	        $string .= implode(' ', $words);*/
	        $string .= $this->convert_number_to_words(abs($fraction));
	    }

	    return $string;
	}

	public function consumption_pattern_print(){
		$data['header'] = $this->head;

		$this->load->model('payment_model');

		$daily = date('Y-m-d',strtotime($this->input->get('date')));

		$data['title'] = "Consumption Pattern";
		$arg = array(
				'daily' => $daily
		);

		$result = $this->home_model->get_consumption_pattern($arg);

		$a = array();
		foreach($result as $row){
			$a[$row['classification_name']][] = $row;
		}

		$id = $this->session->userdata('id');

		$data['content'] = $result;
		$data['date'] = date('F Y',strtotime($daily));
		$data['prepared_by'] = $this->home_model->get_by_row('setup_users',"WHERE id = '{$id}' AND status = 'ACTIVE'");
		$data['noted_by'] = $this->home_model->get_by_row('setup_signatoryprint',"WHERE form = 'consumption_pattern' AND signatory = 'noted_by' AND status = 'ACTIVE'");
		
		$this->load->view('print/consumption_pattern_print_view',$data);
	}

	public function aging_ar_print(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array(
			'date' => date('Y-m-d',strtotime($this->input->get('date'))),
            'zone_id' => $this->input->get('zone_id'),
            'project_id' => $this->input->get('project_id')
		);
		$id = $this->session->userdata('id');

		$data['date'] = date('F d, Y', strtotime($this->input->get('date')));
		$data['title'] = "AGING OF ACCOUNTS RECEIVABLE SUMMARY";
		$data['zone_id'] = $arg['project_id'];
		$data['list'] = $this->billing_model->get_aging_ar_details($arg);
		$data['noted_by'] = $this->home_model->get_by_row('setup_signatoryprint',"WHERE form = 'aging_ar' AND signatory = 'noted_by' AND status = 'ACTIVE'");
		$data['prepared_by'] = $this->home_model->get_by_row('setup_users',"WHERE id = '{$id}' AND status = 'ACTIVE'");
		
		$this->load->view('print/aging_ar_print_view',$data);
	}

	public function accounts_receivable_print_all(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array('date' => date('Y-m-d',strtotime($this->input->get('date'))));
		$id = $this->session->userdata('id');

		$data['date'] = date('F d, Y', strtotime($this->input->get('date')));
		$data['title'] = "AGING OF ACCOUNTS RECEIVABLE SUMMARY BY ZONE (ALL ACCOUNTS)";
		$data['list'] = $this->billing_model->get_aging_account_receivable_all($arg);
		$data['noted_by'] = $this->home_model->get_by_row('setup_signatoryprint',"WHERE form = 'aging_ar' AND signatory = 'noted_by' AND status = 'ACTIVE'");
		$data['prepared_by'] = $this->home_model->get_by_row('setup_users',"WHERE id = '{$id}' AND status = 'ACTIVE'");
		
		$this->load->view('print/accounts_receivable_print',$data);
	}

	public function accounts_receivable_print_active(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array('date' => date('Y-m-d',strtotime($this->input->get('date'))));
		$id = $this->session->userdata('id');

		$data['date'] = date('F d, Y', strtotime($this->input->get('date')));
		$data['title'] = "AGING OF ACCOUNTS RECEIVABLE SUMMARY BY ZONE (ACTIVE ACCOUNTS)";
		$data['list'] = $this->billing_model->get_aging_account_receivable_active($arg);
		$data['noted_by'] = $this->home_model->get_by_row('setup_signatoryprint',"WHERE form = 'aging_ar' AND signatory = 'noted_by' AND status = 'ACTIVE'");
		$data['prepared_by'] = $this->home_model->get_by_row('setup_users',"WHERE id = '{$id}' AND status = 'ACTIVE'");
		
		$this->load->view('print/accounts_receivable_print',$data);
	}

	public function accounts_receivable_print_inactive(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array('date' => date('Y-m-d',strtotime($this->input->get('date'))));
		$id = $this->session->userdata('id');

		$data['date'] = date('F d, Y', strtotime($this->input->get('date')));
		$data['title'] = "AGING OF ACCOUNTS RECEIVABLE SUMMARY BY ZONE (INACTIVE ACCOUNTS)";
		$data['list'] = $this->billing_model->get_aging_account_receivable_inactive($arg);
		$data['noted_by'] = $this->home_model->get_by_row('setup_signatoryprint',"WHERE form = 'aging_ar' AND signatory = 'noted_by' AND status = 'ACTIVE'");
		$data['prepared_by'] = $this->home_model->get_by_row('setup_users',"WHERE id = '{$id}' AND status = 'ACTIVE'");
		
		$this->load->view('print/accounts_receivable_print',$data);
	}

	public function adjustment_print(){
		$data['header'] = $this->head;

		$this->load->model('adjustment_model');

		$arg = array(
			'id' => $this->input->get('id')
		);

		$data['title'] = "BILLING ADJUSTMENT MEMO";
		$data['list'] = $this->adjustment_model->get_adjustment($arg);
		
		$this->load->view('print/adjustment_print',$data);
	}

	public function delinquincy_print(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array(
				'date' => date('Y-m-d',strtotime($this->input->get('date'))),
				'zone_id' => $this->input->get('zone_id')
		);

		$data['title'] = "Delinquency Report";
		$data['list'] = $this->billing_model->get_delinquincy($arg);
		$data['zone_id'] = $arg['zone_id'];
		
		$this->load->view('print/delinquincy_report_print_view',$data);
	}

	public function delinquincy_i_print(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array(
				'id' => $this->input->get('id')
		);

		$data['title'] = "Delinquency Notice";
		$id = $arg['id'];
		$data['consumer'] = $this->home_model->get_by_row('setup_application_installation',"WHERE id = '{$id}'");
		$data['dl'] = $this->billing_model->get_delinquent_period($id);
		//$data['list'] = $this->billing_model->get_delinquincy($arg);
		
		$this->load->view('print/delinquincy_notice_print_view',$data);
	}



	public function delinquent_print(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array(
			'date_from' => date('Y-m-d',strtotime($this->input->get('date_from'))),
			'date_to' => date('Y-m-d',strtotime($this->input->get('date_to'))),
			'zone_id' => $this->input->get('zone_id')
		);

		$data['date'] = date('Y-m-d',strtotime($this->input->get('date_from'))).' to '.date('Y-m-d',strtotime($this->input->get('date_to')));
		$data['title'] = "Delinquent Report";
		$data['list'] = $this->billing_model->get_delinquent($arg);

		// print_r($data);
		$this->load->view('print/delinquent_report_print_view',$data);
		

	}

	public function consumption_print(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		// $arg = array(
		// 	'date_from' => date('Y-m-d',strtotime($this->input->get('date_from'))),
		// 	'date_to' => date('Y-m-d',strtotime($this->input->get('date_to'))),
		// 	'zone_id' => $this->input->get('zone_id')
		// );

		// $data['date'] = date('Y-m-d',strtotime($this->input->get('date_from'))).' to '.date('Y-m-d',strtotime($this->input->get('date_to')));
		// $data['title'] = "Consumption Report";
		// $data['list'] = $this->billing_model->get_consumption($arg);
		$data['date'] = $this->input->get('year');
		$data['title'] = "Consumption Report";
		$data['list'] = $this->billing_model->get_consumption_yearly($this->input->get('year'));
		$data['previous'] = $this->billing_model->get_previous_consumption_yearly($this->input->get('year'));

		$this->load->view('print/consumption_report_print_view',$data);
	}

	public function collection_print(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$arg = array(
			// 'date_from' => date('Y-m-d',strtotime($this->input->get('date_from'))),
			// 'date_to' => date('Y-m-d',strtotime($this->input->get('date_to'))),
			// 'zone_id' => $this->input->get('zone_id')
			'year' => $this->input->get('year'),
			'month' => $this->input->get('month')
		);

		$data['date'] = date('F',strtotime($this->input->get('month'))).' '.date('Y',strtotime($this->input->get('year')));
		$data['title'] = "Collection Report";
		$data['list'] = $this->billing_model->get_consumption($arg);

		$this->load->view('print/collection_report_print_view',$data);
	}

	public function summary_report_print(){
		$data['header'] = $this->head;

		$this->load->model('billing_model');

		$data['date'] = date('Y',strtotime($this->input->get('year')));
		$data['title'] = "Summary Report";
		$data['list'] = $this->billing_model->get_summary();

		$this->load->view('print/summary_report_print_view',$data);
	}
}