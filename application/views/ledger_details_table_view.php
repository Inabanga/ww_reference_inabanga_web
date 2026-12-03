<table id="listtable"  class="table table-striped">
    <thead>
        <tr>
            <th>&nbsp;</th>
            <th>Transaction No</th>
            <th>Term Date</th>
            <th>Particulars</th>
            <th>Amortization</th>
            <th>Balance</th>
        </tr>
    </thead>
    <tbody id="listd">
		<?php
			if(count($list) > 0){
				foreach($list as $row){
		?>
		<tr>
		    <td style="text-align:center;" data-id="<?php echo $row['promissory_id'];?>"></td>
		    <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
		    <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
		    <td style="text-align:center;"><?php echo $row['particulars'];?></td>
		    <td style="text-align:center;"><?php echo number_format(round($row['debit'],2),2);?></td>
		    <td style="text-align:center;"><?php echo number_format(round($row['balance'],2),2);?></td>
		</tr>
		<?php
				}
			}
		?>
	</tbody>
</table>

<script>
$(document).ready(function(){
    $('#listtable').DataTable({
        keys:true,
        'order': [[0, "asc"],[3, "asc"]]
    });
});
</script>