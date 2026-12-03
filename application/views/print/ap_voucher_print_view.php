<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<!-- Meta, title, CSS, favicons, etc. -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title><?php echo $title;?></title>

	<link href="<?php echo site_url('css/bootstrap.min.css');?>" rel="stylesheet">
	<link href="<?php echo site_url('fonts/css/font-awesome.min.css');?>" rel="stylesheet">
	<link href="<?php echo site_url('css/animate.min.css');?>" rel="stylesheet">
	<link href="<?php echo site_url('css/custom.css');?>" rel="stylesheet">
	<link href="<?php echo site_url('css/icheck/flat/green.css');?>" rel="stylesheet">
</head>

<body class="nav-md">
	<div class="container body">
		<div class="main_container">
			<div role="main">

				<div class="row">
		            <div class="col-md-12">
		              	<div class="x_panel">
		               		
		                	<div class="x_content">

		                  		<section class="content invoice">
		                    		<!-- title row -->
		                    		<div class="row">
		                    			<div class="col-xs-8 invoice-header">
											<h2 class="title"><img src="<?php echo base_url('images/dcd_logo.jpg');?>"></h2>
											<div style="display:block;height:60px;">
												<span style="display:block"><?php echo $header['address']; ?></span>
												<span style="display:block"><?php echo $header['contact']; ?></span>
												<span style="display:block"><?php echo $header['fax_no']; ?></span>
												<span style="display:block"><?php echo $header['contact']; ?></span>
											</div>
										</div>

		                      			<div class="col-xs-4 invoice-header">
		                        			<h1 style="margin-top:2em;">
		                                    	<span class="pull-right"><i class="fa fa-globe"></i> <?php echo $title; ?></span><br />
		                                    	<small class="pull-right">Date: <?php echo date('m/d/Y',strtotime($main['trans_date']));?></small>
		                                	</h1>
		                      			</div>
		                      		<!-- /.col -->
		                    		</div>

		                    		<div style="height:30px;"></div>

		                    		<!-- info row -->
		                    		<div class="row invoice-info">
		                    			<div class="col-sm-4 invoice-col">
		                        			To
		                        			<address>
		                                        <strong><?php echo $main['supplier'];?></strong>
		                                        <br><?php echo $main['address'];?>
		                                    </address>
		                      			</div>

		                      			<div class="col-sm-4 invoice-col">
		                        			<!-- From
		                        			<address>
		                                        <strong>Iron Admin, Inc.</strong>
		                                        <br>795 Freedom Ave, Suite 600
		                                        <br>New York, CA 94107
		                                        <br>Phone: 1 (804) 123-9876
		                                        <br>Email: ironadmin.com
		                                    </address> -->
		                      			</div>
		                      			
		                      			<div class="col-sm-4 invoice-col">
		                        			<b>Voucher: <?php echo $main['trans_no'];?></b>
		                        			<br>
		                        			<br>
		                        			<?php if($main['journal_status'] == 'PARTIAL'){ ?>
		                        			<b>Status:</b> <?php echo '<font style="font-weight:bold;color:red;">PARTIALLY PAID</font>';  ?>
		                        			<br>
		                        			<?php } ?>
		                        			<b>Bank:</b> <?php echo $main['bank'];?>
		                        			<br>
		                        			<b>Check No:</b> <?php echo $main['check_no'];?>
		                      			</div>
		                      			<!-- /.col -->
		                    		</div>
		                    		<!-- /.row -->

		                    		<!-- Table row -->
		                    		<div class="row">
		                      			<div class="col-xs-12 table">
					                        <table class="table table-striped table-bordered">
					                          	<thead>
					                            	<tr>
					                              		<th style="text-align:center;">P A R T I C U L A R</th>
					                              		<th style="text-align:center;">AMOUNT</th>
					                              		<th style="text-align:center;">BALANCE</th>
					                            	</tr>
					                          	</thead>
					                          	<tbody>
					                          		<?php
					                          			if($main['reference_no'] != ""){
					                          		?>
					                            	<tr>
					                            		<td><?php echo $main['reference_no'];?></td>
					                            		<td>&nbsp;</td>
					                            		<td>&nbsp;</td>
					                            	</tr>
					                            	<?php
					                            		}

					                            		if($main['notes'] != ""){
					                            	?>
					                            	<tr>
					                            		<td><?php echo $main['notes'];?></td>
					                            		<td>&nbsp;</td>
					                            		<td>&nbsp;</td>
					                            	</tr>
					                            	<?php
					                            		}
					                            	?>
					                          	</tbody>
					                          	<tfoot>
					                          		<tr>
					                          			<td>PROJECT: <strong><?php echo $main['project'];?></strong></td>
					                          			<td style="text-align:right;font-weight:bold;"><?php echo number_format(round($main['total_amount'],2),2);?></td>
					                          			<td style="text-align:right;font-weight:bold;"><?php echo number_format(round($main['balance'],2),2);?></td>
					                          		</tr>
					                          	</tfoot>
					                        </table>
		                      			</div>
		                      			<!-- /.col -->
		                      			<div class="row">
		                      				<div class="col-xs-12 table">
		                      					<table class="table table-striped table-bordered">
		                      						<thead>
		                      							<tr>
		                      								<th style="text-align:center;">J O U R N A L  E N T R I E S</th>
		                      								<th style="text-align:center;">D E B I T</th>
		                      								<th style="text-align:center;">C R E D I T</th>
		                      							</tr>
		                      						</thead>
		                      						<tbody>
		                      							<?php
		                      								if(count($details) > 0){
		                      									foreach($details as $row){
		                      							?>
		                      							<tr>
		                      								<td><?php echo $row['account_name'];?></td>
		                      								<td style="text-align:right;"><?php if($row['debit_amount'] > 0 && $row['credit_amount'] == 0){ echo number_format(round($row['debit_amount'],2),2); } ?></td>
		                      								<td style="text-align:right;"><?php if($row['debit_amount'] == 0 && $row['credit_amount'] > 0){ echo number_format(round($row['credit_amount'],2),2); } ?></td>
		                      							</tr>
		                      							<?php
		                      									}
		                      								}
		                      							?>
		                      						</tbody>
		                      					</table>
		                      				</div>
		                      			</div>
		                    		</div>
		                    		<!-- /.row -->

		                    		<div style="height:50px;"></div>

		                    		<div class="row invoice-info">
		                    			<div class="col-md-7 invoice-col">
		                    				<div class="row invoice-info">
				                    			<div class="col-sm-4 invoice-col">
				                        			Prepared By:
				                        			<address>
				                                        <br>
				                                        <strong>_______________________________</strong>
				                                        <br>Print Name Over Signature
				                                    </address>
				                      			</div>

				                      			<div class="col-sm-4 invoice-col">
				                        			Checked By:
				                        			<address>
				                                        <br>
				                                        <strong>_______________________________</strong>
				                                        <br>Print Name Over Signature
				                                    </address>
				                      			</div>

				                      			<div class="col-sm-4 invoice-col">
				                        			Approved By:
				                        			<address>
				                                        <br>
				                                        <strong>_______________________________</strong>
				                                        <br>Print Name Over Signature
				                                    </address>
				                      			</div>
				                    		</div>
		                    			</div>

		                    			<div class="col-md-5 invoice-col">
		                    				Received The Full Payment Amount Described Above By:
		                    				<address>
		                    					<br>
		                    					<strong>_________________________________________________________________________</strong>
		                    					<br>Res. Cert # _________________   Date: __________________   Place: ______________
		                    				</address>
		                    			</div>
		                    		</div>
		                  		</section>
		                	</div>
		              	</div>
		            </div>
		        </div>

			</div>
		</div>
	</div>
</body>
</html>