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
                                    <input type="hidden" id="orno_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">OR No Start</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="orno_start" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">OR No End</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="orno_end" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">User</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="user" class="select2" style="width:400px;">
                                            <option value="0"> - Select User - </option>
                                            <?php
                                                if(!empty($users)){
                                                    foreach($users as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" <?php if($this->session->userdata('id') == $row['id']){ ?>selected="selected"<?php } ?>><?php echo $row['user_fullname']; ?></option>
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

                    <div id="orno_table" style="overflow-x:auto;">
                        <table id="orno_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>OR No</th>
                                    <th>User</th>
                                    <th>Status</th>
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
    $('#orno_datatable').DataTable({keys:true});
    $('.select2').select2();

    $.fancybox.showLoading();
    $.post('<?php echo site_url('index.php/orno_setup/get_all_data');?>',function(response){
        $.fancybox.hideLoading();
        $('#orno_table').html(response);
    });

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var orno_end = $('#orno_end').val();
        var orno_start = $('#orno_start').val();

        if(parseFloat(orno_end) < parseFloat(orno_start)){
            alert("OR No End should be greater than the OR No Start!");
            return false;
        }

        $post = {
            orno_start : $('#orno_start').val(),
            orno_end : $('#orno_end').val(),
            user_id : $('#user option:selected').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/orno_setup/save_orno');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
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
});
</script>