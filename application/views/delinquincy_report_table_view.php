<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <?php if($zone_id != '0'){ ?>
            <th class="text-center">ACCOUNT NO</th>
            <th class="text-center">REFERENCE NO.</th>
            <th class="text-center">NAME</th>
            <?php }else{ ?>
            <th class="text-center">ZONE</th>
            <?php } ?>
            <th class="text-center">AMOUNT</th>
            <?php if($zone_id != '0'){ ?>
            <th class="text-center">DUE DATE</th>
            <?php 
                 }
                if($type == 'FILTER'){
                    if($zone_id != '0'){ 
            ?>
            <th class="text-center">ACTION</th>
            <?php
                    } 
                } 
            ?>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <?php if($zone_id != '0'){ ?>
            <td><?php echo $row['account_no'];?></td>
            <td><?php echo $row['reference_no'];?></td>
            <td><?php echo $row['customer_name'];?></td>
            <?php }else{ ?>
            <td><?php echo $row['customer_name'];?></td>
            <?php } ?>
            <td class="text-right"><?php echo number_format($row['amount'],2);?></td>
            <?php if($zone_id != '0'){ ?>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['due_date']));?></td>
            <?php 
                }
                if($type == 'FILTER'){
                    if($zone_id != '0'){ 
            ?>
            <td class="text-center">
                <span id="print_i" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Print Notice of Delinquency"><i class="fa fa-print"></i></span>
            </td>
            <?php 
                    }
                } 
            ?>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>                            
</table>

<script>
$(document).ready(function(){
    /*$('#list_table').DataTable();*/
});
</script>