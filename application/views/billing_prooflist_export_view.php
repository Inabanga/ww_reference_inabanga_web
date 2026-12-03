<table border="1" class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center" colspan="10">BILLING PROOFLIST</th>
		</tr>
		<tr>
			<th colspan="10" class="text-center">ZONE <?php echo $zone_id;?> BOOK <?php echo $book_id;?></th>
		</tr>
		<tr>
			<th colspan="10" class="text-center"><?php $date = explode('-',$read_date); echo date('F',$date[1])." ".$date[0];?></th>
		</tr>
		<tr>
			<th colspan="10" class="text-center">Report Date : <?php echo date('Y-m-d');?></th>
		</tr>
		<tr>
			<th class="text-center">Account No</th>
            <th class="text-center">Reference No</th>
            <th class="text-center">Name</th>
            <th class="text-center">Transaction No</th>
            <th class="text-center">Reading</th>
            <th class="text-center">Usage</th>
            <th class="text-center">Bill Amount</th>
            <th class="text-center">Discount</th>
            <th class="text-center">Advance</th>
            <th class="text-center">Rebates</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if(!empty($list)){
				foreach ( $list AS $row ) { 
		?>
		<tr>
			<td class="text-center"><?php echo $row['account_no']; ?></td>
			<td class="text-center"><?php echo $row['acct_no']; ?></td>
			<td class="text-center"><?php echo $row['applicant']; ?></td>
			<td class="text-center"><?php echo $row['trans_no']; ?></td>
			<td class="text-center"><?php echo $row['current_reading'];?></td>
			<td class="text-center"><?php echo $row['usage_val']; ?></td>
			<td class="text-center"><?php echo $row['orig_bill_amount']; ?></td>
			<td class="text-center"><?php echo $row['discount_amount']; ?></td>
			<td class="text-center"><?php echo $row['advance_amount']; ?></td>
			<td class="text-center"><?php echo $row['rebates']; ?></td>
		</tr>	
		<?php 
				} 
			}
		?>
	</tbody>
</table>