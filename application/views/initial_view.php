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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Filter</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="filter" class="select2" style="width:350px;">
                                            <option value="reference_no">Reference No</option>
                                            <option value="account_no">Account No</option>
                                            <option value="account_name" selected="selected">Account Name</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Search</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="search" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="meter_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <!-- <select id="application" style="width:350px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($application) > 0){
                                                    foreach($application as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-zone="<?php echo $row['zone_id'];?>" data-book="<?php echo $row['book_id'];?>" data-senior="<?php echo $row['is_senior_citizen'];?>" data-pwd="<?php echo $row['is_pwd'];?>"><?php echo $row['applicant'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select> -->
                                        <input type="text"  id="application" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Trans Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="trans_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/',strtotime('-1 month')).date('d/Y');?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                   <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Initial Reading</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="number" id="cur_rdg" class="form-control col-md-7 col-xs-12" value="0.00" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                   <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Initial Bill Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="number" id="bill_amount" class="form-control col-md-7 col-xs-12" value="0.00" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <table class="table table-bordered table-responsive table-striped">
                                        <thead>
                                            <tr>
                                                <th class="text-center">Account No</th>
                                                <th class="text-center">Customer</th>
                                                <th class="text-center">Initial Reading</th>
                                                <th class="text-center">Bill Amount</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="contents">
                                        </tbody>
                                    </table>
                                </div>
                                
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12 text-right">
                                        <span id="save" class="btn btn-round btn-primary pointer" disabled="disabled">Save</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#filter').select2();
    var rate_id;
    var rate;
    //$('#application').select2();

    $('#trans_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#search').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var search = $('#search').val();
            var filter = $('#filter option:selected').val();

            if(filter == 'reference_no'){
                ref_no();
            }else if(filter == 'account_no'){
                account_no();
            }else if(filter == 'account_name'){
                $.fancybox.showLoading();
                $.post('<?php echo site_url('index.php/payment/getsearch');?>',{search:search,filter:filter,mode:"PAYMENT"},function(response){
                    $.fancybox(response,{
                        width     : 1200,
                        fitToView : false,
                        autoSize  : false,
                    })
                }); 
            }    
        }
    });

    $('#acct_no').focus().select();

    $("#acct_no").select2({
            placeholder: "Search Account No",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/billing/get_acct_no');?>",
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
                                advance : item.advance
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span> <span class="label label-success"> ('+object.account_no+')</span> <span class="label label-default"> ['+ object.status+']</span><span class="label label-warning">'+object.acct_no+'</span></span>'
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
                    advance : object.advance
                };

                clear();
                $('#account_no').val(data.account_no);
                $('#reference_no').val(data.acct_no);
                $('#meter_no').val(data.meter_no);
                $('#application').val(data.item_desc);
                $('#application').attr('data-id',data.item_no);
                $('#application').attr('data-zone',data.zone_id);
                $('#application').attr('data-book',data.book_id);
                $('#application').attr('data-senior',data.senior);
                $('#application').attr('data-pwd',data.pwd);
                $('#advance_amount').val(data.advance);

                // if(parseFloat(data.advance) > 0){
                //     $('#application').attr('data-advance','YES');
                // }else{
                //     $('#application').attr('data-advance','NO');
                // }

                if(data.senior == 'YES'){
                    $('#special_discount').val('SC');
                }

                if(data.pwd == 'YES'){
                    $('#special_discount').val('PWD');
                }

                $('#cur_rdg').val("0.00");
                $('#usage').val("0");

                $get = {
                    customer_code : data.item_no,
                    date : $('#trans_date').val()
                }

                $.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',$get,function(json){
                    
                    if(json['current_reading'] == null){
                        $('#prev_rdg').val(json['init_rdg']);
                    }else{
                        $('#prev_rdg').val(json['current_reading']);
                    }
                    rate_id = json['rate_id'];
                    rate = json['rate'];

                    $('#cur_rdg').val('0').focus().select();
                    $('#usage').val('0');
                    $('#arrear').val(comma(round2Fixed(json['arrear'])));
                    $('#promissory').val(comma(round2Fixed(json['promissory'])));
                });                
            }
    });
    
    $("#acct_no").on('select2-opening',function(event){     
        $("#acct_no").select2("val","");    
    });

    $('#ref_no').focus().select();

    $("#ref_no").select2({
            placeholder: "Search Reference No",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/billing/get_ref_no');?>",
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
                                advance : item.advance
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span> <span class="label label-success"> ('+object.account_no+')</span> <span class="label label-default"> ['+ object.status+']</span><span class="label label-warning">'+object.acct_no+'</span></span>'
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
                    advance : object.advance
                };

                clear();
                $('#account_no').val(data.account_no);
                $('#reference_no').val(data.acct_no);
                $('#meter_no').val(data.meter_no);
                $('#application').val(data.item_desc);
                $('#application').attr('data-id',data.item_no);
                $('#application').attr('data-zone',data.zone_id);
                $('#application').attr('data-book',data.book_id);
                $('#application').attr('data-senior',data.senior);
                $('#application').attr('data-pwd',data.pwd);
                $('#advance_amount').val(data.advance);

                // if(parseFloat(data.advance) > 0){
                //     $('#application').attr('data-advance','YES');
                // }else{
                //     $('#application').attr('data-advance','NO');
                // }

                if(data.senior == 'YES'){
                    $('#special_discount').val('SC');
                }

                if(data.pwd == 'YES'){
                    $('#special_discount').val('PWD');
                }

                $('#cur_rdg').val("0.00");
                $('#usage').val("0.00");

                $get = {
                    customer_code : data.item_no,
                    date : $('#trans_date').val()
                }

                $.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',$get,function(json){
                    var curr_yr = (json['curr_yr'] == null)? 0:json['curr_yr'];
                    var prev_yr = (json['prev_yr'] == null)? 0:json['prev_yr'];
                    var arrear = parseFloat(curr_yr) + parseFloat(prev_yr);


                    if(json['current_reading'] == null){
                        $('#prev_rdg').val(json['init_rdg']);
                    }else{
                        $('#prev_rdg').val(json['current_reading']);
                    }
                    rate_id = json['rate_id'];
                    rate = json['rate'];

                    $('#cur_rdg').val('0').focus().select();
                    $('#usage').val('0');
                    $('#arrear').val(comma(round2Fixed(arrear)));
                    $('#arrear').attr('data-curryr',round2Fixed(curr_yr));
                    $('#arrear').attr('data-prevyr',round2Fixed(prev_yr));
                    $('#promissory').val(comma(round2Fixed(json['promissory'])));
                });                
            }
    });
    
    $("#ref_no").on('select2-opening',function(event){     
        $("#ref_no").select2("val","");    
    });

    $('#bill_amount').on('keypress',function(e){
        var code = e.keyCode || e.which;    

        if(code == '13'){
            var current = $('#cur_rdg').val();
            var bill_amount = $('#bill_amount').val();
            var customer_name = $('#application').val();
            var customer_id = $('#application').attr('data-id');
            var account_no = $('#account_no').val();
            var zone_id = $('#application').attr('data-zone');
            var book_id = $('#application').attr('data-book');

            if(current == '' || current == null){
                alert('No Initial Reading! Please input again!');
                return false;
            }

            var new_row = '<tr><td class="text-center">'+account_no+'</td><td data-id="'+customer_id+'" data-zone="'+zone_id+'" data-book="'+book_id+'">'+customer_name+'</td><td class="text-center">'+current+'</td><td class="text-right">'+comma(round2Fixed(bill_amount))+'</td><td class="text-center"><span class="fa fa-trash delete"></span></td></tr>';
            $('.contents').append(new_row);
            
                
            $('#cur_rdg').focus().select();
            $('#save').removeAttr('disabled');
        }
          
     });

    $('body').on('click','.customer',function(){
        var account_no = $(this).attr('data-accountno');
        var customer_name = $(this).attr('data-customer');
        var customer_id = $(this).attr('data-id');
        var zone_id = $(this).attr('data-zone');
        var book_id = $(this).attr('data-book');

        $('#account_no').val(account_no);
        $('#acct_name').html(customer_name);
        $('#cur_rdg').val('0.00');
        
        clear();
        $('#account_no').val(account_no);
        $('#reference_no').val('');
        $('#application').val(customer_name);
        $('#application').attr('data-id',customer_id);
        $('#application').attr('data-zone',zone_id);
        $('#application').attr('data-book',book_id);

        $.fancybox.close();
    });

    $('body').on('click','.delete',function(){
        $(this).closest('tr').get(0).remove();
    });

    //save meter reading
    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();
      
        $('.contents tr').each(function(i,val){
            var obj = {
                account_no : $(val).find('td:eq(0)').text(),
                customer_id : $(val).find('td:eq(1)').attr('data-id'),
                zone_id : $(val).find('td:eq(1)').attr('data-zone'),
                book_id : $(val).find('td:eq(1)').attr('data-book'),
                initial_reading : $(val).find('td:eq(2)').text(),
                bill_amount : $(val).find('td:eq(3)').text()
            }
            data.push(obj);
        });

        if(data.length > 0){
            $post = {
                data : JSON.stringify(data),
                trans_date : $('#trans_date').val()
            }

            $.fancybox.showLoading();
            $.post('<?php echo site_url('index.php/billing/save_initial');?>',$post,function(response){
                if($.trim(response) == '1'){
                    $.fancybox.hideLoading();
                    alert('Successfully Save');
                    $('#save').addClass('disabled');
                    $('#save').html('Successfully Saved');
                    window.location.href = "<?php echo site_url('index.php/home');?>";             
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
        }else{
            alert('Table Empty!');
            return false;
        } 
    });
});

