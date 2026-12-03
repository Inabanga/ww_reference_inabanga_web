<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - For Disconnection List</title>
<body>

	<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content" style="float:left;">
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
					<div class="p_header"><!-- <?php echo $zone[0]['project_name'].' - '.$book[0]['book_name']; ?> --></div>
					<div class="p_header"><?php echo $date; ?></div>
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
							<th class="text-center border_bottom">ACCOUNT NO</th>
							<td style="width:1%"></td>
							<th class="text-center border_bottom">REFERENCE NO</th>
							<td style="width:1%"></td>
				            <th class="text-center border_bottom">CUSTOMER</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">ADDRESS</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">ZONE</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">CLASSIFICATION</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">STAGGARD BALANCE</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">BALANCE</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">LAST PAYMENT</th>
						</tr>
					</thead>
					<tbody>
						<?php
							$total_applicant = 0;
							$total_staggard = 0;
							$total_balance = 0;

				            if(!empty($list)){
				                foreach($list as $row){
				                	$total_applicant++;
				                	$total_staggard += $row['staggard_balance'];
				                	$total_balance += $row['balance'];
				        ?>
				        <tr>
				            <td class="text-center"><?php echo $row['account_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['acct_no'];?></td>
				            <td style="width:1%"></td>
				            <td><?php echo $row['applicant'];?></td>
				            <td style="width:1%"></td>
				            <td><?php echo $row['address'];?></td>
				            <td style="width:1%"></td>
				            <td><?php echo $row['zone'];?></td>
				            <td style="width:1%"></td>
				            <td><?php echo $row['classification'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['staggard_balance'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['balance'],2);?></td>
				            <td style="width:1%"></td>
            				<td class="text-center"><?php if(!empty($row['last_payment'])){ echo date('m/d/Y',strtotime($row['last_payment'])); }?></td>
				        </tr>
				        <?php
				                }
				            }else{
				        ?>
				        <tr>
                    		<td colspan="19" style="text-align:center;font-weight:bold;">-- NO DATA AVAILABLE --</td>
                    	</tr>
				        <?php
				        	}
				        ?>
					</tbody>
					<tfoot>
						<tr class="dash">
							<td colspan="19">&nbsp;</td>
						</tr>
						<tr>
                    		<td style="text-align:right;font-weight:bold;" colspan="4">TOTAL:</td>
                    		<td style="text-align:center;font-weight:bold;" colspan="2"><?php echo $total_applicant;?></td>
                    		<td colspan="6"></td>
                    		<td style="text-align:right;font-weight:bold;" ><?php echo number_format($total_staggard,2);?></td>
                    		<td></td>
                    		<td style="text-align:right;font-weight:bold;" ><?php echo number_format($total_balance,2);?></td>
                    	</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>

</body>
</html>