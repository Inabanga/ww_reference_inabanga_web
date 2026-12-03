<table border="1" class="table table-striped table-bordered datatable">
	<thead>
		<tr>
			<th class="text-center" colspan="7">INABANGA WATER DISTRICT</th>
		</tr>
		<tr>
			<th class="text-center" colspan="7">INABANGA BOHOL</th>
		</tr>
		<tr>
			<th class="text-center" colspan="7">MONTHLY BILLING SUMMARY BY (<?php echo $type;?>)</th>
		</tr>
		<tr>
			<th colspan="7" class="text-center"><?php echo date('F Y',strtotime($month));?></th>
		</tr>
		<tr>
			<th colspan="7" class="text-left">Report Date : <?php echo date('m/d/Y');?></th>
		</tr>
		<tr>
			<th class="text-center">ZONE</th>
            <th class="text-center">USAGE (cu.m.)</th>
            <th class="text-center">WATER SALES</th>
            <!-- <th class="text-center">PENALTY</th>
            <th class="text-center">DISCOUNT</th> -->
            <th class="text-center">SENIOR CITIZEN</th>
            <th class="text-center">BILLS PAID IN ADVANCE</th>
            <th class="text-center">CONNECTION BILLED</th>
            <th class="text-center">BILLED ISSUED</th>
		</tr>
	</thead>
	<tbody>
		<?php 
			$total_usage = 0;
			$total_sales = 0;
			$total_penalty = 0;
			$total_discount = 0;
			$total_senior = 0;
			$total_advance = 0;
			$total = 0;

			if(!empty($list)){
				foreach ( $list AS $row ) { 
					$total_usage += $row['usage'];
					$total_sales += $row['water_sales'];
					$total_penalty += $row['penalty'];
					$total_discount += $row['discount'];
					$total_senior += $row['senior_citizen'];
					$total_advance += $row['advance_paid'];
					$total += $row['conn_billed'];
		?>
		<tr>
            <td class="text-center"><?php echo $row['zone_id']; ?></td>
            <td class="text-center"><?php echo $row['usage']; ?></td>
            <td class="text-center"><?php echo number_format($row['water_sales'], 2);?></td>
            <!-- <td class="text-center"><?php echo number_format($row['penalty'], 2); ?></td> -->
            <!-- <td class="text-center"><?php echo number_format($row['discount'], 2); ?></td> -->
            <td class="text-center"><?php echo number_format($row['senior_citizen'], 2); ?></td>
            <td class="text-center"><?php echo number_format($row['advance_paid'], 2); ?></td>
            <td class="text-center"><?php echo number_format($row['conn_billed']); ?></td>
            <td class="text-center"><?php echo number_format($row['billed_issued']); ?></td>
        </tr>	
		<?php 
				} 
			}
		?>
	</tbody>
	<tfoot>
		<tr>
			<td><b>G-T</b></td>
			<td><b><?php echo number_format($total_usage, 2);?></b></td>
			<td><b><?php echo number_format($total_sales, 2);?></b></td>
			<!-- <td><b><?php echo number_format($total_penalty, 2);?></b></td>
			<td><b><?php echo number_format($total_discount, 2);?></b></td> -->
			<td><b><?php echo number_format($total_senior, 2);?></b></td>
			<td><b><?php echo number_format($total_advance, 2);?></b></td>
			<td><b><?php echo number_format($total);?></b></td>
			<td><b><?php echo number_format($total);?></b></td>
		</tr>
	</tfoot>
</table>