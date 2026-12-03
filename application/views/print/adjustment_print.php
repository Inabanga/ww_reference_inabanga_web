<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<style type="text/css">
		table tr td{
			padding: 5px;
		}
	</style>

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Billing Adjustment</title>
<body>

	<div class="container">
		<div class="table_content">
			<table style="width:100%;" align="center">
				<tr>
					<td colspan="2">
						<!-- <div> -->
							<!-- <img src="<?php echo base_url('images/carcar-water-district2.png');?>" width="100" style="float:left; margin: 1px;"> -->
							<h5 style="font-family: 'Times New Roman';">
								<b style="color:indigo; font-size: 15px;">INABANGA WATER DISTRICT</b><br>
								<i>Inabanga, Bohol, Philippines</i><br>
								<i>Tel. No. </i><br>
							</h5>
						<!-- </div> -->
					</td>
				</tr>
				<tr style="font-size: 15px;">
					<td colspan="5" class="text-center"><b><hr>BILLING ADJUSTMENT MEMO</b></td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-left" style="padding-top: 50px;">ACCOUNT NAME :</td>
					<td class="text-left" style="padding-top: 50px;"><?php echo $list['applicant'];?></td>
					<td class="text-left" style="padding-top: 50px;"></td>
					<td class="text-left" style="padding-top: 50px;">MEMO NO. :</td>
					<td class="text-left" style="padding-top: 50px;"><?php echo $list['trans_no'];?></td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-left">ACCOUNT NO. :</td>
					<td class="text-left"><?php echo $list['account_no'];?></td>
					<td class="text-left"></td>
					<td class="text-left">DATE :</td>
					<td class="text-left"><?php echo date('F d, Y',strtotime($list['trans_date']));?></td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-left" colspan="3"></td>
					<td class="text-left">BILL NO. :</td>
					<td class="text-left"><?php echo $list['reference_no'];?></td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-left" colspan="3"></td>
					<td class="text-left">STATEMENT DATE :</td>
					<td class="text-left"><?php echo date('F d, Y',strtotime($list['reference_date']));?></td>
				</tr>
			</table><br>
			<table style="width:100%;" align="center" border = "1">
				<tr style="font-size: 12px;">
					<td colspan="4" class="text-center"></td>
					<td colspan="4" class="text-center"><b>JOURNAL ENTRIES</b></td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-center" rowspan="2" colspan="2">As Billed</td>
					<td class="text-center" rowspan="2">Should Be</td>
					<td class="text-center">Increase</td>
					<td class="text-center"></td>
					<td class="text-center" colspan="3">Journal Entries</td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-center">(Decrease)</td>
					<td class="text-center">Account Title</td>
					<td class="text-center">Account No.</td>
					<td class="text-center">Debit</td>
					<td class="text-center">Credit</td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-right">Cons</td>
					<td class="text-right"><?php echo $list['reference_usage'];?> m³</td>
					<td class="text-right"><?php echo $list['trans_usage'];?> m³</td>
					<td class="text-left"></td>
					<td class="text-left"></td>
					<td class="text-left"></td>
					<td class="text-left"></td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-right">Amount</td>
					<td class="text-right"><?php echo $list['reference_amount'];?> m³</td>
					<td class="text-right"><?php echo $list['trans_amount'];?> m³</td>
					<td class="text-right"><?php $amount = $list['trans_amount'] - $list['reference_amount']; echo ($amount < 0)? '('.abs(number_format($amount, 2)).')': number_format($amount, 2);?></td>
					<td class="text-left">Water Sales</td>
					<td class="text-right"></td>
					<td class="text-right"><?php echo number_format($amount, 2);?></td>
					<td class="text-right">-</td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-right">Rebates</td>
					<td class="text-right">-</td>
					<td class="text-right">-</td>
					<td class="text-right">-</td>
					<td class="text-left">Rebates</td>
					<td class="text-right"></td>
					<td class="text-right">-</td>
					<td class="text-right">-</td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-right">Penalty</td>
					<td class="text-right">-</td>
					<td class="text-right">-</td>
					<td class="text-right">-</td>
					<td class="text-left">Penalty</td>
					<td class="text-right"></td>
					<td class="text-right">-</td>
					<td class="text-right">-</td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-right"></td>
					<td class="text-right"></td>
					<td class="text-right"></td>
					<td class="text-right"></td>
					<td class="text-left">A.R</td>
					<td class="text-right"></td>
					<td class="text-right">-</td>
					<td class="text-right">-</td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-right">Amount Paid</td>
					<td class="text-right"></td>
					<td class="text-right"></td>
					<td class="text-right"></td>
					<td class="text-left">TOTAL</td>
					<td class="text-right"></td>
					<td class="text-right"><b><?php echo $amount;?></b></td>
					<td class="text-right"><b></b></td>
				</tr>
			</table><br>
			<table style="width:100%;" align="center">
				<tr style="font-size: 12px;">
					<td class="text-left">Prepared By : </td>
					<td class="text-left">Approved By : </td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-center" style="padding-top: 50px;"><u><b>Prepared By : </b></u></td>
					<td class="text-center" style="padding-top: 50px;"><u><b>Approved By : </b></u></td>
				</tr>
				<tr style="font-size: 12px;">
					<td class="text-center">OIC - Commercial Division</td>
					<td class="text-center">General Manager</td>
				</tr>
			</table>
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