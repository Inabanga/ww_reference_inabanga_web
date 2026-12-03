<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">ZONE</th>
            <th class="text-center">BARANGAY</th>
            <th class="text-center">JANUARY</th>
            <th class="text-center">FEBRUARY</th>
            <th class="text-center">MARCH</th>
            <th class="text-center">APRIL</th>
            <th class="text-center">MAY</th>
            <th class="text-center">JUNE</th>
            <th class="text-center">JULY</th>
            <th class="text-center">AUGUST</th>
            <th class="text-center">SEPTEMBER</th>
            <th class="text-center">OCTOBER</th>
            <th class="text-center">NOVEMBER</th>
            <th class="text-center">DECEMBER</th>
            <th class="text-center">TOTAL</th>
        </tr>
    </thead>
    <tbody>
        <?php
            $total_year_consumption = 0;
            $total_jan = 0;
            $total_feb = 0;
            $total_mar = 0;
            $total_apr = 0;
            $total_may = 0;
            $total_jun = 0;
            $total_jul = 0;
            $total_aug = 0;
            $total_sep = 0;
            $total_oct = 0;
            $total_nov = 0;
            $total_dec = 0;
            $grand_total = 0;
            if(!empty($list)){
                foreach($list as $row){
                    $total_year_consumption = $row['jan_consumption'] + $row['feb_consumption'] + $row['mar_consumption'] + $row['apr_consumption'] + $row['may_consumption'] + $row['jun_consumption'] + $row['jul_consumption'] + $row['aug_consumption'] + $row['sep_consumption'] + $row['oct_consumption'] + $row['nov_consumption'] + $row['dec_consumption'];
                    $total_jan += $row['jan_consumption'];
                    $total_feb += $row['feb_consumption'];
                    $total_mar += $row['mar_consumption'];
                    $total_apr += $row['apr_consumption'];
                    $total_may += $row['may_consumption'];
                    $total_jun += $row['jun_consumption'];
                    $total_jul += $row['jul_consumption'];
                    $total_aug += $row['aug_consumption'];
                    $total_sep += $row['sep_consumption'];
                    $total_oct += $row['oct_consumption'];
                    $total_nov += $row['nov_consumption'];
                    $total_dec += $row['dec_consumption'];
                    $grand_total += $total_year_consumption;
        ?>
        <tr>
            <td><?php echo $row['project_name'].$row['book'];?></td>
            <td><?php echo $row['project_location'];?></td>
            <td class="text-right"><?php echo number_format($row['jan_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['feb_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['mar_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['apr_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['may_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['jun_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['jul_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['aug_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['sep_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['oct_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['nov_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($row['dec_consumption'],0);?></td>
            <td class="text-right"><?php echo number_format($total_year_consumption,0);?></td>
        </tr>
        <?php
                }
            }
        ?>
        <tr>
            <th colspan="2" class="text-right">TOTAL:</th>
            <th class="text-right"><?php echo number_format($total_jan,0);?></th>
            <th class="text-right"><?php echo number_format($total_feb,0);?></th>
            <th class="text-right"><?php echo number_format($total_mar,0);?></th>
            <th class="text-right"><?php echo number_format($total_apr,0);?></th>
            <th class="text-right"><?php echo number_format($total_may,0);?></th>
            <th class="text-right"><?php echo number_format($total_jun,0);?></th>
            <th class="text-right"><?php echo number_format($total_jul,0);?></th>
            <th class="text-right"><?php echo number_format($total_aug,0);?></th>
            <th class="text-right"><?php echo number_format($total_sep,0);?></th>
            <th class="text-right"><?php echo number_format($total_oct,0);?></th>
            <th class="text-right"><?php echo number_format($total_nov,0);?></th>
            <th class="text-right"><?php echo number_format($total_dec,0);?></th>
            <th class="text-right"><?php echo number_format($grand_total,0);?></th>
        </tr>
        <tr>
            <th colspan="15" class="text-right">&nbsp;</th>
        </tr>
        <tr>
            <th colspan="2" class="text-right">THIS YEAR:</th>
            <th class="text-right"><?php echo number_format($total_jan,0);?></th>
            <th class="text-right"><?php echo number_format($total_feb,0);?></th>
            <th class="text-right"><?php echo number_format($total_mar,0);?></th>
            <th class="text-right"><?php echo number_format($total_apr,0);?></th>
            <th class="text-right"><?php echo number_format($total_may,0);?></th>
            <th class="text-right"><?php echo number_format($total_jun,0);?></th>
            <th class="text-right"><?php echo number_format($total_jul,0);?></th>
            <th class="text-right"><?php echo number_format($total_aug,0);?></th>
            <th class="text-right"><?php echo number_format($total_sep,0);?></th>
            <th class="text-right"><?php echo number_format($total_oct,0);?></th>
            <th class="text-right"><?php echo number_format($total_nov,0);?></th>
            <th class="text-right"><?php echo number_format($total_dec,0);?></th>
            <th class="text-right"><?php echo number_format($grand_total,0);?></th>
        </tr>
        <?php 
            $previous_total = $previous['jan_consumption'] + $previous['feb_consumption'] + $previous['mar_consumption'] + $previous['apr_consumption'] + $previous['may_consumption'] + $previous['jun_consumption'] + $previous['jul_consumption'] + $previous['aug_consumption'] + $previous['sep_consumption'] + $previous['oct_consumption'] + $previous['nov_consumption'] + $previous['dec_consumption'];
        ?>
        <tr>
            <th colspan="2" class="text-right">PEVIOUS YEAR:</th>
            <th class="text-right"><?php echo number_format($previous['jan_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['feb_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['mar_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['apr_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['may_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['jun_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['jul_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['aug_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['sep_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['oct_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['nov_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous['dec_consumption'],0);?></th>
            <th class="text-right"><?php echo number_format($previous_total,0);?></th>
        </tr>
    </tbody>

</table>