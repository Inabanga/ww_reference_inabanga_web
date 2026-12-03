<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
        <li role="presentation" class="active" style="margin-left: 0px;">
            <a href="#tab_byzone" role="tab" id="byzone-tab" data-toggle="tab" aria-expanded="false">By Zone</a>
        </li>
        <li role="presentation">
            <a href="#tab_bydate" role="tab" id="bydate-tab" data-toggle="tab" aria-expanded="false">By Date</a>
        </li>
        <li role="presentation">
            <a href="#tab_byteller" role="tab" id="bydate-tab" data-toggle="tab" aria-expanded="false">By Teller</a>
        </li>
    </ul>

    <div id="myTabContent" class="tab-content">
        <div role="tabpanel" class="tab-pane fade active in" id="tab_byzone" aria-labelledby="profile-tab">
            <table id="list_table" class="table table-content table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center">ZONE</th>
                        <th class="text-center">PAYMENT</th>
                        <th class="text-center">CURRENT</th>
                        <th class="text-center">CURRENT YR.</th>
                        <th class="text-center">PREVIOUS YR.</th>
                        <th class="text-center">PENALTY</th>
                        <th class="text-center">DISCOUNT</th>
                        <th class="text-center">ADVANCES</th>
                        <th class="text-center">OTHERS</th>
                        <th class="text-center">BILLS COLL.</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($list)){
                            foreach($list as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['zone_id']; ?></td>
                        <td class="text-center"><?php echo number_format($row['payment'],2); ?></td>
                        <td class="text-center"><?php echo number_format($row['current'], 2);?></td>
                        <td class="text-center"><?php echo number_format($row['cur_yr'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['prev_yr'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['penalty'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['discount'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['advances'], 2); ?></td>
                        <td class="text-center"></td>
                        <td class="text-center"><?php echo $row['bills_coll']; ?></td>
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
                        <th class="text-center">DAY</th>
                        <th class="text-center">PAYMENT</th>
                        <th class="text-center">CURRENT</th>
                        <th class="text-center">CURRENT YR.</th>
                        <th class="text-center">PREVIOUS YR.</th>
                        <th class="text-center">PENALTY</th>
                        <th class="text-center">DISCOUNT</th>
                        <th class="text-center">ADVANCES</th>
                        <th class="text-center">OTHERS</th>
                        <th class="text-center">BILLS COLL.</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($list1)){
                            foreach($list1 as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['day']; ?></td>
                        <td class="text-center"><?php echo number_format($row['payment'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['current'], 2);?></td>
                        <td class="text-center"><?php echo number_format($row['cur_yr'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['prev_yr'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['penalty'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['discount'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['advances'], 2); ?></td>
                        <td class="text-center"></td>
                        <td class="text-center"><?php echo $row['bills_coll']; ?></td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>                              
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_byteller" aria-labelledby="profile-tab">
            <table id="list_table2" class="table table-content table-striped table-bordered" style="width: 100%;">
                <thead>
                    <tr>
                        <th class="text-center">ZONE</th>
                        <th class="text-center">PAYMENT</th>
                        <th class="text-center">CURRENT</th>
                        <th class="text-center">CURRENT YR.</th>
                        <th class="text-center">PREVIOUS YR.</th>
                        <th class="text-center">PENALTY</th>
                        <th class="text-center">DISCOUNT</th>
                        <th class="text-center">ADVANCES</th>
                        <th class="text-center">OTHERS</th>
                        <th class="text-center">BILLS COLL.</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($list2)){
                            foreach($list2 as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['teller']; ?></td>
                        <td class="text-center"><?php echo $row['payment']; ?></td>
                        <td class="text-center"><?php echo number_format($row['current'], 2);?></td>
                        <td class="text-center"><?php echo number_format($row['cur_yr'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['prev_yr'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['penalty'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['discount'], 2); ?></td>
                        <td class="text-center"><?php echo number_format($row['advances'], 2); ?></td>
                        <td class="text-center"></td>
                        <td class="text-center"><?php echo $row['bills_coll']; ?></td>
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
    $('#list_table1').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'print'
        ]
    });
    $('#list_table').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'print'
        ]
    });
    $('#list_table2').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'print'
        ]
    });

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