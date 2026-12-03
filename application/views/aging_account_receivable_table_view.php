<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center" colspan="4"></th>
            <!-- <th class="text-center">DISCOUNT</th> -->
            <th class="text-center" colspan="5" >Days in Arrears</th>
            <th class="text-center"></th>
    </thead>
    <tbody id="listtr">
        <tr>
            <th class="text-center">Zone</th>
            <th class="text-center">Total Receivables</th>
            <th class="text-center">Total Arrears</th>
            <th class="text-center">Current</th>
            <th class="text-center">16 - 30</th>
            <th class="text-center">31 - 60</th>
            <th class="text-center">61 - 90</th>
            <th class="text-center">91 - 120</th>
            <th class="text-center">Over 120</th>
            <th class="text-center">No. of Conns</th>
        </tr>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['zone_id']; ?></td>
            <td class="text-center"><?php echo number_format($row['total_receivables'], 2);?></td>
            <td class="text-center"><?php echo number_format($row['total_arrears'], 2); ?></td>
            <td class="text-center"><?php echo number_format($row['current'], 2);?></td>
            <td class="text-center"><?php echo number_format($row['16-30'], 2); ?></td>
            <td class="text-center"><?php echo number_format($row['31-60'], 2); ?></td>
            <td class="text-center"><?php echo number_format($row['61-90'], 2); ?></td>
            <td class="text-center"><?php echo number_format($row['91-120'], 2); ?></td>
            <td class="text-center"><?php echo number_format($row['over_120'], 2); ?></td>
            <td class="text-center"><?php echo $row['no_connections']; ?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>                            
</table>