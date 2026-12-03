<table id="signatory_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Name</th>
            <th class="text-center">Signatory</th>
            <th class="text-center">Form</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list != null){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['user_fullname'];?></td>
            <td class="text-center"><?php echo $row['signatory_name'];?></td>
            <td class="text-center"><?php echo $row['form_name'];?></td>
            <td class="text-center">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="edit" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default" title="Edit"><i class="fa fa-edit"></i></span>
                <span id="delete" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default" title="Delete"><i class="fa fa-trash"></i></span>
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
    $('#signatory_datatable').DataTable({keys:true});
});
</script>