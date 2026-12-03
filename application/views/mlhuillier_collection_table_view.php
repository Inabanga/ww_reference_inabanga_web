<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center" colspan="2">Teller</th>
            <th class="text-center"></th>
            <th class="text-center" colspan="3">Cashier</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <th class="text-center">Date</th>
            <th class="text-center">Amount</th>
            <th class="text-center"></th>
            <th class="text-center">Date</th>
            <th class="text-center">OR No</th>
            <th class="text-center">Amount</th>
        </tr>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <?php if($row['status'] == 'TELLER'){ ?>
            <td class="text-center"><?php echo $row['trans_date'];?></td>
            <td class="text-center"><?php echo number_format($row['amount'],2);?></td>
            <?php }else{ echo "<td class='text-center' colspan='2'> No Data </td>"; }?>
            <td class="text-right"></td>
            <?php if($row['status'] == 'CASHIER'){ ?>
            <td class="text-right"><?php echo $row['trans_date'];?></td>
            <td class="text-right"><?php echo $row['or_no'];?></td>
            <td class="text-right"><?php echo number_format($row['amount'],2);?></td>
            <?php }else{ echo "<td class='text-center' colspan='3'> No Data </td>"; } ?>
        </tr>
        <?php
                }
            }else {
        ?>
            <td class="text-center" colspan="9"> -- NO DATA AVAILABLE --</td>
        <?php
            }
        ?>
    </tbody>                            
</table>
<script>
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
});
</script>