function clear(){
    $('#account_no').val('');
    $('#reference_no').val('');
    $('#meter_no').val('');
    $('#application').val('');
    $('#special_discount').val('');
    $('#discount_amount').val('');
    $('#rebates').val('');
    $('#advance_amount').val('');
    $('#promissory').val('');
    $('#arrear').val('');
    $('#prev_rdg').val('');
    $('#cur_rdg').val('');
    $('#usage').val(0);
    $('#bill_amount').val(round2Fixed(0));
    $('#total_amount').val(round2Fixed(0));
}

function ref_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byznacctno");?>',{search: search },function(json){
        if(json != null){
            clear();
            $('#account_no').val(json['account_no']);
            $('#reference_no').val(json['acct_no']);
            $('#meter_no').val(json['mtr_no']);
            $('#application').val(json['applicant']);
            $('#application').attr('data-id',json['id']);
            $('#application').attr('data-zone',json['zone_id']);
            $('#application').attr('data-book',json['book_id']);
            $('#application').attr('data-senior',json['is_senior_citizen']);
            $('#application').attr('data-pwd',json['is_pwd']);
            $('#application').attr('data-rate',json['rate_id']);
            $('#application').attr('data-size',json['rate']);
            $('#advance_amount').val(json['advance']);

            // if(parseFloat(data.advance) > 0){
            //     $('#application').attr('data-advance','YES');
            // }else{
            //     $('#application').attr('data-advance','NO');
            // }

            if(json['is_senior_citizen'] == 'YES'){
                $('#special_discount').val('SC');
            }

            if(json['is_pwd'] == 'YES'){
                $('#special_discount').val('PWD');
            }

            $('#cur_rdg').val("");
            $('#usage').val("");

            $get = {
                customer_code : json['id'],
                date : $('#trans_date').val()
            }

            $.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',$get,function(json){
                var curr_yr = (json['curr_yr'] == null)? 0:json['curr_yr'];
                var prev_yr = (json['prev_yr'] == null)? 0:json['prev_yr'];
                var arrear = parseFloat(curr_yr) + parseFloat(prev_yr);


                if(json['current_reading'] == null){
                    $('#prev_rdg').val(json['init_rdg']);
                }else{
                    $('#prev_rdg').val(json['current_reading']);
                }
                rate_id = json['rate_id'];
                rate = json['rate'];

                $('#cur_rdg').val('0').focus().select();
                $('#usage').val('0');
                $('#arrear').val(comma(round2Fixed(arrear)));
                $('#arrear').attr('data-curryr',round2Fixed(curr_yr));
                $('#arrear').attr('data-prevyr',round2Fixed(prev_yr));
                $('#promissory').val(comma(round2Fixed(json['promissory'])));
            }); 
        }else{
            alert('Customer Not Found.');
        }
    });
    $('#search').val("");
    $('#total_amount_paid').val('');
    $('#total_amount_paid').focus(); 
}

