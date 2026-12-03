<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - <?php echo $title;?></title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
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
                            <th class="text-center border_bottom" style="width:6%;">Account No</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:6%;">Reference No.</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:20%;">Name</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:20%;">Address</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:7%;">Contact No</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Zone</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Book</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Date Disconnected</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Date Reconnected</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$total_applicants = 0;
				            if(!empty($list)){
				                foreach($list as $row){
				        ?>
				        <tr>
				            <td class="text-center"><?php echo $row['account_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['acct_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['applicant'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['address'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center">92626810370000.</td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['zone_id'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['book_id'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['date_disconnected']));?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['date_reconnection']));?></td>
				        </tr>
				        <?php
				        			$total_applicants += 1;
				        			// $total_reading += $row['cur_reading'];
				        			// $total_usage += $row['usage'];
				        			// $total_bill_amount += $row['bill_amount'];
				        			// $total_arrear += $row['arrear'];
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
							<td colspan="15" class="text-right"><b>TOTAL APPLICANTS : </b></td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_applicants;?></td>
						    <!-- <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_reading;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo $total_usage;?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_bill_amount,2);?></td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format($total_arrear,2);?></td> -->
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>

</body>
<script>
	$(document).ready(function(){
		//window.print();
		//window.close();	
	});
</script>
</html>