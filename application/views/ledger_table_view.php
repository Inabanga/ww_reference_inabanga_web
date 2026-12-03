<div class="row">
    <div class="col-md-2">
        <span id="account_no" class="col-md-7 col-xs-12"
            style="width:700px;font-weight:bold;font-size:18px;"><?php echo ($customer['account_no'] != null)? $customer['account_no']:'';?></span>
        <span id="ref_no" class="col-md-7 col-xs-12"
            style="width:700px;font-weight:bold;font-size:18px;"><?php echo ($customer['acct_no'] != null)? $customer['acct_no']:'';?></span>
        <span id="applicant" class="col-md-7 col-xs-12"
            style="width:700px;font-weight:bold;font-size:18px;"><?php echo ($customer['applicant'] != null)? $customer['applicant']:'';?></span>
        <span id="address" class="col-md-7 col-xs-12"
            style="width:700px;font-weight:bold;font-size:18px;"><?php echo ($customer['address'] != null)? $customer['address']:'';?></span>
    </div>
    <div class="col-md-10">
        <table class="details_table" style="float:right;margin-right: 100px;">
            <tr>
                <td><span style="font-weight:bold;font-size:18px;float:right;padding-right:10px;">App. No. :</span></td>
                <td><span id="app_no"
                        style="font-size:18px;color:red;"><?php echo ($customer['app_no'] != null)? $customer['app_no']:'';?></span>
                </td>
                <td><span style="font-weight:bold;font-size:18px;float:right;padding-right:10px;">Status :</span></td>
                <td><span id="status"
                        style="font-size:18px;color:red;"><?php echo ($customer['status'] != null)? $customer['status']:'';?></span>
                </td>
            </tr>
            <tr>
                <td><span style="font-weight:bold;font-size:18px;float:right;padding-right:10px;">Date Connected
                        :</span></td>
                <td><span id="activation_date"
                        style="font-size:18px;color:red;"><?php echo ($customer['activation_date'] != null)? $customer['activation_date']:'';?></span>
                </td>
                <td><span style="font-weight:bold;font-size:18px;float:right;padding-right:10px;">Times Disconnected
                        :</span></td>
                <td><span id="times_discon" style="font-size:18px;color:red;"></span></td>
            </tr>
            <tr>
                <td><span style="font-weight:bold;font-size:18px;float:right;padding-right:10px;">Date Disconnected
                        :</span></td>
                <td><span id="date_disconnected"
                        style="font-size:18px;color:red;"><?php echo ($customer['date_disconnected'] != null)? $customer['date_disconnected']:'';?></span>
                </td>
                <td><span style="font-weight:bold;font-size:18px;float:right;padding-right:10px;">Illegal Reopen
                        :</span></td>
                <td><span id="times_discon" style="font-size:18px;color:red;"></span></td>
            </tr>
            <tr>
                <td><span style="font-weight:bold;font-size:18px;float:right;padding-right:10px;">Date Reopened :</span>
                </td>
                <td><span id="date_reconnection"
                        style="font-size:18px;color:red;"><?php echo ($customer['date_reconnection'] != null)? $customer['date_reconnection']:'';?></span>
                </td>
                <td><span style="font-weight:bold;font-size:18px;float:right;padding-right:10px;">Contact No. :</span>
                </td>
                <td><span id="contact_no"
                        style="font-size:18px;color:red;"><?php echo ($customer['contact_no'] != null)? $customer['contact_no']:'';?></span>
                </td>
            </tr>
        </table>
    </div>
</div><br><br>

<table id="list_table" class="table table-striped">
    <thead>
        <tr>
            <th style="display:none;">&nbsp;</th>
            <th>Transaction No</th>
            <th>Reading Date</th>
            <th>Transaction Date</th>
            <th>Particulars</th>
            <th>Reading</th>
            <th>Usage</th>
            <th>Debit</th>
            <th>Credit</th>
            <th>Balance</th>
            <th>User</th>
            <th>OR No.</th>
        </tr>
    </thead>
    <tbody id="listtr">
        <!-- <?php
            if(!empty($customer_ledger)){
                foreach($customer_ledger as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['trans_no']; ?></td>
            <td class="text-center"><?php if(!empty($row['reading_date'])){ echo date('m/d/Y',strtotime($row['trans_date'])); }else{ echo ''; } ?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date'])); ?></td>
            <td class="text-left"><?php echo $row['particulars']; ?></td>
            <td class="text-right"><?php echo $row['reading']; ?></td>
            <td class="text-right"><?php echo $row['usage']; ?></td>
            <td class="text-right"><?php echo number_format($row['debit'],2); ?></td>
            <td class="text-right"><?php echo number_format($row['credit'],2); ?></td>
            <td class="text-right"><?php echo number_format($row['balance'],2); ?></td>
            <td class="text-left"><?php echo $row['user']; ?></td>
        </tr>
        <?php
                }
            }
        ?>
 -->
        <?php
            if(!empty($ledger)){
                $balance = 0;
                foreach($ledger as $row){
                     $balance = $balance + $row['debit']-$row['credit'];

                    // if($row['trans_type'] == 'BILLING'){
                    //     $balance = $balance + $row['debit'];
                    // }elseif($row['trans_type'] == 'PAYMENT'){
                    //     $balance = $balance - $row['credit'];
                    // }elseif($row['trans_type'] == 'DISCOUNT'){
                    //     $balance = $balance - $row['credit'];
                    // }

        ?>
        <tr>
            <td style="display:none;"><?php echo $row['id'];?></td>
            <td class="text-center"><?php echo $row['trans_no']; ?></td>
            <td class="text-center">
                <?php if(!empty($row['reading_date'])){ echo date('m/d/Y',strtotime($row['trans_date'])); }else{ echo ''; } ?>
            </td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date'])); ?></td>
            <td class="text-left"><?php echo $row['particulars']; ?></td>
            <td class="text-right"><?php echo $row['reading']; ?></td>
            <td class="text-right"><?php echo $row['usage']; ?></td>
            <td class="text-right"><?php echo number_format($row['debit'],2); ?></td>
            <td class="text-right"><?php echo number_format($row['credit'],2); ?></td>
            <td class="text-right"><?php echo number_format($balance,2); ?></td>
            <td class="text-left"><?php echo $row['user']; ?></td>
            <td class="text-center"><?php echo $row['or_no'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script>
$(document).ready(function() {
    /*$('#list_table').DataTable({
        keys:true,
        'order': [[0, "asc"],[3, "asc"]]
    });*/
});
</script>