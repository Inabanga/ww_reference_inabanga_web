<table id="datatable" class="table table-striped">
    <thead>
        <tr>
            <th>Customer Name</th>
            <th>Address</th>
            <th>Contact No</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($list) > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['customer_name'];?></td>
            <td><?php echo $row['address'];?></td>
            <td><?php echo $row['contact_no'];?></td>
            <td>
                <button type="button" id="edit" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-round btn-warning">Edit</button>
                <button type="button" id="delete" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-round btn-warning">Delete</button>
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
    $('#datatable').DataTable({keys:true});
});
</script>