<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Customer_ledger_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
		
		// Set table name
        $this->table = 'ledger';
        // Set orderable column fields
        $this->column_order = array('id','trans_no','trans_date','particulars','reading_date','reading','usage','penalty_date','disconnection_date','debit','credit','balance');
        // Set searchable column fields
        $this->column_search = array('trans_date','particulars');
        // Set default order
        $this->order = array('trans_date' => 'asc','id' => 'asc');
	}

	private function _get_datatables_query($customer_id)
    {

        $this->db->from($this->table);
        $this->db->where('customer_id',$customer_id);
		$this->db->where('mode','ACTIVE');

        $i = 0;
        foreach ($this->column_search as $item) // loop column
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {

                if($i===0) // first loop
                {
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                
            }
            $i++;
        }

        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);

        }
        elseif (isset($this->order)) // default order processing
        {
            $order = $this->order;

            $this->db->order_by(key($order), $order[key($order)]);

        }
    }

    public function count_filtered($customer_id)
    {
        $this->_get_datatables_query($customer_id);
       	$this->db->where('customer_id',$customer_id);
        $query = $this->db->get();
       
        return $query->num_rows();
    }

    public function count_all($customer_id)
    {
        $this->db->from($this->table);
        $this->db->where('customer_id',$customer_id);
        
        return $this->db->count_all_results();
    }

	public function get_ledger($customer_id){
		$this->_get_datatables_query($customer_id);
        
        $query = $this->db->get();
        
        return $query->result();
	}

	public function get_customer_ledger_list($arg){
		$id = $arg['applicant'];
		
		$sql = "SELECT * FROM customer_ledger WHERE customer_id = '{$id}' ORDER BY trans_date ASC";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_ledger_list($arg){
		$id = $arg['applicant'];
		
		// $this->db->select('*');
		// $this->db->from('ledger');
		// $this->db->where('customer_id',$id);
		// $this->db->where('type IS','NULL');
		// $this->db->order_by('trans_date','ASC');
		// $this->db->order_by('id','ASC');
		// $query = $this->db->get();

		$where1 = "";

		if($arg['view_all'] == 'false'){
			$where1 = " AND (debit <> '0' OR credit <> '0')";
		}

		$sql = "SELECT *,(SELECT reading_date FROM meter_reading WHERE meter_reading.id = ledger.trans_id AND ledger.trans_type = 'BILLING') 'read_date'  FROM ledger WHERE customer_id = '{$id}' AND trans_type <> 'PENALTY' {$where1} ORDER BY id ASC";
		$query = $this->db->query($sql);
		
		/*$sql = "SELECT
					a.id,
					a.trans_no,
					a.trans_date,
					a.reading_date,
					a.particulars,
					a.reading,
					a.usage,
					a.debit,
					a.credit,
					a.balance,
					a.user
				FROM (SELECT
					z.id,
					z.trans_no,
					z.trans_date,
					z.reading_date,
					z.particulars,
					z.reading,
					z.usage,
					z.debit,
					z.credit,
					z.balance,
					z.user
				    FROM (SELECT 
						customer_ledger.id,
						trans_no,
						trans_date,
						reading_date,
						particulars,
						reading,
						customer_ledger.usage,
						debit,
						credit,
						balance,
						customer_ledger.user
					FROM customer_ledger
					WHERE customer_id = '{$id}'
					AND customer_ledger.type = 'STAGGARD'
					ORDER BY trans_date ASC
				    ) z
				    
				    UNION 
				    
				    SELECT
				    	id,
						trans_no,
						trans_date,
						reading_date,
						particulars,
						reading,
						m.usage,
						debit,
						credit,
						balance,
						m.user
					FROM (SELECT
							k.id,
							k.trans_no,
							k.trans_date,
							k.reading_date,
							k.particulars,
							k.reading,
							k.usage,
							k.debit,
							k.credit,
							k.balance,
							k.user
						FROM (SELECT
								id,
								trans_no,
								trans_date,
								reading_date,
								particulars,
								reading,
								ledger.usage,
								debit,
								credit,
								balance,
								ledger.user
						     FROM ledger
						     WHERE customer_id = '{$id}'
						     AND trans_type <> 'APPLICATION'
						     ORDER BY trans_date ASC,id ASC) k
					    ) m
				) a 
				ORDER BY trans_date ASC, id ASC";
		$query = $this->db->query($sql);*/

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function get_promissory_details($arg){
		$trans_id = $arg['trans_id'];
		$customer_id = $arg['customer_id'];

		$sql = "SELECT * FROM customer_ledger WHERE trans_id = '{$trans_id}' AND trans_type = 'PROMISSORY'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function delete_ledger_bypass($arg){
		// $this->db->where('id',$arg['id']);
		// $this->db->delete('ledger');

		$update = array('mode' => 'INACTIVE');
		$this->db->where('id',$arg['id']);
		$this->db->update('ledger',$update);

		return true;
	}

	public function get_double_entry(){
		$sql = "SELECT
					customer_id,
					customer_name,
					COUNT(*) 'double_entry',
					trans_date
				FROM ledger
				WHERE trans_type = 'BILLING'
				AND trans_date BETWEEN '2021-05-01' AND  '2021-11-30'
				GROUP BY customer_id,trans_date
				HAVING double_entry > 1";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	public function get_ledger_list_duplicate($arg){
		$id = $arg['applicant'];
		$trans_date = $arg['trans_date'];

		$where1 = "";

		if($arg['view_all'] == 'false'){
			$where1 = " AND (debit <> '0' OR credit <> '0')";
		}

		$sql = "SELECT * FROM ledger WHERE customer_id = '{$id}' AND trans_type = 'BILLING' AND trans_date = '{$trans_date}' ORDER BY id ASC";
		$query = $this->db->query($sql);
		

		if($query->num_rows() > 0){
			return $query->result_array();
		}
	}

	public function delete_all(){
		$sql = "SELECT * FROM ledger WHERE debit = '0' AND credit = '0'";
		$result = $this->db->query($sql);

		if($result->num_rows() > 0){
			foreach($result->result_array() as $row){
				$update = array('mode' => 'INACTIVE');
				// $this->db->where('id',$row['id']);
				// $this->db->delete('ledger');
			}
		}

		return true;
	}

}

?>