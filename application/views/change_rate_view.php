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
                                    <input type="text" id="acct_no" class="col-md-7 col-xs-12" value="" style="width:700px;">
                                </div>

                                <div class="form-group inline">
                                    <input type="text" id="ref_no" class="col-md-7 col-xs-12" value="" style="width:700px;">
                                </div>

                                <div class="form-group inline">
                                    <input type="text" id="acctname" class="col-md-7 col-xs-12" value="" style="width:700px;">
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="account_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="reference_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text"  id="customer" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text"  id="address" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <input type="hidden" id="rate_orig" />
                                    <input type="hidden" id="size_orig" />
                                    <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Classification</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="rate" class="select2" style="width:400px;">
                                            <option value="">Select</option>
                                            <?php
                                                if(count($rate) > 0){
                                                    foreach($rate as $row){
                                            ?>
                                            <option value="<?php echo $row['classification_code'].$row['sizes_code'];?>" data-classcode="<?php echo $row['classification_code'];?>" data-sizescode="<?php echo $row['sizes_code'];?>"><?php echo $row['class_name'];?></option>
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
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <button type="button" id="update" class="btn btn-round btn-success">Update</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('.select2').select2();

    $('#acct_no').focus().select();

    $("#acct_no").select2({
            placeholder: "Search Account No",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/payment/get_acct_no');?>",
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (term) {
                    return {
                        q : term
                    };
                },
                results: function (data){
                    return {
                        results: $.map(data, function (item) {                          
                            return {
                                text : item.applicant,
                                slug : item.applicant,
                                id : item.id,
                                item_desc :  item.applicant,
                                item_no :  item.id,
                                status  :  item.status,
                                address : item.address,
                                account_no : item.account_no,
                                meter_no : item.mtr_no,
                                zone_id : item.zone_id,
                                book_id : item.book_id,
                                senior : item.is_senior_citizen,
                                pwd : item.is_pwd,
                                acct_no : item.acct_no,
                                rate_id : item.rate_id,
                                rate : item.rate
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span>' +' <span class="label label-default"> ['+ object.status+']</span><span class="label label-warning">'+object.acct_no+'</span></span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#acct_no").select2("val","");
                var data = {
                    item_desc : object.item_desc,
                    item_no : object.item_no,
                    status : object.status,
                    address : object.address,
                    account_no : object.account_no,
                    meter_no : object.meter_no,
                    zone_id : object.zone_id,
                    book_id : object.book_id,
                    senior : object.senior,
                    pwd : object.pwd,
                    acct_no : object.acct_no,
                    rate_id : object.rate_id,
                    rate : object.rate
                };

                $('#account_no').val(data.account_no);
                $('#reference_no').val(data.acct_no);
                $('#customer').val(data.item_desc);
                $('#customer').attr('data-name',data.item_desc);
                $('#customer').attr('data-id',data.item_no);
                $('#address').val(data.address);
                $('#address').attr('data-address',data.address);
                $('#rate_orig').val(data.rate_id);
                $('#size_orig').val(data.rate);
                $('#rate').attr('data-sizescode',data.rate);
                $('#rate').val(data.rate_id+data.rate).trigger('change');
            } 
    });
    
    $("#acct_no").on('select2-opening',function(event){     
        $("#acct_no").select2("val","");    
    });

    $("#ref_no").select2({
            placeholder: "Search Reference No",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/payment/get_ref_no');?>",
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (term) {
                    return {
                        q : term
                    };
                },
                results: function (data){
                    return {
                        results: $.map(data, function (item) {                          
                            return {
                                text : item.applicant,
                                slug : item.applicant,
                                id : item.id,
                                item_desc :  item.applicant,
                                item_no :  item.id,
                                status  :  item.status,
                                address : item.address,
                                account_no : item.account_no,
                                meter_no : item.mtr_no,
                                zone_id : item.zone_id,
                                book_id : item.book_id,
                                senior : item.is_senior_citizen,
                                pwd : item.is_pwd,
                                acct_no : item.acct_no,
                                rate_id : item.rate_id,
                                rate : item.rate
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span>' +' <span class="label label-default"> ['+ object.status+']</span></span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#ref_no").select2("val","");
                var data = {
                    item_desc : object.item_desc,
                    item_no : object.item_no,
                    status : object.status,
                    address : object.address,
                    account_no : object.account_no,
                    meter_no : object.meter_no,
                    zone_id : object.zone_id,
                    book_id : object.book_id,
                    senior : object.senior,
                    pwd : object.pwd,
                    acct_no : object.acct_no,
                    rate_id : object.rate_id,
                    rate : object.rate
                };

                $('#account_no').val(data.account_no);
                $('#reference_no').val(data.acct_no);
                $('#customer').val(data.item_desc);
                $('#customer').attr('data-name',data.item_desc);
                $('#customer').attr('data-id',data.item_no);
                $('#address').val(data.address);
                $('#address').attr('data-address',data.address);
                $('#rate_orig').val(data.rate_id);
                $('#size_orig').val(data.rate);
                $('#rate').attr('data-sizescode',data.rate);
                $('#rate').val(data.rate_id+data.rate).trigger('change');
                    
            }
    });
    
    $("#ref_no").on('select2-opening',function(event){     
        $("#ref_no").select2("val","");    
    });

    $("#acctname").select2({
            placeholder: "Search Account Name",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/payment/get_acct_name');?>",
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (term) {
                    return {
                        q : term
                    };
                },
                results: function (data){
                    return {
                        results: $.map(data, function (item) {                          
                            return {
                                text : item.applicant,
                                slug : item.applicant,
                                id : item.id,
                                item_desc :  item.applicant,
                                item_no :  item.id,
                                status  :  item.status,
                                address : item.address,
                                account_no : item.account_no,
                                meter_no : item.mtr_no,
                                zone_id : item.zone_id,
                                book_id : item.book_id,
                                senior : item.is_senior_citizen,
                                pwd : item.is_pwd,
                                acct_no : item.acct_no,
                                rate_id : item.rate_id,
                                rate : item.rate
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span>' +' <span class="label label-default"> ['+ object.status+']</span></span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#acctname").select2("val","");
                var data = {
                    item_desc : object.item_desc,
                    item_no : object.item_no,
                    status : object.status,
                    address : object.address,
                    account_no : object.account_no,
                    meter_no : object.meter_no,
                    zone_id : object.zone_id,
                    book_id : object.book_id,
                    senior : object.senior,
                    pwd : object.pwd,
                    acct_no : object.acct_no,
                    rate_id : object.rate_id,
                    rate : object.rate
                };

                $('#account_no').val(data.account_no);
                $('#reference_no').val(data.acct_no);
                $('#customer').val(data.item_desc);
                $('#customer').attr('data-name',data.item_desc);
                $('#customer').attr('data-id',data.item_no);
                $('#address').val(data.address);
                $('#address').attr('data-address',data.address);
                $('#rate_orig').val(data.rate_id);
                $('#size_orig').val(data.rate);
                $('#rate').attr('data-sizescode',data.rate);
                $('#rate').val(data.rate_id+data.rate).trigger('change');
                    
            }
    });
    
    $("#acctname").on('select2-opening',function(event){     
        $("#acctname").select2("val","");    
    });

    //update rate
    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#customer').attr('data-id'),
            orig_rate : $('#rate_orig').val(),
            rate : $('#rate option:selected').attr('data-classcode'),
            orig_size : $('#size_orig').val(),
            size : $('#rate option:selected').attr('data-sizescode'),
            name : $('#customer').val(),
            ref_no : $('#reference_no').val()
        }

        $.post('<?php echo site_url('index.php/change/update_rate');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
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