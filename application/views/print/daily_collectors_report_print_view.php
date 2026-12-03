<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Daily Collector's Report</title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head" style="top: 0px;width:100%;" align="center">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:150px;height:150px;"></div> -->
				<div class="p_content">
					<div class="p_header" style=" font-size: 15px;"><?php echo $header['title']; ?></div>
					<div class="p_header" style=" font-size: 15px;">INABANGA, BOHOL</div>
					<div class="p_header" style=" font-size: 15px;"><?php echo $title;?></div>
					<div class="p_header" style=" font-size: 15px;"><?php echo date('F d, Y'); ?></div>
				</div>
				<!-- <div class="p_content" style="float:center;">
					<table style="width:100%;margin-top:2em;">
						<tbody>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="border text-center" style=" font-size: 15px;"><?php echo $title;?></th>
							</tr>
						</tbody>
					</table>
				</div> -->
			</div> 
			<div class="table_content">	
				<table style="width:100%; margin-top:5em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top" style="font-size:15px;">
                            <th class="text-center border_bottom" style="width:10%;">Account No.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:17%;">Customer Name</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Ref. No.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Amount Collected</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Current</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Current Yr.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Previous Yrs.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Penalty</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Discount</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Advances</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Others</th>
						</tr>
					</thead>
					<tbody style="font-size:15px;">
						<?php

							$limit = 100;

							$pages = round(count($list) / $limit);
							$reminder = count($list) - ($pages * $limit);
							$pages = ($reminder > 0)? $pages + 1:$pages;

							# style='page-break-before: always'

							$page_total_issued = 0;
			            	$page_total_current = 0;
			            	$page_total_curyr = 0;
			            	$page_total_prevyr = 0;
			            	$page_total_penalty = 0;
			            	$page_total_disc = 0;
			            	$page_total_amount = 0;
			            	$page_total_advance = 0;
			            	$page_total_others = 0;
			            	$page_count = 0;
							$style = '';

			            	$total_issued = 0;
			            	$total_current = 0;
			            	$total_curyr = 0;
			            	$total_prevyr = 0;
			            	$total_penalty = 0;
			            	$total_disc = 0;
			            	$total_amount = 0;
			            	$total_advance = 0;
			            	$total_others = 0;

				            if(!empty($list)){

				                foreach($list as $row){
				                	$amount_paid = ($row['total_amount'] - $row['total_discount']) + ($row['curr_yr'] + $row['prev_yr'] + $row['advance'] + $row['penalty'] + $row['others']);

				        ?>

				        <tr <?php echo $style;?> <?php echo ($row['status'] == 'ACTIVE')? '':'style="color:red"';?>>
				            <td class="text-center"><?php echo ($row['status'] == 'ACTIVE')? $row['account_no']:'C A N C E L L E D';?></td>
				            <td style="width:1%"></td>
				            <td class="text-left"><?php echo $row['customer_name'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['acct_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($amount_paid,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['total_amount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['curr_yr'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['prev_yr'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['total_discount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['advance'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['others'],2);?></td>
				        </tr>
				        <?php
				        			if($row['status'] == 'ACTIVE'){
				        				$total_issued++;
						            	$total_current += $row['total_amount'];
						            	$total_curyr += $row['curr_yr'];
						            	$total_prevyr += $row['prev_yr'];
						            	$total_penalty += $row['penalty'];
						            	$total_disc += $row['total_discount'];
						            	$total_amount += $amount_paid;
						            	$total_advance += $row['advance'];
						            	$total_others += $row['others'];

						            	$page_count++;
						            	$page_total_issued++;
						            	$page_total_current += $row['total_amount'];
						            	$page_total_curyr += $row['curr_yr'];
						            	$page_total_prevyr += $row['prev_yr'];
						            	$page_total_penalty += $row['penalty'];
						            	$page_total_disc += $row['total_discount'];
						            	$page_total_amount += $amount_paid;
						            	$page_total_advance += $row['advance'];
						            	$page_total_others += $row['others'];
				        			}

					            	if($page_count == $limit){ ?>

						<tr class="border_top" style="bottom:0px;">
				            <td class="text-right" style="font-weight: bold;"><b>PAGE TOTAL:</b></td>
				            <td style="width:1%"></td>
				            <td class="text-center" style="font-weight: bold;"><?php echo $page_total_issued;?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_amount,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_current,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_curyr,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_prevyr,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_penalty,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_disc,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_advance,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_others,2);?></td>
				        </tr>
				        <tr>
				            <td class="text-right" style="font-weight: bold;"><b>TOTAL:</b></td>
				            <td style="width:1%"></td>
				            <td class="text-center" style="font-weight: bold;"><?php echo $total_issued;?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_amount,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_current,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_curyr,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_prevyr,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_penalty,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_disc,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_advance,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_others,2);?></td>
				        </tr><tr class="dash"></tr>	            		
					    <?php
										$page_total_issued = 0;
						            	$page_total_current = 0;
						            	$page_total_curyr = 0;
						            	$page_total_prevyr = 0;
						            	$page_total_penalty = 0;
						            	$page_total_disc = 0;
						            	$page_total_amount = 0;
						            	$page_total_advance = 0;
						            	$page_total_others = 0;
				                		$page_count = 0;
										$style = "style='page-break-before: always;'";
				                	}else{ $style = '';}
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
					<tfoot style="bottom: 0px;">
						<?php if($page_count > 0){?>
						<tr class="border_top">
				            <td class="text-right" style="font-weight: bold;"><b>PAGE TOTAL:</b></td>
				            <td style="width:1%"></td>
				            <td class="text-center" style="font-weight: bold;"><?php echo $page_total_issued;?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_amount,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_current,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_curyr,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_prevyr,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_penalty,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_disc,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_advance,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($page_total_others,2);?></td>
				        </tr>
						<?php } ?>
						<tr>
				            <td class="text-right" style="font-weight: bold;"><b>TOTAL:</b></td>
				            <td style="width:1%"></td>
				            <td class="text-center" style="font-weight: bold;"><?php echo $total_issued;?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_amount,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_current,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_curyr,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_prevyr,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_penalty,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_disc,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_advance,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight: bold;"><?php echo number_format($total_others,2);?></td>
				        </tr>
				        <tr class="dash">
							<td colspan="22">&nbsp;</td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						</tr>
					</tfoot>
				</table>

				<div class="print_head" style="page-break-before: always; font-size: 15px; width:100%;" align="center">
					<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:150px;height:150px;"></div> -->
					<div class="p_content" align="center">
						<div class="p_header" style=" font-size: 15px;"><?php echo $header['title']; ?></div>
						<div class="p_header" style=" font-size: 15px;">POBLACION, INABANGA,BOHOL</div>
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
								<tr><th class="col-2">&nbsp;</th></tr>
								<tr>
									<th class="col-2">&nbsp;</th>
									<th colspan="2" class="text-center">Collector: <?php echo (!empty($teller))? $teller['user_fullname']:'';?></th>
								</tr>
							</tbody>
						</table>
					</div> -->
				</div> 
				<table style="width:100%; margin-top:5em;" class="item-table">
					<thead class="tb_padding" style="font-size: 15px;">
						<tr  class="border_top">
							<td colspan="15" style="font-weight:bold;text-align:center;">A&nbsp;C&nbsp;C&nbsp;O&nbsp;U&nbsp;N&nbsp;T&nbsp;S&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;C&nbsp;R&nbsp;E&nbsp;D&nbsp;I&nbsp;T&nbsp;E&nbsp;D</td>
						</tr>
						<tr class="dash">
							<td style="font-weight:bold;text-align:center;" class="border_bottom">&nbsp;</td>
							<td></td>
							<td colspan="9" style="font-weight:bold;text-align:center;" class="border_bottom">ACCOUNTS RECEIVABLE-CUSTOMERS</td>
							<td></td>
							<td colspan="5" style="font-weight:bold;text-align:center;" class="border_bottom">Sundries</td>
						</tr>
						<tr>
							<th class="text-center border_bottom" style="width:10%;">Total No. of Receipts Issued</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Current</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Current Yr.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Previous Yr.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Penalty</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Discount</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Account Title</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Account No.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Amount</th>
						</tr>
					</thead>
					<tbody style="font-size: 15px;">
						<tr>
							<td class="text-center"><?php echo $total_issued;?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_current,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_curyr,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_prevyr,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_penalty,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_disc,2);?></td>
							<td colspan="5"></td>
							<td class="text-right"><?php echo number_format($total_current + $total_curyr + $total_prevyr + $total_penalty,2);?></td>
						</tr>
						<tr>
							<td colspan="12"></td>
							<td class="text-left">Advances</td>
							<td style="width:1%"></td>
							<td class="text-center">242</td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_advance,2);?></td>
						</tr>
						<tr>
							<td colspan="12"></td>
							<td class="text-left">Less Discount</td>
							<td colspan="2"></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_disc,2);?></td>
						</tr>
					</tbody>
					<tfoot>
						<tr class="border_top border_bottom">
							<td class="text-center"><?php echo $total_issued;?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_current,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_curyr,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_prevyr,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_penalty,2);?></td>
							<td style="width:1%"></td>
							<td class="text-right"><?php echo number_format($total_disc,2);?></td>
							<td colspan="5"></td>
							<td class="text-right"><?php echo number_format(($total_current + $total_curyr + $total_prevyr + $total_penalty + $total_advance) - $total_disc,2);?></td>
						</tr>
					</tfoot>
				</table>
				<div style="width: 100%;">
					<table style="width: 30%; margin-bottom: 5em;" class="item-table">
						<tr>
							<td colspan="2" style="font-size: 15px; ">Breakdown of Credits</td>
						</tr>
						<tr><td colspan="2">&nbsp;</td></tr>
						<tr>
							<td class="text-left" style="font-size: 15px; ">Account No. 125 :</td>
							<td class="text-right" style="font-size: 15px; "><?php echo number_format(($total_current + $total_curyr + $total_prevyr + $total_penalty + $total_advance) - $total_disc,2);?></td>
						</tr>
						<tr>
							<td class="text-left" style="font-size: 15px; ">Account No. 242 :</td>
							<td class="text-right border_bottom" style="font-size: 15px; "><?php echo number_format($total_advance,2);?></td>
						</tr>
						<tr style="border-bottom-style:double;">
							<td class="text-left" style="font-size: 15px; border-bottom-style: hidden;">TOTAL</td>
							<td class="text-right border_bottom" style="font-size: 15px;"><?php echo number_format(($total_current + $total_curyr + $total_prevyr + $total_penalty + $total_advance) - $total_disc,2);?></td>
						</tr>
					</table>
				</div>
				<div style="width: 100%;">
					<div style="width: 50%; float: left;"></div>
					<div style="width: 50%; float: right;">
						<table style="width: 100%;  margin-bottom: 5em;" class="item-table">
							<tr>
								<td class="text-left" style="font-size: 15px; ">Collections Verified By: </td>
								<td class="text-left" style="font-size: 15px; ">Collections Received By:</td>
							</tr>
							<tr><td colspan="2">&nbsp;</td></tr>
							<tr><td colspan="2">&nbsp;</td></tr>
							<tr>
								<td class="text-center" style="font-size: 15px; "><?php echo (!empty($verified))? $verified['user_fullname']:'';?></td>
								<td class="text-center" style="font-size: 15px; "><?php echo (!empty($received))? $received['user_fullname']:'';?></td>
							</tr>
							<tr>
								<td class="text-center" style="font-size: 15px; ">______________________________</td>
								<td class="text-center" style="font-size: 15px; ">______________________________</td>
							</tr>
							<tr>
								<td class="text-center" style="font-size: 15px; "></td>
								<td class="text-center" style="font-size: 15px; ">CASHIER</td>
							</tr>
							<tr><td colspan="2">&nbsp;</td></tr>
							<tr>
								<td class="text-left" style="font-size: 15px; ">O.R. Number:</td>
								<td class="text-center" style="font-size: 15px; "></td>
							</tr>
							<tr><td colspan="2">&nbsp;</td></tr>
							<tr><td colspan="2">&nbsp;</td></tr>
							<tr>
								<td class="text-center" style="font-size: 15px; ">__________</td>
								<td class="text-center" style="font-size: 15px; "></td>
							</tr>
						</table>
					</div>
				</div>
				<div style="width: 50%;">
					<table style="width: 50%;">
						<tr><td class="text-left" style="font-size: 15px; ">O.R. Number:</td></tr>
						<tr><td class="text-right" style="font-size: 15px; "><?php echo (!empty($max))? $max:'';?>&emsp;to&emsp;<?php echo (!empty($min))? $min:'';?></td></tr>
					</table>
				</div>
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