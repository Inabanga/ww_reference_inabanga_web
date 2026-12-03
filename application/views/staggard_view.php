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
                                    <input type="hidden" id="staggard_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Staggard Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="name" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account Title</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="account" class="select2" style="width:400px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($accounts) > 0){
                                                    foreach($accounts as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-code="<?php echo $row['account_code'];?>"><?php echo $row['account_description']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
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
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                        <button type="button" id="update" class="btn btn-round btn-success" style="display:none;">Update</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="staggard_table" style="overflow-x:auto;">
                        <table id="staggard_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Staggard</th>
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
    $('#staggard_datatable').DataTable({keys:true});
    $('.select2').select2();

    //display data
    $.post('<?php echo site_url('index.php/staggard_setup/get_all_data');?>',function(response){
        $('#staggard_table').html(response);
    });

    //save staggard
    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            staggard_name : $('#name').val(),
            account_id : $('#account option:selected').val(),
            account_code : $('#account option:selected').attr('data-code')
        }

        $.post('<?php echo site_url('index.php/staggard_setup/save_staggard');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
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

    //update staggard
    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');
        var staggard_name = $(this).attr('data-name');
        var account_id = $(this).attr('data-accountid');

        $('#staggard_id').val(id);
        $('#name').val(staggard_name);
        $('#account').val(account_id).attr('selected','selected');

        $('#save').attr('style','display:none;');
        $('#update').removeAttr('style');
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#staggard_id').val(),
            staggard_name : $('#name').val(),
            account_id : $('#account option:selected').val(),
            account_code : $('#account option:selected').attr('data-code')
        }

        $.post('<?php echo site_url('index.php/staggard_setup/update_staggard');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');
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

    //delete staggard
    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/staggard_setup/delete_staggard');?>',$post,function(response){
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
});
</script>