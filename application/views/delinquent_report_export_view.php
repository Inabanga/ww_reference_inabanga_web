<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr><th class="text-center" colspan="5">INABANGA WATER DISTRICT</th></tr>
        <tr><th class="text-center" colspan="5">INABANGA BOHOL</th></tr>
        <tr><th class="text-center" colspan="5">DELINQUENT REPORT BY ZONE</th></tr>
        <tr><th class="text-center" colspan="5">Date <?php echo $date;?></th></tr>
        <tr><th class="text-left" colspan="5" style="border-bottom: 1px solid #000;">Report Date : <?php echo date('m/d/Y');?></th></tr>
    </thead>
    <tbody id="listtr">
        <tr>
            <th class="text-center" style="border-bottom: 1px solid #000;">Zone</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">Active Client</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">Delinquent</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">Disconnected</th>
            <th class="text-center" style="border-bottom: 1px solid #000;">For Disconnection</th>
        </tr>
        <?php
            $total_active = 0;
            $total_delinquent = 0;
            $total_disconnected = 0;
            $total_for_disconnection = 0;
            if(!empty($list)){
                foreach($list as $row){
                    $total_active = $total_active + $row['active_client'];
                    $total_delinquent += $row['delinquent'];
                    $total_disconnected += $row['disconnected'];
                    $total_for_disconnection += $row['for_disconnection'];
        ?>
        <tr>
            <td class="text-center"><?php echo $row['project_name'].$row['book'].' - '.$row['project_location']; ?></td>
            <td class="text-right"><?php echo $row['active_client'];?></td>
            <td class="text-right"><?php if(!empty($row['delinquent'])){ echo $row['delinquent']; }else{ echo '0';};?></td>
            <td class="text-right"><?php echo $row['disconnected'];?></td>
            <td class="text-right"><?php echo $row['for_disconnection'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody> 
    <tfoot>
        <tr>
            <td class="text-center" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b>TOTAL</b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo $total_active;?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo round($total_delinquent, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo round($total_disconnected, 2);?></b></td>
            <td class="text-right" style="border-top: 1px solid #000; border-bottom: 1px double #000;"><b><?php echo round($total_for_disconnection, 2);?></b></td>
        </tr>
    </tfoot>                         
</table>