<div class="row">
	<input type="hidden" id="meter_id" value="<?php echo $id; ?>" />
	<div class="col-md-6">
		<div class="form-group">
			<div>Account No</div>
            <strong><?php echo $reading['acct_no'];?></strong>
		</div>

		<div class="form-group">
			<div>Customer</div>
            <strong><?php echo $reading['customer'];?></strong>
		</div>

		<div class="form-group">
			<div>Date</div>
            <input type="text" id="trans_date" value="<?php echo date('Y-m-d',strtotime($reading['trans_date']));?>" />
		</div>

		<div class="form-group">
			<div>Initial Reading</div>
            <input type="text" id="reading" value="<?php echo $reading['current_reading'];?>" />
		</div>

		<div class="form-group">
			<div><button type="button" id="update" class="btn btn-primary btn-xs">Update</button></div>
		</div>
	</div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$('#update').on('click',function(){
		var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
        	meter_id : $('#meter_id').val(),
        	trans_date : $('#trans_date').val(),
        	reading : $('#reading').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/update_manual');?>',$post,function(response){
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