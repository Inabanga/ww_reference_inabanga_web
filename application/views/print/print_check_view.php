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
		                    		<div class="row">
		                    			<div class="col-md-3">
		                    				<span style="font-weight:bold;">ACCOUNT NO</span>
		                    			</div>

		                    			<div class="col-md-3">
		                    				<span style="font-weight:bold;">ACCOUNT NAME</span>
		                    			</div>

		                    			<div class="col-md-3">
		                    				<span style="font-weight:bold;">CHECK NO</span>
		                    			</div>

		                    			<div class="col-md-3">
		                    				<span style="font-weight:bold;">R/T NO</span>
		                    			</div>
		                    		</div>

		                    		<div class="spacer"></div>

		                    		<div class="row">
		                    			<div class="col-md-3">
		                    				<span></span>
		                    			</div>

		                    			<div class="col-md-3">
		                    				<span></span>
		                    			</div>

		                    			<div class="col-md-3">
		                    				<span><?php echo $main['check_no'];?></span>
		                    			</div>

		                    			<div class="col-md-3">
		                    				<span></span>
		                    			</div>
		                    		</div>

		                    		<div class="spacer"></div>
		                    		<div style="height:20px;"></div>
		                    		
		                    		<table>
		                    			<tr>
		                    				<td style="width:800px;">&nbsp;</td>
		                    				<td style="font-weight:bold;width:20px;">DATE</td>
		                    				<td style="border-bottom:1pt solid;width:280px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo date('F j,Y',strtotime($main['check_date']));?></td>
		                    			</tr>
		                    		</table>

		                    		<div class="spacer"></div>
		                    		<div style="height:20px;"></div>

		                    		<table>
		                    			<tr>
		                    				<td style="font-weight:bold;width:100px;">PAY TO THE</td>
		                    				<td style="width:700px;">&nbsp;</td>
		                    				<td style="width:5px;">&nbsp;</td>
		                    				<td style="width:305px;">&nbsp;</td>
		                    			</tr>
		                    			<tr>
		                    				<td style="font-weight:bold;width:95px;">ORDER OF</td>
		                    				<td style="border-bottom:1pt solid;width:700px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $main['supplier'];?></td>
		                    				<td style="font-weight:bold;width:5px;">P</td>
		                    				<td style="border-bottom:1pt solid;width:305px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo number_format(round($main['exact_amount'],2),2);?></td>
		                    			</tr>
		                    		</table>

		                    		<div class="spacer"></div>
		                    		<div style="height:20px;"></div>

		                    		<table>
		                    			<tr>
		                    				<td style="font-weight:bold;width:50px;">PESOS</td>
		                    				<td style="border-bottom:1pt solid;width:1065px;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<?php echo $amount_words.' pesos only';?></td>
		                    			</tr>
		                    		</table>

		                    		<div class="spacer"></div>
		                    		<div style="height:100px;"></div>

		                    		<div class="row">
		                    			<div class="col-md-8">
		                    				&nbsp;
		                    			</div>

		                    			<div class="col-md-4">
		                    				________________________________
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