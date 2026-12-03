<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Delinquent Report</title>
<body>

	<div class="container">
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
								<th colspan="1" class="border text-center"><?php echo $title;?></th>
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

			<div class="table_content" align="center">	
				<table style="width:90%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
                            <th class="text-center border_bottom" style="width:20%;">Zone</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:20%;">Active Client</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:20%;">Delinquent</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:20%;">Disconnected</th>
                            <td style="width:2%"></td>
                            <th class="text-center border_bottom" style="width:20%;">For Disconnection</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$total = 0;
							$total_delinquent = 0;
							$total_disconnected = 0;
							$total_for_disconnection = 0;
				            if(!empty($list)){
				                foreach($list as $row){
				                	$total = $total + $row['active_client'];
				                	$total_delinquent += $row['delinquent'];
				                	$total_disconnected += $row['disconnected'];
				                	$total_for_disconnection += $row['for_disconnection'];
				        ?>
				        <tr>
				            <td><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo $row['active_client'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php if(!empty($row['delinquent'])){ echo $row['delinquent']; }else{ echo '0';}?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo $row['disconnected'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"  style="font-size: 15px;"><?php echo $row['for_disconnection'];?></td>
				        </tr>
				        <?php
				                }
				            }else{
				        ?>
				        <tr>
                    		<td colspan="9" style="text-align:center;font-weight:bold;">-- NO DATA AVAILABLE --</td>
                    	</tr>
				        <?php
				        	}
				        ?>
					</tbody>
					<tfoot>
						<tr class="dash">
							<td>&nbsp;</td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">&nbsp;</td>
						</tr>
						<tr>
							<td class="text-right"><b>TOTAL :  </b></td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_delinquent;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_disconnected;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_for_disconnection;?></td>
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