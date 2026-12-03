<table id="borrower_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">FULL NAME</th>
            <th class="text-center">BUSINESS</th>
            <th class="text-center">UNIQUE #</th>
            <th class="text-center">MOBILE</th>
            <th class="text-center">EMAIL</th>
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
            <td><?php echo $row['first_name'].' '.$row['last_name'].' <font style="color:blue;">'.$row['group_name'].'</font> ';?></td>
            <td><?php echo $row['business_name'];?></td>
            <td style="text-align:center;"><?php echo $row['unique_no'];?></td>
            <td><?php echo $row['mobile_no'];?></td>
            <td><?php echo $row['email'];?></td>
            <td style="text-align:center;"><?php echo $row['loan_status'];?></td>
            <td style="text-align:center;">
                <?php 
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span class="btn btn-default btn-xs" id="modify" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></span>
                <span class="btn btn-default btn-xs" id="delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></span>
                <span class="btn btn-default btn-xs" id="loan" data-id="<?php echo $row['id'];?>"><i class="fa fa-list"></i></span>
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
    $('#borrower_list_table').DataTable({keys:true});
});
</script>