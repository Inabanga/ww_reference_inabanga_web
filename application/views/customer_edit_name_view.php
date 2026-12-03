<div class="row">
	<input type="hidden" id="customer_id" value="<?php echo $main['id']; ?>" />
    <input type="hidden" id="business_type" value="<?php echo $main['b_type'];?>" />
	<div class="col-md-6">
		<div class="form-group">
			<div>Account No</div>
            <strong><?php echo $main['account_no'];?></strong>
		</div>

		<div class="form-group">
			<div>Customer</div>
            <input type="text" id="customer_name" value="<?php echo $main['applicant'];?>" style="width:250px;" />
		</div>

        <div class="form-group">
            <div>Address</div>
            <input type="text" id="address" value="<?php echo $main['address'];?>" style="width:500px;" />
        </div>

        <div class="form-group">
            <div>Rate<?php echo $main['rate'];?></div>
             <select id="rate" class="select2" style="width:350px;">
                <option value="" data-classcode="" data-sizescode="">Select</option>
                <?php
                    if(count($rate) > 0){
                        foreach($rate as $row){
                ?>
                <option value="<?php echo $row['id'];?>" data-classcode="<?php echo $row['classification_code'];?>" data-sizescode="<?php echo $row['sizes_code'];?>" <?php if($main['rate_id'] == $row['classification_code']){ ?>selected="selected"<?php } ?>><?php echo $row['class_name'];?></option>
                <?php
                        }
                    }
                ?>
            </select>
        </div>

        <div class="form-group">
            <div>Zone</div>
            <select id="zone1" class="select2" style="width:350px;">
                <option value="" data-zone="">Select</option>
                <?php
                    if(count($zone) > 0){
                        foreach($zone as $row){
                ?>
                <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" data-book="<?php echo $row['book'];?>" <?php if($main['zone_id'] == $row['project_name']){ ?>selected="selected"<?php } ?>><?php echo $row['project_name'].$row['book']." - ".$row['project_location'];?></option>
                <?php
                        }
                    }
                ?>
            </select>
        </div>

		<div class="form-group">
			<div><button type="button" id="upd" class="btn btn-primary btn-xs">Update</button></div>
		</div>
	</div>
</div>
<script type="text/javascript">
$(document).ready(function(){
	$('#upd').on('click',function(){
		var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var rate = $('#rate option:selected').attr('data-classcode');
        var rate_id = $('#rate option:selected').attr('data-sizescode');
        var zone_id = $('#zone1 option:selected').attr('data-zone');
        var book_id = $('#zone1 option:selected').attr('data-book');

        if(rate == ''){
            alert('Please select Rate!');
            return false;
        }

        if(zone_id == ''){
            alert('Please select Zone!');
            return false;
        }


        $post = {
        	customer_id : $('#customer_id').val(),
        	business_type : $('#business_type').val(),
        	customer_name : $('#customer_name').val(),
            address : $('#address').val(),
            rate : rate,
            rate_id : rate_id,
            zone_id : zone_id,
            book_id : book_id
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/update_name');?>',$post,function(response){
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