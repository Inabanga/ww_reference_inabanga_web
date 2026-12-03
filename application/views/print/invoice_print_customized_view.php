<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Invoice</title>
<body>

<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<div class="p_logo" style="float:center;"><img src="<?php echo base_url('images/dcd_logo.jpg');?>"></div>
				<div class="p_content" style="float:left;">
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
				</div>
			</div> 
			<div class="table_content" style="margin-top:15px;">
				<table style="width: 100%;margin-top:15px;">
				<tbody>
				<tr>
					<th>To:</th>
					<td colspan='3' class="col-3"><?php echo $main['customer']; ?></td>
					<th colspan="2" class="border text-center"><?php echo $title;?></th>
				
				</tr>
				<tr>
					<td></td>
					<td colspan='3' class="col-8"><?php echo ''; ?></td>
					<th class="">Invoice No. :</th>
					<td><?php echo $main['trans_no'];?></td>
				</tr>
				<tr>
					<td colspan="4"></td>
					<th class="right">Date :</th>
					<td><?php echo date('m/d/Y',strtotime($main['trans_date'])); ?></td>
				</tr>
				<tr>
					<th class="col-2">Payment Due:</th>
					<td class="col-3"><?php echo date('m/d/Y',strtotime($ref_main['due_date']));  ?></td>
					<th class="right">Bank:</th>
					<td><?php echo $main['bank'];?></td>
					<th class="right">Check No:</th>
					<td><?php echo $main['check_no'];?></td>
				</tr>
				</tbody>
			</table>
		
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr class="border_top">
						<th style="width:5%" class="text-center border_bottom">P A R T I C U L A R</th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom border_bottom">A M O U N T</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<?php
                  			if($main['reference_no'] != ""){
                  		?>
                    	<tr>
                    		<td><?php echo $main['reference_no'];?></td>
                    		<td style="width:1%"></td>
                    		<td>&nbsp;</td>
                    	</tr>
                    	<?php
                    		}

                    		if($main['notes'] != ""){
                    	?>
                    	<tr>
                    		<td><?php echo $main['notes'];?></td>
                    		<td style="width:1%"></td>
                    		<td>&nbsp;</td>
                    	</tr>
                    	<?php
                    		}
                    	?>
					</tr>
				</tbody>
				<tfoot>
					<tr class="dash">
						<td>PROJECT: <strong><?php echo $main['project_no'].' '.$main['notes'];?></strong></td>
						<td style="width:1%"></td>
					    <td style="text-align:right;font-weight:bold;"><?php echo number_format(round($main['exact_amount'],2),2);?></td>
					</tr>
				</tfoot>
			</table> 

			<table style="width:100%;margin-top:20px;" class="item-table">
				<thead class="tb_padding">
					<tr class="border_top">
						<th style="width:5%" class="text-center border_bottom">J O U R N A L  E N T R I E S</th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom border_bottom">D E B I T</th>
						<td style="width:1%"></td>
						<th style="width:5%" class="text-center border_bottom border_bottom">C R E D I T</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(count($details) > 0){
							foreach($details as $row){
					?>
					<tr>
						<td><?php echo $row['account_name'];?></td>
						<td style="width:1%"></td>
						<td class="number" style="text-align:right;"><?php if($row['debit_amount'] > 0 && $row['credit_amount'] == 0){ echo number_format(round($row['debit_amount'],2),2); } ?></td>
						<td style="width:1%"></td>
						<td style="text-align:right;"><?php if($row['debit_amount'] == 0 && $row['credit_amount'] > 0){ echo number_format(round($row['credit_amount'],2),2); } ?></td>
					</tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
			</div>
	</div>
	<div class="row run_date">
		<div class="col-md-12">
			<div class="pull-right">
				Run Date :
				<span class="time_date"><span id="date">No Date</span> &nbsp; <span id="time">No Time</span> -&nbsp;<span><?php echo $this->session->userdata('username'); ?></span></span>
			</div>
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
});

</script>