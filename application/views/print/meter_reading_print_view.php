<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
    <link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

    <script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Meter Reading Form</title>

<body>

    <div class="container">
        <div class="wrapper">
            <div class="print_head">
                <!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
                <div class="p_content" style="float:left;">
                    <div class="p_header"><?php echo $header['address']; ?></div>
                    <div class="p_header"><?php echo $header['contact']; ?></div>
                    <div class="p_header">
                        <?php echo $zone[0]['project_name'].$zone[0]['book'].' - '.$zone[0]['project_location']; ?>
                    </div>
                    <div class="p_header"><?php echo $datem; ?></div>
                </div>
                <div class="p_content" style="float:right;">
                    <table style="width:100%;margin-top:2em;">
                        <tbody>
                            <tr>
                                <th class="col-2">&nbsp;</th>
                                <th colspan="2" class="border text-center"><?php echo $title;?></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="table_content">
                <table style="width:100%;margin-top:10em;" class="item-table">
                    <thead class="tb_padding">
                        <tr class="border_top">
                            <th class="text-center border_bottom" style="width:10%;">Account No</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:30%;">Customer Name/Address</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Meter No/Brand</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Water Rate</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Current Reading</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Previous Reading</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Usage</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
							$total = 0;
				            if(!empty($list)){
				                foreach($list as $row){
				                	$total = $total + $row['amount'];
				        ?>
                        <tr>
                            <td class="text-center"><?php echo $row['account_no'];?></td>
                            <td style="width:1%"></td>
                            <td><?php echo $row['applicant'].', '.$row['address']; ?></td>
                            <td style="width:1%"></td>
                            <td><?php echo $row['mtr_no'].'/'.$row['mtr_brand']; ?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo number_format($row['minimum_charge'],2);?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo number_format($row['current_reading'],2);?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo number_format($row['previous_reading'],2);?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo number_format($row['usage'],2);?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo number_format($row['amount'],2);?></td>
                        </tr>
                        <?php
				                }
				            }else{
				        ?>
                        <tr>
                            <td colspan="15" style="text-align:center;font-weight:bold;">-- NO DATA AVAILABLE --</td>
                        </tr>
                        <?php
				        	}
				        ?>
                    </tbody>
                    <tfoot>
                        <tr class="dash">
                            <td colspan="11">&nbsp;</td>
                            <td style="width:1%"></td>
                            <td style="text-align:right;font-weight:bold;">TOTAL:</td>
                            <td style="width:1%"></td>
                            <td style="text-align:right;font-weight:bold;">
                                <?php echo number_format(round($total,2),2);?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</body>

</html>