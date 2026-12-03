 <div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
        <li role="presentation" class="active" style="margin-left: 0px;">
            <a href="#tab_temp" role="tab" id="temp-tab" data-toggle="tab" aria-expanded="false">Temporary</a>
        </li>
        <li role="presentation">
            <a href="#tab_perm" role="tab" id="perm-tab" data-toggle="tab" aria-expanded="false">Permanent</a>
        </li>
    </ul>

    <div id="myTabContent" class="tab-content">
        <div role="tabpanel" class="tab-pane fade active in" id="tab_temp" aria-labelledby="profile-tab">
            <table id="temp_discon_table" class="table table-content table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center" style="display:none;">MARK</th>
                        <th class="text-center">ACCOUNT NO</th>
                        <th class="text-center">CUSTOMER</th>
                        <th class="text-center">CONTACT NO</th>
                        <th class="text-center">ADDRESS</th>
                        <!-- <th class="text-center">TELLER REMINDER</th>
                        <th class="text-center">STAG PAY</th>
                        <th class="text-center">METER INFO</th> -->
                        <!-- <th class="text-center">PRDG</th> -->
                        <th class="text-center">BALANCE</th>
                        <!-- <th class="text-center">PRVPYMT</th> -->
                        <th class="text-center">STATUS</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($temporary)){
                            foreach($temporary as $row){
                    ?>
                    <tr>
                        <td class="text-center" style="display:none;"><input type="checkbox" class="to_post" data-id="<?php echo $row['id'];?>" checked="<?php echo $check;?>"/></td>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <!-- <td class="text-center">
                            <?php 
                                if(!empty($row['application_fee']) && empty($row['billing_fee'])){
                                    echo "PN: APPLICATION FEE";
                                }elseif(!empty($row['billing_fee']) && empty($row['application_fee'])){
                                    echo "PN: WATER BILL";
                                }else{
                                    echo "PN: WATER BILL & APPLICATION FEE";
                                }
                            ?>    
                        </td> -->
                        <!-- <td class="text-right"><?php echo number_format($row['staggard_balance'],2);?></td>
                        <td class="text-center"><?php echo $row['mtr_brand'].' '.$row['mtr_no'];?></td>
                        <td class="text-center"><?php echo $row['previous_reading'];?></td> -->
                        <td class="text-right"><?php echo number_format($row['balance'],2);?></td>
                        <!-- <td class="text-center"><?php if(!empty($row['previous_payment_date'])){ echo date('m/d/Y',strtotime($row['previous_payment_date'])); }?></td> -->
                        <td class="text-center"><?php echo $row['is_disconnected']?></td>
                        <td class="text-center"><span class="btn btn-default btn-xs" title="Reopen" id="reopen" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['applicant'];?>"><i class="fa fa-link"></i></span></td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>                            
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_perm" aria-labelledby="profile-tab">
            <table id="disconnected_datatable" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">ACCOUNT NO</th>
                        <th class="text-center">CUSTOMER</th>
                        <th class="text-center">CONTACT NO</th>
                        <th class="text-center">ADDRESS</th>
                        <!-- <th class="text-center">TELLER REMINDER</th>
                        <th class="text-center">STAG PAY</th>
                        <th class="text-center">METER INFO</th>
                        <th class="text-center">PRDG</th> -->
                        <th class="text-center">BALANCE</th>
                        <!-- <th class="text-center">PRVPYMT</th> -->
                        <th class="text-center">STATUS</th>
                        <th class="text-center" style="display:none;">ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($permanent)){
                            foreach($permanent as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <!-- <td class="text-center">
                            <?php 
                                if(!empty($row['application_fee']) && empty($row['billing_fee'])){
                                    echo "PN: APPLICATION FEE";
                                }elseif(!empty($row['billing_fee']) && empty($row['application_fee'])){
                                    echo "PN: WATER BILL";
                                }else{
                                    echo "PN: WATER BILL & APPLICATION FEE";
                                }
                            ?>    
                        </td> -->
                        <!-- <td class="text-right"><?php echo number_format($row['staggard_balance'],2);?></td>
                        <td class="text-center"><?php echo $row['mtr_brand'].' '.$row['mtr_no'];?></td>
                        <td class="text-center"><?php echo $row['previous_reading'];?></td> -->
                        <td class="text-right"><?php echo number_format($row['balance'],2);?></td>
                        <!-- <td class="text-center"><?php if(!empty($row['previous_payment_date'])){ echo date('m/d/Y',strtotime($row['previous_payment_date'])); }?></td> -->
                        <td class="text-center"><?php echo $row['is_disconnected']?></td>
                        <td class="text-center" style="display:none;">
                            <?php if($row['is_disconnected'] == 'PERMANENT'){ ?>
                                <span class="btn btn-default btn-xs" title="Reopen" id="reopen" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['applicant'];?>"><i class="fa fa-link"></i></span>
                            <?php } ?>
                        </td>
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
<script type="text/javascript">
$(document).ready(function(){
    $('#disconnected_datatable').DataTable({keys:true});
    $('#temp_discon_table').DataTable({keys:true});
});
</script>