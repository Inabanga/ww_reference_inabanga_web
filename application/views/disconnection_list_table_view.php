 <table id="disconnection_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Account No</th>
            <th class="text-center">Reference No</th>
            <th class="text-center">Customer</th>
            <th class="text-center">Address</th>
            <th class="text-center">Zone</th>
            <th class="text-center">Classification</th>
            <th class="text-center">Staggard Amount</th>
            <th class="text-center">Bill Amount</th>
            <th class="text-center">Last Payment</th>
            <th class="text-center">Status</th>
            <th class="text-center">Temporary</th>
            <th class="text-center">Permanent</th>
            <th class="text-center" style="display:none;">Disconnect</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['account_no'];?></td>
            <td class="text-center"><?php echo $row['acct_no'];?></td>
            <td><?php echo $row['applicant'];?></td>
            <td><?php echo $row['address'];?></td>
            <td class="text-center"><?php echo $row['zone'];?></td>
            <td class="text-center"><?php echo $row['classification'];?></td>
            <td class="text-right"><?php echo number_format($row['staggard_balance'],2);?></td>
            <td class="text-right"><?php echo number_format($row['balance'],2);?></td>
            <td class="text-right"><?php echo $row['last_payment'];?></td>
            <td class="text-center"><?php echo $row['status'];?></td>
            <td class="text-center">
                <input type="radio" name="disconnect_<?php echo $row['id'];?>" id="temp_disconn" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['applicant'];?>">
            </td>
            <td class="text-center">
                <input type="radio" name="disconnect_<?php echo $row['id'];?>" id="perm_disconn" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['applicant'];?>">
            </td>
            <td class="text-center" style="display:none">
                <input type="radio" name="disconnect_<?php echo $row['id'];?>" id="disconn" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['applicant'];?>">
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function(){
    $('#disconnection_datatable').DataTable({keys:true});
});
</script>