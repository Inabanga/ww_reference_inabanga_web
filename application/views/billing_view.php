<?php echo $this->load->view('home_view');?>

  	<div class="row">
        <h1 style="font-weight:bold;font-size:14px;color:red;">Note: Please press Enter Key after inputing the Current Reading!</h1>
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
                                            <option value="account_no" selected="selected">Account No</option>
                                            <!-- <option value="account_name">Account Name</option> -->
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

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Special Discount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="special_discount" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">SC/PWD Discount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="discount_amount" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Rebates (Advance)</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="rebates" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Advance</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="advance_amount" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Promissory</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="promissory" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Arrear</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="arrear" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Previous Reading</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="prev_rdg" class="form-control col-md-7 col-xs-12" value="0.00" style="width:350px;">
                                    </div>
                                </div>
                                
                                <div class="form-group">
                                   <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Current Reading</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="cur_rdg" class="form-control col-md-7 col-xs-12" value="0.00" style="width:350px;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Usage</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="usage" class="form-control col-md-7 col-xs-12" value="0.00" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Bill Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="bill_amount" class="form-control col-md-7 col-xs-12" value="0.00" style="width:350px;" disabled="disabled">
                                    </div>
                                </div><hr>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Total Bill Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="total_amount" class="form-control col-md-7 col-xs-12" value="0.00" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>
                                 <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Trans Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="trans_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y');?>" style="width:350px;">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span id="save" class="btn btn-round btn-primary pointer" disabled="disabled">Save</span>
                                        <span id="update" class="btn btn-round btn-primary pointer" style="display:none;">Update</span>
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
            $('#total_amount_paid').focus();        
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

                $('#cur_rdg').val("");
                $('#usage').val("");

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

                $('#cur_rdg').val("");
                $('#usage').val("");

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

    /*$("#application").on('change',function(){
        $('#cur_rdg').val("");
        $('#usage').val("");
        
        var id = this.value;
        
        $.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',{customer_code: id },function(json){
            var customer_id = json['id'];
            var acct_no = json['acct_no'];
            $("#acct_no").val(json['acct_no']);

            if(json['current_reading'] == null){
                $('#prev_rdg').val(json['init_rdg']);
            }else{
                $('#prev_rdg').val(json['current_reading']);
            }
            rate_id = json['rate_id'];

            $('#cur_rdg').val('0').focus().select();
            $('#usage').val('0');
        });
    });*/

    $('#cur_rdg').on('keypress',function(e){
        var code = e.keyCode || e.which;    

        if(code == '13'){
            var current = $('#cur_rdg').val();
            var previous = $('#prev_rdg').val();
            var is_senior = $('#application').attr('data-senior');
            var is_pwd = $('#application').attr('data-pwd');
            if(parseFloat(current) < parseFloat(previous)){
                alert("Current Reading should be equal or greater than the Previous Reading!");
                $('#cur_rdg').focus().select();
                $('#save').attr('disabled','disabled');
            }else{
                var usage =  $('#cur_rdg').val() - $('#prev_rdg').val();
                var arrears = $('#arrear').val().replace(',','');
                var promissory = $('#promissory').val();
                var rate_id = $('#application').attr('data-rate');
                var rate = $('#application').attr('data-size');
                $('#usage').val(usage);

                $.getJSON('<?php echo site_url('index.php/billing/get_classification')?>',{ class_code : rate_id },function(json){

                    $.getJSON('<?php echo site_url("index.php/billing/get_rate");?>',{rate_id: json['id'], rate: rate },function(json){
                        //computation of bill amount 
                        var minimum_charge = parseFloat(json['minimum_charge']);
                        var rate_interval = parseFloat(json['rate_interval']);
                        var advance = $('#advance_amount').val();
                        var comCharge1120 = 0;
                        var comCharge2130 = 0;
                        var comCharge3140 = 0;
                        var comCharge41up = 0;
                        var totalPayment = 0;
                        var daysbracket = 0;
                        var totalDiscount = 0
                        var rebates = 0;

                        daysbracket = usage/10;

                        /*if (daysbracket >=0 && daysbracket < 1){
                            totalPayment = json['minimum_charge'];
                            totalPayment = usage * json['minimum_charge'];
                        }
                        else if(daysbracket >= 1 && daysbracket < 2){
                           comCharge1120 = (usage - 10)  * json['commodity_charge1120'];
                           totalPayment = comCharge1120 + minimum_charge;
                        }
                        else if (daysbracket >= 2 && daysbracket < 3) {
                            comCharge1120 = json['commodity_charge1120'] * 10;
                            comCharge2130 = (usage - 20) *json['commodity_charge2130'];
                            totalPayment = comCharge1120 + comCharge2130 + minimum_charge;
                        }
                        else if (daysbracket >=3 && daysbracket < 4){
                            comCharge1120 = json['commodity_charge1120'] * 10;
                            comCharge2130 = json['commodity_charge2130'] * 10;
                            comCharge3140 = (usage - 30) * json['commodity_charge3140'];
                            totalPayment = comCharge1120 + comCharge3140 + comCharge2130 + minimum_charge;
                        }
                         else if (daysbracket >=4 ){
                            comCharge1120 = json['commodity_charge1120'] * 10;
                            comCharge2130 = json['commodity_charge2130'] * 10;
                            comCharge3140 = json['commodity_charge3140'] * 10;
                            comCharge41up = (usage - 40) * json['commodity_charge41up'];
                            totalPayment = comCharge1120 + comCharge2130 + comCharge3140 + comCharge41up +  minimum_charge;
                        }*/

                        //new rate but not implemented
                        // if(usage >= 0 && usage <= 10){
                        //     totalPayment = json['minimum_charge'];
                        // }else if(usage >= 11 && usage <= 20){
                        //     totalPayment = usage * json['commodity_charge1120'];
                        // }else if(usage >= 21 && usage <= 30){
                        //     totalPayment = usage * json['commodity_charge2130'];
                        // }else if(usage >= 31){
                        //     totalPayment = usage * json['commodity_charge3140'];
                        // }

                        //old rate
                        /*if(usage >= 0 && usage <= 5){
                            totalPayment = json['minimum_charge'];
                        }else if(usage >= 6 && usage <= 15){
                            totalPayment = usage * json['commodity_charge1120'];
                        }else if(usage >= 16 && usage <= 25){
                            totalPayment = usage * json['commodity_charge2130'];
                        }else if(usage >= 26 && usage <= 35){
                            totalPayment = usage * json['commodity_charge3140'];
                        }else if(usage >= 36 && usage <= 50){
                            totalPayment = usage * json['commodity_charge41up'];
                        }else if(usage >= 51){
                            totalPayment = usage * json['commodity_chargeabove'];
                        }*/ 
                        
                        //inabanga rate
                        // if(usage >= 0 && usage <= 5){
                        //     totalPayment = parseFloat(minimum_charge);
                        // }else if(usage >= 6){
                        //     var cnt = 1;
                        //     var temp = usage;
                        //     var interval = 1;
                        //     for(usage = 6; usage < 500; usage++){
                        //         if(parseFloat(usage) == parseFloat(temp)){
                        //             interval = cnt;
                        //         }
                        //         cnt++;
                        //     }
                        //     totalPayment = parseFloat(minimum_charge) + (parseFloat(rate_interval) * parseFloat(interval));
                        // }

                        const MINIMUM_CUBIC_USAGE = 5;
                        if(usage >= 0 && usage <= MINIMUM_CUBIC_USAGE){
                            totalPayment = parseFloat(minimum_charge);
                        }else{
                            totalPayment = (parseFloat(usage) - MINIMUM_CUBIC_USAGE) * parseFloat(rate_interval) + parseFloat(minimum_charge);
                        }

                        $('#bill_amount').attr('data-billamount',round2Fixed(totalPayment));

                        /*if(parseFloat(usage) < 31 && parseFloat(usage) > 1){*/
                            if(is_senior == 'YES' || is_pwd == 'YES'){
                                totalDiscount = parseFloat(totalPayment) * (5/100);
                                totalPayment = parseFloat(totalPayment) -  parseFloat(round2Fixed(totalDiscount));
                            }
                        /*}*/


                        if(advance >= totalPayment){
                            rebates = round2Fixed(totalPayment * 0.05);
                            $('#application').attr('data-advance','YES');
                        }else{
                            $('#application').attr('data-advance','NO');
                        }

                        $('#rebates').val(rebates);
                        $('#bill_amount').val(comma(round2Fixed(totalPayment)));

                        totalPayment = parseFloat(totalPayment) - parseFloat(rebates);
                        totalPayment = parseFloat(totalPayment) - parseFloat(advance);
                        totalPayment = parseFloat(totalPayment) + (parseFloat(arrears) + parseFloat(promissory));
                        $('#total_amount').val(comma(round2Fixed(totalPayment)));
                        $('#discount_amount').val(comma(round2Fixed(totalDiscount)));

                        // $.getJSON("<?php echo site_url('index.php/billing/get_advance');?>",{customer_id:$('#application').attr('data-id')},function(json){
                        //     var bill_amount = $('#bill_amount').val();
                        //     var advance = json;   
                        //     var rebates = 0;

                        //     bill_amount = bill_amount.replace(',','');

                        //     if(advance >= bill_amount){
                        //         rebates = bill_amount
                        //     }

                        //     bill_amount = parseFloat(bill_amount) - parseFloat(advance);

                        //     if(isNaN(bill_amount)){alert('not number');}

                        //     $('#total_amount').val(comma(round2Fixed(bill_amount)));
                        // });
                    });
                });
                
                $('#cur_rdg').focus().select();
                $('#save').removeAttr('disabled');
            }
            
        }
          
     });

    //save meter reading
    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var bill_amount = $('#bill_amount').val();

        if(parseFloat(bill_amount) == 0){
            alert('Bill Amount is zero! Please check your Current Reading!');
            return false;
        }

        $.getJSON('<?php echo site_url('index.php/billing/check_schedule')?>',{datenow : $('#trans_date').val()},function(json){
            if(json == 0){
                alert('Setup Schedule is empty for this month! Please create schedules!');
                return false;
            }else{
                var is_sc = ($('#special_discount').val() == 'SC')? 'YES':'NO';
                var is_pwd = ($('#special_discount').val() == 'PWD')? 'YES':'NO';

                $post = {
                    trans_date : $('#trans_date').val(),
                    customer_id : $('#application').attr('data-id'),
                    prev_rdg : $('#prev_rdg').val(),
                    cur_rdg : $('#cur_rdg').val(),
                    usage : $('#usage').val(),
                    bill_amount : $('#bill_amount').val(),
                    reading_status: "READ",
                    posted : "UNPOSTED",
                    zone_id : $('#application').attr('data-zone'),
                    book_id : $('#application').attr('data-book'),
                    is_senior_citizen : is_sc,
                    is_pwd : is_pwd,
                    orig_bill_amount : $('#bill_amount').attr('data-billamount'),
                    advance : $('#application').attr('data-advance'),
                    discount_amount : $('#discount_amount').val(),
                    acct_no : $('#reference_no').val(),
                    curr_yr : $('#arrear').attr('data-curryr'),
                    prev_yr : $('#arrear').attr('data-prevyr'),
                    advance_amount : $('#advance_amount').val(),
                    rebates : $('#rebates').val()
                }

                $('#save').attr('disabled','disabled');

                $.fancybox.showLoading();
                $.post('<?php echo site_url('index.php/billing/save');?>',$post,function(response){
                    if($.trim(response) == '1'){
                        $.fancybox.hideLoading();
                        alert('Successfully Save');
                        $('#save').addClass('disabled');
                        $('#save').html('Successfully Saved');
                        location.reload(true);
                        //window.location.href = "<?php echo site_url('index.php/home/billing_list');?>";             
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
            }
        });
           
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