<div class="row">
	<input type="hidden" id="customer_id" value="<?php echo $customer_id; ?>" />
	<div class="col-md-6">
		<div class="form-group">
			<div>Account No</div>
            <strong><?php echo $customer_name->account_no;?></strong>
		</div>

		<div class="form-group">
			<div>Customer</div>
            <strong><?php echo $customer_name->applicant;?></strong>
		</div>

        <div class="form-group">
            <div>Address</div>
            <strong><?php echo $customer_name->address;?></strong>
        </div>

        <div class="form-group">
            <div>OR No</div>
            <input type="text" id="or_no" value="" style="width:250px;" />
        </div>

        <div class="form-group">
            <div>Date</div>
            <input type="text" id="date" value="<?php echo date('Y-m-d');?>" style="width:250px;" />
        </div>

        <div class="form-group">
            <div>Amount</div>
            <input type="text" id="amount" value="<?php echo '0.00';?>" style="width:250px;" />
        </div>

        <div class="form-group">
            <div>Particulars</div>
            <input type="text" id="particulars" value="WATERWORKS FEE - April 2021" style="width:250px;" />
        </div>

		<div class="form-group">
			<div><button type="button" id="manual" class="btn btn-primary btn-xs">Update</button></div>
		</div>
	</div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$('#manual').on('click',function(){
		var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
        	customer_id : $('#customer_id').val(),
        	amount : $('#amount').val(),
            date : $('#date').val(),
            or_no : $('#or_no').val(),
            particulars : $('#particulars').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/manual_pay');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Success! Refresh Page Pls!');
                $('#manual').addClass('disabled');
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