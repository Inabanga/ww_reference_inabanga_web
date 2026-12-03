<table id="brgy_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center" style="width:20%;">Barangay Code</th>
            <th class="text-center" style="width:20%;">Barangay Name</th>
            <th class="text-center" style="width:20%;">Status</th>
            <th class="text-center" style="width:20%;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if($list != null){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td><?php echo $row['brgy_code'];?></td>
            <td><?php echo $row['brgy_name'];?></td>
            <td style="text-align:center;"><?php echo $row['status'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="modify" data-id="<?php echo $row['id'];?>" data-brgyname="<?php echo $row['brgy_name']?>" data-brgycode="<?php echo $row['brgy_code']?>" class="btn btn-sm btn-default"><i class="fa fa-pencil"></i></span>
                <span id="delete" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default"><i class="fa fa-trash"></i></span>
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
    $('#brgy_datatable').DataTable({keys:true});
});
</script>