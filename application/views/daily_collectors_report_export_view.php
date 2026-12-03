<table class="table table-striped table-bordered datatable">
	<thead>
		<tr><th class="text-center" colspan="11">INABANGA WATER DISTRICT</th></tr>
		<tr><th class="text-center" colspan="11">INABANGA BOHOL</th></tr>
		<tr><th class="text-center" colspan="11">DAILY COLLECTOR'S REPORT (C.O.R.)</th></tr>
		<tr><th class="text-center" colspan="11"><?php echo date('F d, Y', strtotime($date));?></th></tr>
		<tr>
			<th class="text-center">Report Date : </th>
			<th class="text-center"><?php echo date('F d, Y');?></th>
			<th class="text-center" colspan="7">&nbsp;</th>
			<th class="text-center">Collector: </th>
			<th class="text-center"><u><?php echo ($teller != null)? $teller['user_fullname']: '';?></u></th>
		</tr>
		<tr style="border-top: 1px solid #000;">
			<th class="text-center" colspan="5">&nbsp;</th>
			<th class="text-center" colspan="6">A c c o u n t s    C r e d i t e d</th>
		</tr>
		<tr>
			<th class="text-center" colspan="4">&nbsp;</th>
			<th class="text-center" colspan="3">Water Sales</th>
			<th class="text-center" colspan="4">&nbsp;</th>
		</tr>
		<tr style="border-bottom: 1px solid #000;">
			<th class="text-center">Account No</th>
            <th class="text-center">Customer Name</th>
            <th class="text-center">Ref. No.</th>
            <th class="text-center">Amount Collected</th>
            <th class="text-center">Current</th>
            <th class="text-center">Current Yr.</th>
            <th class="text-center">Previous Yrs.</th>
            <th class="text-center">Penalty</th>
            <th class="text-center">Discount</th>
            <th class="text-center">Advances</th>
            <th class="text-center">Others</th>
		</tr>
	</thead>
	<tbody>
		<?php
			$total_collected = 0;
			$total_current = 0;
			$total_curryr = 0;
			$total_prevyr = 0;
			$total_penalty = 0;
			$total_discount = 0;
			$total_advances = 0;
			$total_others = 0;

            if(!empty($list)){
                foreach($list as $row){
                    $amount_paid = ($row['total_amount'] - $row['total_discount']) + ($row['curr_yr'] + $row['prev_yr'] + $row['advance'] + $row['penalty'] + $row['others']);
                    $total_collected += $amount_paid;
                    $total_current += $row['total_amount'];
                    $total_curryr += $row['curr_yr'];
					$total_prevyr += $row['prev_yr'];
					$total_penalty += $row['penalty'];
					$total_discount += $row['total_discount'];
					$total_advances += $row['advance'];
					$total_others += $row['others'];
        ?>
        <tr >
            <td class="text-center"><?php echo $row['account_no'];?></td>
            <td class="text-left"><?php echo $row['customer_name'];?></td>
            <td class="text-right"><?php echo $row['or_no'];?></td>
            <td class="text-right"><?php echo number_format($amount_paid,2);?></td>
            <td class="text-right"><?php echo number_format($row['total_amount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['curr_yr'],2);?></td>
            <td class="text-right"><?php echo number_format($row['prev_yr'],2);?></td>
            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
            <td class="text-right"><?php echo number_format($row['total_discount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['advance'],2);?></td>
            <td class="text-right"><?php echo number_format($row['others'],2);?></td>
        </tr>
        <?php
                }
            }
        ?>
        <tr style="border-top: 1px solid #000; border-bottom: 1px solid #000;">
        	<td class="text-left" colspan="2"><b>TOTAL : </b></td>
        	<td class="text-right"><b><?php echo count($list);?></b></td>
        	<td class="text-right"><b><?php echo number_format($total_collected, 2);?></b></td>
        	<td class="text-right"><b><?php echo number_format($total_current, 2);?></b></td>
        	<td class="text-right"><b><?php echo number_format($total_curryr, 2);?></b></td>
        	<td class="text-right"><b><?php echo number_format($total_prevyr, 2);?></b></td>
        	<td class="text-right"><b><?php echo number_format($total_penalty, 2);?></b></td>
        	<td class="text-right"><b><?php echo number_format($total_discount, 2);?></b></td>
        	<td class="text-right"><b><?php echo number_format($total_advances, 2);?></b></td>
        	<td class="text-right"><b><?php echo number_format($total_others, 2);?></b></td>
        </tr>
	</tbody>
</table><br />

<!-- <table class="table table-striped table-bordered datatable">
	<thead>
		<tr><th class="text-center" colspan="9">CARCAR WATER DISTRICT</th></tr>
		<tr><th class="text-center" colspan="9">SAN VICENTE ST., CARCAR CEBU</th></tr>
		<tr><th class="text-center" colspan="9">DAILY COLLECTOR'S REPORT (C.O.R.)</th></tr>
		<tr><th class="text-center" colspan="9"><?php echo date('F d, Y', strtotime($date));?></th></tr>
		<tr>
			<th class="text-center">Report Date : </th>
			<th class="text-center"><?php echo date('F d, Y');?></th>
			<th class="text-center" colspan="5">&nbsp;</th>
			<th class="text-center">Collector: </th>
			<th class="text-center"><u><?php echo ($teller != null)? $teller['user_fullname']: '';?></u></th>
		</tr>
		<tr>
			<th class="text-center" style="border: 1px solid #000;" colspan="2">&nbsp;</th>
            <th class="text-center" style="border: 1px solid #000;" colspan="4">A C C O U N T E D     C R E D I T E D</th>
            <th class="text-center" style="border: 1px solid #000;" colspan="3">&nbsp;</th>
         </tr>
         <tr>
			<th class="text-center" style="border: 1px solid #000;">&nbsp;</th>
            <th class="text-center" style="border: 1px solid #000;" colspan="4">ACCOUNTS RECEIVABLES - CUSTOMERS</th>
            <th class="text-center" style="border: 1px solid #000;">&nbsp;</th>
            <th class="text-center" style="border: 1px solid #000;" colspan="3">S u n d r i e s</th>
         </tr>
		<tr>
			<th class="text-center" style="border: 1px solid #000;">Total No. of Receipts Issued</th>
            <th class="text-center" style="border: 1px solid #000;">CURRENT</th>
            <th class="text-center" style="border: 1px solid #000;">Current Yr.</th>
            <th class="text-center" style="border: 1px solid #000;">Previous Yr.</th>
            <th class="text-center" style="border: 1px solid #000;">Penalty</th>
            <th class="text-center" style="border: 1px solid #000;">Discount</th>
            <th class="text-center" style="border: 1px solid #000;">Account Title</th>
            <th class="text-center" style="border: 1px solid #000;">Account No.</th>
            <th class="text-center" style="border: 1px solid #000;">Amount</th>
		</tr>
	</thead>
	<tbody>
        <tr>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo count($list);?></td>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo number_format($total_collected, 2);?></td>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo number_format($total_current, 2);?></td>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo number_format($total_curryr, 2);?></td>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo number_format($total_prevyr, 2);?></td>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo number_format($total_penalty, 2);?></td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<?php $total_amount = $total_current + $total_curryr + $total_prevyr + $total_penalty;?>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo number_format($total_amount, 2);?></td>
        </tr>
        <tr>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-left" style="border: 1px solid #000;">Advances</td>
        	<td class="text-center" style="border: 1px solid #000;">242</td>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo number_format($total_advances, 2);?></td>
        </tr>
        <tr>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-left" style="border: 1px solid #000;">Less Discount</td>
        	<td class="text-center" style="border: 1px solid #000;">&nbsp;</td>
        	<td class="text-right" style="border: 1px solid #000;"><?php echo number_format($total_discount, 2);?></td>
        </tr>
	</tbody>
</table> -->