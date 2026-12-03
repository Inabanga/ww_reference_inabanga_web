<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">Account No.</th>
            <th class="text-center">Customer Name</th>
            <th class="text-center">Ref No.</th>
            <th class="text-center">Total Receivables</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['account_no'];?></td>
            <td><?php echo $row['applicant'];?></td>
            <td class="text-right"><?php echo $row['acct_no'];?></td>
            <td class="text-right"><?php echo number_format(round($row['arrears'] ,2),2);?></td>
            <!-- <td class="text-right"><?php echo number_format(round($row['arrears'] + $row['staggard'],2),2);?></td> -->
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script>
$(document).ready(function() {
    $('#list_table').DataTable({
        keys: true
    });
});
</script>