 <table id="list_table" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Account No</th>
            <th class="text-center">Reference No</th>
            <th class="text-center">Name</th>
            <th class="text-center">Address</th>
            <th class="text-center">Contact No</th>
            <th class="text-center">Zone</th>
            <th class="text-center">Book</th>
            <th class="text-center">Date Disconnected</th>
            <th class="text-center">Date Reconnected</th>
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
            <td class="text-center"><?php echo $row['address'];?></td>
            <td class="text-center"><?php echo $row['contact_no'];?></td>
            <td class="text-center"><?php echo $row['zone_id'];?></td>
            <td class="text-center"><?php echo $row['book_id'];?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['date_disconnected']));?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['date_reconnection']));?></td>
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