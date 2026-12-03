<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">TRANS NO</th>
            <th class="text-center">TRANS DATE</th>
            <th class="text-center">CUSTOMER</th>
            <th class="text-center">REFERENCE NO</th>
            <th class="text-center">REFERENCE DATE</th>
            <th class="text-center">BILL AMOUNT</th>
            <th class="text-center">ADJUSTMENT AMOUNT</th>
            <th class="text-center">ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['trans_no'];?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
            <td><?php echo $row['customer'];?></td>
            <td class="text-center"><?php echo $row['reference_no'];?></td>
            <td class="text-center"><?php if(!empty($row['reference_date'])){ echo date('m/d/Y',strtotime($row['reference_date'])); } ?></td>
            <td class="text-right"><?php echo number_format($row['reference_amount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['trans_amount'],2);?></td>
            <td class="text-center">
                <span id="print" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Print"><i class="fa fa-print"></i></span>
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
        $('#list_table').DataTable({keys:true});
    });
</script>