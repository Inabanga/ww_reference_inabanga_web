<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr><th class="text-center" colspan="10">INABANGA WATER DISTRICT</th></tr>
        <tr><th class="text-center" colspan="10">INABANGA BOHOL</th></tr>
        <tr><th class="text-center" colspan="10">AGING OF ACCOUNTS RECEIVABLE SUMMARY BY ZONE (<?php echo $type;?> ACCOUNTS)</th></tr>
        <tr><th class="text-center" colspan="10">As of <?php echo date('F d, Y', strtotime($month));?></th></tr>
        <tr><th class="text-left" colspan="10" style="border-bottom: 1px solid #000;">Report Date : <?php echo date('m/d/Y');?></th></tr>
        <tr>
            <th class="text-center" colspan="4"></th>
            <th class="text-center" colspan="5" >Days in Arrears</th>
            <th class="text-center"></th>
    </thead>
    <tbody id="listtr">
        <tr>
            <th class="text-center" style="border-bottom: 1px solid #000;">Zone</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">Total Receivables</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">Total Arrears</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">Current</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">16 - 30</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">31 - 60</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">61 - 90</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">91 - 120</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">Over 120</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">No. of Conns</th>
        </tr>
        <?php
            $total_receivables = 0;
            $total_current = 0;
            $total_arrears = 0;
            $total_1630 = 0;
            $total_3160 = 0;
            $total_6190 = 0;
            $total_91120 = 0;
            $total_over120 = 0;
            $total_conns = 0;

            if(!empty($list)){
                foreach($list as $row){
                    $total_receivables += $row['total_receivables'];
                    $total_current += $row['current'];
                    $total_arrears += $row['total_arrears'];
                    $total_1630 += $row['16-30'];
                    $total_3160 += $row['31-60'];
                    $total_6190 += $row['61-90'];
                    $total_91120 += $row['91-120'];
                    $total_over120 += $row['over_120'];
                    $total_conns += $row['no_connections'];
        ?>
        <tr>
            <td class="text-center"><?php echo $row['zone_id']; ?></td>
            <td class="text-right"><?php echo number_format($row['total_receivables'], 2);?></td>
            <td class="text-right"><?php echo number_format($row['total_arrears'], 2); ?></td>
            <td class="text-right"><?php echo number_format($row['current'], 2);?></td>
            <td class="text-right"><?php echo number_format($row['16-30'], 2); ?></td>
            <td class="text-right"><?php echo number_format($row['31-60'], 2); ?></td>
            <td class="text-right"><?php echo number_format($row['61-90'], 2); ?></td>
            <td class="text-right"><?php echo number_format($row['91-120'], 2); ?></td>
            <td class="text-right"><?php echo number_format($row['over_120'], 2); ?></td>
            <td class="text-right"><?php echo number_format($row['no_connections']); ?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody> 
    <tfoot>
        <tr>
            <td class="text-center" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b>TOTAL</b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_receivables, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_current, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_arrears, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_1630, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_3160, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_6190, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_91120, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_over120, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo number_format($total_conns);?></b></td>
        </tr>
    </tfoot>                         
</table>