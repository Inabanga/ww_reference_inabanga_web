<?php
	if(count($list_table) > 0){
		foreach($list_table as $row){
?>
<tr>
    <td style="text-align:center;" data-id="<?php echo $row['promissory_id'];?>"></td>
    <td style="text-align:center;"><?php echo $row['trans_no'];?></td>
    <td style="text-align:center;"><?php echo date('m/d/Y',strtotime($row['term_date']));?></td>
    <td style="text-align:center;"><?php echo number_format(round($row['amort'],2),2);?></td>
    <td style="text-align:center;"><?php echo number_format(round($row['balance'],2),2);?></td>
</tr>
<?php
		}
	}
?>