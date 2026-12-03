<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
                <div class='row'>
                    <div class="form-group">
                        <input type="hidden" id="appid" value="<?php echo $id;?>" />
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u style="font-size:20px;">DETAILS</u></label>
                    </div>
                </div>  
                <div class='row'>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No</label>
                            <span><?php echo $list_main['account_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference No</label>
                            <span><?php echo $list_main['acct_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                            <span><?php echo $list_main['applicant'];?></span>
                        </div>
                    </div>  
                 <div class="col-md-6"></div>
                </div>

                <div style="height:50px;"></div> 
                   
                <div class="data_content">
                    <div id="customer_ledger_table">
                        <table id="customer_ledger_datatable" class="table table-striped table-responsive">
                            <thead>
                                <tr>
                                    <th class="text-center">Transaction No</th>
                                    <th class="text-center">Transaction Date</th>
                                    <th class="text-center">Particulars</th>
                                    <th class="text-center">Debit</th>
                                    <th class="text-center">Credit</th>
                                    <th class="text-center">Balance</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    if(!empty($list)){
                                        foreach($list as $row){
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $row['trans_no'];?></td>
                                    <td class="text-center">
                                        <?php
                                            $tmpd = date('Ym');
                                            $termd = date('Ym',strtotime($row['trans_date']));
                                            if($row['trans_status'] == 'UNPAID' && $tmpd != $termd && $row['trans_type'] == 'PROMISSORY'){
                                        ?>
                                        <input type="text" class="term_date text-center" style="width:100px;" value="<?php echo date('m/d/Y',strtotime($row['trans_date'])); ?>" />
                                        <button class="btn btn-xs btn-round btn-primary update_term" data-id="<?php echo $row['id'];?>" data-transid="<?php echo $row['trans_id'];?>" data-transtype="<?php echo $row['trans_type'];?>" data-transdate="<?php echo $row['trans_date'];?>" data-customerid="<?php echo $row['customer_id'];?>">UPDATE</button>
                                        <?php
                                            }else{
                                                echo date('m/d/Y',strtotime($row['trans_date']));
                                            }
                                        ?>        
                                    </td>
                                    <td><?php echo $row['particulars'];?></td>
                                    <td class="text-right"><?php echo number_format(round($row['debit'],2),2);?></td>
                                    <td class="text-right"><?php echo number_format(round($row['credit'],2),2);?></td>
                                    <td class="text-right"><?php echo number_format(round($row['balance'],2),2);?></td>
                                    <td class="text-center"><?php echo ($row['trans_status'] != 'UNPAID')? 'PAID':'UNPAID';?></td>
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
        </div>
    </div>
</div>