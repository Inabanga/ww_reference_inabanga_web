<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="user_id" value="<?php if(!empty($modify)){ echo $modify['id'];}?>">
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

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Project</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="project_id" class="select2" style="width:400px;">
                                            <?php foreach($projects as $row): ?>
                                                <option value="<?php echo $row['project_id']; ?>" <?php if(!empty($modify)){ echo ($modify['proj_code'] == $row['project_id'])? "selected='selected'":''; }?>><?php echo $row['project_full_name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Full Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="fullname" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if(!empty($modify)){ echo $modify['user_fullname'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Type User</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="type_user" class="form-control">
                                            <?php foreach($level as $row): ?>
                                                <option value="<?php echo $row['id']; ?>" <?php if(!empty($modify)){ echo ($modify['type_user'] == $row['id'])? "selected='selected'":''; }?>><?php echo $row['level_name']; ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group dept" <?php echo (empty($modify))? "style='display:none;'": ($modify['type_user'] != 'TELLER')? "style='display:none;'":'';?>>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">For</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select name="" id="dept" class="form-control">
                                            <option value="0" <?php if(!empty($modify)){ echo ($modify['dept_code'] == '0')? "selected='selected'":'';}?>>CWD</option>
                                            <option value="ML" <?php if(!empty($modify)){ echo ($modify['dept_code'] == 'ML')? "selected='selected'":'';}?>>MLHULLIER</option>
                                            <option value="BC" <?php if(!empty($modify)){ echo ($modify['dept_code'] == 'BC')? "selected='selected'":'';}?>>BAYAD CENTER</option>
                                            <option value="SM" <?php if(!empty($modify)){ echo ($modify['dept_code'] == 'SM')? "selected='selected'":'';}?>>SM</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">User Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="username" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php if(!empty($modify)){ echo $modify['username'];}?>">
                                    </div>
                                </div>

                                <div class="form-group" <?php echo (empty($modify))? "style='display:none;'": '';?>>
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Current Password</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="password" id="oldpass" data-oldpass="<?php if(!empty($modify)){ echo $modify['password'];}?>" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Password</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="password" id="password" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group" style="margin-top:20px;">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <button type="button" id="user_save" class="btn btn-round btn-success" <?php echo (!empty($modify))? "style='display:none;'": '';?>>Save</button>
                                        <button type="button" id="user_update" class="btn btn-round btn-success" <?php echo (empty($modify))? "style='display:none;'": '';?>>Update</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="user_table" style="overflow-x:auto;">
                        <table id="user_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Username</th>
                                    <th>Full Name</th>
                                    <th>Status</th>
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
    $('#user_datatable').DataTable({keys:true});
    
    $('.select2').select2();

    //display data
    $.post('<?php echo site_url('index.php/user_setup/get_all_data');?>',function(response){
        $('#user_table').html(response);
    });

    $('#type_user').on('change',function(){
        var type = $('#type_user option:selected').val();
        
        if(type == 'TELLER'){
            $('.dept').removeAttr('style');
        }else{$('.dept').attr('style','display:none;');}
    });

    //save user
    $('#user_save').on('click',function(){
        var username = $('#username').val();
        var password = $('#password').val();
        var fullname = $('#fullname').val();

        if(username == ''){
            alert('Username is empty! Please input again!');
            return false;
        }

        if(password == ''){
            alert('Password is empty! Please input again!');
            return false;
        }

        if(fullname == ''){
            alert('Full Name is empty! Please input again!');
            return false;
        }

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            fullname : $('#fullname').val(),
            project_id : $('#project_id option:selected').val(),
            type_user : $('#type_user option:selected').val(),
            username : $('#username').val(),
            password : $('#password').val(),
            dept_code: $('#dept option:selected').val()
        }

        $.post('<?php echo site_url('index.php/user_setup/save_user');?>',$post,function(response){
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

    //delete user
    $('body').on('click','#delete_user',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/user_setup/delete_user');?>',$post,function(response){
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

    // update user
    $('body').on('click','#modify_user',function(){
        var id = $(this).attr('data-id');
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        window.location.href = "<?php echo site_url("index.php/home/user_setup");?>?id="+id;
    });

    $('#user_update').on('click',function(){
        var user_id = $('#user_id').val();
        var oldpass = $('#oldpass').attr('data-oldpass');
        var verifypass = $('#oldpass').val();
        var newpass = $('#password').val();

        var bool = (oldpass == verifypass)? true:false;

        if(!bool){
            $('#oldpass').val('');
            $('#password').val('');
            alert("Invalid current password.");
            return false;
        }
        if(newpass == ''){
            newpass = oldpass;
        }

        $post = {
            id : $('#user_id').val(),
            fullname : $('#fullname').val(),
            project_id : $('#project_id option:selected').val(),
            type_user : $('#type_user option:selected').val(),
            username : $('#username').val(),
            password : newpass,
            dept_code: $('#dept option:selected').val()
        }

        $.post('<?php echo site_url('index.php/user_setup/update_user');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Updated');
                 window.location.href = "<?php echo site_url("index.php/home/user_setup");?>"              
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