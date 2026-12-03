<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Daily Cash Collection</title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content" style="float:left;">
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
					<div class="p_header"><?php echo $datefrom.' - '.$dateto; ?></div>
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
							<th class="text-center border_bottom" style="width:5%;">OR No</th>
							<td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:15%;">Payor</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:25%;">Explanation</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Amount</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Current</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Arrears(CY)</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Arrears(PY)</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Penalty</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Discount</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Adv/Adj</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">451-03</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Account</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:5%;">Amount</th>
						</tr>
					</thead>
					<tbody>
						<?php
				            if(!empty($list)){
				                foreach($list as $row){
				        ?>
				        <tr>
				            <td class="text-center"><?php echo $row['or_no'];?></td>
				            <td style="width:1%"></td>
				            <td><?php echo $row['payor']; ?></td>
				            <td style="width:1%"></td>
				            <td><?php echo $row['explanation']; ?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['amount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['current'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['current_arrear'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['previous_arrear'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['discount'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['advadj'],2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right">0.00</td>
				            <td style="width:1%"></td>
				            <td class="text-right">0.00</td>
				            <td style="width:1%"></td>
				            <td class="text-right">0.00</td>
				        </tr>
				        <?php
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