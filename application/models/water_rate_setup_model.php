<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Water_rate_setup_model extends CI_Model{
	public function __construct(){
		parent :: __construct();
	}

	//display data
	public function get_all_data(){
		$this->db->select("*,(SELECT classification_name FROM setup_classification WHERE classification_id = id AND status = 'ACTIVE') 'classification',(SELECT classification_code FROM setup_classification WHERE classification_id = id AND status = 'ACTIVE') 'classification_code'");
		$this->db->from('setup_rate');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//check class sizecode
	public function check_class_sizescode($arg){
		$id = $arg['id'];
		$class_id = $arg['classification_id'];
		$sizes_code = $arg['sizes_code'];

		$sql = "SELECT * FROM setup_rate WHERE classification_id = '{$class_id}' AND sizes_code = '{$sizes_code}' AND id <> '{$id}' AND status = 'ACTIVE'";
		$result = $this->db->query($sql);

		return $result->num_rows();
	}

	//save water rate
	public function save_water_rate($arg){
		$this->db->trans_begin();

		$insert = array(
				'classification_id' => $arg['classification_id'],
				'sizes_code' => $arg['sizes_code'],
				'sizes' => $arg['sizes'],
				'class_name' =>$arg['class_name'],
				'minimum_charge' => $arg['minimum_charge'],
				'commodity_charge1120' => $arg['commodity_charge1120'],
				'commodity_charge2130' => $arg['commodity_charge2130'],
				'commodity_charge3140' => $arg['commodity_charge3140'],
				'commodity_charge41up' => $arg['commodity_charge41up'],
				'commodity_chargeabove' => $arg['commodity_chargeabove']
			);
		$this->db->insert('setup_rate',$insert);

		$id = $this->db->insert_id();

		/*for($i = 10; $i < 42; $i++){
            if($i == 10){
            	$insert = array(
            				'rate_id' => $id,
            				'consumed' => $i,
            				'computed' => $arg['minimum_charge']
            		);
            	$this->db->insert('setup_rate_details',$insert);
            }else{
            	$userIput =  $i;
			    $totalPayment = 0;
			    $daysbracket = 0;
			    $d11_20 = $arg['commodity_charge1120'];
			    $d21_30 = $arg['commodity_charge2130'];
			    $d31_40 = $arg['commodity_charge3140'];
			    $d41_up = $arg['commodity_charge41up'];
			    $min = $arg['minimum_charge'];
			    $comCharge1120 = 0;
			    $comCharge2130 = 0;
			    $comCharge3140 = 0;
			    $comCharge41up = 0;
				
				$daysbracket = $userIput/10;
				if ($daysbracket >=0 && $daysbracket < 1){
			    	$totalPayment = $min;
			    }
				else if($daysbracket >= 1 && $daysbracket < 2){
					$totalPayment = ($userIput - 10) * $d11_20;
					$totalPayment = $totalPayment + $min;
				}
				elseif ($daysbracket >= 2 && $daysbracket < 3) {
					$comCharge1120 = $d11_20 * 10;
					$comCharge2130 = ($userIput - 20) * $d21_30;
					$totalPayment = $comCharge1120 + $comCharge2130 +$min;
				}
			    else if ($daysbracket >=3 && $daysbracket < 4){
			    	$comCharge1120 = $d11_20 * 10;
			    	$comCharge2130 = $d21_30 * 10;
					$comCharge3140 = ($userIput - 30) * $d31_40;
					$totalPayment = $comCharge1120 + $comCharge3140 + $comCharge2130 + $min;
			    }
			     else if ($daysbracket >=4 ){
			    	$comCharge1120 = $d11_20 * 10;
			    	$comCharge2130 = $d21_30 * 10;
			    	$comCharge3140 = $d31_40 * 10;
			    	$comCharge41up = ($userIput - 40) * $d41_up;
					$totalPayment = $comCharge1120 + $comCharge2130 + $comCharge3140 + $comCharge41up + $min;
			    }

			    $insert = array(
			    			'rate_id' => $id,
			    			'consumed' => $i,
			    			'computed' => $totalPayment
			    	);
			    $this->db->insert('setup_rate_details',$insert);
            }
        }*/

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//update wate rate
	public function update_water_rate($arg){
		$this->db->trans_begin();

		$update = array(
				'classification_id' => $arg['classification_id'],
				'sizes_code' => $arg['sizes_code'],
				'sizes' => $arg['sizes'],
				'minimum_charge' => $arg['minimum_charge'],
				'commodity_charge1120' => $arg['commodity_charge1120'],
				'commodity_charge2130' => $arg['commodity_charge2130'],
				'commodity_charge3140' => $arg['commodity_charge3140'],
				'commodity_charge41up' => $arg['commodity_charge41up'],
				'commodity_chargeabove' => $arg['commodity_chargeabove']				
			);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_rate',$update);

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	//delete water rate
	public function delete_water_rate($arg){
		$this->db->trans_begin();

		$this->db->where('id',$arg['id']);
		$this->db->delete('setup_rate');

		if ($this->db->trans_status() === FALSE){
		    $this->db->trans_rollback();
		    return false;
		}else{
		    $this->db->trans_commit();
		    return true;
		}
	}

	public function get_main_id($id){
		$this->db->select("*,(SELECT classification_name FROM setup_classification WHERE classification_id = id AND status = 'ACTIVE') 'classification'");
		$this->db->from('setup_rate');
		$this->db->where('id',$id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->row_array();
		}
	}

	public function get_detail_id($id){
		$this->db->select("*");
		$this->db->from('setup_rate_details');
		$this->db->where('rate_id',$id);
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//display data meter brand
	public function get_all_brand_data(){
		$this->db->select('*');
		$this->db->from('setup_meter_brand');
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		if($result->num_rows() > 0){
			return $result->result_array();
		}
	}

	//save meter brand
	public function save_meter_brand($arg){
		$insert = array(
				'brand_name' => $arg['meter_brand'],
				'brand_code' => $arg['meter_brand_code']
		);
		$this->db->insert('setup_meter_brand',$insert);

		return true;
	}

	//update meter brand
	public function update_meter_brand($arg){
		$update = array(
					'brand_name' => $arg['meter_brand'],
					'brand_code' => $arg['meter_brand_code']
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_meter_brand',$update);

		return true;
	}

	//delete meter brand
	public function delete_meter_brand($arg){
		$update = array(
					'status' => 'INACTIVE'
		);
		$this->db->where('id',$arg['id']);
		$this->db->update('setup_meter_brand',$update);

		return true;
	}

	//check duplicate meter brand
	public function check_duplicate_code($arg){
		$id = $arg['id'];
		$code = $arg['code'];

		$this->db->select('*');
		$this->db->from('setup_meter_brand');
		$this->db->where('brand_code',$code);
		$this->db->where('id <>',$id);
		$this->db->where('status','ACTIVE');
		$result = $this->db->get();

		return $result->num_rows();
	}
}