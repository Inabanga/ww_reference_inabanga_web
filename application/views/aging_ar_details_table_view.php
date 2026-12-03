<table id="list_table" class="table table-content table-striped table-bordered">
        <thead>
            <tr>
            	<?php if($zone_id == '0'){ ?>
            	<th class="text-center" colspan="3"></th>
            	<?php }else{ ?>
                <th class="text-center" colspan="5"></th>
                <?php } ?>
                <!-- <th class="text-center">DISCOUNT</th> -->
                <th class="text-center" colspan="5" >Days in Arrears</th>
            </tr>
        </thead>
        <tbody id="listtr">
            <tr>
            	<?php if($zone_id == '0'){ ?>
            	<th class="text-center">Zone</th>
            	<?php }else{ ?>
                <th class="text-center">Account No.</th>
                <th class="text-center">Reference No.</th>
                <th class="text-center">Name</th>
            	<?php } ?>
                <th class="text-center">Total Receivables</th>
                <th class="text-center">Current</th>
                <th class="text-center">16 - 30</th>
                <th class="text-center">31 - 60</th>
                <th class="text-center">61 - 90</th>
                <th class="text-center">91 - 120</th>
                <th class="text-center">Over 120</th>
            </tr>
	        <?php
	        	$total_receivables = 0;
	        	$total_current = 0;
	        	$total_1630 = 0;
	        	$total_3160 = 0;
	        	$total_6190 = 0;
	        	$total_91120 = 0;
	        	$total_over120 = 0;

	            if(!empty($list)){
	                foreach($list as $row){
	                	$total_receivables += $row['total_receivables'];
			        	$total_current += $row['current'];
			        	$total_1630 += $row['16-30'];
			        	$total_3160 += $row['31-60'];
			        	$total_6190 += $row['61-90'];
			        	$total_91120 += $row['91-120'];
			        	$total_over120 += $row['over120'];
	        ?>
	        <tr>
	        	<?php if($zone_id == '0'){ ?>
	        	<td class="text-left"><?php echo $row['customer_name'];?></td>
	        	<?php }else{ ?>
	            <td class="text-center"><?php echo $row['account_no'];?></td>
	            <td class="text-center"><?php echo $row['acct_no'];?></td>
	            <td class="text-left"><?php echo $row['customer_name'];?></td>
	            <?php } ?>
	            <td class="text-right"><?php echo number_format($row['total_receivables'],2);?></td>
	            <td class="text-right"><?php echo number_format($row['current'],2);?></td>
	            <td class="text-right"><?php echo number_format($row['16-30'],2);?></td>
	            <td class="text-right"><?php echo number_format($row['31-60'],2);?></td>
	            <td class="text-right"><?php echo number_format($row['61-90'],2);?></td>
	            <td class="text-right"><?php echo number_format($row['91-120'],2);?></td>
	            <td class="text-right"><?php echo number_format($row['over120'],2);?></td>
	        </tr>
	        <?php
	                }
	            }
	        ?>
    </tbody>
    <tfoot>
    	<tr>
    		<?php if($zone_id == '0'){ ?>
    		<td class="text-left"><b>TOTAL : </b></td>
    		<?php }else{ ?>
    		<td class="text-left" colspan="2"><b>TOTAL : </b></td>
    		<td class="text-right"><b><?php if(!empty($list)){ echo number_format(count($list));}?></b></td>
    		<?php } ?>
    		<td class="text-right"><b><?php echo number_format($total_receivables,2);?></b></td>
    		<td class="text-right"><b><?php echo number_format($total_current,2);?></b></td>
    		<td class="text-right"><b><?php echo number_format($total_1630,2);?></b></td>
    		<td class="text-right"><b><?php echo number_format($total_3160,2);?></b></td>
    		<td class="text-right"><b><?php echo number_format($total_6190,2);?></b></td>
    		<td class="text-right"><b><?php echo number_format($total_91120,2);?></b></td>
    		<td class="text-right"><b><?php echo number_format($total_over120,2);?></b></td>
    	</tr>
    </tfoot>
</table>
<script type="text/javascript">
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
});
</script> 