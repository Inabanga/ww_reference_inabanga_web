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
                </div><br>
                <div class='row'>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Application No</label>
                            <span>: <?php echo $list_main['app_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No</label>
                            <span>: <?php echo (empty($list_main['account_no']))? '0':$list_main['account_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference No</label>
                            <span>: <?php echo (empty($list_main['acct_no']))? '0':$list_main['acct_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Name</label>
                            <span>: <?php echo $list_main['applicant'];?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="float:right;">
                            <?php
                                $profile_pic_path = $_SERVER['DOCUMENT_ROOT'] . '/cwdreading/applicant-images/' . $list_main['applicant_picture']; // Dev site.
                                //$profile_pic_path = $_SERVER['DOCUMENT_ROOT'] . '/applicant-images/' . $customer[0]['applicant_picture'];
                                $profile_pic_url = base_url() . 'applicant-images/' . $list_main['applicant_picture'];
                                $no_profile_pic = base_url() . 'applicant-images/0-no-profile-image.jpg';
                                
                                $profile_pic = ( ( trim($list_main['applicant_picture']) != '' ) && file_exists($profile_pic_path) ) ? $profile_pic_url : $no_profile_pic;
                            ?>
                            <img src="<?php echo $profile_pic; ?>" width="150" style=" display:block; margin-top: -40px;  border: 1px solid;">
                        </div>
                        <div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Zone</label>
                                <span>: <?php echo (empty($list_main['zone_id']))? 'None':$list_main['zone_id'];?></span>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Book</label>
                                <span>: <?php echo (empty($list_main['book_id']))? 'None':$list_main['book_id'];?></span>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Barangay</label>
                                <span>: <?php echo (empty($list_main['brgy']))? 'None':$list_main['brgy'];?></span>
                            </div>
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                <span>: <?php echo (empty($list_main['address']))? 'None':$list_main['address'];?></span>
                            </div>
                        </div>
                    </div>
                </div><hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="">Contact No</label>
                            <span>: <?php echo (empty($list_main['contact_no']))? 'None':$list_main['contact_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="">Near</label>
                            <span>: <?php echo (empty($list_main['near']))? 'None':$list_main['near'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="">Senior Citizen</label>
                            <span>: <?php echo (empty($list_main['is_senior_citizen']))? 'None':$list_main['is_senior_citizen'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="">Senior Citizen Expiry</label>
                            <span>: <?php echo (empty($list_main['senior_citizen_expiry']))? 'None':date('m/d/Y',strtotime($list_main['senior_citizen_expiry']));?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">PWD</label>
                            <span>: <?php echo (empty($list_main['is_pwd']))? 'None':$list_main['is_pwd'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter No</label>
                            <span>: <?php echo (empty($list_main['mtr_no']))? 'None':$list_main['mtr_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter Brand</label>
                            <span>: <?php echo (empty($list_main['meter_brand']))? 'None':$list_main['meter_brand'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Classification</label>
                            <span>: <?php echo (empty($list_main['class_name']))? 'None':$list_main['class_name'].$list_main['size'];?></span>
                        </div>
                    </div>
                </div><hr>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-5 col-sm-5 col-xs-12" for="">Inpected By</label>
                            <span>: <?php echo (empty($list_main['insp_by']))? 'None':$list_main['insp_by'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5 col-sm-5 col-xs-12" for="">Inspection Date</label>
                            <span>: <?php echo (empty($list_main['insp_date']))? 'None':date('m/d/Y',strtotime($list_main['insp_date']));?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5 col-sm-5 col-xs-12" for="">Inspection Time Start</label>
                            <span>: <?php echo (empty($list_main['insp_tstart']))? 'None':date('h:i a',strtotime($list_main['insp_tstart']));?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5 col-sm-5 col-xs-12" for="">Inspection Time Finish</label>
                            <span>: <?php echo (empty($list_main['insp_tfinish']))? 'None':date('h:i a',strtotime($list_main['insp_tfinish']));?></span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-5 col-sm-5 col-xs-12" for="">No. Materials</label>
                            <span>: <?php echo (empty($list_main['no_mat']))? 'None':$list_main['no_mat'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5 col-sm-5 col-xs-12" for="">No. R.O.W.</label>
                            <span>: <?php echo (empty($list_main['no_row']))? 'None':$list_main['no_row'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5 col-sm-5 col-xs-12" for="">No. Excavation Permit</label>
                            <span>: <?php echo (empty($list_main['no_expe']))? 'None':$list_main['no_expe'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-5 col-sm-5 col-xs-12" for="">Remark</label>
                            <span>: <?php echo (empty($list_main['remark']))? 'None':$list_main['remark'];?></span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>