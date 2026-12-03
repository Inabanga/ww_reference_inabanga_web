<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('jquery-ui/jquery-ui.css');?>" type="text/css">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
	<script src="<?php echo site_url('bootstrap/js/jquery-1.11.1.min.js');?>"></script>
	<script type="text/javascript" src="<?php echo site_url('jquery-ui/jquery-ui.js');?>"></script>

	<style>	
		table thead   {display: table-header-group;   } 
		table tfoot   {display: table-footer-group;   }		
	</style>
</head>
<title>Print - Customer List</title>
<body>
	<div class="container">
		<div class="">
			<div id="summary_dialog" style="overflow-x:hidden;"></div>

			<div class="table_content">
				
			<table style="width:100%;margin-top:8px;" class="item-table">
				<thead class="tb_padding">
					<tr>
						<th colspan = '7'>
							<div class="print_head">
								<div>
									<div class="p_title"><?php echo $header['title']; ?></div>
									<div class="p_header"><?php echo $header['address']; ?></div>
									<div class="p_header"><?php echo $header['contact']; ?></div>
								</div>
							</div>  
						</th>
					</tr>
					<tr>
						<th class="col-8" colspan='4'>OFFICIAL RECEIPT</th>
						<td colspan="3"><b>Date : </b><?php echo date('m/d/Y',strtotime($main['trans_date'])); ?></td>
					</tr>
					<tr>
						<td colspan='4' class="col-9"><b>Account No: </b><?php echo $main['account_no'];?></td>
						<th colspan="3"></th>
					</tr>
					<tr>
						<td colspan='4' class="col-9"><b>Reference No: </b><?php echo $main['acct_no'];?></td>
						<th colspan="3"></th>
					</tr>
					<tr>
						<td colspan='4' class="col-9"><b>Received From: </b><?php echo $main['customer_name'];?></td>
						<th colspan="3"></th>
					</tr>
					<tr>
						<td colspan='4' class="col-9"><b>Address: </b><?php echo $main['address'];?></td>
						<th colspan="3"></th>
					</tr>
					<tr>
						<td colspan='4' class="col-9"><b>TIN: </b><?php echo '';?></td>
						<th colspan="3"></th>
					</tr>
					<tr>
						<td colspan='4' class="col-9"><b>Bus. Name/Style: </b><?php echo '';?></td>
						<th colspan="3"></th>
					</tr>
					<tr>
						<td colspan='4' class="col-9"><b>OSCA/PWD ID No: </b><?php echo '';?></td>
						<th colspan="3"><b>Cardholder's Signature: </b><?php echo '';?></th>
					</tr>
					<tr>
						<th colspan='4' class="col-9 text-center">PAYMENT DETAILS</th>
						<th colspan="3"></th>
					</tr>
				</thead>
				<tbody id="summarytbody">
					<?php
						if(!empty($details)){
							foreach($details as $row){
					?>
					<tr>
						<td colspan="7"><?php echo $row['particulars'].' '.number_format($row['amount'],2);?></td>
					</tr>
					<?php
							}
						}
					?>
					<tr>
						<td colspan="3">
							<span style="font-weight:bold;">VATable Sales: </span>
							<br />
							<span style="font-weight:bold;">VAT-Exempt Sales: </span>
							<br />
							<span style="font-weight:bold;">Zero Rated Sales: </span>
							<br />
							<span style="font-weight:bold;">VAT Amount: </span>
						</td>
						<td colspan="4">
							<span style="font-weight:bold;">Total Sales (VAT Inclusive): </span>
							<br />
							<span style="font-weight:bold;">Less: VAT: </span>
							<br />
							<span style="font-weight:bold;">Amount Net of VAT: </span>
							<br />
							<span style="font-weight:bold;">Less: SC/PWD Discount: </span><span class="text-right"><?php echo number_format($main['total_discount'],2);?></span>
							<br />
							<span style="font-weight:bold;">Add: VAT: </span>
							<br />
							<span style="font-weight:bold;">Total Amount Due: </span><span class="text-right"><?php $total = $main['total_amount'] + $main['curr_yr'] + $main['prev_yr'] + $main['others']; echo number_format($total,2); ?></span>
							<br />
							<span style="font-weight:bold;">Amount Received: </span><span class="text-right"><?php echo number_format($main['total_amount_paid'],2);?></span>
							<br />
							<?php 
								$change = $main['total_amount_paid'] - ($main['total_amount'] + $main['curr_yr'] + $main['prev_yr'] + $main['advance'] + $main['others']);
							?>

							<span style="font-weight:bold;">Change: </span><span class="text-right"><?php echo ($change > 0)? number_format($change,2):'0.00';?></span>
							<br />
							<span style="font-weight:bold;">Balance: </span>
							<br />
							<span style="font-weight:bold;">Issued By: </span><span><?php echo $this->session->userdata('fullname'); ?></span>
						</td>
					</tr>
					<tr class="">
						<td colspan = '7'>&nbsp;</td>
					</tr>
				</tbody>
				<tfoot>
					<tr>
						<td colspan = '7'>
							<div class="row run_date">
								<div class="col-md-12">
									<div class="pull-right">
										Run Date :
										<span class="time_date"><span id="date">No Date</span> &nbsp; <span id="time">No Time</span> -&nbsp;<span><?php echo $this->session->userdata('username'); ?></span></span>
									</div>
								</div>
							</div>
						</td>
					</tr>
				</tfoot>
			</table>
			</div>
		</div>
	</div>
</body>
</html>
<script>
$(function(){

	var d = new Date();

	var month = d.getMonth()+1;
	var day = d.getDate();

	var output = d.getFullYear() + '/' +
	    (month<10 ? '0' : '') + month + '/' +
	    (day<10 ? '0' : '') + day;

	var dt = new Date();
	var time = dt.getHours() + ":" + dt.getMinutes() + ":" + dt.getSeconds();

	    $('#date').html(output);
	    $('#time').html(time);

	    window.print();

	    window.close();


});

</script>


<script language="VBScript">
// THIS VB SCRIP REMOVES THE PRINT DIALOG BOX AND PRINTS TO YOUR DEFAULT PRINTER
Sub window_onunload()
On Error Resume Next
Set WB = nothing
On Error Goto 0
End Sub

Sub Print()
OLECMDID_PRINT = 6
OLECMDEXECOPT_DONTPROMPTUSER = 2
OLECMDEXECOPT_PROMPTUSER = 1


On Error Resume Next

If DA Then
call WB.ExecWB(OLECMDID_PRINT, OLECMDEXECOPT_DONTPROMPTUSER,1)

Else
call WB.IOleCommandTarget.Exec(OLECMDID_PRINT ,OLECMDEXECOPT_DONTPROMPTUSER,"","","")

End If

If Err.Number <> 0 Then
If DA Then 
Alert("Nothing Printed :" & err.number & " : " & err.description)
Else
HandleError()
End if
End If
On Error Goto 0
End Sub

If DA Then
wbvers="8856F961-340A-11D0-A96B-00C04FD705A2"
Else
wbvers="EAB22AC3-30C1-11CF-A7EB-0000C05BAE0B"
End If

document.write "<object ID=""WB"" WIDTH=0 HEIGHT=0 CLASSID=""CLSID:"
document.write wbvers & """> </object>"
</script>