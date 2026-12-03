<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">Zone</th>
            <th class="text-center">Water|Bill</th>
            <th class="text-center">Penalty</th>
            <th class="text-center">Discount</th>
            <th class="text-center">Payment</th>
            <th class="text-center">Senior Citizen</th>
            <th class="text-center">W-Tax</th>
            <th class="text-center">Adjustment</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-left"><?php echo $row['zone_id'];?></td>
            <td class="text-center"><?php echo number_format($row['water_bill'],2);?></td>
            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
            <td class="text-right"><?php echo number_format($row['discount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['payment'],2);?></td>
            <td class="text-right"><?php echo number_format($row['senior_citizen'],2);?></td>
            <td class="text-right"><?php echo number_format($row['w_tax'],2);?></td>
            <td class="text-right"><?php echo number_format($row['adjustment'],2);?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>                            
</table>
<script>
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
});
</script>