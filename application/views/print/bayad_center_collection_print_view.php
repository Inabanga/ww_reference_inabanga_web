<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - CIS Bayad Center Collection</title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head" style="top: 0px;width:100%;" align="center">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content">
					<div class="p_header" style=" font-size: 15px;"><?php echo $header['title']; ?></div>
					<div class="p_header" style=" font-size: 15px;">POBLACION,INABANGA,BOHOL</div>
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
						</tbody>
					</table>
				</div> -->
			</div> 
			<div class="table_content">	
				<table style="width:100%;margin-top:5em;" class="item-table">
					<thead class="tb_padding">
				        <tr class="border_top">
				            <th class="text-center border_bottom" colspan="3">Teller</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom"></th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom" colspan="5">Cashier</th>
				        </tr>
				    </thead>
				    <tbody>
				        <tr>
				            <th class="text-center border_bottom">Date</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">Amount</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom"></th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">Date</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">OR No</th>
				            <td style="width:1%"></td>
				            <th class="text-center border_bottom">Amount</th>
				        </tr>
				        <?php
				            if(!empty($list)){
				                foreach($list as $row){
				        ?>
				        <tr>
				            <?php if($row['status'] == 'TELLER'){ ?>
				            <td class="text-center"><?php echo $row['trans_date'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo number_format($row['amount'],2);?></td>
				            <td style="width:1%"></td>
				            <?php }else{ echo "<td class='text-center' colspan='2'> No Data </td>"; }?>
				            <td class="text-right"></td>
				            <?php if($row['status'] == 'CASHIER'){ ?>
				            <td class="text-right"><?php echo $row['trans_date'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo $row['or_no'];?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['amount'],2);?></td>
				            <?php }else{ echo "<td class='text-center' colspan='3'> No Data </td>"; } ?>
				        </tr>
				        <?php
				                }
				            }else {
				        ?>
				            <td class="text-center" colspan="11"> -- NO DATA AVAILABLE --</td>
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
				</table><br>
				<table style="width: 50%;">
					<tr><td style="font-size: 15px; width: 30%;">Prepared by: </td></tr>
					<tr><td class="text-left" style="font-size: 15px; font-weight: bold; width: 30%; padding-top: 50px;"><u><?php echo (!empty($prepared_by))? '_____'.$prepared_by['user_fullname'].'_____': '_________________________';?></u></td></tr>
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