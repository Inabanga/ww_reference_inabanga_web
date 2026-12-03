<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th>Transaction No</th>
            <th>Transaction Date</th>
            <th>Particulars</th>
            <th>Reading Date</th>
            <th>Reading</th>
            <th>Usage</th>
            <th>Penalty Date</th>
            <th>Disconnection Date</th>
            <th>Debit</th>
            <th>Credit</th>
            <th>Balance</th>
        </tr>
    </thead>
    <tbody id="listtr">
        <?php
            if(!empty($list_table)){
                foreach($list_table as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['trans_no']; ?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date'])); ?></td>
            <td class="text-left"><?php echo $row['particulars']; ?></td>
            <td class="text-center"><?php if(!empty($row['reading_date'])){echo date('m/d/Y',strtotime($row['reading_date']));}?></td>
            <td class="text-center"><?php echo $row['reading']; ?></td>
            <td class="text-center"><?php echo $row['usage']; ?></td>
            <td class="text-center"><?php if(!empty($row['penalty_date'])){echo date('m/d/Y',strtotime($row['penalty_date']));}?></td>
            <td class="text-center"><?php if(!empty($row['disconnection_date'])){echo date('m/d/Y',strtotime($row['disconnection_date']));}?></td>
            <td class="text-right"><?php echo number_format($row['debit'],2); ?></td>
            <td class="text-right"><?php echo number_format($row['credit'],2); ?></td>
            <td class="text-right"><?php echo number_format($row['balance'],2); ?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>                            
</table>
<script>
$(document).ready(function(){
    //$('#list_table').DataTable({keys:true,paging:"false"});
});
</script>