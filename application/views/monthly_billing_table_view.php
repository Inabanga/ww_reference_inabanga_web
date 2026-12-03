<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
        <li role="presentation" class="active" style="margin-left: 0px;">
            <a href="#tab_byzone" role="tab" id="byzone-tab" data-toggle="tab" aria-expanded="false">By Zone</a>
        </li>
        <li role="presentation">
            <a href="#tab_bydate" role="tab" id="bydate-tab" data-toggle="tab" aria-expanded="false">By Date</a>
        </li>
    </ul>

    <div id="myTabContent" class="tab-content">
        <div role="tabpanel" class="tab-pane fade active in" id="tab_byzone" aria-labelledby="profile-tab">
            <table id="list_table" class="table table-content table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center">ZONE</th>
                        <th class="text-center">USAGE (cu.m.)</th>
                        <th class="text-center">WATER SALES</th>
                        <!-- <th class="text-center">PENALTY</th> -->
                        <!-- <th class="text-center">DISCOUNT</th> -->
                        <th class="text-center">SENIOR CITIZEN</th>
                        <th class="text-center">BILLS PAID IN ADVANCE</th>
                        <th class="text-center">CONNECTIONS BILLED</th>
                        <th class="text-center">BILLS ISSUED</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($list)){
                            foreach($list as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['zone_id']; ?></td>
                        <td class="text-center"><?php echo $row['usage']; ?></td>
                        <td class="text-center"><?php echo number_format($row['water_sales'], 2);?></td>
                        <!-- <td class="text-center"><?php echo number_format($row['penalty'], 2); ?></td> -->
                        <!-- <td class="text-center"><?php echo number_format($row['discount'], 2); ?></td> -->
                        <td class="text-center"><?php echo number_format($row['senior_citizen'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['advance_paid'], 2); ?></td>
                        <td class="text-center"><?php echo $row['conn_billed']; ?></td>
                        <td class="text-center"><?php echo $row['billed_issued']; ?></td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>                            
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_bydate" aria-labelledby="profile-tab">
            <table id="list_table1" class="table table-content table-striped table-bordered" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="text-center">DATE</th>
                        <th class="text-center">USAGE (cu.m.)</th>
                        <th class="text-center">WATER SALES</th>
                        <!-- <th class="text-center">PENALTY</th> -->
                        <!-- <th class="text-center">DISCOUNT</th> -->
                        <th class="text-center">SENIOR CITIZEN</th>
                        <th class="text-center">BILLS PAID IN ADVANCE</th>
                        <th class="text-center">CONNECTIONS BILLED</th>
                        <th class="text-center">BILLS ISSUED</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($list1)){
                            foreach($list1 as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['date']; ?></td>
                        <td class="text-center"><?php echo $row['usage']; ?></td>
                        <td class="text-center"><?php echo number_format($row['water_sales'], 2);?></td>
                        <!-- <td class="text-center"><?php echo number_format($row['penalty'], 2); ?></td> -->
                        <!-- <td class="text-center"><?php echo number_format($row['discount'], 2); ?></td> -->
                        <td class="text-center"><?php echo number_format($row['senior_citizen'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['advance_paid'], 2); ?></td>
                        <td class="text-center"><?php echo $row['conn_billed']; ?></td>
                        <td class="text-center"><?php echo $row['billed_issued']; ?></td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>                            
            </table>
        </div>
    </div>
</div>



<script>
$(document).ready(function(){
    $('#list_table1').DataTable();
    $('#list_table').DataTable();

    // var oTable = $('#list_table').DataTable({
    //     stateSave: true,
    //     keys:true,
    //     "order":[[2,'desc']]
    // });

    // var allPages = oTable.cells( ).nodes( );

    // $('.check_all_to_post').on('click',function(){
    //     $(allPages).find('.to_post').prop('checked', true);
    // });
});
</script>