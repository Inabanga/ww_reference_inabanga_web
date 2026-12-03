<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Consumption Report</title>
<body>

	<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<!-- <div class="text-center"><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content" style="float:left;">
					<div class="p_header"><h4><?php echo $header['title']; ?></h4></div>
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
				</div>
				<div class="p_content" style="float:right;">
					<table style="width:100%;margin-top:2em;">
						<tbody>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="1" class="border text-center"><?php echo $title;?></th>
							</tr>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="text-center">Year: <?php echo $date;?></th>
							</tr>
						</tbody>
					</table>
				</div>
			</div>

			<div style="clear:both;"></div>

			<div class="table_content" align="center">	
				<table style="width:100%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
                            <th class="text-center border_bottom" style="width:5%;">Zone</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Barangay</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">January</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">February</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">March</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">April</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">May</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">June</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">July</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">August</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">September</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">October</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">November</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">December</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Total</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$total_year_consumption = 0;
							$total_jan = 0;
							$total_feb = 0;
							$total_mar = 0;
							$total_apr = 0;
							$total_may = 0;
							$total_jun = 0;
							$total_jul = 0;
							$total_aug = 0;
							$total_sep = 0;
							$total_oct = 0;
							$total_nov = 0;
							$total_dec = 0;
							$grand_total = 0;
				            if(!empty($list)){
				                foreach($list as $row){
				                	$total_year_consumption = $row['jan_consumption'] + $row['feb_consumption'] + $row['mar_consumption'] + $row['apr_consumption'] + $row['may_consumption'] + $row['jun_consumption'] + $row['jul_consumption'] + $row['aug_consumption'] + $row['sep_consumption'] + $row['oct_consumption'] + $row['nov_consumption'] + $row['dec_consumption'];
									$total_jan += $row['jan_consumption'];
									$total_feb += $row['feb_consumption'];
									$total_mar += $row['mar_consumption'];
									$total_apr += $row['apr_consumption'];
									$total_may += $row['may_consumption'];
									$total_jun += $row['jun_consumption'];
									$total_jul += $row['jul_consumption'];
									$total_aug += $row['aug_consumption'];
									$total_sep += $row['sep_consumption'];
									$total_oct += $row['oct_consumption'];
									$total_nov += $row['nov_consumption'];
									$total_dec += $row['dec_consumption'];
									$grand_total += $total_year_consumption;
				        ?>
				        <tr>
				            <td><?php echo $row['project_name'].$row['book'];?></td>
				            <td style="width:1%"></td>
							<td><?php echo $row['project_location'];?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['jan_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['feb_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['mar_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['apr_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['may_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['jun_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['jul_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['aug_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['sep_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['oct_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['nov_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['dec_consumption'],0);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($total_year_consumption,0);?></td>
				        </tr>
				        <?php
				                }
				            }
				        ?>
				        
					</tbody>
					<tfoot>
						<tr class="dash">
							<th colspan="3">TOTAL:</th>
				            <th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_jan,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_feb,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_mar,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_apr,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_may,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_jun,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_jul,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_aug,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_sep,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_oct,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_nov,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_dec,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($grand_total,0);?></th>
						</tr>
						<tr>
							<th colspan="29">&nbsp;</th>
						</tr>
						<tr>
							<th colspan="3">THIS YEAR:</th>
				            <th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_jan,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_feb,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_mar,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_apr,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_may,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_jun,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_jul,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_aug,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_sep,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_oct,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_nov,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($total_dec,0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($grand_total,0);?></th>
						</tr>
						<?php 
							$previous_total = $previous['jan_consumption'] + $previous['feb_consumption'] + $previous['mar_consumption'] + $previous['apr_consumption'] + $previous['may_consumption'] + $previous['jun_consumption'] + $previous['jul_consumption'] + $previous['aug_consumption'] + $previous['sep_consumption'] + $previous['oct_consumption'] + $previous['nov_consumption'] + $previous['dec_consumption'];
						?>
						<tr class="dash">
							<th colspan="3">PREVIOUS YEAR:</th>
				            <th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['jan_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['feb_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['mar_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['apr_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['may_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['jun_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['jul_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['aug_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['sep_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['oct_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['nov_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous['dec_consumption'],0);?></th>
							<th style="width:1%"></th>
				            <th class="text-right"><?php echo number_format($previous_total,0);?></th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>

</body>
<script>
	// $(document).ready(function(){
	// 	window.print();
	// 	window.close();	
	// });
</script>
</html>