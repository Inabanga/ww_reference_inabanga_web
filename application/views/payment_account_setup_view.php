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
                                    <input type="hidden" id="payment_account_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Payment Account</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="payment_account" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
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

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="amount" class="form-control col-md-7 col-xs-12" value="0.00" style="width:200px;">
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

                    <div id="payment_account_table" style="overflow-x:auto;">
                        <table id="payment_account_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Payment Account</th>
                                    <th>Account Code</th>
                                    <th>Amount</th>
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
    $('#payment_account_datatable').DataTable({keys:true});
    $('.select2').select2();

    //display payment account
    $.post('<?php echo site_url('index.php/payment/get_payment_account');?>',function(response){
        $('#payment_account_table').html(response);
    });

    //save payment account
    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            payment_account : $('#payment_account').val(),
            account_id : $('#account option:selected').val(),
            account_code : $('#account option:selected').attr('data-code'),
            amount : $('#amount').val()
        }

        $.post('<?php echo site_url('index.php/payment/save_setup');?>',$post,function(response){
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

    //update payment account
    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');

        $.getJSON('<?php echo site_url('index.php/payment/get_payment_account_id');?>',{id:id},function(json){
            for(var i = 0; i < json.length; i++){
                $('#payment_account_id').val(json[i]['id']);
                $('#payment_account').val(json[i]['payment_account']);
                $('#account').val(json[i]['account']).attr('selected','selected');
                $('#amount').val(comma(round2Fixed(json[i]['amount'])));
            }
        });

        $('#save').attr('style','display:none;');
        $('#update').removeAttr('style');
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#payment_account_id').val(),
            payment_account : $('#payment_account').val(),
            account_id : $('#account option:selected').val(),
            account_code : $('#account option:selected').attr('data-code'),
            amount : $('#amount').val()
        }

        $.post('<?php echo site_url('index.php/payment/update_setup');?>',$post,function(response){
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

    //delete payment account
    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/payment/delete_setup');?>',$post,function(response){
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