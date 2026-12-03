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
		                      			<div class="col-xs-12 invoice-header">
		                        		<h1>
		                                    <i class="fa fa-globe"></i> <?php echo $title; ?>
		                                    <small class="pull-right">Date: <?php echo date('m/d/Y');?></small>
		                                </h1>
		                      		</div>
		                      		<!-- /.col -->
		                    		</div>
		                    		<!-- info row -->
		                    		<div class="row invoice-info">
		                    			<div class="col-sm-4 invoice-col">
		                        			To
		                        			<address>
		                                        <strong><?php echo str_replace('%20',' ',$customer);?></strong>
		                                        <br><?php echo str_replace('%20',' ',$address);?>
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
		                        			<b>SOA No: <?php echo $soa_no;?></b>
		                        			<br>
		                        			<br>
		                      			</div>
		                      			<!-- /.col -->
		                    		</div>
		                    		<!-- /.row -->

		                    		<!-- Table row -->
		                    		<div class="row">
		                      			<div class="col-xs-12 table">
					                        <table class="table table-striped ">
					                          	<thead>
					                            	<tr>
					                              		<th class="border-bottom" style="text-align:center;">D A T E</th>
					                              		<th class="border-bottom" style="text-align:center;">D R   N O</th>
					                              		<th class="border-bottom" style="text-align:center;">D U E   D A T E</th>
					                              		<th class="border-bottom" style="text-align:center;">C U R R E N T</th>
					                              		<th class="border-bottom" style="text-align:center;">1 - 30   D A Y S</th>
					                              		<th class="border-bottom" style="text-align:center;">31 - 60   D A Y S</th>
					                              		<th class="border-bottom" style="text-align:center;">61 - 90   D A Y S</th>
					                              		<th class="border-bottom" style="text-align:center;">90+   D A Y S</th>
					                              		<th class="border-bottom" style="text-align:center;">T O T A L</th>
					                            	</tr>
					                          	</thead>
					                          	<tbody>
					                          		<?php
					                          			$total = 0.00;
					                          			if(count($invoice) > 0){
					                          				foreach($invoice as $row){
					                          					$total += $row['TOTAL'];
					                          		?>
					                          		<tr>
					                          			<td><?php echo date('m/d/Y',strtotime($row['DATE']));?></td>
					                          			<td><?php echo $row['DR NO'];?></td>
					                          			<td><?php echo date('m/d/Y',strtotime($row['DUE DATE']));?></td>
					                          			<td style="text-align:right;"><?php echo number_format(round($row['CURRENT'],2),2);?></td>
					                          			<td style="text-align:right;"><?php echo number_format(round($row['1-30'],2),2);?></td>
					                          			<td style="text-align:right;"><?php echo number_format(round($row['31-60'],2),2);?></td>
					                          			<td style="text-align:right;"><?php echo number_format(round($row['61-90'],2),2);?></td>
					                          			<td style="text-align:right;"><?php echo number_format(round($row['90+'],2),2);?></td>
					                          			<td style="text-align:right;"><?php echo number_format(round($row['TOTAL'],2),2);?></td>
					                          		</tr>
					                          		<?php
					                          				}
					                          			}
					                          		?>
					                          	</tbody>
					                          	<?php
				                          			if($total > 0){
				                          		?>
					                          	<tfoot>
					                          		<tr>
					                          			<td colspan="8" style="text-align:right;font-weight:bold;"><?php if(count($check) == 0){ ?>O U T S T A N D I N G    B A L A N C E<?php }else{ ?>O V E R A L L   T O T A L<?php } ?></td>
					                          			<td style="text-align:right;font-weight:bold;"><?php echo number_format(round($total,2),2);?></td>
					                          		</tr>
					                          	</tfoot>
					                          	<?php
				                          			}
				                          		?>
					                        </table>
		                      			</div>
		                      			<!-- /.col -->
		                      			<div class="row">
		                      				<div class="col-xs-12 table">
		                      					<?php
		                      						
		                      						if(count($check) > 0){ 
		                      					?>
		                      					<table class="table table-striped ">
		                      						<thead>
		                      							<tr>
		                      								<th class="border-bottom" style="text-align:center;">D A T E</th>
		                      								<th class="border-bottom" style="text-align:center;">P A Y M E N T    T Y P E</th>
		                      								<th class="border-bottom" style="text-align:center;">R E F    N O / C H E C K    N O</th>
		                      								<th class="border-bottom" style="text-align:center;">T O T A L</th>
		                      							</tr>
		                      						</thead>
		                      						<tbody>
		                      							<?php
		                      								$outstanding_balance = 0;
		                      								$pay_tot = 0;
		                      								if(count($payment) > 0){
		                      									foreach($payment as $row){
		                      										$pay_tot += $row['total_amount'];
		                      							?>
		                      							<tr>
		                      								<td><?php echo date('m/d/Y',strtotime($row['payment_date']));?></td>
		                      								<td><?php echo $row['method'];?></td>
		                      								<td><?php echo $row['notes'].' '.$row['check_no'];?></td>
		                      								<td><?php echo number_format(round($row['total_amount'],2),2);?></td>
		                      							</tr>
		                      							<?php
		                      									}
		                      								}
		                      							?>
		                      						</tbody>
		                      						<?php
		                      							if($pay_tot > 0){
		                      								$outstanding_balance = $total - $pay_tot;
		                      						?>
		                      						<tfoot>
		                      							<td colspan="3" style="text-align:right;font-weight:bold;">O U T S T A N D I N G   B A L A N C E</td>
		                      							<td style="text-align:right;font-weight:bold;"><?php echo number_format(round($outstanding_balance,2),2);?></td>
		                      						</tfoot>
		                      						<?php
		                      							}
		                      						?>
		                      					</table>
		                      					<?php
		                      						}
		                      					?>
		                      				</div>
		                      			</div>
		                    		</div>
		                    		<!-- /.row -->

		                    		<div class="row invoice-info">
		                    			<div class="col-sm-4 invoice-col">
		                        			Prepared By:
		                        			<address>
		                                        <br>
		                                        <strong style="text-decoration:underline;"><?php echo $prepared['signatory_name'];?></strong>
		                                        <br>Accounting Staff
		                                    </address>
		                      			</div>

		                      			<div class="col-sm-4 invoice-col">
		                        			Checked By:
		                        			<address>
		                                        <br>
		                                        <strong style="text-decoration:underline;"><?php echo $checked['signatory_name'];?></strong>
		                                        <br>Accounting Supervisor
		                                    </address>
		                      			</div>

		                      			<div class="col-sm-4 invoice-col">
		                        			Approved By:
		                        			<address>
		                        				<br>
		                                        <strong style="text-decoration:underline;"><?php echo $approved['signatory_name'];?></strong>
		                                        <br>Admin
		                                    </address>
		                      			</div>
		                    		</div>

		                    		<div style="font-style:italic;" class="invoice-info">
		                    			Please examine your Statement of Account  immediately. For any questions or inquiries please call <font style="text-decoration:underline;"><?php echo $prepared['signatory_name'];?></font> at telephone no. <font style="text-decoration:underline;">032-272-0451</font>. If no error is reported within fifteen (15) days from the statement date, content of this statement will be considered correct. For check payment, please issue check/s payable to <font style="text-decoration:underline;font-weight:bold;">ELJ BUILDERS INC</font>.
		                    			<br>
		                    			<br>
		                    			Please disregard this Statement of Account if payment has been made. Thank you.
		                    		</div>

		                    		<div style="height:100px;"></div>

		                    		<div class="row invoice-info">
		                    			<div class="col-sm-4 invoice-col">
		                        			Received By:
		                        			<address>
		                                        <br>
		                                        <strong>_____________________________________________</strong>
		                                        <br>Print Name Over Signature
		                                    </address>
		                      			</div>

		                      			<div class="col-sm-4 invoice-col">
		                        			&nbsp;
		                        			<address>
		                                        <br>
		                                        <strong>___________________</strong>
		                                        <br>Date
		                                    </address> 
		                      			</div>

		                      			<div class="col-sm-4 invoice-col">
		                        			<!-- Approved By:
		                        			<address>
		                        				<br>
		                                        <strong>KATHRYN ROTOMO YU</strong>
		                                        <br>VP for Finance &amp; Administration
		                                    </address> -->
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