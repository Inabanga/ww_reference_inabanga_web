<table border="1" class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center" colspan="10">LEDGER</th>
		</tr>
		<tr>
			<th colspan="10" class="text-center">NAME : <?php echo $list[0]['customer_name'];; ?></th>
		</tr>
		<tr>
			<th colspan="10" class="text-center">ACCOUNT NO : <?php echo $account_no; ?></th>
		</tr>
		<tr>
			<th colspan="10" class="text-center">REFERENCE NO : <?php echo $list[0]['acct_no']; ?></th>
		</tr>
		<tr>
			<th class="text-center">Transaction No</th>
            <th class="text-center">Reading Date</th>
            <th class="text-center">Transaction Date</th>
            <th class="text-center">Particulars</th>
            <th class="text-center">Reading</th>
            <th class="text-center">Usage</th>
            <th class="text-center">Debit</th>
            <th class="text-center">Credit</th>
            <th class="text-center">Balance</th>
            <th class="text-center">User</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if(!empty($list)){
				foreach ( $list AS $row ) { 
		?>
		<tr>
			<td class="text-center"><?php echo $row['trans_no']; ?></td>
			<td class="text-center"><?php echo $row['reading_date']; ?></td>
			<td class="text-center"><?php echo $row['trans_date']; ?></td>
			<td class="text-center"><?php echo $row['particulars']; ?></td>
			<td class="text-center"><?php echo $row['reading'];?></td>
			<td class="text-center"><?php echo $row['usage']; ?></td>
			<td class="text-center"><?php echo $row['debit']; ?></td>
			<td class="text-center"><?php echo $row['credit']; ?></td>
			<td class="text-center"><?php echo $row['balance']; ?></td>
			<td class="text-center"><?php echo $row['user']; ?></td>
		</tr>	
		<?php 
				} 
			}
		?>
	</tbody>
</table>