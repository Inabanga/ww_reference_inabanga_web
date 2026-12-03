<table id="list_table" class="table table-content table-striped table-bordered table-hover">
    <thead>
        <tr>
            <th class="text-center">Trans No.</th>
            <th class="text-center">Trans Date</th>
            <th class="text-center">Particulars</th>
            <th class="text-center">Trans Balance</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr class="pointer promissory" data-id="<?php echo $row['id'];?>" data-transid="<?php echo $row['trans_id'];?>" data-transdate="<?php echo $row['trans_date'];?>" data-transtype="<?php echo $row['trans_type'];?>" data-type="<?php echo $row['type'];?>">
            <td class="text-center no"><?php echo $row['trans_no'];?></td>
            <td class="text-center"><?php echo $row['trans_date'];?></td>
            <td class="text-center particulars"><?php echo $row['particulars'];?></td>
            <td class="text-center balance"><?php echo $row['trans_balance'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>

<script>
$(document).ready(function(){
    $('#list_table').DataTable({keys:true,"bPaginate": false});

});
</script>