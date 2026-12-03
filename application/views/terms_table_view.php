<table id="term_datatable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Term Name</th>
            <th>Term Days</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($list) > 0){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['term_name'];?></td>
            <td><?php echo $row['term_days'];?></td>
            <td style="text-align:center;">
                <a id="modify" class="pointer" title="Modify" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['term_name'];?>" data-days="<?php echo $row['term_days'];?>"><i class="fa fa-pencil"></i></a>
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
    $('#term_datatable').DataTable({keys:true});
});
</script>