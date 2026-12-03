<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - <?php echo $title; ?></title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<!-- <div class="print_head">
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
			</div> -->
			<div class="table_content" align="center">	
				<table style="width:90%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr><th class="text-center" colspan="19">INABANGA WATER DISTRICT</th></tr>
						<tr><th class="text-center" colspan="19">INABANGA BOHOL</th></tr>
						<tr><th class="text-center" colspan="19"><?php echo $title;?></th></tr>
						<tr><th class="text-center" colspan="19">As of <?php echo date('F d, Y', strtotime($date));?></th></tr>
                        <tr class="border_top">
                            <th class="text-center " colspan="8"></th>
                            <th class="text-center " colspan="9" >Days in Arrears</th>
                            <th class="text-center " colspan="2"></th>
                        </tr>
                    </thead>
					<tbody>
						<tr>
	                        <th class="text-center border_bottom">Zone</th>
	                        <td style="width:1%"></td>
	                        <th class="text-center border_bottom">Total Receivables</th>
	                        <td style="width:1%"></td>
	                        <th class="text-center border_bottom">Total Arrears</th>
	                        <td style="width:1%"></td>
							<th class="text-center border_bottom">Current</th>
	                        <td style="width:1%"></td>
	                        <th class="text-center border_bottom">16 - 30</th>
	                        <td style="width:1%"></td>
	                        <th class="text-center border_bottom">31 - 60</th>
	                        <td style="width:1%"></td>
	                        <th class="text-center border_bottom">61 - 90</th>
	                        <td style="width:1%"></td>
	                        <th class="text-center border_bottom">91 - 120</th>
	                        <td style="width:1%"></td>
	                        <th class="text-center border_bottom">Over 120</th>
	                        <td style="width:1%"></td>
	                        <th class="text-center border_bottom">No. of Conns</th>
	                    </tr>
						<?php

							$total_receivables = 0;
							$total_current = 0;
							$total_arrears = 0;
							$total_1630 = 0;
							$total_3160 = 0;
							$total_6190 = 0;
							$total_91120 = 0;
							$total_over120 = 0;
							$total_connections = 0;

				            if(!empty($list)){
				                foreach($list as $row){

				                	$total_receivables += $row['total_receivables'];
									$total_arrears += $row['total_arrears'];
									$total_current += $row['current'];
									$total_1630 += $row['16-30'];
									$total_3160 += $row['31-60'];
									$total_6190 += $row['61-90'];
									$total_91120 += $row['91-120'];
									$total_over120 += $row['over_120'];
									$total_connections += $row['no_connections'];
				        ?>
				        <tr >
				            <td class="text-center" style="font-size: 15px;"><?php echo $row['zone_id'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['total_receivables'], 2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['total_arrears'], 2);?></td>
				            <td style="width:1%"></td>
							<td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['current'], 2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['16-30'], 2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['31-60'], 2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['61-90'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['91-120'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['over_120'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo number_format($row['no_connections']);?></td>
				        </tr>
				        <?php } }else{ ?>
				        <tr>
                    		<td colspan="26" style="text-align:center;font-weight:bold;">-- NO DATA AVAILABLE --</td>
                    	</tr>
				        <?php } ?>
					</tbody>
					<tfoot>
						<tr >
				            <td class="text-center border_top" style="font-size: 15px; border-bottom-style: double;">TOTAL</td>
				            <td style="width:1%"></td>
				            <td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_receivables, 2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_arrears, 2);?></td>
				            <td style="width:1%"></td>
							<td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_current, 2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_1630, 2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_3160, 2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_6190,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_91120,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_over120,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right border_top"  style="font-size: 15px; border-bottom-style: double;"><?php echo number_format($total_connections);?></td>
				        </tr>
					</tfoot>
				</table>
				<table style="width: 90%;  margin-top: 5em;" class="item-table">
					<tr>
						<td class="text-left" style="font-size: 15px; ">Prepared By: </td>
						<td class="text-left" style="font-size: 15px; ">&nbsp;</td>
						<td class="text-left" style="font-size: 15px; ">Noted By: </td>
					</tr>
					<tr><td colspan="3">&nbsp;</td></tr>
					<tr><td colspan="3">&nbsp;</td></tr>
					<tr>
						<td class="text-center"><?php echo (!empty($prepared_by))? $prepared_by['user_fullname']: '';?></td>
						<td class="text-center"></td>
						<td class="text-center"><?php echo (!empty($noted_by))? $noted_by['user_fullname']: '';?></td>
					</tr>
					<tr>
						<td class="text-center">______________________________</td>
						<td class="text-center">______________________________</td>
						<td class="text-center">______________________________</td>
					</tr>
					<tr>
						<td colspan="2">&nbsp;</td>
						<td class="text-center" style="font-size: 15px; ">Commercial Division Manager</td>
					</tr>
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