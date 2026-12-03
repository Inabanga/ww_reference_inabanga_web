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
<title>Print - Service Application and Installation Order</title>
<body>

	<div class="container">
		<div class="table_content">
			<table style="width:100%;" align="center" border="1">
				<tr>
					<td colspan="2">
						<!-- <div> -->
							<!-- <img src="<?php echo base_url('images/carcar-water-district2.png');?>" width="100" style="float:left; margin: 1px;"> -->
							<h5 style="font-family: 'Times New Roman';">
								<b style="color:indigo; font-size: 15px;">INABANGA WATER DISTRICT</b><br>
								<i>Inabanga, Bohol, Philippines</i><br>
								<i>Tel. No.</i><br>
							</h5>
							<?php
                                $profile_pic_path = $_SERVER['DOCUMENT_ROOT'] . '/sogodreading/applicant-images/' . $customer[0]['applicant_picture']; // Dev site.
                                //$profile_pic_path = $_SERVER['DOCUMENT_ROOT'] . '/applicant-images/' . $customer[0]['applicant_picture'];
                                $profile_pic_url = base_url() . 'applicant-images/' . $customer[0]['applicant_picture'];
                                $no_profile_pic = base_url() . 'applicant-images/0-no-profile-image.jpg';
                                
                                $profile_pic = ( ( trim($customer[0]['applicant_picture']) != '' ) && file_exists($profile_pic_path) ) ? $profile_pic_url : $no_profile_pic;
                            ?>
							<img src="<?php echo $profile_pic; ?>" width="150" style="float:right; margin-top: -70px;display:block;">
							<h5 style="text-align: center;"><b>SERVICE APPLICATION AND INSTALLATION ORDER</b><h5>
						<!-- </div> -->
					</td>
				</tr>
				<tr style="font-size: 10px;">
					<td style="vertical-align: top;width:50%;">
						<strong>App No.</strong> <?php echo $customer[0]['app_no'];?><br>
						<strong>Applicant:</strong> <?php echo $customer[0]['applicant'];?><br>
						<strong>Address:</strong> <?php echo $customer[0]['address'];?><br>
						<strong>Contact No:</strong> <?php echo $customer[0]['contact_no'];?><br>
						<strong>Near:</strong> <?php echo $customer[0]['near'];?><hr>
						I understand that the connection will not be installed until it is
						approved and all basic charges are paid. I assume responsibility for
						the water meter and all water that passes through the connection. I
						will conform to the rules and regulations of INABANGA WATER DISTRICT<hr>
						<center>
						<span style="text-align: center;">SKETCH / LOCATION OF PROPOSED CONNECTION</span>
						<br>
						<span style="text-align: center;">(AT THE BACK)</span><hr>
						</center>
						<center><span style="float: center;font-weight:bold;text-decoration:underline;">RULES AND REGULATIONS</span></center>
						<ol style="text-align:left;">
							<li>The water meter is a property of the water district.</li>
							<li>
								The concessionaire should take proper care of the water meter at all times.In case of loss or damage, the concessionaire shall be responsible for the cost of its replacement.
							</li>
							<li>
								The concessionaire shall be accountable for the cost of repair on damages and leakages occuring after the meter.The water district is under no obligation to undertake the repair.
							</li>
							<li>
								Representative/s of the water district has the right to gain entry within the premises of the concessionaires for purposesof meter reading, inspection of service connection, disconnection and repairs.
							</li>
							<li>
								Tampering of the water meter, manipulation, tapping and extension or connection to another household, including bypass installations are strictly prohibited and punishable by law. A corresponding fine shall be imposed against violators. The water district reserves the right to implement disconnection without notice upon findings of the abovecited violations.
							</li>
							<li>The required downpayment representing the inspection fee is non-refundable.</li>
							<li>
								All payments should be made in the office thru the tellers and cashier and in other authorized bills payment partners of the water district. Meter readers and all field personnel are not authorized to collect payments.
							</li>
							<li>
								The statement of account/water bill shall also serve as Notice of Disconnection. In this regard, no additional notices shall be given to the concessionaire to inform him that his service line is due for disconnection.
							</li>
							<li>
								The water district shall be free from any liability on Right of Way issues arising out of the newly installed service connection. The applicant undertakes to settle and resolve the matter on his/her own.
							</li>
							<li>
								The water district will attempt to notify concessionaire in advance of any interruption in service due to repairs, or other causes. However, in emergency conditions or when notification is not practical, service may be interrupted without warning for indefinite periods of time.
							</li>
							<li>
								Declaration of false statements and presentation of falsified or fictitious documents shall be a ground for outright disconnection of service line and revocation of all rights and privileges granted to the applicant.
							</li>
							<li>
								The applicant is not authorized to extend his service line outside of the service area of Inabanga Water District. Any violation thereof shall be a ground for disconnection.
							</li>
						</ol>
						<div style="height:70px;">This is to certify that I have fully understood the provisions stated above and pledge myself to abide with the said "RULES AND REGULATIONS".</div>
						<center><b>______<span style="text-decoration:underline;"><?php echo $customer[0]['applicant'];?></span>_____&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b><span style="text-decoration:underline;"><?php echo date('m/d/Y');?></span></center>
						<center><b>Signature over Printed Name&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</b>Date</center>
						<center style="text-align: center;">Expires on: ______<span style="text-decoration:underline;"><?php echo date('m/d/Y',strtotime($customer[0]['expiry_date']));?></span>_____</center>
					</td>
					<td style="width:50%;">
						<center><u>INSPECTION REPORT</u></center>
						<table align="center" style="width: 100%;">
							<tr>
								<td>__<span style="text-decoration:underline;"><?php echo $customer[0]['no_mat'];?></span>__ NO MATERIALS</td>
								<td style="text-align: right;">DATE: <span style="text-decoration:underline;"><?php echo date('m/d/Y',strtotime($customer[0]['insp_date']));?></span></td>
							</tr>
							<tr>
								<td>__<span style="text-decoration:underline;"><?php echo $customer[0]['no_row'];?></span>__ NO R.O.W</td>
								<td style="text-align: right;">TIME STARTED: __<span style="text-decoration:underline;"><?php echo $customer[0]['insp_tstart'];?></span>__</td>
							</tr>
							<tr>
								<td>__<span style="text-decoration:underline;"><?php echo $customer[0]['no_expe'];?></span>__ NO EXCAVATION</td>
								<td style="text-align: right;">PERMITTIME FINISHED: __<span style="text-decoration:underline;"><?php echo $customer[0]['insp_tfinish'];?></span>__</td>
							</tr>
						</table>
						<span>Remarks: __<span style="text-decoration:underline;"><?php echo $customer[0]['remark'];?></span>__</span><br>
						<span>&nbsp;_________________________________________________________</span></br>
						<div style="width:100%;">INSPECTED BY:__<span style="text-decoration:underline;"><?php echo $customer[0]['insp_by'];?></span>__ CUST.NAME:____________ SIGNATURE:___________</div><hr>
						<center style="text-decoration:underline;">AMOUNT OF CHARGES DUE</center>
						<table align="center" style="width:100%;">
							<tr>
								<td>APPLICATION FEE</td>
								<td style="text-align: right;">DATE PAID: __<span style="text-decoration:underline;"><?php echo ($customer[0]['paid_date'] != null)? date('m/d/Y',strtotime($customer[0]['paid_date'])):'_';?></span>__</td>
							</tr>
							<tr>
								<td>Amount __<span style="text-decoration:underline;"><?php echo $customer[0]['app_amount'];?></span>__</td>
								<td style="text-align: right;">OR. No. __<span style="text-decoration:underline;"><?php echo $customer[0]['or_no'];?></span>__</td>
							</tr>
						</table><hr>
						<center>MATERIALS</center>
						<p><u>Water Meter 1/2<br>G.I. Tee Reducer 1x3/4<br>Angle Valve 3/4<br>Teflon 3/4<br>Nipple 1x4<br>Nipple 3/4x2</u></p><br>
						<p style="text-align: center;"><u>APPROVAL RECOMMENDED</u></p>
						<table align="center" style="width:80%;">
							<tr>
								<td style="float: left;"><u><?php echo ($signatory[0]['user_fullname'] !=  null)? $signatory[0]['user_fullname']:'_';?></u><br><p style="font-size: 11px; text-align: center;">Division Manager B - Commercial</p></td>
								<td style="float: right;">_______________<br><p style="text-align: center;">DATE</p></td>
							</tr>
						</table><br>
						<center><u>APPROVED BY:</u></center>
						<table align="center" style="width:80%;">
							<tr>
								<td style="float: left;"><u>Atty. Ra Solomon Enriquez</u><br><p style="font-size: 11px; text-align: center;">Department Manager</p></td>
								<td style="float: right;">_______________<br><p style="text-align: center;">DATE</p></td>
							</tr>
						</table><hr>
						<center><u>CLASSIFICATION:</u></center>
						<table align="center" style="width: 100%;">
							<tr>
								<td><?php if($customer[0]['class_name'] == 'Residential'){ ?><span style="text-decoration: underline;">&#x2714;&nbsp;</span><?php }else echo "__"; ?> RESIDENTIAL</td>
								<td style="text-align: right;"><?php if($customer[0]['class_name'] == 'Commercial A'){ ?><span style="text-decoration: underline;">&#x2714;&nbsp;</span><?php }else echo "__"; ?> COMMERCIAL A</td>
							</tr>
							<tr>
								<td><?php if($customer[0]['class_name'] == 'Government'){ ?><span style="text-decoration: underline;">&#x2714;&nbsp;</span><?php }else echo "__"; ?> GOVERNMENT</td>
								<td style="text-align: right;"><?php if($customer[0]['class_name'] == 'Commercial B'){ ?><span style="text-decoration: underline;">&#x2714;&nbsp;</span><?php }else echo "__"; ?> COMMERCIAL B</td>
							</tr>
							<tr>
								<td><?php if($customer[0]['class_name'] == 'Commercial'){ ?><span style="text-decoration: underline;">&#x2714;&nbsp;</span><?php }else echo "__"; ?> COMMERCIAL 2.0</td>
								<td style="text-align: right;"><?php if($customer[0]['class_name'] == 'Commercial C'){ ?><span style="text-decoration: underline;">&#x2714;&nbsp;</span><?php }else echo "__"; ?> COMMERCIAL C</td>
							</tr>
						</table>
						<br>
						<table align="center" style="width: 100%;">
							<tr>
								<td>MTR NO. __<span style="text-decoration:underline;"><?php echo $customer[0]['mtr_no'];?></span>__</td>
								<td style="text-align: right;">Init. Rdg. __<span style="text-decoration:underline;"><?php echo $customer[0]['init_rdg'];?></span>__</td>
							</tr>
							<tr>
								<td>MTR BRAND: __<span style="text-decoration:underline;"><?php echo $customer[0]['mtr_brand'];?></span>__</td>
								<td></td>
							</tr>
						</table>
						<br/>
						<span style="padding-left: 25px;">Nearest Water Meter No. __<span style="text-decoration:underline;"><?php echo $customer[0]['nearest_wmno'];?></span>__</span><br/>
						<center>__<span style="text-decoration:underline;"><?php echo ($customer[0]['inst_date'] != null)? date('m-d-Y',strtotime($customer[0]['inst_date'])):'_';?></span>__<br>DATE INSTALLED</center>
						<table align="center" style="width: 100%;">
							<tr>
								<td style="text-align: center;">__<span style="text-decoration:underline;"><?php echo $customer[0]['inst_tstart'];?></span>__<br>TIME STARTED</td>
								<td style="text-align: center;">__<span style="text-decoration:underline;"><?php echo $customer[0]['inst_tfinish'];?></span>__<br>TIME FINISHED</td>
							</tr>
						</table>
						<br/>
						<span style="padding-left: 25px;">INSTALLED BY:</span><br/>
						<?php 
							if($plumbers != null){
								for($i = 0; $i < count($plumbers); $i++){
						?>
							<span style="padding-left: 25px;">Plumber <?php echo $i+1;?>: _____<u><?php echo $plumbers[$i]['plum_name'];?></u>_____</span><br/>
						<?php
								}	
							}
						?>
						<span style="padding-left: 25px;">Conformed:</span>
						<center style="padding-left: 25px;"><b>__<span style="text-decoration:underline;"><?php echo $customer[0]['conformed'];?></span>__<br>Signature Over Printed Name</b></center>
					</td>
				</tr>
			</table>		
		</div>

		<!-- <div class="wrapper">
			<div class="print_head">
				<div><img src="<?php echo base_url('images/carcar-water-district.png');?>" width="300"></div>
				<div class="p_content" style="float:left;">
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
					
				</div>
				<div class="p_content" style="float:right;">
					<table style="width:100%;margin-top:2em;">
						
					</table>
				</div>
			</div> 
			<div class="table_content">
				<table style="width:100%;">
					<tr>
						&nbsp;
					</tr>
				</table>
			
				<table style="width:100%;margin-top:10em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
							<th style="width:30%" class="text-center border_bottom">TRANS DATE</th>
							<td style="width:1%"></td>
							<th style="width:30%" class="text-center border_bottom border_bottom">TRANS NO</th>
							<td style="width:1%"></td>
							<th style="width:10%" class="text-center border_bottom border_bottom">AMOUNT</th>
						</tr>
					</thead>
					<tbody>
                    	<tr>
                    		<td style="text-align:center;"></td>
                    		<td style="width:1%"></td>
                    		<td style="text-align:center;"></td>
                    		<td style="width:1%"></td>
                    		<td style="text-align:right;"></td>
                    	</tr>
                    	<tr>
                    		<td colspan="5" style="text-align:center;font-weight:bold;">-- NO DATA AVAILABLE --</td>
                    	</tr>
					</tbody>
					<tfoot>
						<tr class="dash">
							<td>&nbsp;</td>
							<td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;">TOTAL:</td>
						    <td style="width:1%"></td>
						    <td style="text-align:right;font-weight:bold;"><?php echo number_format(round($total,2),2);?></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div> -->
	</div>
</body>
<script>
	$(document).ready(function(){
		// window.print();
		// window.close();
	});
</script>
</html>