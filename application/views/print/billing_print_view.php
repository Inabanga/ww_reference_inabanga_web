<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Billing Statement</title>
<body>

	<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" width="300"></div> -->
				<div class="p_content" style="float:left;">
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
					<table style="width:100%;margin-top:2em;">
						<tbody>
							<tr>
								<th class="col-2">Customer Code:</th>
								<td style="width:10%;"></td>
								<td><?php echo $customer['acct_no']; ?></td>
							</tr>
							<tr>
								<th class="col-2">Customer Name:</th>
								<td style="width:10%;"></td>
								<td><?php echo $customer['applicant']; ?></td>
							</tr>
							<tr>
								<th class="col-2">Address:</th>
								<td style="width:10%;"></td>
								<td><?php echo $customer['address']; ?></td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="p_content" style="float:right;">
					<table style="width:100%;margin-top:2em;">
						<tbody>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="border text-center"><?php echo $title;?></th>
							</tr>
							<tr>
								<th></th>
								<th style="text-align:right;">Trans No. :</th>
								<td style="text-align:right;"><?php echo $customer['trans_no'];?></td>
							</tr>
							<tr>
								<th></th>
								<th style="text-align:right;">Date :</th>
								<td style="text-align:right;"><?php echo date('m/d/Y',strtotime($customer['trans_date'])); ?></td>
							</tr>
							<tr>
								<th></th>
								<th style="text-align:right;">Rate:</th>
								<td style="text-align:right;"><?php echo number_format($customer['rate'],2);?></td>
							</tr>
							<tr>
								<th></th>
								<th style="text-align:right;">Reading:</th>
								<td style="text-align:right;"><?php echo $customer['reading'];?></td>
							</tr>
							<tr>
								<th></th>
								<th style="text-align:right;">Previous Balance:</th>
								<td style="text-align:right;"><?php echo number_format($customer['previous_balance'],2);?></td>
							</tr>
							<tr>
								<th></th>
								<th style="text-align:right;">Current Balance:</th>
								<td style="text-align:right;"><?php echo number_format($customer['current_balance'],2);?></td>
							</tr>
							<tr style="border-top:2px solid;">
								<th></th>
								<th style="text-align:right;">Total Balance:</th>
								<td style="font-weight:bold;text-align:right;"><?php echo number_format($customer['total_balance'],2);?></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div> 
			<div class="table_content">
				<table style="width:100%;">
					<tr>
						&nbsp;
					</tr>
				</table>
			
				<table style="width:100%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
							<th style="width:30%" class="text-center border_bottom">TRANS DATE</th>
							<td style="width:1%"></td>
							<th style="width:30%" class="text-center border_bottom border_bottom">TRANS NO</th>
							<td style="width:1%"></td>
							<th style="width:10%" class="text-center border_bottom border_bottom">AMOUNT</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$total = 0;
                  			if(count($payment) > 0){
                  				foreach($payment as $row){
                  					$total = $total + $row['total_amount_paid'];
                  		?>
                    	<tr>
                    		<td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                    		<td style="width:1%"></td>
                    		<td style="text-align:center;"><?php echo $row['trans_no'];?></td>
                    		<td style="width:1%"></td>
                    		<td style="text-align:right;"><?php echo number_format(round($row['total_amount_paid'],2),2);?></td>
                    	</tr>
                    	<?php
                    			}
                    		}else{
                    	?>
                    	<tr>
                    		<td colspan="5" style="text-align:center;font-weight:bold;">-- NO DATA AVAILABLE --</td>
                    	</tr>
                    	<?php
                    		}
                    	?>
					</tbody>
					<tfoot>
						<tr class="dash">
							<td>&nbsp;</td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">TOTAL:</td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format(round($total,2),2);?></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>

</body>
</html>