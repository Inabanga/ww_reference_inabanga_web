<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">TRANS NO</th>
            <th class="text-center">TRANS DATE</th>
            <th class="text-center">CUSTOMER</th>
            <th class="text-center">AMOUNT</th>
            <th class="text-center">ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list_table != null){
                foreach($list_table as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['trans_no']; ?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td><?php echo $row['customer']; ?></td>
            <td class="text-right"><?php echo number_format($row['promissory_amount'],2);?></td>
            <td class="text-center">
                <span class="btn btn-default btn-xs" id="details" data-id="<?php echo $row['id'];?>" data-customerid="<?php echo $row['customer_id'];?>"><i class="fa fa-list"></i></span>
                <span class="btn btn-default btn-xs" id="delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></span>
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
    $('#list_table').DataTable({keys:true,"order":[[0,'desc']]});
});
</script>