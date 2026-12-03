<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>" />
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>" />

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Summary Report</title>
<body>

	<div class="container">
		<div class="wrapper">
			<div class="print_head">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content" style="float:left;">
					<div class="p_header"><h3><?php echo $header['title']; ?></h3></div>
					<div class="p_header"><?php echo $header['address']; ?></div>
					<div class="p_header"><?php echo $header['contact']; ?></div>
				</div>
				<div class="p_content" style="float:right;">
					<table style="width:100%;margin-top:2em;">
						<tbody>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="border text-center"><?php echo $title;?></th>
							</tr>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="text-center">Year: <?php echo $date;?></th>
							</tr>
						</tbody>
					</table>
				</div>
			</div>

			<div style="clear:both;"></div>

            <div class="table_content" align="center">
                <table style="width:100%;float:center;">
                    <tbody>
                        <tr>
                            <td>
                                <table class="item-table" style="width:100%;">
                                    <thead class="tb_padding">
                                        <tr>
                                            <th rowspan="2" class="text-center" style="border:1px solid #333;width:15%;">Zone</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">January</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">February</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">March</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>

                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>

                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_jan_consumption = 0;
                                            $total_jan_billing = 0;
                                            $total_jan_collection = 0;
                                            $total_feb_consumption = 0;
                                            $total_feb_billing = 0;
                                            $total_feb_collection = 0;
                                            $total_mar_consumption = 0;
                                            $total_mar_billing = 0;
                                            $total_mar_collection = 0; 
                                            if(!empty($list)){
                                                foreach($list as $row){
                                                    $total_jan_consumption += $row['jan_consumption'];
                                                    $total_jan_billing += $row['jan_billing'];
                                                    $total_jan_collection += $row['jan_collection'];
                                                    $total_feb_consumption += $row['feb_consumption'];
                                                    $total_feb_billing += $row['feb_billing'];
                                                    $total_feb_collection += $row['feb_collection'];
                                                    $total_mar_consumption += $row['mar_consumption'];
                                                    $total_mar_billing += $row['mar_billing'];
                                                    $total_mar_collection += $row['mar_collection'];
                                        ?>
                                        <tr>
                                            <td style="border:1px solid #333;"><?php echo $row['zone'];?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jan_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jan_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jan_collection'],2),2);?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['feb_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['feb_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['feb_collection'],2),2);?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['mar_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['mar_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['mar_collection'],2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="dash">
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;">TOTAL:</td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jan_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jan_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jan_collection,2),2);?></td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_feb_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_feb_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_feb_collection,2),2);?></td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_mar_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_mar_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_mar_collection,2),2);?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </td>
                            <td>&nbsp;</td>
                            <td>
                                <table class="item-table" style="width:100%;">
                                    <thead class="tb_padding">
                                        <tr>
                                            <th rowspan="2" class="text-center" style="border:1px solid #333;width:35%;">Zone</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:35%;">1st Quarter</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_qtr1_consumption = 0;
                                            $total_qtr1_billing = 0;
                                            $total_qtr1_collection = 0;  
                                            if(!empty($list)){
                                                foreach($list as $row){
                                                    $qtr1_consumption = $row['jan_consumption'] + $row['feb_consumption'] + $row['mar_consumption'];
                                                    $qtr1_billing = $row['jan_billing'] + $row['feb_billing'] + $row['mar_billing'];
                                                    $qtr1_collection = $row['jan_collection'] + $row['feb_collection'] + $row['mar_collection'];
                                                    $total_qtr1_consumption += $qtr1_consumption;
                                                    $total_qtr1_billing += $qtr1_billing;
                                                    $total_qtr1_collection += $qtr1_collection;
                                        ?>
                                        <tr>
                                            <td style="border:1px solid #333;"><?php echo $row['zone'];?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr1_consumption,2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr1_billing,2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr1_collection,2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="dash">
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;">TOTAL:</td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr1_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr1_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr1_collection,2),2);?></td>
                                    </tfoot>
                                </table>
                            </td>                
                        </tr>
                        <tr>
                            <td colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td>
                                <table class="item-table" style="width:100%;">
                                    <thead class="tb_padding">
                                        <tr>
                                            <th rowspan="2" class="text-center" style="border:1px solid #333;width:15%;">Zone</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">April</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">May</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">June</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>

                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>

                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_apr_consumption = 0;
                                            $total_apr_billing = 0;
                                            $total_apr_collection = 0;
                                            $total_may_consumption = 0;
                                            $total_may_billing = 0;
                                            $total_may_collection = 0;
                                            $total_jun_consumption = 0;
                                            $total_jun_billing = 0;
                                            $total_jun_collection = 0; 
                                            if(!empty($list)){
                                                foreach($list as $row){
                                                    $total_apr_consumption += $row['apr_consumption'];
                                                    $total_apr_billing += $row['apr_billing'];
                                                    $total_apr_collection += $row['apr_collection'];
                                                    $total_may_consumption += $row['may_consumption'];
                                                    $total_may_billing += $row['may_billing'];
                                                    $total_may_collection += $row['may_collection'];
                                                    $total_jun_consumption += $row['jun_consumption'];
                                                    $total_jun_billing += $row['jun_billing'];
                                                    $total_jun_collection += $row['jun_collection'];
                                        ?>
                                        <tr>
                                            <td style="border:1px solid #333;"><?php echo $row['zone'];?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['apr_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['apr_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['apr_collection'],2),2);?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['may_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['may_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['may_collection'],2),2);?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jun_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jun_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jun_collection'],2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="dash">
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;">TOTAL:</td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_apr_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_apr_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_apr_collection,2),2);?></td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_may_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_may_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_may_collection,2),2);?></td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jun_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jun_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jun_collection,2),2);?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </td>
                            <td>&nbsp;</td>
                            <td>
                                <table class="item-table" style="width:100%;">
                                    <thead class="tb_padding">
                                        <tr>
                                            <th rowspan="2" class="text-center" style="border:1px solid #333;width:35%;">Zone</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:35%;">2nd Quarter</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_qtr2_consumption = 0;
                                            $total_qtr2_billing = 0;
                                            $total_qtr2_collection = 0;  
                                            if(!empty($list)){
                                                foreach($list as $row){
                                                    $qtr2_consumption = $row['apr_consumption'] + $row['may_consumption'] + $row['jun_consumption'];
                                                    $qtr2_billing = $row['apr_billing'] + $row['may_billing'] + $row['jun_billing'];
                                                    $qtr2_collection = $row['apr_collection'] + $row['may_collection'] + $row['jun_collection'];
                                                    $total_qtr2_consumption += $qtr2_consumption;
                                                    $total_qtr2_billing += $qtr2_billing;
                                                    $total_qtr2_collection += $qtr2_collection;
                                        ?>
                                        <tr>
                                            <td style="border:1px solid #333;"><?php echo $row['zone'];?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr2_consumption,2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr2_billing,2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr2_collection,2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="dash">
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;">TOTAL:</td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr2_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr2_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr2_collection,2),2);?></td>
                                    </tfoot>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">&nbsp;</td>
                        </tr>
                        <tr>
                            <td>
                                <table class="item-table" style="width:100%;">
                                    <thead class="tb_padding">
                                        <tr>
                                            <th rowspan="2" class="text-center" style="border:1px solid #333;width:15%;">Zone</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">July</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">August</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">September</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>

                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>

                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_jul_consumption = 0;
                                            $total_jul_billing = 0;
                                            $total_jul_collection = 0;
                                            $total_aug_consumption = 0;
                                            $total_aug_billing = 0;
                                            $total_aug_collection = 0;
                                            $total_sep_consumption = 0;
                                            $total_sep_billing = 0;
                                            $total_sep_collection = 0; 
                                            if(!empty($list)){
                                                foreach($list as $row){
                                                    $total_jul_consumption += $row['jul_consumption'];
                                                    $total_jul_billing += $row['jul_billing'];
                                                    $total_jul_collection += $row['jul_collection'];
                                                    $total_aug_consumption += $row['aug_consumption'];
                                                    $total_aug_billing += $row['aug_billing'];
                                                    $total_aug_collection += $row['aug_collection'];
                                                    $total_sep_consumption += $row['sep_consumption'];
                                                    $total_sep_billing += $row['sep_billing'];
                                                    $total_sep_collection += $row['sep_collection'];
                                        ?>
                                        <tr>
                                            <td style="border:1px solid #333;"><?php echo $row['zone'];?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jul_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jul_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['jul_collection'],2),2);?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['aug_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['aug_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['aug_collection'],2),2);?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['sep_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['sep_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['sep_collection'],2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="dash">
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;">TOTAL:</td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jul_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jul_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_jul_collection,2),2);?></td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_aug_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_aug_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_aug_collection,2),2);?></td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_sep_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_sep_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_sep_collection,2),2);?></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </td>
                            <td>&nbsp;</td>
                            <td>
                                <table class="item-table" style="width:100%;">
                                    <thead class="tb_padding">
                                        <tr>
                                            <th rowspan="2" class="text-center" style="border:1px solid #333;width:35%;">Zone</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:35%;">3rd Quarter</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_qtr3_consumption = 0;
                                            $total_qtr3_billing = 0;
                                            $total_qtr3_collection = 0;  
                                            if(!empty($list)){
                                                foreach($list as $row){
                                                    $qtr3_consumption = $row['jul_consumption'] + $row['aug_consumption'] + $row['sep_consumption'];
                                                    $qtr3_billing = $row['jul_billing'] + $row['aug_billing'] + $row['sep_billing'];
                                                    $qtr3_collection = $row['jul_collection'] + $row['aug_collection'] + $row['sep_collection'];
                                                    $total_qtr3_consumption += $qtr3_consumption;
                                                    $total_qtr3_billing += $qtr3_billing;
                                                    $total_qtr3_collection += $qtr3_collection;
                                        ?>
                                        <tr>
                                            <td style="border:1px solid #333;"><?php echo $row['zone'];?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr3_consumption,2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr3_billing,2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr3_collection,2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="dash">
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;">TOTAL:</td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr3_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr3_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr3_collection,2),2);?></td>
                                    </tfoot>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="3">&nbsp;</td>
                        </tr>                    
                        <tr>
                            <td>
                                <table class="item-table" style="width:100%;">
                                    <thead class="tb_padding">
                                        <tr>
                                            <th rowspan="2" class="text-center" style="border:1px solid #333;width:15%;">Zone</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">October</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">November</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:15%;">December</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>

                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>

                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_oct_consumption = 0;
                                            $total_oct_billing = 0;
                                            $total_oct_collection = 0;
                                            $total_nov_consumption = 0;
                                            $total_nov_billing = 0;
                                            $total_nov_collection = 0;
                                            $total_dec_consumption = 0;
                                            $total_dec_billing = 0;
                                            $total_dec_collection = 0; 
                                            if(!empty($list)){
                                                foreach($list as $row){
                                                    $total_oct_consumption += $row['oct_consumption'];
                                                    $total_oct_billing += $row['oct_billing'];
                                                    $total_oct_collection += $row['oct_collection'];
                                                    $total_nov_consumption += $row['nov_consumption'];
                                                    $total_nov_billing += $row['nov_billing'];
                                                    $total_nov_collection += $row['nov_collection'];
                                                    $total_dec_consumption += $row['dec_consumption'];
                                                    $total_dec_billing += $row['dec_billing'];
                                                    $total_dec_collection += $row['dec_collection'];
                                        ?>
                                        <tr>
                                            <td style="border:1px solid #333;"><?php echo $row['zone'];?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['oct_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['oct_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['oct_collection'],2),2);?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['nov_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['nov_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['nov_collection'],2),2);?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['dec_consumption'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['dec_billing'],2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($row['dec_collection'],2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="dash">
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;">TOTAL:</td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_oct_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_oct_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_oct_collection,2),2);?></td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_nov_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_nov_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_nov_collection,2),2);?></td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_dec_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_dec_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_dec_collection,2),2);?></td>
                                        </tr>
                                    </tfoot>
                                </table> 
                            </td>
                            <td>&nbsp;</td>
                            <td>
                                <table class="item-table" style="width:100%;">
                                    <thead class="tb_padding">
                                        <tr>
                                            <th rowspan="2" class="text-center" style="border:1px solid #333;width:35%;">Zone</th>
                                            <th colspan="3" class="text-center" style="border:1px solid #333;width:35%;">4th Quarter</th>
                                        </tr>
                                        <tr>
                                            <th class="text-center" style="border:1px solid #333;">Cubic</th>
                                            <th class="text-center" style="border:1px solid #333;">Billed</th>
                                            <th class="text-center" style="border:1px solid #333;">Collection</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $total_qtr4_consumption = 0;
                                            $total_qtr4_billing = 0;
                                            $total_qtr4_collection = 0;  
                                            if(!empty($list)){
                                                foreach($list as $row){
                                                    $qtr4_consumption = $row['oct_consumption'] + $row['nov_consumption'] + $row['dec_consumption'];
                                                    $qtr4_billing = $row['oct_billing'] + $row['nov_billing'] + $row['dec_billing'];
                                                    $qtr4_collection = $row['oct_collection'] + $row['nov_collection'] + $row['dec_collection'];
                                                    $total_qtr4_consumption += $qtr4_consumption;
                                                    $total_qtr4_billing += $qtr4_billing;
                                                    $total_qtr4_collection += $qtr4_collection;
                                        ?>
                                        <tr>
                                            <td style="border:1px solid #333;"><?php echo $row['zone'];?></td>

                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr4_consumption,2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr4_billing,2),2);?></td>
                                            <td class="text-right" style="border:1px solid #333;"><?php echo number_format(round($qtr4_collection,2),2);?></td>
                                        </tr>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr class="dash">
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;">TOTAL:</td>

                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr4_consumption,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr4_billing,2),2);?></td>
                                            <td style="text-align:right;font-weight:bold;border:1px solid #333;"><?php echo number_format(round($total_qtr4_collection,2),2);?></td>
                                    </tfoot>
                                </table>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
		</div>
	</div>

</body>

</html>