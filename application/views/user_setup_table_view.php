<table id="user_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Username</th>
            <th class="text-center">Full Name</th>
            <th class="text-center">Type User</th>
            <th class="text-center">Status</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($list) > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['username'];?></td>
            <td><?php echo $row['user_fullname'];?></td>
            <td class="text-center"><?php echo $row['type_user'];?></td>
            <td style="text-align:center;"><?php echo $row['status'];?></td>
            <td class="text-center">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="modify_user" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default" title="Edit"><i class="fa fa-pencil"></i></span>
                <span id="delete_user" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default" title="Delete"><i class="fa fa-trash"></i></span>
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
    $('#user_datatable').DataTable({keys:true});
});
</script>