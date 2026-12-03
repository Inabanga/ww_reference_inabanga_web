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
			<div class="print_head" style="top: 0px;width:100%;" align="center">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content">
					<div class="p_header" style=" font-size: 15px;"><?php echo $header['title']; ?></div>
					<div class="p_header" style=" font-size: 15px;">POBLACION, INABANGA, BOHOL</div>
					<div class="p_header" style=" font-size: 15px;"><?php echo $title;?></div>
					<div class="p_header" style=" font-size: 15px;"><?php echo date('F d, Y'); ?></div>
				</div>
				<!-- <div class="p_content" style="float:right;">
					<table style="width:100%;margin-top:2em;">
						<tbody>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="border text-center"><?php echo $title;?></th>
							</tr>
						</tbody>
					</table>
				</div> -->
			</div> 
			<div class="table_content">	
				<table style="width:100%;margin-top:5em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
							<th class="text-center border_bottom" style="width:6%;">Date</th>
							<td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">BAM No.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Account No.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:20%;">Customer Name</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:6%;">Usage</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Adjusted Amount</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Penalty</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Amount Paid</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Rebates</th>
						</tr>
					</thead>
					<tbody>
						<?php
				            if(!empty($list)){
				                foreach($list as $row){
				        ?>
				        <tr>
				            <td class="text-center"><?php echo $row['date'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['bam_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['account_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-left"><?php echo $row['customer_name'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['usage'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['adjusted_amount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['amount_paid'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['rebates'],2);?></td>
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