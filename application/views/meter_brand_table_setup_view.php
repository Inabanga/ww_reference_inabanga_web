<table id="meter_brand_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Meter Brand Code</th>
            <th class="text-center">Meter Brand</th>
            <th class="text-center" style="width:20%;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td class="text-center"><?php echo $row['brand_code'];?></td>
            <td><?php echo $row['brand_name'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="modify" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default"><i class="fa fa-pencil"></i></span>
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
    $('#meter_brand_datatable').DataTable({keys:true});
});
</script>