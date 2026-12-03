<table id="payment_account_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center" style="width:20%;">Payment Account</th>
            <th class="text-center" style="width:20%;">Account Code</th>
            <th class="text-center" style="width:20%;">Amount</th>
            <th class="text-center" style="width:20%;">Status</th>
            <th class="text-center" style="width:20%;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td><?php echo $row['payment_account'];?></td>
            <td style="text-align:center;"><?php echo $row['account_code'];?></td>
            <td style="text-align:center;"><?php echo number_format( $row['amount'],2);?></td>
            <td style="text-align:center;"><?php echo $row['status'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="modify" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default"><i class="fa fa-pencil"></i></span>
                <span id="delete" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default"><i class="fa fa-trash"></i></span>
                <?php
                    }
                ?>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>

<script>
$(document).ready(function(){
    $('#payment_account_datatable').DataTable({keys:true});
});
</script>