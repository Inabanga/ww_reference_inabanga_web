<table id="borrower_group_list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">GROUP NAME</th>
            <th class="text-center">BORROWERS</th>
            <th class="text-center">GROUP LEADER</th>
            <th class="text-center">COLLECTOR</th>
            <th class="text-center">MEETING</th>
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
            <td><?php echo $row['group_name'];?></td>
            <td>
                <?php
                    if(count($list) as $rw){ 
                        foreach($list as $rw){
                            if($row['id'] == $rw['group_id']){
                                echo $rw['first_name'].' ',$rw['last_name'].', ';
                            }
                        }
                    }
                ?>
            </td>
            <td><?php echo $row['fullname'];?></td>
            <td><?php echo $row['collector_name'];?></td>
            <td><?php echo $row['meeting_schedule'];?></td>
            <td style="text-align:center;"><?php echo $row['status'];?></td>
            <td style="text-align:center;">
                <?php 
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span class="btn btn-default btn-xs" id="modify" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></span>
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
    $('#borrower_group_list_table').DataTable({keys:true});
});
</script>