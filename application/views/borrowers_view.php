<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" id="borrower_id" value="<?php ($list != '') ? $list['id'] : ''; ?>" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">First Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="first_name" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['first_name'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Last Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="last_name" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['last_name'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span><h4>AND/OR</h4></span>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Business Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="business_name" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['first_name'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Gender</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="gender" class="form-control" style="width:350px;">
                                            <option value=""> - Select - </option>
                                            <option value="MALE" <?php if($list != ''){ if($list['gender'] == 'MALE'){ ?>selected="selected"<?php }} ?>>Male</option>
                                            <option value="FEMALE" <?php if($list != ''){ if($list['gender'] == 'FEMALE'){ ?>selected="selected"<?php }} ?>>Female</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Mobile No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="mobile_no" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['mobile_no'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Email</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="email" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['email'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Date of Birth</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="birthdate" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? date('m/d/Y',strtotime($list['birthdate'])) : ''; ?>" style="width:350px;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Unique No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="unique_no" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['unique_no'] : ''; ?>" style="width:350px;" placeholder="e.g. SSS No, License #, GSIS No">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="address" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['address'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">City</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="city" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['city'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Province/State</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="province" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['province'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Zipcode</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="zipcode" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['zipcode'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Landline Phone</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="landline_no" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['landline_no'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Working Status</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="working_status" class="form-control" style="width:350px;">
                                            <option value=""> - Select - </option>
                                            <option value="EMPLOYEE" <?php if($list != ''){ if($list['working_status'] == 'EMPLOYEE'){ ?>selected="selected"<?php }} ?>>Employee</option>
                                            <option value="OWNER" <?php if($list != ''){ if($list['working_status'] == 'OWNER'){ ?>selected="selected"<?php }} ?>>Owner</option>
                                            <option value="STUDENT" <?php if($list != ''){ if($list['working_status'] == 'STUDENT'){ ?>selected="selected"<?php }} ?>>Student</option>
                                            <option value="OVERSEAS WORKER" <?php if($list != ''){ if($list['working_status'] == 'OVERSEAS WORKER'){ ?>selected="selected"<?php }} ?>>Overseas Worker</option>
                                            <option value="PENSIONER" <?php if($list != ''){ if($list['working_status'] == 'PENSIONER'){ ?>selected="selected"<?php }} ?>>Pensioner</option>
                                            <option value="UNEMPLOYED" <?php if($list != ''){ if($list['working_status'] == 'UNEMPLOYED'){ ?>selected="selected"<?php }} ?>>Unemployed</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span id="save" class="btn btn-round btn-primary pointer" <?php if($method == 'MODIFY'){ ?>style="display:none;"<?php } ?>>Save</span>
                                        <span id="update" class="btn btn-round btn-primary pointer" <?php if($method == ''){ ?>style="display:none;"<?php } ?>>Update</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#birthdate').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            first_name : $('#first_name').val(),
            last_name : $('#last_name').val(),
            business_name : $('#business_name').val(),
            unique_no : $('#unique_no').val(),
            gender : $('#gender option:selected').val(),
            address : $('#address').val(),
            city : $('#city').val(),
            province : $('#province').val(),
            mobile_no : $('#mobile_no').val(),
            email : $('#email').val(),
            birthdate : $('#birthdate').val(),
            zipcode : $('#zipcode').val(),
            landline_no : $('#landline_no').val(),
            working_status : $('#working_status option:selected').val()
        }

        $.post('<?php echo site_url('index.php/borrowers/save');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                window.location.href = "<?php echo site_url('index.php/home/borrowers_list');?>";             
            }
        }).error(function(x,e){ 
            if(x.status==0){
                alert('You are offline!!\n Please Check Your Network.');
            }else if(x.status==404){
                alert('Requested URL not found.');
            }else if(x.status==500){
                alert('Internel Server Error.');
            }else if(e=='parsererror'){
                alert('Error.\nParsing JSON Request failed.');
            }else if(e=='timeout'){
                alert('Request Time out.');
            }else{
                alert('Unknow Error.\n'+x.responseText);
            }
        });   
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#borrower_id').val(),
            first_name : $('#first_name').val(),
            last_name : $('#last_name').val(),
            business_name : $('#business_name').val(),
            unique_no : $('#unique_no').val(),
            gender : $('#gender option:selected').val(),
            address : $('#address').val(),
            city : $('#city').val(),
            province : $('#province').val(),
            mobile_no : $('#mobile_no').val(),
            email : $('#email').val(),
            birthdate : $('#birthdate').val(),
            zipcode : $('#zipcode').val(),
            landline_no : $('#landline_no').val(),
            working_status : $('#working_status option:selected').val()
        }

        $.post('<?php echo site_url('index.php/borrowers/update');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');
                window.location.href = "<?php echo site_url('index.php/home/borrowers_list');?>";              
            }
        }).error(function(x,e){ 
            if(x.status==0){
                alert('You are offline!!\n Please Check Your Network.');
            }else if(x.status==404){
                alert('Requested URL not found.');
            }else if(x.status==500){
                alert('Internel Server Error.');
            }else if(e=='parsererror'){
                alert('Error.\nParsing JSON Request failed.');
            }else if(e=='timeout'){
                alert('Request Time out.');
            }else{
                alert('Unknow Error.\n'+x.responseText);
            }
        });
    });
});
</script>