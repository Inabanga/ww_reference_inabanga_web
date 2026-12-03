<div class="">
  	<div class="page-title">
    	<div class="title_left">
      		<h3>Company Setup</h3>
    	</div>

    	<div class="title_right">
      		<div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
        		<div class="input-group">
          			<input type="text" class="form-control" placeholder="Search for...">
          			<span class="input-group-btn">
                    	<button class="btn btn-default" type="button">Go!</button>
                	</span>
        		</div>
      		</div>
    	</div>
	</div>
  
  	<div class="clearfix"></div>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
        			<div class="x_title">
        			</div>
		          	
		          	<form class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="company_id" name="company_id" />
	        			<div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="companyname">Company Name <span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="company_name" name="company_name" required="required" class="form-control col-md-7 col-xs-12">
                            </div>
                        </div>

            			<div class="form-group">
                            <label for="" class="control-label col-md-3 col-sm-3 col-xs-12">Nature of Business</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input id="nature_of_business" class="form-control col-md-7 col-xs-12" type="text" name="nature_of_business">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="address">Address<span class="required">*</span></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="address" name="address" required="required" class="form-control col-md-7 col-xs-12">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="contact" name="contact" class="form-control col-md-7 col-xs-12">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Email</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="email" name="email" class="form-control col-md-7 col-xs-12">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">TIN</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="row">
                                    <div class="col-md-5">
                                        <input type="text" class="form-control" id="tin" name="tin" />
                                    </div>

                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label class="control-label col-md-5 col-sm-3 col-xs-12">PhilHealth</label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" id="philhealth" name="philhealth" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">SSS No</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="row">
                                    <div class="col-md-5">
                                        <input type="text" class="form-control" id="sss_no" name="sss_no" />
                                    </div>

                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label class="control-label col-md-5 col-sm-3 col-xs-12">HDMF</label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" id="hdmf" name="hdmf" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Admin Signatory Authorized Person</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="row">
                                    <div class="col-md-5">
                                        <input type="text" class="form-control" id="admin_signatory" name="admin_signatory" />
                                    </div>

                                    <div class="col-md-7">
                                        <div class="form-group">
                                            <label class="control-label col-md-5 col-sm-3 col-xs-12">HR Signatory Authorized Person</label>
                                            <div class="col-md-7 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" id="hr_signatory" name="hr_signatory" />
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12">Statutory Schedule</label>
                            <div class="col-md-9 col-sm-9 col-xs-12">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" class="flat" id="regular_1_15" name="statutory_schedule" value="REGULAR 1-15 SSS,PhilHealth,HDMF" />&nbsp;Regular(1-15)<p>SSS,PhilHealth,HDMF</p>
                                            </label>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" class="flat" id="regular_16_30" name="statutory_schedule" value="REGULAR 16-30 SSS,PhilHealth,HDMF" />&nbsp;Regular(16-30)<p>SSS,PhilHealth,HDMF</p>
                                            </label>
                                        </div>
                                    </div>
                                </div>                          
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Grace Period</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="grace_period" name="grace_period" class="form-control col-md-7 col-xs-12">
                            </div>
                        </div>

                		<div class="ln_solid"></div>

                		<div class="form-group">
                      		<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3" style="text-align:right;">
                        		<button type="button" id="save" class="btn btn-round btn-success">Save</button>
                      		</div>
                    	</div>

                        <div class="ln_solid"></div>

                        <div id="table" style="overflow-x:auto;">
                            <table id="datatable" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Company Name</th>
                                        <th>Nature of Business</th>
                                        <th>Address</th>
                                        <th>Contact</th>
                                        <th>Email</th>
                                        <th>TIN</th>
                                        <th>PhilHealth</th>
                                        <th>SSS</th>
                                        <th>HDMF</th>
                                        <th>Admin Signatory</th>
                                        <th>HR Signatory</th>
                                        <th>Statutory Schedule</th>
                                        <th>Grace Period</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                </tbody>
                            </table>
                        </div>
		          	</form>
      			</div>
    		</div>
  		</div>
	</div>
</div>

