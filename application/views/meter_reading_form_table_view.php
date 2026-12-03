<table id="meter_reading_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Account No</th>
            <th class="text-center">Reference No</th>
            <th class="text-center">Customer Name/Address</th>
            <th class="text-center">Meter No/Brand</th>
            <th class="text-center">Water Rate</th>
            <th class="text-center">Current Reading</th>
            <th class="text-center">Previous Reading</th>
            <th class="text-center">Usage</th>
            <th class="text-center">Arrears</th>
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
            <td><?php echo $row['applicant'].', '.$row['address']; ?></td>
            <td><?php echo $row['mtr_no'].'/'.$row['mtr_brand']; ?></td>
            <td class="text-right"><?php echo number_format($row['minimum_charge'],2);?></td>
            <td class="text-right"><?php echo number_format($row['current_reading'],2);?></td>
            <td class="text-right"><?php echo number_format($row['previous_reading'],2);?></td>
            <td class="text-right"><?php echo number_format($row['usage'],2);?></td>
            <td class="text-right"><?php echo number_format($row['amount'],2);?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function(){
    $('#meter_reading_datatable').DataTable({keys:true});
});
</script>