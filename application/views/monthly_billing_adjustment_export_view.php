 <table id="list_table" class="table table-striped">
    <thead>
        <tr><th class="text-center" colspan="9">INABANGA WATER DISTRICT</th></tr>
        <tr><th class="text-center" colspan="9">INABANGA BOHOL</th></tr>
        <tr><th class="text-center" colspan="9">MONTHLY BILLING ADJUSTMENT SUMMARY</th></tr>
        <tr><th class="text-center" colspan="9">FOR THE MONTH OF <?php echo date('F Y', strtotime($month));?></th></tr>
        <tr>
            <th class="text-center">Date</th>
            <th class="text-center">BAM No.</th>
            <th class="text-center">Account No.</th>
            <th class="text-center">Customer Name</th>
            <th class="text-center">Adjusted Usage</th>
            <th class="text-center">Adjusted Amount</th>
            <th class="text-center">Penalty</th>
            <th class="text-center">Amount Paid</th>
            <th class="text-center">Rebates</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo date('m-d-Y',strtotime($row['date']));?></td>
            <td class="text-center"><?php echo $row['bam_no'];?></td>
            <td class="text-center"><?php echo $row['account_no'];?></td>
            <td class="text-left"><?php echo $row['customer_name'];?></td>
            <td class="text-center"><?php echo $row['usage'];?></td>
            <td class="text-center"><?php echo number_format($row['adjusted_amount'],2);?></td>
            <td class="text-right"><?php echo number_format($row['penalty'],2);?></td>
            <td class="text-right"><?php echo number_format($row['amount_paid'],2);?></td>
            <td class="text-right"><?php echo number_format($row['rebates'],2);?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>