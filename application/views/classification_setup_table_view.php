<table id="classification_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center" style="width:20%;">Classification Code</th>
            <th class="text-center" style="width:20%;">Classification</th>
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
            <td><?php echo $row['classification_code'];?></td>
            <td><?php echo $row['classification_name'];?></td>
            <td style="text-align:center;"><?php echo $row['status'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="modify" data-id="<?php echo $row['id'];?>" data-classificationname="<?php echo $row['classification_name']?>"  data-classificationcode="<?php echo $row['classification_code']?>" class="btn btn-sm btn-default"><i class="fa fa-pencil"></i></span>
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
    $('#classification_datatable').DataTable({keys:true});
});
</script>