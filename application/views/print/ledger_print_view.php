<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
    <link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

    <script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Ledger</title>

<body>

    <div class="container">
        <div class="wrapper">
            <div class="print_head">
                <!--<div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" width="100" height="100"></div>-->
                <div class="p_content" style="float:left;">
                    <div class="p_header">LGU Inabanga</div>
                    <div class="p_header"><?php echo $header['address']; ?></div>
                    <div class="p_header"><?php echo $header['contact']; ?></div>
                    <table style="width:100%;margin-top:2em;">
                        <tbody>
                            <tr>
                                <th class="col-2">Account No:</th>
                                <td style="width:10%;"></td>
                                <td><?php echo $customer[0]['account_no']; ?></td>
                            </tr>
                            <tr>
                                <th class="col-2">Reference No:</th>
                                <td style="width:10%;"></td>
                                <td><?php echo $customer[0]['acct_no']; ?></td>
                            </tr>
                            <tr>
                                <th class="col-2">Customer Name:</th>
                                <td style="width:10%;"></td>
                                <td><?php echo $customer[0]['applicant']; ?></td>
                            </tr>
                            <tr>
                                <th class="col-2">Address:</th>
                                <td style="width:10%;"></td>
                                <td><?php echo $customer[0]['address']; ?></td>
                            </tr>
                        </tbody>
                    </table>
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
                            <th style="width:5%" class="text-center border_bottom">Transaction No</th>
                            <td style="width:1%"></td>
                            <th style="width:5%" class="text-center border_bottom">Reading Date</th>
                            <td style="width:1%"></td>
                            <th style="width:5%" class="text-center border_bottom">Transaction Date</th>
                            <td style="width:1%"></td>
                            <th style="width:25%" class="text-center border_bottom">Particulars</th>
                            <td style="width:1%"></td>
                            <th style="width:10%" class="text-center border_bottom">Reading</th>
                            <td style="width:1%"></td>
                            <th style="width:10%" class="text-center border_bottom">Usage</th>
                            <td style="width:1%"></td>
                            <th style="width:10%" class="text-center border_bottom">Debit</th>
                            <td style="width:1%"></td>
                            <th style="width:10%" class="text-center border_bottom">Credit</th>
                            <td style="width:1%"></td>
                            <th style="width:10%" class="text-center border_bottom">Balance</th>
                            <td style="width:1%"></td>
                            <th style="width:25%" class="text-center border_bottom">User</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- <?php
							/*if(!empty($customer_ledger)){
								foreach($customer_ledger as $row){*/
						?>
						<tr>
				            <td class="text-center"><?php echo $row['trans_no']; ?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php if(!empty($row['reading_date'])){ echo date('m/d/Y',strtotime($row['reading_date'])); }else{ echo ''; } ?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date'])); ?></td>
				            <td style="width:1%"></td>
				            <td class="text-left"><?php echo $row['particulars']; ?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo $row['reading']; ?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo $row['usage']; ?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['debit'],2); ?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['credit'],2); ?></td>
				            <td style="width:1%"></td>
				            <td class="text-right"><?php echo number_format($row['balance'],2); ?></td>
				            <td style="width:1%"></td>
				            <td class="text-center"><?php echo $row['user']; ?></td>
				        </tr> -->
                        <?php
							/*	}
							}*/

				            if(!empty($list)){
				            	//$balance = 0;
				                foreach($list as $row){
				        ?>
                        <tr>
                            <td class="text-center"><?php echo $row['trans_no']; ?></td>
                            <td style="width:1%"></td>
                            <td class="text-center">
                                <?php if(!empty($row['reading_date'])){ echo date('m/d/Y',strtotime($row['reading_date'])); }else{ echo ''; } ?>
                            </td>
                            <td style="width:1%"></td>
                            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date'])); ?></td>
                            <td style="width:1%"></td>
                            <td class="text-left"><?php echo $row['particulars']; ?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo $row['read_date']; ?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo $row['usage']; ?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo number_format($row['debit'],2); ?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo number_format($row['credit'],2); ?></td>
                            <td style="width:1%"></td>
                            <td class="text-right"><?php echo number_format($row['balance'],2); ?></td>
                            <td style="width:1%"></td>
                            <td class="text-center"><?php echo $row['user']; ?></td>
                        </tr>
                        <?php
				                }
				            }
				        ?>
                    </tbody>
                    <tfoot>
                        <tr class="dash">
                            <td colspan="19">&nbsp;</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</body>
<script>
$(document).ready(function() {
    window.print();
    //window.close();
});
</script>

</html>