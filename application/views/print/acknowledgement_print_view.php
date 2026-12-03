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
											</div>
										</div>

		                      			<div class="col-xs-4 invoice-header">
		                        			
		                      			</div>
		                      		<!-- /.col -->
		                    		</div>

		                    		<div class="invoice-header" style="text-align:center;">
		                    			<h1><?php echo $title; ?></h1>
		                    		</div>

		                    		<div class="row">
		                    			<div class="col-xs-8 invoice-header">
		                    			</div>

		                    			<div class="col-xs-4 invoice-header">
		                    				<h1>
		                                    	<small>Date: <?php echo date('F j, Y',strtotime($main['trans_date']));?></small><br /><br />
		                                    	<small>Trans No: <?php echo $main['trans_no'];?></small>
		                                	</h1>
		                    			</div>
		                    		</div>


		                    		<div style="height:20px;"></div>

		                    		<div class="invoice-info">
		                    			<p style="margin-top: 10px;font-size:16px;width:1300px;">
				                        	Received from <strong><?php echo $main['customer']; ?></strong> the sum of PESOS: <strong><?php echo strtoupper($amount_words).' PESOS ONLY';?></strong> in cheque (<?php echo $main['bank'].' '.$main['check_no']. ' '.date('m/d/Y',strtotime($main['payment_date'])); ?>) as payment for <?php echo $ref_main['trans_no'];?> at <?php echo $main['project'];?> for the period:
				                        </p>
		                    		</div>

		                    		<!-- Table row -->
		                    		<div class="row">
		                      			<div class="col-xs-12 table" style="text-align:center;">
					                        <table class="table table-striped table-responsive table-bordered" style="width:600px;font-size:14px;">
					                          	<tbody>
					                            	<?php
					                            		if($main['notes'] != ""){
					                            	?>
					                            	<tr>
					                            		<td><?php echo $main['notes'];?></td>
					                            		<td style="text-align:right;"><?php echo number_format(round($main['total_amount'],2),2);?></td>
					                            	</tr>
					                            	<?php
					                            		}
					                            	?>
					                          	</tbody>
					                        </table>
		                      			</div>
		                      			<!-- /.col -->
		                      			
		                    		</div>
		                    		<!-- /.row -->

		                    		<div style="height:50px;"></div>

		                    		<div class="row invoice-info">
		                    			<div class="col-md-5 invoice-col">
		                    				<div class="row invoice-info">
				                    			<div class="col-sm-4 invoice-col">
				                        			Prepared By:
				                        			<address>
				                                        <br>
				                                        <strong style="text-decoration:underline;"><?php echo $prepared['signatory_name'];?></strong>
				                                        <br>Print Name Over Signature
				                                    </address>
				                      			</div>

				                      			
				                    		</div>
		                    			</div>

		                    			<div class="col-md-7 invoice-col pull-right">
		                    				<div class="row invoice-info">
		                    					<div class="col-sm-4 invoice-col">
				                        			&nbsp;
				                      			</div>

			                    				<div class="col-sm-4 invoice-col">
					                        			Received By:
					                        			<address>
					                                        <br>
					                                        <strong>_______________________________</strong>
					                                        <br>Print Name Over Signature
					                                    </address>
					                      			</div>

					                      			<div class="col-sm-4 invoice-col">
					                        			Date Received:
					                        			<address>
					                                        <br>
					                                        <strong>_______________________________</strong>
					                                    </address>
					                      			</div>
					                      		</div>
				                      		</div>
		                    			</div>
		                    		</div>
		                  		</section>

		                  		<div style="height:20px;"></div>
		                  		<div>-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------</div>
		                  		<div style="height:20px;"></div>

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
		                        			
		                      			</div>
		                      		<!-- /.col -->
		                    		</div>

		                    		<div class="invoice-header" style="text-align:center;">
		                    			<h1><?php echo $title; ?></h1>
		                    		</div>

		                    		<div class="row">
		                    			<div class="col-xs-8 invoice-header">
		                    			</div>

		                    			<div class="col-xs-4 invoice-header">
		                    				<h1>
		                                    	<small>Date: <?php echo date('F j, Y',strtotime($main['trans_date']));?></small><br /><br />
		                                    	<small>Trans No: <?php echo $main['trans_no'];?></small>
		                                	</h1>
		                    			</div>
		                    		</div>


		                    		<div style="height:20px;"></div>

		                    		<div class="invoice-info">
		                    			<p style="margin-top: 10px;font-size:16px;width:1300px;">
				                        	Received from <strong><?php echo $main['customer']; ?></strong> the sum of PESOS: <strong><?php echo ucwords($amount_words).' PESOS ONLY';?></strong> in cheque (<?php echo $main['bank'].' '.$main['check_no']. ' '.date('m/d/Y',strtotime($main['payment_date'])); ?>) as payment for <?php echo $ref_main['trans_no'];?> at <?php echo $main['project'];?> for the period:
				                        </p>
		                    		</div>

		                    		<!-- Table row -->
		                    		<div class="row">
		                      			<div class="col-xs-12 table" style="text-align:center;">
					                        <table class="table table-striped table-responsive table-bordered" style="width:600px;font-size:14px;">
					                          	<tbody>
					                            	<?php
					                            		if($main['notes'] != ""){
					                            	?>
					                            	<tr>
					                            		<td><?php echo $main['notes'];?></td>
					                            		<td style="text-align:right;"><?php echo number_format(round($main['total_amount'],2),2);?></td>
					                            	</tr>
					                            	<?php
					                            		}
					                            	?>
					                          	</tbody>
					                        </table>
		                      			</div>
		                      			<!-- /.col -->
		                      			
		                    		</div>
		                    		<!-- /.row -->

		                    		<div style="height:50px;"></div>

		                    		<div class="row invoice-info">
		                    			<div class="col-md-5 invoice-col">
		                    				<div class="row invoice-info">
				                    			<div class="col-sm-4 invoice-col">
				                        			Prepared By:
				                        			<address>
				                                        <br>
				                                        <strong style="text-decoration:underline;"><?php echo $prepared['signatory_name'];?></strong>
				                                        <br>Print Name Over Signature
				                                    </address>
				                      			</div>

				                      			
				                    		</div>
		                    			</div>

		                    			<div class="col-md-7 invoice-col pull-right">
		                    				<div class="row invoice-info">
		                    					<div class="col-sm-4 invoice-col">
				                        			&nbsp;
				                      			</div>

			                    				<div class="col-sm-4 invoice-col">
					                        			Received By:
					                        			<address>
					                                        <br>
					                                        <strong>_______________________________</strong>
					                                        <br>Print Name Over Signature
					                                    </address>
					                      			</div>

					                      			<div class="col-sm-4 invoice-col">
					                        			Date Received:
					                        			<address>
					                                        <br>
					                                        <strong>_______________________________</strong>
					                                    </address>
					                      			</div>
					                      		</div>
				                      		</div>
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