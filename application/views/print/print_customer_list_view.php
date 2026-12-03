<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('jquery-ui/jquery-ui.css');?>" type="text/css">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
	<script src="<?php echo site_url('bootstrap/js/jquery-1.11.1.min.js');?>"></script>
	<script type="text/javascript" src="<?php echo site_url('jquery-ui/jquery-ui.js');?>"></script>

	<style>	
		table thead   {display: table-header-group;   } 
		table tfoot   {display: table-footer-group;   }		
	</style>
</head>
<title>Print - Customer List</title>
<body>
	<div class="container" style="width:1500px;">
		<div class="">
			<div id="summary_dialog" style="overflow-x:hidden;"></div>

			<div class="table_content">
				
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr>
						<th colspan = '17'>
							<div class="print_head">
								<div>
									<div class="p_title"><?php echo $header['title']; ?></div>
									<div class="p_header"><?php echo $header['address']; ?></div>
									<div class="p_header"><?php echo $header['contact']; ?></div>
								</div>
							</div>  
						</th>
					</tr>
					<tr>
						<td colspan='14' class="col-9"></td>
						<th class="border text-center" colspan="3">Customer List</th>
					</tr>
					<tr>
						<td class="col-8" colspan='14'></td>
						<td colspan="3"><b>Zone : </b><?php echo $zone['project_name']; ?> &nbsp;&nbsp; <b>Book : </b> <?php echo $zone['book']; ?></td>
					</tr>
					<tr class="border_top">
						<th style="width:5%;" class="text-center" ><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Account No</div></th>
						<td style="width:1%;"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Reference No</div></th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Customer Name</div></th>
						<td style="width:1%"></td>
						<th style="width:10%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Meter No/Meter Brand</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Water Rate</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Inspection Date</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Approval Date</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Installation Date</div></th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center"><div style="display:block;border:1.4px solid #000;border-top:none;border-left:none;border-right:none">Activation Date</div></th>
					</tr>
				</thead>
				<tbody id="summarytbody">
					<?php 
						if(!empty($customer_list)){
							foreach($customer_list as $row):
					?>
					<tr>
						<td class="view_summary item_details text-center" data-id="<?php echo $row['id']; ?>"><a style="color:black;cursor:pointer;"><?php echo $row['account_no']; ?></a></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['acct_no']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['applicant']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['mtr_no'].'/'.$row['mtr_brand']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo $row['class_name']; ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo date('m/d/Y',strtotime($row['insp_date'])); ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo date('m/d/Y',strtotime($row['approved_date'])); ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo date('m/d/Y',strtotime($row['inst_date'])); ?></td>
						<td style="width:1%"></td>
						<td class="text-center"><?php echo date('m/d/Y',strtotime($row['activation_date'])); ?></td>
					</tr>
					<?php 
							endforeach; 
						}else{
					?>
					<tr>
						<td colspan="17" class="text-center no_data"> Empty </td>
					</tr>
					<?php
						}
					?>
					<tr class="dash">	
						<td colspan='15'></td>
						<td colspan="2" class="text-center number"><?php if(!empty($customer_list)){ echo count($customer_list); }?>&nbsp;Item(s)</td>
					</tr>
					<tr class="">
						<td colspan = '17'>&nbsp;</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td colspan = '17'>
							<div class="row run_date">
								<div class="col-md-12">
									<div class="pull-right">
										Run Date :
										<span class="time_date"><span id="date">No Date</span> &nbsp; <span id="time">No Time</span> -&nbsp;<span><?php echo $this->session->userdata('username'); ?></span></span>
									</div>
								</div>
							</div>
						</td>
					</tr>
				</tfoot>
			</table>
			</div>
		</div>
	</div>
</body>
</html>
<script>
$(function(){

	var d = new Date();

	var month = d.getMonth()+1;
	var day = d.getDate();

	var output = d.getFullYear() + '/' +
	    (month<10 ? '0' : '') + month + '/' +
	    (day<10 ? '0' : '') + day;

	var dt = new Date();
	var time = dt.getHours() + ":" + dt.getMinutes() + ":" + dt.getSeconds();

	    $('#date').html(output);
	    $('#time').html(time);


	    // window.print();
	    // window.close();

});

</script>