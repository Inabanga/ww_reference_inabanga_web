<table id="schedule_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Zone</th>
            <th class="text-center">Reading Date</th>
            <th class="text-center">Due Date</th>
            <th class="text-center">Penalty Date</th>
            <th class="text-center">Disconnection Date</th>
            <th class="text-center">M Reader</th>
            <th class="text-center" style="width:20%;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td class="text-center"><?php echo $row['zone'];?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['reading_date']));?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['due_date']));?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['penalty_date']));?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['disconnection_date']));?></td>
            <td><?php echo $row['m_reader'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span id="modify" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-default"><i class="fa fa-pencil"></i></span>
                <!-- <button type="button" id="delete" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-round btn-warning">Delete</button> -->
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
    $('#schedule_datatable').DataTable({keys:true});
});
</script>