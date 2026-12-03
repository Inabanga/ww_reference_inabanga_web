<div class="row">

	<div class="col-md-12 col-sm-12 col-xs-12">
  		<div class="x_panel">
    		<div class="x_content">
    			<div class="x_title">
    			</div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="hidden" id="connection_fee_id" value="<?php echo $id;?>" />
                            <label class="control-label col-md-6 col-sm-6 col-xs-12" for=""><?php echo $list['type_name'];?></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="amount" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php if(!empty($list)){ echo number_format($list['amount'],2); }?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <button id="update" class="btn btn-primary btn-sm">Update</button>
                        </div>
                    </div>
                </div>
  			</div>
		</div>
	</div>
</div>
<script>
$(document).ready(function(){
    //update connection fee
    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#connection_fee_id').val(),
            amount : $('#amount').val()
        }
        
        $.post('<?php echo site_url('index.php/connection_fee_setup/update_connection_fee');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');
                location.reload();            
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