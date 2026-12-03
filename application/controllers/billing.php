<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Billing extends CI_Controller{
	public function __construct(){
		parent::__construct();
		$this->load->model('billing_model');
	}

	//save meter reading
	public function save(){
		$arg = array(
				'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
				'customer_id' => $this->input->post('customer_id'),
				'prev_rdg' => str_replace(',','',$this->input->post('prev_rdg')),
				'cur_rdg' => str_replace(',','',$this->input->post('cur_rdg')),
				'usage_val' => str_replace(',','',$this->input->post('usage')),
				'bill_amount' => str_replace(',','',$this->input->post('bill_amount')),
				'reading_status' => $this->input->post('reading_status'),
				'posted' => $this->input->post('posted'),
				'zone_id' => $this->input->post('zone_id'),
				'book_id' => $this->input->post('book_id'),
				'is_senior_citizen' => $this->input->post('is_senior_citizen'),
				'is_pwd' => $this->input->post('is_pwd'),
				'orig_bill_amount' => str_replace(',','',$this->input->post('orig_bill_amount')),
				'advance' => $this->input->post('advance'),
				'discount_amount' => str_replace(',','',$this->input->post('discount_amount')),
				'acct_no' => $this->input->post('acct_no'),
				'curr_yr' => str_replace(',','',$this->input->post('curr_yr')),
				'prev_yr' => str_replace(',','',$this->input->post('prev_yr')),
				'advance_amount' => str_replace(',','',$this->input->post('advance_amount')),
				'rebates' => str_replace(',','',$this->input->post('rebates'))
			);

		echo $this->billing_model->save($arg);
	}

	public function save_initial(){
		$arg = array(
			'data' => json_decode($this->input->post('data'),true),
			'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date')))
		);

		echo $this->billing_model->save_initial($arg);
	}

	//display meter reading
	public function get_billing_list(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto'))),
				'zone_id' => $this->input->post('zone_id'),
				'mode' => $this->input->post('mode')
			);
		$data['list_table'] = $this->billing_model->get_billing_list($arg);
		$data['list_table1'] = $this->billing_model->get_billing_list1($arg);
		$data['list_table2'] = $this->billing_model->get_billing_list2($arg);

		$this->load->view('billing_list_table_view',$data);
	}

	//filter unread meter list
	public function get_unread_meters(){
		$arg = array(
				'datefrom' => date('Y-m-d',strtotime($this->input->post('datefrom'))),
				'dateto' => date('Y-m-d',strtotime($this->input->post('dateto'))),
				'zone_id' => $this->input->post('zone_id'),
				'book_id' => $this->input->post('book_id')
			);
		$data['list_table'] = $this->billing_model->get_unread_meters($arg);

		$this->load->view('unread_meter_list_table_view',$data);
	}

	public function get_billing_prooflist(){
		$arg = array(
			'zone_id' => $this->input->post('zone_id'),
			'book' => $this->input->post('book'),
			'read_date' => date('Y-m-d',strtotime($this->input->post('date')))
		);

		$data['list'] = $this->billing_model->get_billing_prooflist($arg);

		$this->load->view('billing_prooflist_table_view',$data);
	}

	//delete meter reading
	public function delete(){
		$id = $this->input->post('id');

		echo $this->billing_model->delete($id);

	}

	public function update_billing(){
		$arg = array(
				'id' => $this->input->post('id'),
				'prev_rdg' => $this->input->post('prev_rdg'),
				'cur_rdg' => $this->input->post('cur_rdg'),
            	'usage' => $this->input->post('usage'),
            	'bill_amount' => $this->input->post('bill_amount'),
            	'orig_bill_amount' => $this->input->post('orig_bill_amount'),
            	'posted' => $this->input->post('posted')
			);

		echo $this->billing_model->update_billing($arg);
	}

	public function get_acct_no(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			$where = "AND account_no LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->billing_model->get_acct_no($where);

		echo json_encode($result);
	}

	public function get_ref_no(){
		$q = $this->input->get('q');		
		$query_strings = preg_split('/\s+/', $q);

		$where = "";
		 
		foreach($query_strings as $row){
			$where = "AND acct_no LIKE '%{$this->db->escape_str($row)}%'";
		}
			
		$result = $this->billing_model->get_ref_no($where);

		echo json_encode($result);
	}

	public function get_customer_code(){
		$customer_code = $this->input->get('customer_code');

		$arg = array(
					'customer_code' => $customer_code,
					'date' => date('Y-m-d',strtotime($this->input->get('date')))
			);
					
		$result = $this->billing_model->get_customer_code($arg);

		echo json_encode($result);
	}

	public function get_classification(){
		$class_code = $this->input->get('class_code');

		$arg = array(
					'class_code' => $class_code 
			);
					
		$result = $this->billing_model->get_classification($arg);

		echo json_encode($result);
	}

	public function get_rate(){
		$rate_id = $this->input->get('rate_id');
		$rate = $this->input->get('rate');

		$arg = array(
					'rate_id' => $rate_id,
					'rate' => $rate 
			);
					
		$result = $this->billing_model->get_rate($arg);

		echo json_encode($result);
	}

	public function save_posted(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true)
			);

		echo $this->billing_model->save_posted($arg);
	}

	public function multiple_delete(){
		$arg = array(
				'data' => json_decode($this->input->post('data'),true)
			);

		echo $this->billing_model->multiple_delete($arg);
	}

	public function get_disconnected_list(){
		$arg = array(
				'zone_id' => $this->input->post('zone_id'),
				'book_id' => $this->input->post('book_id')
		);

		$data['list'] = $this->billing_model->get_disconnected_list($arg);
		$data['list1'] = $this->billing_model->get_disconnected_list1($arg);

		$this->load->view('disconnected_list_table_view',$data);
	}

	public function get_disconnected_list_bymonth(){
		$arg = array(
				'date_from' => date('Y-m-d',strtotime($this->input->post('date_from'))),
				'date_to' => date('Y-m-d',strtotime($this->input->post('date_to')))
		);

		  $data['permanent'] = $this->billing_model->get_disconnected_list_bymonth($arg);
		  $data['temporary'] = $this->billing_model->get_disconnected_list_bymonth1($arg);
 
		$this->load->view('disconnected_list_table_view',$data);
	}

	public function get_meter_reading_form(){
		$arg = array(
				'zone_id' => $this->input->post('zone_id'),
				'book_id' => $this->input->post('book_id'),
				'datem' => date('Y-m-d',strtotime($this->input->post('datem'))),
				'year' => date('Y',strtotime($this->input->post('year'))),
				'month' => date('m',strtotime($this->input->post('month')))
		);

		$data['list'] = $this->billing_model->get_meter_reading_form($arg);

		$this->load->view('meter_reading_form_table_view',$data);
	}

	public function get_penalty_list(){
		$arg = array(
				'zone_id' => $this->input->post('zone_id'),
				'book_id' => $this->input->post('book_id'),
				'datem' => date('Y-m-d',strtotime($this->input->post('datem')))
		);

		$data['list'] = $this->billing_model->get_penalty_list($arg);

		$this->load->view('penalty_list_table_view',$data);
	}

	public function get_disconnection_list(){
		$arg = array(
			'zone_id' => $this->input->post('zone_id'),
			'book_id' => $this->input->post('book_id')
		);

		$data['list'] = $this->billing_model->get_disconnection_list($arg);

		$this->load->view('disconnection_list_table_view',$data);
	}

	public function manual_disconnect(){
		$arg = array(
			'id' => $this->input->post('id'),
			'disconn_status' => $this->input->post('disconn_status'),
			'status' => $this->input->post('status'),
		);

		echo $this->billing_model->manual_disconnect($arg);
	}

	public function check_schedule(){
		$date = date('Y-m-d',strtotime($this->input->get('datenow')));

		$result = $this->billing_model->check_schedule($date);

		echo json_encode($result);
	}

	public function get_advance(){
		$customer_id = $this->input->get('customer_id');

		$result = $this->billing_model->get_advance($customer_id);

		echo json_encode($result);
	}

	//generate proplist
	public function generate(){
		$arg = array(
			'mode' => $this->input->post('mode'),
			'date' => date('Y-m-d',strtotime($this->input->post('date'))),
			'zone' => $this->input->post('zone'),
			'book' => $this->input->post('book')
		);
		echo $this->billing_model->generate($arg);
	}

	//regenerate proplist
	public function regenerate(){
		$arg = array(
            'mode' => $this->input->post('mode'),
			'date' => date('Y-m-d',strtotime($this->input->post('date'))),
			'zone' => $this->input->post('zone'),
			'book' => $this->input->post('book')
		);
		echo $this->billing_model->regenerate($arg);
	}

	public function generate_staggard_total(){
		echo $this->billing_model->generate_staggard_total();
	}

	public function get_monthly_billing(){
		$month = date('Y-m-d',strtotime($this->input->post('monthly_bill')));

		$data['list'] = $this->billing_model->get_monthly_billing_byzone($month);
		$data['list1'] = $this->billing_model->get_monthly_billing_bydate($month);

		$this->load->view('monthly_billing_table_view',$data);
	}

	//display data
	public function get_proplist_byzone(){
		$arg = array(
			'zone_id' => $this->input->post('zone_id'),
			'book_id' => $this->input->post('book_id')
		);

		$data['list'] = $this->billing_model->get_proplist_byzone($arg);

		$this->load->view('prop_list_table_view', $data);
	}

	public function get_monthly_billing_adjustment(){
		$month = date('Y-m-d',strtotime($this->input->post('monthly_adjust')));

		$data['list'] = $this->billing_model->get_monthly_billing_adjustment($month);

		$this->load->view('monthly_billing_adjustment_table_view',$data);
	}

	//update proplist
	public function update_prop(){
		$arg = array(
			'id' => $this->input->post('id'),
			'cur_reading_date' => date('Y-m-d',strtotime($this->input->post('cur_reading_date')))
			// 'm_reader' => $this->input->post('m_reader')
		);

		echo $this->billing_model->update_prop($arg);
	}

	public function get_aging_account_receivable(){
		$arg = array(
			'date' => date('Y-m-d',strtotime($this->input->post('date')))
			// 'year' => $this->input->post('year'),
			// 'month' => $this->input->post('month')
		);

		$data['list'] = $this->billing_model->get_aging_account_receivable_all($arg);
		// $data['list1'] = $this->billing_model->get_aging_account_receivable_active($arg);
		// $data['list2'] = $this->billing_model->get_aging_account_receivable_inactive($arg);

		$this->load->view('aging_account_receivable_table_view',$data);
	}

	public function check_reading_schedule(){
		$arg = array(
			'mode' => $this->input->get('mode'),
			'date' => date('Y-m-d',strtotime($this->input->get('date'))),
			'zone' => $this->input->get('zone'),
			'book' => $this->input->get('book')
		);

		echo json_encode($this->billing_model->check_reading_schedule($arg));
	}

	public function check_reading_schedule_duplicate(){
		$arg = array(
			'mode' => $this->input->get('mode'),
			'date' => date('Y-m-d',strtotime($this->input->get('date'))),
			'zone' => $this->input->get('zone'),
			'book' => $this->input->get('book')
		);

		echo json_encode($this->billing_model->check_reading_schedule_duplicate($arg));
	}

	public function export_billing_prooflist(){
		$zone_id = $this->input->get('zone_id');
		$book_id = $this->input->get('book_id');
		$read_date = date('Y-m-d',strtotime($this->input->get('read_date')));

		$data['zone_id'] = $zone_id;
		$data['book_id'] = $book_id;
		$data['read_date'] = $read_date;

		$arg = array(
			'zone_id' => $this->input->get('zone_id'),
			'book' => $this->input->get('book_id'),
			'read_date' => date('Y-m-d',strtotime($this->input->get('read_date')))
		);

		$data['list'] = $this->billing_model->get_billing_prooflist($arg);

		$filename = "billing_prooflist_".$zone_id.$book_id."_".$read_date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('billing_prooflist_export_view',$data);
	}

	public function beg_balance(){
		$arg = array(
			'ref_no' => $this->input->post('ref_no'),
            'customer_name' => $this->input->post('customer_name'),
            'customer_id' => $this->input->post('customer_id'),
            'trans_no' => $this->input->post('trans_no'),
            'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
            'balance' => $this->input->post('balance'),
            'due_date' => date('Y-m-d',strtotime($this->input->post('due_date')))
		);

		echo $this->billing_model->beg_balance($arg);
	}

	public function get_aging_ar_details(){
		$arg = array(
			'date' => date('Y-m-d',strtotime($this->input->post('date'))),
            'zone_id' => $this->input->post('zone_id'),
            'project_id' => $this->input->post('project_id')
            // 'book_id' => $this->input->post('book_id'),
		);

		$data['list'] = $this->billing_model->get_aging_ar_details($arg);
		$data['zone_id'] = $this->input->post('project_id');

		$this->load->view('aging_ar_details_table_view',$data);
	}

	public function export_monthly_billing_byzone(){
		$month = date('Y-m-d',strtotime($this->input->get('month')));

		$data['type'] = 'ZONE';
		$data['month'] = $month;
		$data['list'] = $this->billing_model->get_monthly_billing_byzone($month);

		$filename = "monthly_billing_summary_by_zone_".$month;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('monthly_billing_byzone_export_view',$data);
	}

	public function export_monthly_billing_bydate(){
		$month = date('Y-m-d',strtotime($this->input->get('month')));

		$data['type'] = 'DATE';
		$data['month'] = $month;
		$data['list'] = $this->billing_model->get_monthly_billing_bydate($month);

		$filename = "monthly_billing_summary_by_date_".$month;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('monthly_billing_bydate_export_view',$data);
	}

	public function export_accounts_receivable_all(){
		$arg = array(
			'date' => date('Y-m-d',strtotime($this->input->get('date')))
		);

		$date = date('Y-m-d',strtotime($this->input->get('date')));

		$data['type'] = 'ALL';
		$data['month'] = $date;
		$data['list'] = $this->billing_model->get_aging_account_receivable_all($arg);

		$filename = "ar_all_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('aging_account_receivable_all_export_view',$data);
	}

	public function export_accounts_receivable_active(){
		$arg = array(
			'date' => date('Y-m-d',strtotime($this->input->get('date')))
		);

		$date = date('Y-m-d',strtotime($this->input->get('date')));

		$data['type'] = 'ACTIVE';
		$data['month'] = $date;
		$data['list'] = $this->billing_model->get_aging_account_receivable_active($arg);

		$filename = "ar_active_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('aging_account_receivable_all_export_view',$data);
	}

	public function export_accounts_receivable_inactive(){
		$arg = array(
			'date' => date('Y-m-d',strtotime($this->input->get('date')))
		);

		$date = date('Y-m-d',strtotime($this->input->get('date')));

		$data['type'] = 'INACTIVE';
		$data['month'] = $date;
		$data['list'] = $this->billing_model->get_aging_account_receivable_inactive($arg);

		$filename = "ar_active_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('aging_account_receivable_all_export_view',$data);
	}

	public function export_monthly_billing_adjustment(){
		$date = date('Y-m-d',strtotime($this->input->get('date')));

		$data['month'] = $date;
		$data['list'] = $this->billing_model->get_monthly_billing_adjustment($date);

		$filename = "monthly_billing_adjustment_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('monthly_billing_adjustment_export_view',$data);
	}

	public function get_delinquincy(){
		$arg = array(
			'date' => date('Y-m-d',strtotime($this->input->post('date'))),
			'zone_id' => $this->input->post('zone_id')
		);

		$data['list'] = $this->billing_model->get_delinquincy($arg);
		$data['type'] = "FILTER";
		$data['zone_id'] = $arg['zone_id'];

		$this->load->view('delinquincy_report_table_view',$data);
	}

	public function export_delinquency_report(){
		$arg = array(
			'date' => date('Y-m-d',strtotime($this->input->get('date'))),
			'zone_id' => $this->input->get('zone_id')
		);

		$data['list'] = $this->billing_model->get_delinquincy($arg);
		$data['type'] = "EXPORT";
		$data['zone_id'] = $arg['zone_id'];

		$filename = "delinquency_".$arg['date'];

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('delinquincy_report_table_view',$data);
	}

	public function deactivate_penalty(){
		echo $this->billing_model->deactivate_penalty();
	}

	public function get_delinquent(){
		$arg = array(
			'date_from' => date('Y-m-d',strtotime($this->input->post('date_from'))),
			'date_to' => date('Y-m-d',strtotime($this->input->post('date_to'))),
			'zone_id' => $this->input->post('zone_id')
		);

		$data['list'] = $this->billing_model->get_delinquent($arg);

		$this->load->view('delinquent_report_table_view',$data);
	}

	public function export_delinquent_report(){
		$arg = array(
			'date_from' => date('Y-m-d',strtotime($this->input->get('date_from'))),
			'date_to' => date('Y-m-d',strtotime($this->input->get('date_to'))),
			'zone_id' => $this->input->get('zone_id')
		);

		$date = date('Y-m-d',strtotime($this->input->get('date_from'))).' to '.date('Y-m-d',strtotime($this->input->get('date_to')));

		$data['list'] = $this->billing_model->get_delinquent($arg);
		$data['date'] = $date;

		$filename = "delinquent_report_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('delinquent_report_export_view',$data);
	}

	public function get_consumption(){
		// $arg = array(
		// 	'date_from' => date('Y-m-d',strtotime($this->input->post('date_from'))),
		// 	'date_to' => date('Y-m-d',strtotime($this->input->post('date_to'))),
		// 	'zone_id' => $this->input->post('zone_id')
		// );

		// $data['list'] = $this->billing_model->get_consumption($arg);

		$data['list'] = $this->billing_model->get_consumption_yearly($this->input->post('year'));
		$data['previous'] = $this->billing_model->get_previous_consumption_yearly($this->input->post('year'));

		$this->load->view('consumption_report_table_view',$data);
	}

	public function export_consumption_report(){
		// $arg = array(
		// 	'date_from' => date('Y-m-d',strtotime($this->input->get('date_from'))),
		// 	'date_to' => date('Y-m-d',strtotime($this->input->get('date_to'))),
		// 	'zone_id' => $this->input->get('zone_id')
		// );

		// $date = date('Y-m-d',strtotime($this->input->get('date_from'))).' to '.date('Y-m-d',strtotime($this->input->get('date_to')));

		// $data['list'] = $this->billing_model->get_consumption($arg);
		// $data['date'] = $date;

		$date = $this->input->get('year');

		$data['list'] = $this->billing_model->get_consumption_yearly($this->input->get('year'));
		$data['previous'] = $this->billing_model->get_previous_consumption_yearly($this->input->get('year'));
		$data['date'] = $date;

		$filename = "consumption_report_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('consumption_report_export_view',$data);
	}

	public function get_collection(){
		$arg = array(
			// 'date_from' => date('Y-m-d',strtotime($this->input->post('date_from'))),
			// 'date_to' => date('Y-m-d',strtotime($this->input->post('date_to'))),
			// 'zone_id' => $this->input->post('zone_id')
			'year' => $this->input->post('year'),
			'month' => $this->input->post('month')
		);

		$data['list'] = $this->billing_model->get_consumption($arg);

		$this->load->view('collection_report_table_view',$data);
	}

	public function export_collection_report(){
		$arg = array(
			// 'date_from' => date('Y-m-d',strtotime($this->input->get('date_from'))),
			// 'date_to' => date('Y-m-d',strtotime($this->input->get('date_to'))),
			// 'zone_id' => $this->input->get('zone_id')
			'year' => $this->input->get('year'),
			'month' => $this->input->get('month')
		);

		$date = date('F',strtotime($this->input->get('month'))).' '.date('Y',strtotime($this->input->get('year')));

		$data['list'] = $this->billing_model->get_consumption($arg);
		$data['date'] = $date;

		$filename = "collection_report_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('collection_report_export_view',$data);
	}

	public function get_edit_manual(){
		$data['id'] = $this->input->post('id');
		$data['reading'] = $this->billing_model->get_edit_manual($this->input->post('id'));

		$this->load->view('billing_list_edit_view',$data);
	}

	public function update_manual(){
		$arg = array(
			'meter_id' => $this->input->post('meter_id'),
			'trans_date' => date('Y-m-d',strtotime($this->input->post('trans_date'))),
			'reading' => str_replace(',','',$this->input->post('reading')) 
		);
		echo $this->billing_model->update_manual($arg);
	}

	public function revert(){
		$id = $this->input->post('id');

		$update = array(
			'posted' => 'UNPOSTED',
			'posted_date' => ''
		);
		$this->db->where('id',$id);
		$this->db->update('meter_reading',$update);

		echo '1';
	}

	public function generate_summary_report(){
		$arg = array(
			'year' => date('Y',strtotime($this->input->post('year')))
		);

		echo $this->billing_model->generate_summary_report($arg);
	}

	public function get_summary_report(){
		$data['list'] = $this->billing_model->get_summary();

		$this->load->view('summary_report_table_view',$data);
	}

	public function export_summary_report(){
		$date = date('Y',strtotime($this->input->get('year')));

		$data['list'] = $this->billing_model->get_summary();
		$data['date'] = $date;

		$filename = "summary_report_".$date;

		header('Content-type: application/vnd.ms-excel');
        header("Content-Disposition: attachment; filename=$filename.xls");

		$this->load->view('summary_report_table_view',$data);
	}

}

?>