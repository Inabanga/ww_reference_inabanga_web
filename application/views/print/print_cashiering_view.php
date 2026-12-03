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
				
			<table style="width:100%;margin-top:8px;" class="item-table" border="0">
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
						<th colspan="7" style="font-size:16px;" class="text-right">OFFICIAL RECEIPT</th>
					</tr>
					<tr>
						<td colspan='4' class="col-9"><b>Received From: </b><?php echo $main['customer_name'];?></td>
						<td colspan="3"><b>Date : </b><?php echo date('m/d/Y',strtotime($main['trans_date'])); ?></td>
					</tr>
					<tr>
						<td colspan='7' class="col-9"><b>Address: </b><?php echo $main['address'];?></td>
					</tr>
					<tr>
						<th colspan='7' class="col-9 text-center">PARTICULARS</th>
					</tr>
					<tr>
						<th colspan="2" class="text-center" style="width:30%;">MANNER OF PAYMENT</th>
						<th colspan="3" class="text-center" style="width:50%;">G.L ACCOUNTS    |     S.L ACCOUNTS</th>
						<th colspan="2" class="text-center" style="width:30%;">AMOUNT</th>
					</tr>
				</thead>
				<tbody id="summarytbody">
					<tr>
						<td colspan="2">
							<span style="font-weight:bold;">CASH: </span>
							<br />
							<span style="font-weight:bold;">Less: SC/PWD Discount: </span>
							<br />
							<span style="font-weight:bold;">VAT %: </span>
							<br />
							<span style="font-weight:bold;">TOTAL AMOUNT: P </span><span><?php echo number_format($main['total_amount'],2);?></span>
							<br />
							<br />
							<span style="font-weight:bold;">Check Date: </span>
							<br />
							<span style="font-weight:bold;">Check No: </span>
							<br />
							<span style="font-weight:bold;">Sr. Citizen TIN: </span>
							<br />
							<span style="font-weight:bold;">OSCA/PWD ID NO.: </span>
							<br />
							<span style="font-weight:bold;">Signature: </span>
						</td>
						<td colspan="3" style="vertical-align:top;">
							<span style="font-weight:bold;">IN PAYMENT OF:</span>
							<br />
							<?php
								if(!empty($item_details)){
									foreach($item_details as $row){
							?>
							<span><?php echo $row['payment_account_name'];?></span>
							<br/>
							<?php
									}
								}
							?>
						</td>
						<td colspan="2" style="vertical-align:top;text-align:right;">
							<span>&nbsp;</span>
							<br />
						<?php
							if(!empty($item_details)){
								foreach($item_details as $row){
						?>
						<span><?php echo number_format($row['amount'],2);?></span>
						<br/>
						<?php
								}
							}
						?>
						</td>
					</tr>
					<tr>
						<td colspan="5"><b>AMOUNT IN WORDS: </b><span style="font-style:italic;"><?php echo $amount_words.' pesos';?></span></td>
						<td colspan="2" class="text-right" style="font-size:14px;"><b>P </b><span><?php echo number_format($main['total_amount'],2);?></span></td>
					</tr>
					<tr>
						<td colspan="2"><b>DATE & TIME OF PAYMENT: </b><span><?php echo date('m/d/Y h:i:s',strtotime($main['date_saved']));?></span></td>
						<td colspan="5"><b>PAYMENT RECEIVED BY: </b><span><?php echo $this->session->userdata('fullname'); ?></span></td>
					</tr>
				</tbody>
				<tfoot style="display:none;">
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


});

</script>


<script language="VBScript">
// THIS VB SCRIP REMOVES THE PRINT DIALOG BOX AND PRINTS TO YOUR DEFAULT PRINTER
window.print();
window.close();

// Sub window_onunload()
// On Error Resume Next
// Set WB = nothing
// On Error Goto 0
// End Sub

// Sub Print()
// OLECMDID_PRINT = 6
// OLECMDEXECOPT_DONTPROMPTUSER = 2
// OLECMDEXECOPT_PROMPTUSER = 1


// On Error Resume Next

// If DA Then
// call WB.ExecWB(OLECMDID_PRINT, OLECMDEXECOPT_DONTPROMPTUSER,1)

// Else
// call WB.IOleCommandTarget.Exec(OLECMDID_PRINT ,OLECMDEXECOPT_DONTPROMPTUSER,"","","")

// End If

// If Err.Number <> 0 Then
// If DA Then 
// Alert("Nothing Printed :" & err.number & " : " & err.description)
// Else
// HandleError()
// End if
// End If
// On Error Goto 0
// End Sub

// If DA Then
// wbvers="8856F961-340A-11D0-A96B-00C04FD705A2"
// Else
// wbvers="EAB22AC3-30C1-11CF-A7EB-0000C05BAE0B"
// End If

// document.write "<object ID=""WB"" WIDTH=0 HEIGHT=0 CLASSID=""CLSID:"
// document.write wbvers & """> </object>"
</script>