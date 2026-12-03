<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
             <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
               <div class='row'>
                   <div class="form-group">
                      <input type="hidden" id="appid" value="<?php echo $id;?>" />
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>CUSTOMER DETAILS</u></label>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">ACCOUNT NUMBER</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:200px;"><?php echo $list_main['account_no']; ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">CUSTOMER</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['applicant']; ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">ADDRESS</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:400px;"><?php echo $list_main['address']; ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">NO MATERIALS</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:100px;"><?php echo $list_main['no_mat'];?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">NO R.O.W.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:100px;"><?php echo $list_main['no_row'];?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">NO EXCAVATION PERMIT</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:100px;"><?php echo $list_main['no_expe'];?></span>
                            </div>
                        </div>

                    </div>  

                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Inspection Date</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['insp_date'])){ echo date('m/d/Y',strtotime($list_main['insp_date'])); } ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Started</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['insp_tstart'])){ echo date('h:i:s',strtotime($list_main['insp_tstart'])); } ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Finished</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['insp_tfinish'])){ echo date('h:i:s',strtotime($list_main['insp_tfinish'])); } ?></span>
                            </div>
                        </div>

                    </div>  
                </div>  
                <div class='row'>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Remarks</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['remark']; ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Inspected By</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['insp_by']; ?></span>
                            </div>
                        </div>
                    </div>  
                     <div class="col-md-6"></div>

                  
                </div> 
                <div class='row'>
                    <div class="form-group">
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>AMOUNT OF CHARGE DUE</u></label>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Application Fee Amount</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:200px;"><?php echo number_format($list_main['app_amount'],2); ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Terms (Month/s)</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:200px;"><?php echo $list_main['app_amount_month']; ?></span>
                            </div>
                        </div>
                    </div>  

                     <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Date Paid</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['paid_date'])){ echo date('m/d/Y',strtotime($list_main['paid_date'])); } ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">OR No.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['or_no']; ?></span>
                            </div>
                        </div>
                    </div>  
                </div>
                 <div class="row">
                    <div class="col-md-6">
                          <div class="form-group">
                            <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Classification</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['rate']; ?></span>
                            </div>
                        </div> 
                    </div> 
                </div>
                <div class="row">
                    <div class="col-md-6">    
                         <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">MTR No.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['mtr_no']; ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">MTR Brand</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['mtr_brand']; ?></span>
                            </div>
                        </div>
                        <div class="form-group">
                    </div>
                          <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Nearest Water Meter No</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['nearest_wmno']; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">    
                         <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Init Rdg.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['init_rdg']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">    
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Date Installed</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['inst_date'])){ echo date('m/d/Y',strtotime($list_main['inst_date'])); } ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6"></div> 
                </div>
                <div class="row">
                    <div class="col-md-6">    
                         <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Started</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['inst_tstart'])){ echo date('h:i:s',strtotime($list_main['inst_tstart'])); } ?></span>
                            </div>
                        </div>
                    </div>
                     <div class="col-md-6"> 
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Finished</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['inst_tfinish'])){ echo date('h:i:s',strtotime($list_main['inst_tfinish'])); } ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                  <div class ="col-md-1"></div>
                  <div class="col-md-11">
                       <div class="form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-6" for=""><u>MATERIALS</u></label>
                        </div>
                       
                        <div id="table" style="overflow-x:auto;">
                            <table class="table table-striped table-bordered" style="width:500px;" >
                                <thead>
                                    <tr>
                                        <th style="text-align:center;width:10px;">&nbsp;</th>
                                        <th style="text-align:center;">MATERIALS</th>
                                    </tr>               
                                </thead>
                                <tbody class="plumbtable">
                                    <?php
                                        if(!empty($list_detail)){
                                            foreach($list_detail as $row){
                                    ?>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td><?php echo $row['item_name']?></td>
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
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Zone</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['zone_id']; ?></span>
                            </div>
                        </div> 
                    </div> 
                         <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Book</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['book_id']; ?></span>
                            </div>
                        </div> 
                    </div> 
                </div>
                <div class="row">
                    <div class ="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Is Senior Citizen?</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['is_senior_citizen']; ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Activation Date</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['activation_date'])){ echo date('m/d/Y',strtotime($list_main['activation_date'])); }?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Is PWD?</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php echo $list_main['is_pwd']; ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Approved Date</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <span class="form-control col-md-7 col-xs-12" style="width:300px;"><?php if(!empty($list_main['approved_date'])){ echo date('m/d/Y',strtotime($list_main['approved_date'])); }?></span>
                            </div>
                        </div>
                    </div>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
