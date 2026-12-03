<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="customer_id" value="<?php if($mode == 'UPDATE'){ echo $list['id'];}?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Code</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="code" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php if($mode == 'UPDATE'){ echo $list['code'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="customer_name" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php if($mode == 'UPDATE'){ echo $list['customer_name'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="address" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php if($mode == 'UPDATE'){ echo $list['address'];}?>">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact No</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="contact_no" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php if($mode == 'UPDATE'){ echo $list['contact_no'];}?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Email</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="email" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php if($mode == 'UPDATE'){ echo $list['email'];}?>">
                                    </div>
                                </div>

                                <div class="form-group" style="margin-top:20px;">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <button type="button" id="<?php if($mode == 'UPDATE'){ ?>update<?php }else{ ?>save<?php }?>" class="btn btn-round btn-success"><?php if($mode == 'UPDATE'){ ?>Update<?php }else{ ?>Save<?php } ?></button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="table" style="overflow-x:auto;">
                        <table id="datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Customer Name</th>
                                    <th>Address</th>
                                    <th>Contact No</th>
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
    $('#datatable').DataTable({keys:true});
    
    $('.select2').select2();

    $.post('<?php echo site_url('index.php/customer_setup/get_all_data');?>',function(response){
        $('#table').html(response);
    });

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            code : $('#code').val(),
            customer_name : $('#customer_name').val(),
            address : $('#address').val(),
            contact_no : $('#contact_no').val(),
            email : $('#email').val()
        }

        $.post('<?php echo site_url('index.php/customer_setup/save');?>',$post,function(response){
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

    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/customer_setup/delete');?>',$post,function(response){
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
    

    $('body').on('click','#edit',function(){
        var id = $(this).attr('data-id');

        window.location.href = "<?php echo site_url('index.php/home/customer_setup');?>?id="+id+"&mode=UPDATE";
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#customer_id').val(),
            code : $('#code').val(),
            customer_name : $('#customer_name').val(),
            address : $('#address').val(),
            contact_no : $('#contact_no').val(),
            email : $('#email').val()
        }

        $.post('<?php echo site_url('index.php/customer_setup/update');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Updated');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Updated');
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