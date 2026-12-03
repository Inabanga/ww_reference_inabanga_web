<table id="loans_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">RELEASED</th>
            <th class="text-center">NAME</th>
            <th class="text-center">LOAN #</th>
            <th class="text-center">PRINCIPAL</th>
            <th class="text-center">INTEREST %</th>
            <th class="text-center">INTEREST</th>
            <th class="text-center">DUE</th>
            <th class="text-center">BALANCE</th>
            <th class="text-center">LAST PAYMENT</th>
            <th class="text-center">STATUS</th>
            <th class="text-center">ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($list_table) > 0){
                foreach($list_table as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['release_date']));?></td>
            <td><?php echo $row['fullname']; ?></td>
            <td class="text-center"><?php echo $row['loan_no']; ?></td>
            <td class="text-right"><?php echo number_format($row['principal_amount'],2); ?></td>
            <td class="text-center"><?php if($row['interest_type'] == 'PERCENTAGE'){ echo $row['loan_interest'].'%'; }else{ echo number_format($row['loan_interest'],2); } ?></td>
            <td class="text-right"><?php echo number_format($row['interest'],2); ?></td>
            <td class="text-right"><?php echo number_format($row['due'],2); ?></td>
            <td class="text-right"><?php echo number_format($row['balance'],2); ?></td>
            <td class="text-right"><?php if(!empty($row['collection_date'])){ echo 'Last payment '.date('m/d/Y',strtotime($row['collection_date'])); } ?></td>
            <td class="text-center">
                <?php
                    if($row['status'] == 'OPEN'){
                ?>
                <span class="btn btn-xs btn-primary"><?php echo $row['status'];?></span>
                <?php
                    }elseif($row['status'] == 'PROCESSING'){
                ?>
                <span class="btn btn-xs btn-warning"><?php echo $row['status'];?></span>
                <?php
                    }elseif($row['status'] == 'DENIED'){
                ?>
                <span class="btn btn-xs btn-danger"><?php echo $row['status'];?></span>
                <?php
                    } 
                ?>
            </td>
            <td>
                <?php
                    if($row['status'] != 'DENIED'){
                ?>
                <span class="btn btn-default btn-xs" id="list" data-id="<?php echo $row['id'];?>"><i class="fa fa-list"></i></span>
				<a class="btn btn-default btn-xs" id="btn-collaterals" href="<?php echo base_url(); ?>index.php/collateral/add/<?php echo $row['id']; ?>"><i class="fa fa-plus"></i></a>
                <span class="btn btn-default btn-xs" id="delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></span> 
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
    $('#loans_list_table').DataTable({keys:true,"order":[[0,'desc']]});
});
</script>