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
				<div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div>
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
			<div class="table_content">	
				<table style="width:90%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
                            <th class="text-center border_bottom" style="width:13%;">Zone</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:13%;">Usage (cu.m.)</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:13%;">Water Sales</th> 
                            <!--<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Penalty</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Discount</th> -->
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:13%;">Sen. Citizen</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:13%;">Bills Paid in Advance</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:13%;">Conns Billed</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:13%;">Bills Issued</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$total_usage = 0;
							$total_bill_amount = 0;
							$total_sencitizen = 0;
							$total_advance = 0;
							$total_conn = 0;
							$total_issued = 0;

				            if(!empty($list)){
				                foreach($list as $row){
				        ?>
				        <tr>
				            <td class="text-center"><?php echo $row['zone_id'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['usage'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo number_format($row['water_sales'],2);?></td>
				            <!-- <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['discount'],2);?></td> -->
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['senior_citizen'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['advance_paid'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo $row['conn_billed'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo $row['billed_issued'];?></td>
				        </tr>
				        <?php
				        			$total_usage += $row['usage'];
				        			$total_bill_amount += $row['water_sales'];
				        			$total_sencitizen += $row['senior_citizen'];
				        			$total_advance += $row['advance_paid'];
				        			$total_conn += $row['conn_billed'];
				        			$total_issued += $row['billed_issued'];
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
							<td class="text-right"><b>TOTAL AMOUNT : </b></td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_usage;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_bill_amount, 2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_sencitizen,2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_advance,2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_conn,2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_issued,2);?></td>
						</tr>
					</tfoot>
				</table>
				<div align="center" style="margin-top: 100px;">
					<table style="width:75%;">
						<tr>
							<td>Prepared by</td>
							<td>&nbsp;</td>
							<td>Noted by</td>
						</tr>
						<tr>
							<td class="text-center"><u><?php if(!empty($prepared)){echo $prepared['user_fullname']; }?></u></td>
							<td class="text-center">____________________</td>
							<td class="text-center"><u><?php if(!empty($signatory)){echo $signatory['user_fullname'];}?></u></td>
						</tr>
						<tr>
							<td class="text-center"></td>
							<td class="text-center"></td>
							<td class="text-center">Comm'l. Div. Mgr.</td>
						</tr>
					</table>
				</div>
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