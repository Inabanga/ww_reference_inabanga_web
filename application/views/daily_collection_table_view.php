<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">OR NO</th>
            <th class="text-center">PAYOR</th>
            <th class="text-center">EXPLANATION</th>
            <th class="text-center">AMOUNT</th>
            <th class="text-center">CURRENT</th>
            <th class="text-center">ARREARS(CY)</th>
            <th class="text-center">ARREARS(PY)</th>
            <th class="text-center">PENALTY</th>
            <th class="text-center">DISCOUNT</th>
            <th class="text-center">ADV/ADJ</th>
            <th class="text-center">451-03</th>
            <th class="text-center">ACCOUNT</th>
            <th class="text-center">AMOUNT</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['or_no'];?></td>
            <td><?php echo $row['payor'];?></td>
            <td><?php echo $row['explanation'];?></td>
            <td class="text-right"><?php echo number_format($row['amount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['current'],2);?></td>
            <td class="text-right"><?php echo number_format($row['current_arrear'],2);?></td>
            <td class="text-right"><?php echo number_format($row['previous_arrear'],2);?></td>
            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
            <td class="text-right"><?php echo number_format($row['discount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['advadj'],2);?></td>
            <td class="text-right">0.00</td>
            <td class="text-right">0.00</td>
            <td class="text-right">0.00</td>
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