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
				<div><img src="<?php echo base_url('images/waterworks.png');?>" style="width:100px;height:100px;"></div>
				<div class="p_content" style="float:left;">
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
					<div class="p_header">Report Date: <?php echo $date; ?></div>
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
				<table style="width:100%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
                            <th class="text-center border_bottom" style="width:2%;">ACCOUNT NO.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">REFERENCE NO.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:13%;">NAME</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:13%;">ADDRESS</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">RATE NAME</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">METER NO.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:6%;">METER BRAND</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">SEQUENCE NO</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">AVE. USAGE</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">PREV. READING DATE</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">PRESENT READING DATE</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">DUE DATE</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">DISCONNECTION DATE</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:2%;">PENALTY DATE</th>
						</tr>
					</thead>
					<tbody>
						<?php

							$limit = 100;

							$pages = round(count($list) / $limit);
							$reminder = count($list) - ($pages * $limit);
							$pages = ($reminder > 0)? $pages + 1:$pages;

							# style='page-break-before: always'

							$page_count = 0;
							$style = '';

							$count = 0;

				            if(!empty($list)){
				                foreach($list as $row){
				        ?>
				        <tr <?php echo $style?>>
				            <td class="text-center"><?php echo $row['account_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['acct_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['customer_name'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['customer_address'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['rate_name'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['meter_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['meter_brand'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['sequence_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['average_usage'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['previous_reading_date'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['present_reading_date'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['due_date'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['disconnection_date'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['penalty_date'];?></td>
				        </tr>
				        <?php
				        			$page_count++;
				        			$count++; 
				        			if($page_count == $limit){
										echo "<tr class='border_top'>";
										echo "<td style='text-align:right;font-weight:bold;' colspan='27'>Page Total : ".$page_count." item(s)</td>";
										echo "</tr>";
				                		$page_count = 0;
										$style = "style='page-break-before: always'";
				                	}else{ $style = '';}
				        		}
				        ?>

				        <?php
				            }else{
				        ?>
				        <tr>
                    		<td colspan="27" style="text-align:center;font-weight:bold;">-- NO DATA AVAILABLE --</td>
                    	</tr>
				        <?php
				        	}
				        ?>
					</tbody>
					<tfoot>
						<?php if($page_count > 0){?>
						<tr>
						    <td style="text-align:right;font-weight:bold;" colspan="27">Page Total : <?php echo $page_count;?> item(s)</td>
						</tr>
						<?php } ?>
						<tr>
						    <td style="text-align:right;font-weight:bold;" colspan="27">Overall Total : <?php echo $count;?> item(s)</td>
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