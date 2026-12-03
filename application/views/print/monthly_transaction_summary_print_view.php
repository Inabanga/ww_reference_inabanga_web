<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Monthly Billing Adjustment</title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head">
				<div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div>
				<div class="p_content" style="float:left;">
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
					<!-- <div class="p_header"><?php echo $datefrom.' - '.$dateto; ?></div> -->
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
			<div class="table_content">	
				<table style="width:90%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
							<th class="text-center border_bottom" style="width:11%;">Zone</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:11%;">Water | Bill</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:11%;">Penalty</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:11%;">Discount</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:11%;">Payment</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:11%;">Senior Citizen</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:11%;">W-Tax</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:11%;">Adjustment</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$total_bill = 0;
							$total_penalty = 0;
							$total_discount = 0;
							$total_payment = 0;
							$total_sencitizen = 0;
							$total_wtax = 0;
							$total_adjustment = 0;

				            if(!empty($list)){
				                foreach($list as $row){
				                	$total_bill += $row['water_bill'];
				                	$total_penalty += $row['penalty'];
				                	$total_discount += $row['discount'];
				                	$total_payment += $row['payment'];
				                	$total_sencitizen += $row['senior_citizen'];
				                	$total_wtax += $row['w_tax'];
				                	$total_adjustment += $row['adjustment'];
				        ?>
				        <tr>
				            <td class="text-left"><?php echo $row['zone_id'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['water_bill'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['discount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['payment'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['senior_citizen'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['w_tax'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['adjustment'],2);?></td>
				        </tr>
				        <?php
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
							<td colspan="22">&nbsp;</td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						</tr>
						<tr>
							<td class="text-right"><b>TOTAL:</b></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_bill,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_penalty,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_discount,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_payment,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_sencitizen,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_wtax,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_adjustment,2);?></td>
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