function account_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byaccountno");?>',{search: search },function(json){
        if(json != null){
            clear();
            $('#account_no').val(json['account_no']);
            $('#reference_no').val(json['acct_no']);
            $('#meter_no').val(json['mtr_no']);
            $('#application').val(json['applicant']);
            $('#application').attr('data-id',json['id']);
            $('#application').attr('data-zone',json['zone_id']);
            $('#application').attr('data-book',json['book_id']);
            $('#application').attr('data-senior',json['is_senior_citizen']);
            $('#application').attr('data-pwd',json['is_pwd']);
            $('#application').attr('data-rate',json['rate_id']);
            $('#application').attr('data-size',json['rate']);
            $('#advance_amount').val(json['advance']);

            // if(parseFloat(data.advance) > 0){
            //     $('#application').attr('data-advance','YES');
            // }else{
            //     $('#application').attr('data-advance','NO');
            // }

            if(json['is_senior_citizen'] == 'YES'){
                $('#special_discount').val('SC');
            }

            if(json['is_pwd'] == 'YES'){
                $('#special_discount').val('PWD');
            }

            $('#cur_rdg').val("");
            $('#usage').val("");

            $get = {
                customer_code : json['id'],
                date : $('#trans_date').val()
            }

            $.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',$get,function(json){
                var curr_yr = (json['curr_yr'] == null)? 0:json['curr_yr'];
                var prev_yr = (json['prev_yr'] == null)? 0:json['prev_yr'];
                var arrear = parseFloat(curr_yr) + parseFloat(prev_yr);


                if(json['current_reading'] == null){
                    $('#prev_rdg').val(json['init_rdg']);
                }else{
                    $('#prev_rdg').val(json['current_reading']);
                }
                rate_id = json['rate_id'];
                rate = json['rate'];

                $('#cur_rdg').val('0').focus().select();
                $('#usage').val('0');
                $('#arrear').val(comma(round2Fixed(arrear)));
                $('#arrear').attr('data-curryr',round2Fixed(curr_yr));
                $('#arrear').attr('data-prevyr',round2Fixed(prev_yr));
                $('#promissory').val(comma(round2Fixed(json['promissory'])));
            }); 
        }else{
            alert('Customer Not Found.');
        }
    });  
    $('#search').val("");
    $('#total_amount_paid').val('');
    $('#total_amount_paid').focus();
}
</script>