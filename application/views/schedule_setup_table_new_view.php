 <table id="sched" class="table table-striped">
    <thead>
        <tr>
            <th>Zone</th>
            <th>Reading Date</th>
            <th>Due Date</th>
            <th>Penalty Date</th>
            <th>Disconnection Date</th>
            <th>M Reader</th>
        </tr>
    </thead>
    <tbody id="sched_contents">
        <?php
            if(!empty($new_schedule)){
                foreach($new_schedule as $row){
        ?>
        <tr>
            <td data-ids="<?php echo $row['id'];?>" data-id="<?php echo $row['zone_id']; ?>"><?php echo $row['project_name']; ?></td>
            <td style="text-align:center;"><input type="text" style="text-align:center;" class="reading_date" value="<?php echo date('m/d/Y',strtotime($row['reading_date'])); ?>" /></td>
            <td style="text-align:center;"><input type="text" style="text-align:center;" class="due_date" value="<?php echo date('m/d/Y',strtotime($row['due_date'])); ?>" /></td>
            <td style="text-align:center;"><input type="text" style="text-align:center;" class="penalty_date" value="<?php echo date('m/d/Y',strtotime($row['penalty_date'])); ?>" /></td>
            <td style="text-align:center;"><input type="text" style="text-align:center;" class="disconnection_date" value="<?php echo date('m/d/Y',strtotime($row['disconnection_date'])); ?>" /></td>
            <td style="text-align:center;"><input type="text" style="text-align:center;" class="m_reader" value="<?php echo $row['m_reader']; ?>" /></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script>
$(document).ready(function(){
    $(".reading_date,.due_date,.penalty_date,.disconnection_date").daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });
});
</script>