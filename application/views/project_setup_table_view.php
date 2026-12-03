<table id="project_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center" style="width:20%;">Zone</th>
            <th class="text-center" style="width:20%;">Book</th>
            <th class="text-center" style="width:20%;">Location</th>
            <th class="text-center" style="width:20%;">Status</th>
            <th class="text-center" style="width:20%;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($list) > 0){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td><?php echo $row['project_name'];?></td>
            <td><?php echo $row['book'];?></td>
            <td><?php echo $row['project_location'];?></td>
            <td style="text-align:center;"><?php echo $row['status'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="modify_project" data-id="<?php echo $row['project_id'];?>" data-projectname="<?php echo $row['project_name']?>" data-location="<?php echo $row['project_location'];?>" data-bookno="<?php echo $row['book'];?>" class="btn btn-sm btn-default"><i class="fa fa-pencil"></i></span>
                <span id="delete_project" data-id="<?php echo $row['project_id'];?>" class="btn btn-sm btn-default"><i class="fa fa-trash"></i></span>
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
    $('#project_datatable').DataTable({keys:true});
});
</script>