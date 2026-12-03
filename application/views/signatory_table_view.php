<table id="signatory_datatable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Signatory Type</th>
            <th>Signatory Name</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($list) > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['signatory_type'];?></td>
            <td><?php echo $row['signatory_name'];?></td>
            <td style="text-align:center;">
                <a id="modify" class="pointer" title="Modify" data-id="<?php echo $row['id'];?>" data-type="<?php echo $row['signatory_type'];?>" data-name="<?php echo $row['signatory_name'];?>"><i class="fa fa-pencil"></i></a>
                <a id="delete" class="pointer" title="Delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></a>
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