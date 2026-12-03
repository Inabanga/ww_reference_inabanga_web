<?php
  if(count($receivable) > 0){
    foreach($receivable as $row){
      $month = date('M',strtotime($row['DUE DATE']));
      $day = date('d',strtotime($row['DUE DATE']));
      $year = date('Y',strtotime($row['DUE DATE']));
?>
<article class="media event">
	<a class="pull-left date" style="text-decoration:none;">
  		<p class="month"><?php echo $month;?></p>
  		<p class="day"><?php echo $day.', ';?></p>
  		<p class="year"><?php echo $year;?></p>
	</a>
	<div class="media-body">
  		<a class="title" style="text-decoration:none;"><?php echo $row['trans_no'];?></a>
  		<p><?php echo '<font style="color:blue;">'.$row['CUSTOMER'].'</font> , <font style="color:red;">'.number_format(round($row['balance'],2),2).'</font>'; ?></p>
	</div>
</article>
<?php
    }
  }
?>