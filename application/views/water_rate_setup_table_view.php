<table id="water_rate_datatable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Classification</th>
            <!-- <th class="text-center">Size Code</th>
            <th class="text-center">Sizes</th> -->
            <th class="text-center">Minimum Charge</th>
            <!-- <th class="text-center">11-20</th>
            <th class="text-center">21-30</th>
            <th class="text-center">31-40</th>
            <th class="text-center">41-Up</th> -->
            <th class="text-center">Rate Interval</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($list) > 0){
                foreach($list as $row){
        ?>
        <tr data-id="">
            <td><?php echo $row['classification'];?></td>
            <!-- <td class="text-center"><?php echo $row['sizes_code'];?></td>
            <td class="text-center"><?php echo $row['sizes'];?></td> -->
            <td class="text-right"><?php echo number_format($row['minimum_charge'],2);?></td>
            <!-- <td class="text-right"><?php echo number_format($row['commodity_charge1120'],2);?></td>
            <td class="text-right"><?php echo number_format($row['commodity_charge2130'],2);?></td>
            <td class="text-right"><?php echo number_format($row['commodity_charge3140'],2);?></td>
            <td class="text-right"><?php echo number_format($row['commodity_charge41up'],2);?></td> -->
            <td class="text-right"><?php echo number_format($row['rate_interval'],2);?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <!-- <button type="button" id="view" data-id="<?php echo $row['id'];?>" class="btn btn-sm btn-round btn-warning">View</button> -->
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
    $('#water_rate_datatable').DataTable({keys:true});
});
</script>