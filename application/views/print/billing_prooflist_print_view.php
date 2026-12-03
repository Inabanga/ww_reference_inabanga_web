<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Billing Prooflist</title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content" style="float:left;">
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
					<div class="p_header">Report Date: <?php echo date('m-d-Y'); ?></div>
				</div>
				<div class="p_content" style="float:right;">
					<table style="width:100%;margin-top:2em;">
						<tbody>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="border text-center"><?php echo $title;?></th>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="table_content" align="center">	
				<table style="width:90%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
                            <th class="text-center border_bottom" style="width:7%;">Account No.</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Reference No.</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:15%;">Customer Name</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Transaction No.</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Reading</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:4%;">Usage</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:6%;">Bill Amount</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Discount</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Advance</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Rebates</th>
						</tr>
					</thead>
					<tbody>
						<?php

							$limit = 70;

							$pages = round(count($list) / $limit);
							$reminder = count($list) - ($pages * $limit);
							$pages = ($reminder > 0)? $pages + 1:$pages;

							# style='page-break-before: always'

							$page_total_reading = 0;
							$page_total_usage = 0;
							$page_total_bill_amount = 0;
							$page_total_discount = 0;
							$page_total_advance = 0;
							$page_total_rebates = 0;
							$total_reading = 0;
							$total_usage = 0;
							$total_bill_amount = 0;
							$total_discount = 0;
							$total_advance = 0;
							$total_rebates = 0;
							$count = 0;
							$style = '';

				            if(!empty($list)){
				                foreach($list as $row){
				                	if($count == $limit){
				                		$page_total_reading = 0;
										$page_total_usage = 0;
										$page_total_bill_amount = 0;
										$page_total_discount = 0;
										$page_total_advance = 0;
										$page_total_rebates = 0;
										$count = 0;
										$style = "style='page-break-before: always'";
				                	}else{ $style = '';}
				        ?>
				        <tr <?php echo $style?>>
				            <td class="text-center" style="font-size: 15px;"><?php echo $row['account_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"  style="font-size: 15px;"><?php echo $row['acct_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-left"  style="font-size: 15px;"><?php echo $row['applicant'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-left"  style="font-size: 15px;"><?php echo $row['trans_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo $row['current_reading'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo $row['usage_val'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['orig_bill_amount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['discount_amount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['advance_amount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['rebates'],2);?></td>
				        </tr><!-- 
				        <tr class="dash">
							<td colspan="5" class="text-right"><b>TOTAL AMOUNT : </b></td>
							<td style="width:1%"></td>
						    <td style="text-align:center;font-weight:bold;"><?php echo $count;?></td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_reading;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_usage;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_bill_amount,2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_arrear,2);?></td>
						</tr> -->
				        <?php
				        			$page_total_reading += $row['current_reading'];
				        			$page_total_usage += $row['usage_val'];
				        			$page_total_bill_amount += $row['orig_bill_amount'];
				        			$page_total_discount += $row['discount_amount'];
				        			$page_total_advance += $row['advance_amount'];
				        			$page_total_rebates += $row['rebates'];
				        			$total_reading += $row['current_reading'];
				        			$total_usage += $row['usage_val'];
				        			$total_bill_amount += $row['orig_bill_amount'];
				        			$total_discount += $row['discount_amount'];
				        			$total_advance += $row['advance_amount'];
				        			$total_rebates += $row['rebates'];
				        			$count++;
				                }
				            }else{
				        ?>
				        <tr>
                    		<td colspan="26" style="text-align:center;font-weight:bold;">-- NO DATA AVAILABLE --</td>
                    	</tr>
				        <?php
				        	}
				        ?>
					</tbody>
					<tfoot>
						<tr class="dash">
							<td colspan="11">&nbsp;</td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						</tr>
						<tr>
							<td colspan="5" class="text-right"><b>TOTAL AMOUNT : </b></td>
							<td style="width:1%"></td>
						    <td style="text-align:center;font-weight:bold;"><?php echo count($list);?></td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_reading;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_usage;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_bill_amount,2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_discount,2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_advance,2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_rebates,2);?></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>

</body>
<script>
	$(document).ready(function(){
		// window.print();
		// window.close();	
	});
</script>
</html>