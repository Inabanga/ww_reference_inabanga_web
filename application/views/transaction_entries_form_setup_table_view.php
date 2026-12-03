<table id="datatable" class="table table-striped">
    <thead>
        <tr>
            <th>Account Code</th>
            <th>Account Name</th>
            <th>Subsidiary Name</th>
            <th>Default</th>
            <th>Type</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['account_code'];?></td>
            <td><?php echo $row['account_name'];?></td>
            <td><?php echo $row['subsidiary_name'];?></td>
            <td class="text-center"><?php echo $row['default'];?></td>
            <td class="text-center"><?php echo $row['type'];?></td>
            <td class="text-center"><?php echo $row['status'];?></td>
            <td class="text-center">
                <!-- <span id="modify" class="btn btn-default btn-xs" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></span> -->
                <span id="delete" class="btn btn-default btn-xs" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></span>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function(){
    $('#datatable').DataTable({keys:true});
});
</script>