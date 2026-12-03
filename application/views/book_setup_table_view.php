<table id="book_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center" style="width:20%;">Book</th>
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
            <td><?php echo $row['book_name'];?></td>
            <td style="text-align:center;"><?php echo $row['status'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="modify" data-id="<?php echo $row['id'];?>" data-bookname="<?php echo $row['book_name']?>" class="btn btn-sm btn-default"><i class="fa fa-pencil"></i></span>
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
    $('#book_datatable').DataTable({keys:true});
});
</script>