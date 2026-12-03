<div class="row">

	<div class="col-md-12 col-sm-12 col-xs-12">
  		<div class="x_panel">
    		<div class="x_content">
    			<div class="x_title">
    			</div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <input type="hidden" id="penalty_id" value="<?php echo $id;?>" />
                            <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Penalty</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="penalty" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php if(!empty($list)){ echo $list['penalty']; }?>">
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
    //update penalty
    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#penalty_id').val(),
            penalty : $('#penalty').val()
        }
        
        $.post('<?php echo site_url('index.php/penalty_setup/update_penalty');?>',$post,function(response){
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