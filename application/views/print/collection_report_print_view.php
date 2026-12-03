<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>" />
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>" />

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Collection Report</title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head">
				<div class="text-center"><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div>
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
								<th colspan="2" class="border text-center"><?php echo $title;?></th>
							</tr>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="text-center">Date: <?php echo $date;?></th>
							</tr>
						</tbody>
					</table>
				</div>
			</div>

			<div style="clear:both;"></div>

			<div class="table_content">	
				<table class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
                            <th class="text-center border_bottom" style="width:2%;">Zone</th>
                            <td style="width:2%"></td>
							<th class="text-center border_bottom" style="width:5%;">Barangay</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Beginning Balance</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Billed</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Collections</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:2%;">%</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Balance</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Total Collections</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Collectibles</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:2%;">%</th>
							<td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Ending Balance Collectibles</th>
						</tr>
					</thead>
					<tbody>
						<?php
				            if(!empty($list)){
				                foreach($list as $row){
				        ?>
				        <tr>
				            <td><?php echo $row['project_name'].$row['book'];?></td>
				            <td style="width:1%"></td>
							<td><?php echo $row['project_location'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format(round($row['beginning_balance'],2),2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format(round($row['billed'],2),2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format(round($row['collection'],2),2);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo round($row['perc1']).'%';?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format(round($row['balance'],2),2);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format(round($row['total_collection'],2),2);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format(round($row['total_collectibles'],2),2);?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo round($row['perc2']).'%';?></td>
							<td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format(round($row['ending_balance'],2),2);?></td>
				        </tr>
				        <?php
				                }
				            }
				        ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>

</body>

</html>