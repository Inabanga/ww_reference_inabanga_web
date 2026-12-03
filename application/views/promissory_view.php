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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Staggard</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="staggard" style="width:300px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($staggard) > 0){
                                                    foreach($staggard as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>"><?php echo $row['staggard_name']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Filter</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="filter" class="select2" style="width:350px;">
                                            <option value="reference_no">Reference No</option>
                                            <option value="account_no">Account No</option>
                                            <option value="account_name">Account Name</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Search</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="search" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                                <!-- <div class="form-group">
                                    <input type="text" id="acct_no" class="col-md-7 col-xs-12" value="" style="width:700px;">
                                </div> -->

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="account_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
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
                                        <!-- <select id="application" style="width:300px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($application) > 0){
                                                    foreach($application as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>"><?php echo $row['applicant'].' ('.$row['acct_no'].') {'.$row['status'].'}'; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select> -->
                                        <input type="text"  id="application" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Billing</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="billing" style="width:300px;">
                                            <option value="0"> - Select - </option>
                                            
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Promissory:</label>
                                    <table class="table table-responsive table-striped table-bordered prom_table">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;"></th>
                                                <th style="text-align:center;">TRANS NO</th>
                                                <th style="text-align:center;">TRANS DATE</th>
                                                <th style="text-align:center;">AMORTIZATION</th>
                                            </tr>
                                        </thead>
                                        <tbody id="prom_list">

                                        </tbody>
                                    </table>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Trans Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="trans_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y');?>" style="width:300px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="amount" class="form-control col-md-7 col-xs-12" value="0.00" style="width:300px;" >
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Terms</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="terms" class="form-control col-md-7 col-xs-12" value="0.00" style="width:300px;" >
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span id="generate" class="btn btn-round btn-primary pointer">Generate</span>
                                        <span id="update" class="btn btn-round btn-primary pointer" style="display:none;">Update</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <table class="table table-responsive table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;"></th>
                                                <th style="text-align:center;">TRANS NO</th>
                                                <th style="text-align:center;">TRANS DATE</th>
                                                <th style="text-align:center;">AMOUNT</th>
                                                <th style="text-align:center;">BALANCE</th>
                                            </tr>
                                        </thead>
                                        <tbody id="bill_list">

                                        </tbody>
                                    </table>

                                    <span id="save" class="btn btn-round btn-primary pointer disabled">Save</span>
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
    var amount_for_advance = 0;
    $('#filter').select2();
    /*$('#application').select2();*/
    $('#billing').select2();
    $('#staggard').select2();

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
            $('#amount').focus();        
        }
    });

    $('body').on('click','.customer',function(){
        var bool = confirm('Are you sure to select this customer?');

        if(!bool){
            return false;
        }

        var customer_id = $(this).attr('data-id');
        var customer_name = $(this).attr('data-customer');
        var account_no = $(this).attr('data-accountno');
        var meter_no = $(this).attr('data-meterno');
        var reference_no = $(this).attr('data-referenceno');
        var address = $(this).attr('data-address');
        var zone = $(this).attr('data-zone');
        var book = $(this).attr('data-book');
        var senior = $(this).attr('data-senior');
        var pwd = $(this).attr('data-pwd');
        var mode = $(this).attr('data-mode');

        $('#account_no').val(account_no);
        $('#meter_no').val(meter_no);
        $('#application').val(customer_name);
        $('#application').attr('data-id',customer_id);
        $('#application').attr('data-zone',zone);
        $('#application').attr('data-book',book);
        $('#application').attr('data-senior',senior);
        $('#application').attr('data-pwd',pwd);
        $('#application').attr('data-refno',reference_no);
        
        var staggard = $('#staggard option:selected').text();

        if(staggard == 'BILLING'){
            $.getJSON('<?php echo site_url("index.php/promissory/get_bills");?>',{id:customer_id},function(json){
                $('#billing option:gt(0)').remove();
                $('#billing option:first').val('0');
                $('#billing option:first').text(' - Select - ');
                for(var i = 0; i < json.length; i++){
                    $('<option/>').attr('value',json[i]['trans_id']).attr('data-balance',json[i]['trans_balance']).text(json[i]['trans_no']+' ('+json[i]['trans_date']+') {'+comma(round2Fixed(json[i]['trans_balance']))+'}').appendTo($('#billing'));
                }
            });
        }else if(staggard == 'PROMISSORY'){
            $.getJSON('<?php echo site_url("index.php/promissory/get_promissory");?>',{id:id},function(json){
                $('#prom_list').empty();
                for(var i = 0; i < json.length; i++){

                    var newrow = '<tr><td style="float:right;"><input type="checkbox" class="promd" data-id="'+json[i]['id']+'" data-transid="'+json[i]['trans_id']+'" data-transdate="'+json[i]['trans_date']+'" /></td><td class="text-center">'+json[i]['trans_no']+'</td><td class="text-center">'+json[i]['trans_date']+'</td><td class="text-right">'+comma(round2Fixed(json[i]['amort']))+'</td></tr>';
                    $('#prom_list').append(newrow);
                }
            });
        }

        $.fancybox.close();
        $('#search').val("");
        $('#amount').val('');
        $('#amount').focus();
    });

    $('#billing').on('change',function(){
        var balance = $('#billing option:selected').attr('data-balance');
        
        balance = balance.replace(',','');

        $('#amount').val(comma(round2Fixed(balance)));    
    });

    $('#amount,#terms').on('keypress',function(e){
         var code = e.keyCode || e.which;

        if(code == '13'){
            var terms = $('#terms').val();
            var amount = $('#amount').val();
            var trans_date = $('#trans_date').val();

            terms = terms.replace(',','');
            amount = amount.replace(',','');

            if(parseFloat(terms) == 0){
                alert('Terms is zero! Please input again!');
                $('#terms').focus().select2();
                return false;
            }

            if(parseFloat(amount) == 0){
                alert('Amount is zero! Please input again!');
                $('#amount').focus().select2();
                return false;
            }
        }
     });

    $('#generate').on('click',function(){
        var terms = $('#terms').val();
        var amount = $('#amount').val();
        var customer_id = $('#application').attr('data-id');
        var staggard = $('#staggard option:selected').val();

        terms = terms.replace(',','');
        amount = amount.replace(',','');

        if(parseFloat(terms) == 0){
            alert('Terms is zero! Please input again!');
            $('#terms').focus().select2();
            return false;
        }

        if(parseFloat(amount) == 0){
            alert('Amount is zero! Please input again!');
            $('#amount').focus().select2();
            return false;
        }

        if(customer_id == 0){
            alert('Customer is empty! Please select Customer!');
            return false;
        }

        if(staggard == 0){
            alert('Staggard is empty! Please select Staggard Type!');
            return false;
        }

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            trans_date : $('#trans_date').val(),
            customer_id : $('#application').attr('data-id'),
            billing_id : $('#billing option:selected').val(),
            amount : $('#amount').val(),
            terms : $('#terms').val(),
            staggard : $('#staggard option:selected').text()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/promissory/generate');?>',$post,function(response){
            $.fancybox.hideLoading();
            alert('Successfully Generated');
            $('#generate').addClass('disabled');
            $('#generate').html('Successfully Generated');
            $.post('<?php echo site_url('index.php/promissory/get_details_id');?>',{id:response},function(res){
                $('#bill_list').html(res);
                $('#save').removeClass('disabled');
            });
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

    $('#save').on('click',function(){
        var terms = $('#terms').val();
        var amount = $('#amount').val();
        var customer_id = $('#application').attr('data-id');
        var staggard = $('#staggard option:selected').val();

        terms = terms.replace(',','');
        amount = amount.replace(',','');

        if(parseFloat(terms) == 0){
            alert('Terms is zero! Please input again!');
            $('#terms').focus().select2();
            return false;
        }

        if(parseFloat(amount) == 0){
            alert('Amount is zero! Please input again!');
            $('#amount').focus().select2();
            return false;
        }

        if(customer_id == 0){
            alert('Customer is empty! Please select Customer!');
            return false;
        }

        if(staggard == 0){
            alert('Staggard is empty! Please select Staggard Type!');
            return false;
        }

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();

        $('.promd:checked').each(function(i,val){
            var obj = {
                id : $(val).closest('tr').find('.promd').attr('data-id'),
                trans_id : $(val).closest('tr').find('.promd').attr('data-transid'),
                trans_date : $(val).closest('tr').find('.promd').attr('data-transdate')
            }
            data.push(obj);
        });

        $post = {
            id : $('#bill_list tr').closest('tr').find('td:eq(0)').attr('data-id'),
            trans_date : $('#trans_date').val(),
            customer_id : $('#application').attr('data-id'),
            customer_name : $('#application').val(),
            billing_id : $('#billing option:selected').val(),
            amount : $('#amount').val(),
            terms : $('#terms').val(),
            staggard : $('#staggard option:selected').text(),
            acct_no : $('#application').attr('data-refno'),
            data : JSON.stringify(data),
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/promissory/save');?>',$post,function(response){
            $.fancybox.hideLoading();
            alert('Successfully Save');
            window.location.href = "<?php echo site_url('index.php/home/promissory_list');?>";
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

function ref_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byznacctno");?>',{search: search },function(json){
        if(json != null){
            $('#account_no').val(json['account_no']);
            $('#meter_no').val(json['mtr_no']);
            $('#application').val(json['applicant']);
            $('#application').attr('data-id',json['id']);
            $('#application').attr('data-zone',json['zone_id']);
            $('#application').attr('data-book',json['book_id']);
            $('#application').attr('data-senior',json['is_senior_citizen']);
            $('#application').attr('data-pwd',json['is_pwd']);
            $('#application').attr('data-refno',json['acct_no']);
            
            var id = json['id'];
            var staggard = $('#staggard option:selected').text();

            if(staggard == 'BILLING'){
                $.getJSON('<?php echo site_url("index.php/promissory/get_bills");?>',{id:id},function(json){
                    $('#billing option:gt(0)').remove();
                    $('#billing option:first').val('0');
                    $('#billing option:first').text(' - Select - ');
                    for(var i = 0; i < json.length; i++){
                        $('<option/>').attr('value',json[i]['trans_id']).attr('data-balance',json[i]['trans_balance']).text(json[i]['trans_no']+' ('+json[i]['trans_date']+') {'+comma(round2Fixed(json[i]['trans_balance']))+'}').appendTo($('#billing'));
                    }
                });
            }else if(staggard == 'PROMISSORY'){
                $.getJSON('<?php echo site_url("index.php/promissory/get_promissory");?>',{id:id},function(json){
                    $('#prom_list').empty();
                    for(var i = 0; i < json.length; i++){

                        var newrow = '<tr><td style="float:right;"><input type="checkbox" class="promd" data-id="'+json[i]['id']+'" data-transid="'+json[i]['trans_id']+'" data-transdate="'+json[i]['trans_date']+'" /></td><td class="text-center">'+json[i]['trans_no']+'</td><td class="text-center">'+json[i]['trans_date']+'</td><td class="text-right">'+comma(round2Fixed(json[i]['amort']))+'</td></tr>';
                        $('#prom_list').append(newrow);
                    }
                });
            }
        }else{
            alert('Customer Not Found.');
        }
    });
    $('#search').val("");
    $('#amount').val('');
    $('#amount').focus();
}

function account_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byaccountno");?>',{search: search },function(json){
        if(json != null){
            $('#account_no').val(json['account_no']);
            $('#meter_no').val(json['mtr_no']);
            $('#application').val(json['applicant']);
            $('#application').attr('data-id',json['id']);
            $('#application').attr('data-zone',json['zone_id']);
            $('#application').attr('data-book',json['book_id']);
            $('#application').attr('data-senior',json['is_senior_citizen']);
            $('#application').attr('data-pwd',json['is_pwd']);
            $('#application').attr('data-refno',json['acct_no']);
            
            var id = json['id'];
            var staggard = $('#staggard option:selected').text();

            if(staggard == 'BILLING'){
                $.getJSON('<?php echo site_url("index.php/promissory/get_bills");?>',{id:id},function(json){
                    $('#billing option:gt(0)').remove();
                    $('#billing option:first').val('0');
                    $('#billing option:first').text(' - Select - ');
                    for(var i = 0; i < json.length; i++){
                        $('<option/>').attr('value',json[i]['trans_id']).attr('data-balance',json[i]['trans_balance']).text(json[i]['trans_no']+' ('+json[i]['trans_date']+') {'+comma(round2Fixed(json[i]['trans_balance']))+'}').appendTo($('#billing'));
                    }
                });
            }else if(staggard == 'PROMISSORY'){
                $('#prom_list').empty();
                $.getJSON('<?php echo site_url("index.php/promissory/get_promissory");?>',{id:id},function(json){
                    for(var i = 0; i < json.length; i++){

                        var newrow = '<tr><td style="float:right;"><input type="checkbox" class="promd" data-id="'+json[i]['id']+'" data-transid="'+json[i]['trans_id']+'" data-transdate="'+json[i]['trans_date']+'" /></td><td class="text-center">'+json[i]['trans_no']+'</td><td class="text-center">'+json[i]['trans_date']+'</td><td class="text-right">'+comma(round2Fixed(json[i]['amort']))+'</td></tr>';
                        $('#prom_list').append(newrow);
                    }
                });
            }
        }else{
            alert('Customer Not Found.');
        }
    });
    $('#search').val("");
    $('#amount').val('');
    $('#amount').focus();
}
</script>