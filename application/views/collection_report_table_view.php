<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">ZONE</th>
            <th class="text-center">BARANGAY</th>
            <th class="text-center">BEGINNING BALANCE</th>
            <th class="text-center">BILLED</th>
            <th class="text-center">COLLECTIONS</th>
            <th class="text-center">%</th>
            <th class="text-center">BALANCE</th>
            <th class="text-center">TOTAL COLLECTIONS</th>
            <th class="text-center">COLLECTIBLES</th>
            <th class="text-center">%</th>
            <th class="text-center">ENDING BALANCE COLLECTIBLES</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['project_name'].$row['book'];?></td>
            <td><?php echo $row['project_location'];?></td>
            <td class="text-right"><?php echo number_format(round($row['beginning_balance'],2),2);?></td>
            <td class="text-right"><?php echo number_format(round($row['billed'],2),2);?></td>
            <td class="text-right"><?php echo number_format(round($row['collection'],2),2);?></td>
            <td class="text-right"><?php echo round($row['perc1']).'%';?></td>
            <td class="text-right"><?php echo number_format(round($row['balance'],2),2);?></td>
            <td class="text-right"><?php echo number_format(round($row['total_collection'],2),2);?></td>
            <td class="text-right"><?php echo number_format(round($row['total_collectibles'],2),2);?></td>
            <td class="text-right"><?php echo round($row['perc2']).'%';?></td>
            <td class="text-right"><?php echo number_format(round($row['ending_balance'],2),2);?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>                            
</table>

<script>
$(document).ready(function(){
    //$('#list_table').DataTable();
});
</script>