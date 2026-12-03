 <table id="list_table" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">ACCOUNT NO</th>
            <th class="text-center">REFERENCE NO</th>
            <th class="text-center">NAME</th>
            <th class="text-center">ADDRESS</th>
            <th class="text-center">RATE NAME</th>
            <th class="text-center">METER NO</th>
            <th class="text-center">METER BRAND</th>
            <th class="text-center">SEQ. NO</th>
            <th class="text-center">AVE. USAGE</th>
            <th class="text-center">PREV. READING DATE</th>
            <th class="text-center">PRESENT READING DATE</th>
            <th class="text-center">DUE DATE</th>
            <th class="text-center">DISCONNECTION DATE</th>
            <th class="text-center">PENALTY DATE</th>
            <th class="text-center">METER READER</th>
            <th class="text-center">STATUS</th>
            <th class="text-center">ACTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['account_no'];?></td>
            <td class="text-center"><?php echo $row['acct_no'];?></td>
            <td><?php echo $row['customer_name'];?></td>
            <td><?php echo $row['customer_address'];?></td>
            <td><?php echo $row['rate_name'];?></td>
            <td class="text-center"><?php echo $row['meter_no'];?></td>
            <td class="text-right"><?php echo $row['meter_brand'];?></td>
            <td class="text-center"><?php echo $row['sequence_no'];?></td>
            <td class="text-center"><?php echo $row['average_usage'];?></td>
            <td class="text-right"><?php echo date('m-d-Y', strtotime($row['previous_reading_date']));?></td>
            <td class="text-center"><?php echo date('m-d-Y', strtotime($row['present_reading_date']));?></td>
            <td class="text-center"><?php echo date('m-d-Y', strtotime($row['due_date']));?></td>
            <td class="text-center"><?php echo date('m-d-Y', strtotime($row['disconnection_date']));?></td>
            <td class="text-center"><?php echo date('m-d-Y', strtotime($row['penalty_date']));?></td>
            <td class="text-center"><?php echo $row['m_reader'];?></td>
            <td class="text-center"><?php echo $row['status'];?></td>
            <td class="text-center"><span id="modify" class="btn btn-xs btn-default" title="Modify" data-id="<?php echo $row['id'];?>"><i class="fa fa-edit"></i></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
});
</script> 