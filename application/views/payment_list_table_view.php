<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
        <!-- <li role="presentation" class="active" style="margin-left: 0px;">
            <a href="#tab_active" role="tab" id="active-tab" data-toggle="tab" aria-expanded="false" style="color:orange;font-weight:bold;">ACTIVE</a>
        </li> -->
        <!-- <li role="presentation">
            <a href="#tab_cancelled" role="tab" id="cancelled-tab" data-toggle="tab" aria-expanded="false" style="color:gray;font-weight:bold;">CANCELLED</a>
        </li>
        <li role="presentation">
            <a href="#tab_cashiering" role="tab" id="cashiering-tab" data-toggle="tab" aria-expanded="false" style="color:blue;font-weight:bold;">CASHIERING</a>
        </li> -->
    </ul>

     <div id="myTabContent" class="tab-content">
        <div role="tabpanel" class="tab-pane fade active in" id="tab_active" aria-labelledby="profile-tab">
            <table id="list_table" class="table table-content table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center">OR NO</th>
                        <th class="text-center">TRANS NO</th>
                        <th class="text-center">TRANS DATE</th>
                        <th class="text-center">CUSTOMER</th>
                        <th class="text-center">PAYMENT AMOUNT</th>
                        <!-- <th class="text-center">ACTION</th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list_table)){
                            foreach($list_table as $row){
                                // if($row['status'] == 'ACTIVE'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['or_no']; ?></td>
                        <td class="text-center"><?php echo $row['trans_no']; ?></td>
                        <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                        <td><?php echo $row['customer_name']; ?></td>
                        <td class="text-right"><?php echo number_format($row['credit']);?></td>
                        <!-- <td class="text-right"><?php echo number_format((($row['total_amount'] - $row['total_discount']) + $row['advance'] + $row['curr_yr'] + $row['prev_yr'] + $row['penalty'] + $row['others']),2);?></td> -->
                        <!-- <td class="text-center">
                            <?php
                                if($row['customer_id'] == '0'){
                            ?>
                            <span class="btn btn-default btn-xs" id="print_cashiering" data-id="<?php echo $row['id'];?>" title="Print Cashiering"><i class="fa fa-print"></i></span>
                            <?php
                                }else{
                            ?>
                            <span class="btn btn-default btn-xs" id="print_payment" data-id="<?php echo $row['id'];?>" title="Print Payment"><i class="fa fa-print"></i></span>
                            <?php
                                }
                            ?>
                            <span class="btn btn-default btn-xs" id="delete" style="display:none;" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></span>
                        </td> -->
                    </tr>
                    <?php
                                }
                            }
                    ?>
                </tbody>                            
            </table>
        </div>

        <!-- <div role="tabpanel" class="tab-pane fade" id="tab_cancelled" aria-labelledby="profile-tab">
            <table id="list_table1" class="table table-content table-striped table-bordered"  style="width: 100%;">
                <thead>
                    <tr>
                        <th class="text-center">OR NO</th>
                        <th class="text-center">TRANS NO</th>
                        <th class="text-center">TRANS DATE</th>
                        <th class="text-center">CUSTOMER</th>
                        <th class="text-center">PAYMENT AMOUNT</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list_table)){
                            foreach($list_table as $row){
                                if($row['status'] == 'CANCELLED'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['or_no']; ?></td>
                        <td class="text-center"><?php echo $row['trans_no']; ?></td>
                        <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                        <td><?php echo $row['customer_name']; ?></td>
                        <td class="text-right"><?php echo number_format($row['total_amount_paid'],2);?></td>
                        <td>
                            &nbsp;
                        </td>
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                </tbody>                            
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_cashiering" aria-labelledby="profile-tab">
            <table id="list_table2" class="table table-content table-striped table-bordered"  style="width: 100%;">
                <thead>
                    <tr>
                        <th class="text-center">OR NO</th>
                        <th class="text-center">TRANS NO</th>
                        <th class="text-center">TRANS DATE</th>
                        <th class="text-center">CUSTOMER</th>
                        <th class="text-center">PAYMENT AMOUNT</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($cashiering_list)){
                            foreach($cashiering_list as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['or_no']; ?></td>
                        <td class="text-center"><?php echo $row['trans_no']; ?></td>
                        <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                        <td><?php echo $row['customer_name']; ?></td>
                        <td class="text-right"><?php echo number_format($row['total_amount'],2);?></td>
                        <td>
                            &nbsp;
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>                            
            </table>
        </div> -->
    </div>
</div>



<script>
$(document).ready(function(){
    $('#list_table').DataTable({keys:true,"order":[[0,'desc']]});
    // $('#list_table1').DataTable({keys:true,"order":[[0,'desc']]});
    // $('#list_table2').DataTable({keys:true,"order":[[0,'desc']]});
});
</script>