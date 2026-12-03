<table border="1" class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center" colspan="11">CUSTOMER LIST</th>
		</tr>
		<tr>
			<th colspan="11" class="text-center">ZONE : <?php echo $zone['project_name']; ?></th>
		</tr>
		<tr>
			<th colspan="11" class="text-center">BOOK : <?php echo $zone['book']; ?></th>
		</tr>
		<tr>
			<th class="text-center">Account Number </th>
            <th class="text-center">Reference No </th>
            <th class="text-center">Customer Name </th>
            <th class="text-center">Meter No/Meter Brand </th>
            <th class="text-center">Water Rate </th>
            <th class="text-center">Inspection Date </th>
            <th class="text-center">Approved Date </th>
            <th class="text-center">Installation Date </th>
            <th class="text-center">Activation Date </th>
            <th class="text-center">Status </th>
            <th class="text-center">Disconnection Status </th>
		</tr>
	</thead>
	<tbody>
		<?php 
			if(!empty($customer_list)){
				foreach ( $customer_list AS $row ) { 
		?>
		<tr>
			<td class="text-center"><?php echo $row['account_no']; ?></td>
			<td class="text-center"><?php echo $row['acct_no']; ?></td>
			<td><?php echo $row['applicant']; ?></td>
			<td class="text-center"><?php echo $row['mtr_no'].'/'.$row['mtr_brand']; ?></td>
			<td class="text-center"><?php echo $row['class_name'];?></td>
			<td class="text-center"><?php echo $row['insp_date']; ?></td>
			<td class="text-center"><?php echo $row['approved_date']; ?></td>
			<td class="text-center"><?php echo $row['inst_date']; ?></td>
			<td class="text-center"><?php echo $row['activation_date']; ?></td>
			<td class="text-center"><?php echo $row['status']; ?></td>
			<td class="text-center"><?php echo $row['is_disconnected']; ?></td>
		</tr>	
		<?php 
				} 
			}
		?>
	</tbody>
</table>