<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
	$('#datatable').DataTable({keys:true});

    $.post('<?php echo site_url('index.php/company/override_table');?>',function(res){
        $('#table').html(res);
    });

    $('#save').on('click',function(){
        var action = $('#save').text();

        $post = {
            company_id : $('#company_id').val(),
            company_name : $('#company_name').val(),
            nature_of_business : $('#nature_of_business').val(),
            address : $('#address').val(),
            contact : $('#contact').val(),
            email : $('#email').val(),
            tin : $('#tin').val(),
            philhealth : $('#philhealth').val(),
            sss_no : $('#sss_no').val(),
            hdmf : $('#hdmf').val(),
            admin_signatory : $('#admin_signatory').val(),
            hr_signatory : $('#hr_signatory').val(),
            statutory_schedule : $('input[name="statutory_schedule"]:checked').val(),
            grace_period : $('#grace_period').val()
        }

        if(action == 'Save'){
            $.post('<?php echo site_url('index.php/company/save');?>',$post,function(response){
                if($.trim(response) > 0){
                    alert('Save Successful!');
                    $.post('<?php echo site_url('index.php/company/override_table');?>',function(res){
                        $('#table').html(res);
                    });
                    reset();
                }else{
                    alert('Save Unsuccessful!');
                }
            })
        }else if(action == 'Update'){
            $.post('<?php echo site_url('index.php/company/edit');?>',$post,function(response){
                if($.trim(response) > 0){
                    alert('Update Successful!');
                    $.post('<?php echo site_url('index.php/company/override_table');?>',function(res){
                        $('#table').html(res);
                    });
                    reset();
                }else{
                    alert('Update Unsuccessful!');
                }
            });
        }
    });

    $('body').on('click','.edit-link',function(){
        var id = $(this).attr('data-id');
        var company_name = $(this).attr('data-name');
        var nature_of_business = $(this).attr('data-nature');
        var address = $(this).attr('data-address');
        var contact = $(this).attr('data-contact');
        var email = $(this).attr('data-email');
        var tin = $(this).attr('data-tin');
        var philhealth = $(this).attr('data-philhealth');
        var sss = $(this).attr('data-sss');
        var hdmf = $(this).attr('data-hdmf');
        var admin = $(this).attr('data-admin');
        var hr = $(this).attr('data-hr');
        var statutory = $(this).attr('data-statutory');
        var grace = $(this).attr('data-grace');
       
        $('#company_id').val(id);
        $('#company_name').val(company_name);
        $('#nature_of_business').val(nature_of_business);
        $('#address').val(address);
        $('#contact').val(contact);
        $('#email').val(email);
        $('#tin').val(tin);
        $('#philhealth').val(philhealth);
        $('#sss').val(sss);
        $('#hdmf').val(hdmf);
        $('#admin_signatory').val(admin);
        $('#hr_signatory').val(hr);
        if(statutory == 'REGULAR 1-15 SSS,PhilHealth,HDMF'){
            $('#regular_1_15').attr('checked','checked');
            $('#regulary_16_30').removeAttr('checked');
        }else if(statutory == 'REGULAR 16-30 SSS,PhilHealth,HDMF'){
            $('#regular_1_15').removeAttr('checked');
            $('#regulary_16_30').attr('checked','checked');
        }
        $('#grace_period').val(grace);
        $('#save').html('Update');
    });

    $('body').on('click','.close-link',function(){
        var id = $(this).attr('data-id');

        $('#company_id').val(id);

        $post = {
            company_id : $('#company_id').val()
        }

        if(confirm('Are you sure to cancel?')){
            $.post('<?php echo site_url('index.php/company/cancel');?>',$post,function(response){
                if($.trim(response) > 0){
                    alert('Cancel Successful!');
                    $.getJSON('<?php echo site_url('index.php/company/get_company')?>',function(json){
                        if($.trim(json) != null){
                            $('#company option:gt(0)').remove();
                            $('#company option:first').text('Select Company');
                            for(var i = 0; i < json.length; i++){
                                $('<option/>').attr('value',json[i]['company_id']).text(json[i]['company_name']).appendTo($('#company'));
                            }
                        }       
                    });
                    $.post('<?php echo site_url('index.php/company/override_table');?>',function(res){
                        $('#table').html(res);
                    });
                    reset();
                    $.fancybox.close();
                }else{
                    alert('Cancel Unsuccessful!');
                }
            });
        }else{
            $.getJSON('<?php echo site_url('index.php/company/get_company')?>',function(json){
                if($.trim(json) != null){
                    $('#company option:gt(0)').remove();
                    $('#company option:first').text('Select Company');
                    for(var i = 0; i < json.length; i++){
                        $('<option/>').attr('value',json[i]['company_id']).text(json[i]['company_name']).appendTo($('#company'));
                    }
                }       
            });
        }
    });

    function reset(){
        $('#company_id').val('');
        $('#company_name').val('');
        $('#nature_of_business').val('');
        $('#address').val('');
        $('#contact').val('');
        $('#email').val('');
        $('#tin').val('');
        $('#philhealth').val('');
        $('#sss').val('');
        $('#hdmf').val('');
        $('#admin_signatory').val('');
        $('#hr_signatory').val('');
        $('#regular_1_15').removeAttr('checked');
        $('#regulary_16_30').removeAttr('checked');
        $('#grace_period').val('');
        $('#save').html('Save');
    }
});

</script>