<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">Account No.</th>
            <th class="text-center">Customer Name</th>
            <th class="text-center">OR No</th>
            <th class="text-center">Amount Collected</th>
            <!-- <th class="text-center">Current</th>
            <th class="text-center">Current Yr.</th>
            <th class="text-center">Previous Yrs.</th>
            <th class="text-center">Penalty</th>
            <th class="text-center">Discount</th>
            <th class="text-center">Advances</th>
            <th class="text-center">Others</th> -->
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
                    /*$amount_paid = ($row['total_amount'] - $row['total_discount']) + ($row['curr_yr'] + $row['prev_yr'] + $row['advance'] + $row['penalty'] + $row['others']);*/
        ?>
        <tr>
            <td class="text-center"><?php echo $row['account_no'];?></td>
            <td><?php echo $row['customer_name'];?></td>
            <td class="text-right"><?php echo $row['or_no'];?></td>
            <td class="text-right"><?php echo number_format($row['amount_paid'],2);?></td>
            <!-- <td class="text-right"><?php echo number_format($row['total_amount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['curr_yr'],2);?></td>
            <td class="text-right"><?php echo number_format($row['prev_yr'],2);?></td>
            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
            <td class="text-right"><?php echo number_format($row['total_discount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['advance'],2);?></td>
            <td class="text-right"><?php echo number_format($row['others'],2);?></td> -->
        </tr>
        <?php
                }
            }
        ?>
    </tbody>                            
</table>
<script>
$(document).ready(function(){
    $('#list_table').DataTable();
});
</script>