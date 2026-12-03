<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="user_id">
                        <div class="row">
                            <div class="col-md-6">
                                <!-- <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Employee</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="employee_id" class="select2" style="width:400px;">
                                            <?php foreach($employee as $row): ?>
                                                <option value="<?php echo $row['id']; ?>"><?php echo $row['fullname']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div> -->
                                <input type="hidden" id='id' value="<?php echo $id;?>">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Form</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="form_print" class="select2" style="width:450px;">
                                            <option value="">-- SELECT --</option>
                                            <option value="application_form" <?php if(!empty($list)){ if($list['form'] == 'application_form'){ ?>selected="selected"<?php } } ?>>SERVICE APPLICATION AND INSTALLATION ORDER FORM</option>
                                            <option value="billing_print" <?php if(!empty($list)){ if($list['form'] == 'billing_print'){ ?>selected="selected"<?php } } ?>>MONTHLY BILLING SUMMARY PRINT</option>
                                            <option value="daily_collectors_print" <?php if(!empty($list)){ if($list['form'] == 'daily_collectors_print'){ ?>selected="selected"<?php } } ?>>DAILY COLLECTOR'S REPORT</option>
                                            <option value="aging_ar" <?php if(!empty($list)){ if($list['form'] == 'aging_ar'){ ?>selected="selected"<?php } } ?>>AGING OF ACCOUNTS RECEIVABLE</option>
                                            <option value="consumption_pattern" <?php if(!empty($list)){ if($list['form'] == 'consumption_pattern'){ ?>selected="selected"<?php } } ?>>CONSUMPTION PATTERN</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                       <select name="" id="name" class="select2" style="width:450px;">
                                            <option value="">-- SELECT --</option>
                                            <?php
                                                if($users > 0){
                                                    foreach($users as $row){
                                            ?>
                                                        <option value="<?php echo $row['id'];?>" data-name="<?php echo $row['user_fullname'];?>" <?php if(!empty($list)){ if($list['user_id'] == $row['id']){ ?>selected="selected"<?php } } ?>><?php echo $row['user_fullname'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                            
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Signatory</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="signatory" class="form-control">
                                            <option value="">-- SELECT --</option>
                                            <option value="approval_recommended" <?php if(!empty($list)){ if($list['signatory'] == 'approval_recommended'){ ?>selected="selected"<?php } } ?>>APPROVAL RECOMMENDED</option>
                                            <option value="approved_by" <?php if(!empty($list)){ if($list['signatory'] == 'approved_by'){ ?>selected="selected"<?php } } ?>>APPROVED BY</option>
                                            <option value="installed_by" <?php if(!empty($list)){ if($list['signatory'] == 'installed_by'){ ?>selected="selected"<?php } } ?>>INSTALLED BY</option>
                                            <option value="prepared_by" <?php if(!empty($list)){ if($list['signatory'] == 'prepared_by'){ ?>selected="selected"<?php } } ?>>PREPARED BY</option>
                                            <option value="noted_by" <?php if(!empty($list)){ if($list['signatory'] == 'noted_by'){ ?>selected="selected"<?php } } ?>>NOTED BY</option>
                                            <option value="verified_by" <?php if(!empty($list)){ if($list['signatory'] == 'verified_by'){ ?>selected="selected"<?php } } ?>>VERIFIED BY</option>
                                            <option value="received_by" <?php if(!empty($list)){ if($list['signatory'] == 'received_by'){ ?>selected="selected"<?php } } ?>>RECEIVED BY</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group" style="margin-top:20px;">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <?php if(!empty($list)){ ?>
                                            <button type="button" id="update" class="btn btn-round btn-success">Update</button>
                                        <?php }else{ ?>
                                            <button type="button" id="signatoryprint_save" class="btn btn-round btn-success">Save</button>
                                        <?php } ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="signatory_table" style="overflow-x:auto;">
                        <table id="signatory_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Signatory</th>
                                    <th>Form</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                               
                            </tbody>
                        </table>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#signatory_datatable').DataTable({keys:true});
    
    $('.select2').select2();

    //display data
    $.post('<?php echo site_url('index.php/signatoryprint_setup/get_all_data');?>',function(response){
        $('#signatory_table').html(response);
    });


    //save signatory print
    $('#signatoryprint_save').on('click',function(){
        var form = $('#form_print option:selected').val();
        var form_name = $('#form_print option:selected').text();
        var id = $('#name option:selected').val();
        var name = $('#name option:selected').attr('data-name');
        var signatory = $('#signatory option:selected').val();
        var signatory_name = $('#signatory option:selected').text();

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            form : $('#form_print option:selected').val(),
            form_name : form_name,
            id : $('#name option:selected').val(),
            name : $('#name option:selected').attr('data-name'),
            signatory : $('#signatory option:selected').val(),
            signatory_name : signatory_name
        }

        $.post('<?php echo site_url('index.php/signatoryprint_setup/save_signatoryprint');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#user_save').addClass('disabled');
                $('#user_save').html('Successfully Saved');
                location.reload('true');             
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

    //delete signatory print
    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/signatoryprint_setup/delete');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
                location.reload('true');              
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

    //update signatory print
    $('body').on('click','#update',function(){
        var id = $('#id').val();

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : id,
            form : $('#form_print option:selected').val(),
            form_name : $('#form_print option:selected').text(),
            name : $('#name option:selected').attr('data-name'),
            signatory : $('#signatory option:selected').val(),
            signatory_name : $('#signatory option:selected').text()
        }

        $.post('<?php echo site_url('index.php/signatoryprint_setup/update');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                window.location.href = "<?php echo site_url('index.php/home/signatoryprint_setup');?>";              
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

    $('body').on('click','#edit',function(){
        var id = $(this).attr('data-id');

        window.location.href = "<?php echo site_url('index.php/home/signatoryprint_setup');?>?id="+id;
    });
});
</script>