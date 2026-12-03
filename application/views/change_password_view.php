<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="user_id" value="<?php echo $id;?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">User Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="username" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php echo $username;?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Old Password</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="password" id="old_password" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php echo $old;?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">New Password</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="password" id="new_password" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group" style="margin-top:20px;">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <button type="button" id="cp_update" class="btn btn-round btn-success">Update</button>
                                    </label>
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
    $('#cp_update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var old = $('#old_password').val();
        var newp = $('#new_password').val();
        var res = "";

        if(old == newp){
            res = true;
        }else{
            res = false;
        }

        if(res == true){
            alert('New Password should not be the same with the Old Password!');
            return false;
        }

        $post = {
            id : $('#user_id').val(),
            username : $('#username').val(),
            new_password : $('#new_password').val()
        }

        $.post('<?php echo site_url('index.php/user_setup/update_password');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Updated');
                $('#cp_update').addClass('disabled');
                $('#cp_update').html('Successfully Updated');
                window.location.href = "<?php echo site_url('index.php/home');?>";             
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