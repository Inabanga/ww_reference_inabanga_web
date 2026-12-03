 <table id="list_table" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">ACCOUNT NO</th>
            <th class="text-center">REFERENCE NO.</th>
            <th class="text-center">NAME</th>
            <th class="text-center">TRANS NO.</th>
            <th class="text-center">READING</th>
            <th class="text-center">USAGE</th>
            <th class="text-center">BILL AMOUNT</th>
            <th class="text-center">DISCOUNT</th>
            <th class="text-center">ADVANCE</th>
            <th class="text-center">REBATES</th>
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
            <td class="text-center"><?php echo $row['applicant'];?></td>
            <td class="text-center"><?php echo $row['trans_no'];?></td>
            <td class="text-center"><?php echo $row['current_reading'];?></td>
            <td class="text-center"><?php echo $row['usage_val'];?></td>
            <td class="text-center"><?php echo $row['orig_bill_amount'];?></td>
            <td class="text-center"><?php echo $row['discount_amount'];?></td>
            <td class="text-center"><?php echo $row['advance_amount'];?></td>
            <td class="text-center"><?php echo $row['rebates'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
});
</script> 