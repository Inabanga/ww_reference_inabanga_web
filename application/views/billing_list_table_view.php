<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
        <li role="presentation" class="active" style="margin-left: 0px;">
            <a href="#tab_unposted" role="tab" id="unposted-tab" data-toggle="tab" aria-expanded="false">Unposted</a>
        </li>
        <li role="presentation">
            <a href="#tab_posted" role="tab" id="posted-tab" data-toggle="tab" aria-expanded="false">Posted</a>
        </li>
        <li role="presentation">
            <a href="#tab_duplicate" role="tab" id="duplicate-tab" data-toggle="tab" aria-expanded="false">Duplicate</a>
        </li>
    </ul>

    <div id="myTabContent" class="tab-content">
        <div role="tabpanel" class="tab-pane fade active in" id="tab_unposted" aria-labelledby="profile-tab">
            <table id="list_table" class="table table-content table-striped table-bordered">
                <thead>
                    <tr>
                        <th class="text-center"><input type="checkbox" class="check_all_to_post" /></th>
                        <th class="text-center">TRANS NO</th>
                        <th class="text-center">TRANS DATE</th>
                        <th class="text-center">ACCOUNT NO</th>
                        <th class="text-center">REFERENCE NO</th>
                        <th class="text-center">CUSTOMER</th>
                        <th class="text-center">SEQUENCE NO</th>
                        <th class="text-center">PREVIOUS READING</th>
                        <th class="text-center">CURRENT READING</th>
                        <th class="text-center">USAGE</th>
                        <th class="text-center">AVE USAGE</th>
                        <th class="text-center">BILL</th>
                        <th class="text-center">DATE UPLOADED</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($list_table)){
                            foreach($list_table as $row){
                    ?>
                    <tr>
                        <td class="text-center"><input type="checkbox" class="to_post" data-id="<?php echo $row['id'];?>" /></td>
                        <td class="text-center"><?php echo $row['trans_no']; ?></td>
                        <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                        <td class="text-center"><?php echo $row['account_no']; ?></td>
                        <td class="text-center"><?php echo $row['acct_no']; ?></td>
                        <td><?php echo $row['customer']; ?></td>
                        <td class="text-right"><?php echo $row['sequence_no']; ?></td>
                        <td class="text-right"><?php echo $row['previous_reading']; ?></td>
                        <td class="text-right"><?php echo $row['current_reading']; ?></td>
                        <td class="text-right"><?php echo $row['usage_val']; ?></td>
                        <td class="text-right"><?php echo number_format(round($row['ave_usage'],2),2); ?></td>
                        <td class="text-right"><?php echo number_format($row['orig_bill_amount'],2); ?></td>
                        <td><?php echo $row['date_saved']; ?></td>
                        <td class="text-center">
                            <span class="btn btn-default btn-xs" id="delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-trash"></i></span>
                            <span class="btn btn-default btn-xs" id="edit" data-id="<?php echo $row['id'];?>"><i class="fa fa-edit"></i></span>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>                            
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_posted" aria-labelledby="profile-tab">
            <table id="list_table1" class="table table-content table-striped table-bordered" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">TRANS NO</th>
                        <th class="text-center">TRANS DATE</th>
                        <th class="text-center">ACCOUNT NO</th>
                        <th class="text-center">REFERENCE NO</th>
                        <th class="text-center">CUSTOMER</th>
                        <th class="text-center">SEQUENCE NO</th>
                        <th class="text-center">PREVIOUS READING</th>
                        <th class="text-center">CURRENT READING</th>
                        <th class="text-center">USAGE</th>
                        <th class="text-center">AVE USAGE</th>
                        <th class="text-center">BILL</th>
                        <th class="text-center">DATE UPLOADED</th>
                        <th class="text-center">ACTION</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($list_table1)){
                            foreach($list_table1 as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['trans_no']; ?></td>
                        <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                        <td class="text-center"><?php echo $row['account_no']; ?></td>
                        <td class="text-center"><?php echo $row['acct_no']; ?></td>
                        <td><?php echo $row['customer']; ?></td>
                        <td class="text-right"><?php echo $row['sequence_no']; ?></td>
                        <td class="text-right"><?php echo $row['previous_reading']; ?></td>
                        <td class="text-right"><?php echo $row['current_reading']; ?></td>
                        <td class="text-right"><?php echo $row['usage_val']; ?></td>
                        <td class="text-right"><?php echo number_format(round($row['ave_usage'],2),2); ?></td>
                        <td class="text-right"><?php echo number_format($row['orig_bill_amount'],2); ?></td>
                        <td><?php echo $row['date_saved']; ?></td>
                        <td class="text-center">
                            <!-- <span class="btn btn-default btn-xs" id="edit" data-id="<?php echo $row['id'];?>"><i class="fa fa-edit"></i></span> -->
                            <?php
                                if($this->session->userdata('type_user') == '1' && empty($row['trans_no'])){
                            ?>
                            <span class="btn btn-default btn-xs" id="edit_manual" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></span>    
                            <?php
                                }
                                if($this->session->userdata('type_user') <= '2' && !empty($row['trans_no'])){
                            ?>
                            <span class="btn btn-default btn-xs" id="edit" data-id="<?php echo $row['id'];?>"><i class="fa fa-edit"></i></span>
                            <?php
                                }
                                if($this->session->userdata('type_user') == '1' || $this->session->userdata('type_user') == '2'){
                            ?>
                            <span class="btn btn-default btn-xs" id="revert" data-id="<?php echo $row['id'];?>"><i class="fa fa-retweet"></i></span>
                            <?php
                                }
                            ?>
                        </td>
                    </tr>
                    <?php
                            }
                        }
                    ?>
                </tbody>                            
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_duplicate" aria-labelledby="profile-tab">
            <table id="list_table2" class="table table-content table-striped table-bordered" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">TRANS NO</th>
                        <th class="text-center">TRANS DATE</th>
                        <th class="text-center">ACCOUNT NO</th>
                        <th class="text-center">REFERENCE NO</th>
                        <th class="text-center">CUSTOMER</th>
                        <th class="text-center">SEQUENCE NO</th>
                        <th class="text-center">PREVIOUS READING</th>
                        <th class="text-center">CURRENT READING</th>
                        <th class="text-center">USAGE</th>
                        <th class="text-center">AVE USAGE</th>
                        <th class="text-center">BILL</th>
                        <th class="text-center">DATE UPLOADED</th>
                    </tr>
                </thead>
                <tbody id="listtr">
                    <?php
                        if(!empty($list_table2)){
                            foreach($list_table2 as $row){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['trans_no']; ?></td>
                        <td class="text-center"><?php echo date('m/d/Y',strtotime($row['trans_date']));?></td>
                        <td class="text-center"><?php echo $row['account_no']; ?></td>
                        <td class="text-center"><?php echo $row['acct_no']; ?></td>
                        <td><?php echo $row['customer']; ?></td>
                        <td class="text-right"><?php echo $row['sequence_no']; ?></td>
                        <td class="text-right"><?php echo $row['previous_reading']; ?></td>
                        <td class="text-right"><?php echo $row['current_reading']; ?></td>
                        <td class="text-right"><?php echo $row['usage_val']; ?></td>
                        <td class="text-right"><?php echo number_format(round($row['ave_usage'],2),2); ?></td>
                        <td class="text-right"><?php echo number_format($row['orig_bill_amount'],2); ?></td>
                        <td><?php echo $row['date_saved']; ?></td>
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
    $('#list_table1').DataTable({keys:true,"order":[[1,'desc']]});
    $('#list_table2').DataTable({keys:true,"order":[[1,'desc']]});

    var oTable = $('#list_table').DataTable({
        stateSave: true,
        keys:true,
        "order":[[2,'desc']]
    });

    var allPages = oTable.cells( ).nodes( );

    $('.check_all_to_post').on('click',function(){
        $(allPages).find('.to_post').prop('checked', true);
    });

   /* $('#edit').on('click', function(){
        var id = $('#edit').attr('data-id');

        $.post('<?php echo site_url('index.php/billing/get_billing');?>',{id:id},function(response){   
            if($.trim(response) == '1'){
                alert('Successfully Edited');
                location.reload('true');             
            }
        });
    });*/

});
</script>