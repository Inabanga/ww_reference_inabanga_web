<div class="row">
	<input type="hidden" id="customer_id" value="<?php echo $main['id']; ?>" />
	<div class="col-md-6">
		<div class="form-group">
			<div>Account No</div>
            <strong><?php echo $main['account_no'];?></strong>
		</div>

        <div class="form-group">
            <div>Customer</div>
            <strong><?php echo $main['applicant'];?></strong>
        </div>

		<div class="form-group">
			<div>Discounted Usage</div>
            <input type="number" id="discount_usage" value="<?php echo $main['discount_usage'];?>" />
		</div>

		<div class="form-group">
			<div><button type="button" id="update_disc_usage" class="btn btn-primary btn-xs">Update</button></div>
		</div>
	</div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$('#update_disc_usage').on('click',function(){
		var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        if($('#discount_usage').val() == '' || $('#discount_usage').val() == null){
            alert('No Discount Usage! Please input again!');
            return false;
        }

        $post = {
        	customer_id : $('#customer_id').val(),
        	discount_usage : $('#discount_usage').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/update_discount_usage');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Successfully Updated! Refresh Page Pls!');
                $('#update').addClass('disabled');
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