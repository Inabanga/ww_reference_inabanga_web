<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Delinquency Report</title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content" style="float:left;">
					<div class="p_header"><h3><?php echo $header['title']; ?></h3></div>
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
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

			<div style="clear:both;"></div>

			<div class="table_content" align="center">	
				<table style="width:90%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
							<?php if($zone_id != '0'){ ?>
                            <th class="text-center border_bottom" style="width:7%;">Account No.</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Reference No.</th>
                            <td style="width:2%"></td>
                        	<?php } ?>
                            <th class="text-center border_bottom" style="width:15%;">Customer Name</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Amount</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Due Date</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$total = 0;
				            if(!empty($list)){
				                foreach($list as $row){
				                	$total = $total + $row['amount'];
				        ?>
				        <tr>
				        	<?php if($zone_id != '0'){ ?>
				            <td class="text-center" style="font-size: 15px;"><?php echo $row['account_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"  style="font-size: 15px;"><?php echo $row['reference_no'];?></td>
				            <td style="width:1%"></td>
				            <?php } ?>
				            <td class="text-left"  style="font-size: 15px;"><?php echo $row['customer_name'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['amount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"  style="font-size: 15px;"><?php echo date('m/d/Y',strtotime($row['due_date']));?></td>
				        </tr>
				        <?php
				                }
				            }
				        ?>
					</tbody>
					<tfoot>
						<tr class="dash">
							<?php if($zone_id != '0'){ ?>
							<td colspan="5">&nbsp;</td>
							<td style="width:1%"></td>
							<?php }else{ ?>
							<td style="text-align:right;font-weight:bold;">&nbsp;</td>
						    <td style="width:1%"></td>
							<?php } ?>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						</tr>
						<tr>
							<?php if($zone_id != '0'){ ?>
							<td colspan="5" class="text-right"><b>TOTAL AMOUNT : </b></td>
							<td style="width:1%"></td>
							<?php }else{ ?>
							<td class="text-right"><b>TOTAL AMOUNT : </b></td>
							<td style="width:1%"></td>
							<?php } ?>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total,2);?></td>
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
		window.print();
		window.close();	
	});
</script>
</html>