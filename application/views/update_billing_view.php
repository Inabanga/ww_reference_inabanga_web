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
                            <?php if(count($billing) > 0) {
                                    foreach ($billing as $row) { 
                            ?>
                                    
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No.</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="account_no" class="form-control col-md-7 col-xs-12" value="<?php echo $row['account_no'];?>" style="width:350px;" disabled="disabled" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference No.</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="reference_no" class="form-control col-md-7 col-xs-12" value="<?php echo $row['ref_no'];?>" style="width:350px;" disabled="disabled" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter No.</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="meter_no" class="form-control col-md-7 col-xs-12" value="<?php echo $row['meter_no'];?>" style="width:350px;" disabled="disabled" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text"  id="application" class="form-control col-md-7 col-xs-12" value="<?php echo $row['customer_name'];?>" style="width:350px;" disabled="disabled" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Special Discount</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <?php 
                                                    $special_disc = ($row['is_sc'] == 'YES')? 'SC':'';
                                                    $special_disc = ($row['is_pwd'] == 'YES')? 'PWD':'';
                                                ?>
                                                <input type="text" id="special_discount" class="form-control col-md-7 col-xs-12" value="<?php echo $special_disc;?>" style="width:350px;" disabled="disabled">
                                            </div>
                                        </div>

                                         <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">SC/PWD Discount</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="discount_amount" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Promissory</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="promissory" class="form-control col-md-7 col-xs-12" value="<?php echo number_format($row['promissory'],2);?>" style="width:350px;" disabled="disabled">
                                            </div>
                                        </div>

                                        <div class="form-group" style="display:none;">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Arrear</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="arrear" class="form-control col-md-7 col-xs-12" value="<?php echo number_format($row['arrear'],2)?>" style="width:350px;" disabled="disabled">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Previous Reading</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="prev_rdg" class="form-control col-md-7 col-xs-12" value="<?php echo $row['prev_reading'];?>" style="width:350px;">
                                            </div>
                                        </div>
                                        
                                        <div class="form-group">
                                           <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Current Reading</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="cur_rdg" class="form-control col-md-7 col-xs-12" value="<?php echo $row['cur_reading'];?>" style="width:350px;">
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
                                                <input type="text" id="bill_amount" class="form-control col-md-7 col-xs-12" value="0.00" style="width:350px;">
                                            </div>
                                        </div>
                                         <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Trans Date</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="trans_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y');?>" disabled="disabled" style="width:350px;">
                                            </div>
                                        </div>
                                        <input type="hidden" id="rate" value="<?php echo $row['rate'];?>">
                                        <input type="hidden" id="rate_id" value="<?php echo $row['rate_id'];?>">
                                        <input type="hidden" id="id" value="<?php echo $row['id'];?>">
                                        <input type="hidden" id="is_sc" value="<?php echo $row['is_sc'];?>">
                                        <input type="hidden" id="is_pwd" value="<?php echo $row['is_pwd'];?>">
                                        <input type="hidden" id="posted" value="<?php echo $row['posted'];?>">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <span id="update" class="btn btn-round btn-primary pointer" disabled='disabled'>Update</span>
                                            </div>
                                        </div>
                                    </div>
                            <?php   }
                                  }
                            ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#cur_rdg').focus();

    $('#cur_rdg').on('keypress',function(e){
        var code = e.keyCode || e.which;    

        if(code == '13'){
            var current = $('#cur_rdg').val();
            var previous = $('#prev_rdg').val();
            var is_senior = $('#is_sc').val();
            var is_pwd = $('#is_pwd').val();
            var rate_id = $('#rate_id').val();
            var rate = $('#rate').val();
            var arrears = $('#arrear').val().replace(',','');
            var promissory = $('#promissory').val();

            if(parseFloat(current) < parseFloat(previous)){
                alert("Current Reading should be equal or greater than the Previous Reading!");
                $('#cur_rdg').focus().select();
                $('#update').attr('disabled','disabled');
            }else{
                var usage =  $('#cur_rdg').val() - $('#prev_rdg').val();
                $('#usage').val(usage);
                $.getJSON('<?php echo site_url('index.php/billing/get_classification')?>',{ class_code : rate_id },function(json){

                    $.getJSON('<?php echo site_url("index.php/billing/get_rate");?>',{rate_id: json['id'], rate: rate },function(json){
                    
                        var minimum_charge = parseFloat(json['minimum_charge']);
                        var rate_interval = parseFloat(json['rate_interval']);
                        var comCharge1120 = 0;
                        var comCharge2130 = 0;
                        var comCharge3140 = 0;
                        var comCharge41up = 0;
                        var totalPayment = 0;
                        var daysbracket = 0;
                        var totalDiscount = 0;

                        daysbracket = usage/10;

                        /*if (daysbracket >=0 && daysbracket < 1){
                            totalPayment = json['minimum_charge'];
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
                        
                        totalPayment =parseFloat(totalPayment);

                        /*if(parseFloat(usage) < 31 && parseFloat(usage) > 1){*/
                            /*if(is_senior == 'YES' || is_pwd == 'YES'){
                                totalDiscount = parseFloat(totalPayment) * (5/100);
                                totalPayment = parseFloat(totalPayment) -  parseFloat(round2Fixed(totalDiscount));
                            }*/
                        /*}*/

                        $('#bill_amount').val(round2Fixed(totalPayment));
                        $('#bill_amount').attr('data-billamount',round2Fixed(totalPayment));
                        $('#discount_amount').val(round2Fixed(totalDiscount));

                        $.getJSON("<?php echo site_url('index.php/billing/get_advance');?>",{customer_id:$('#application').attr('data-id')},function(json){
                            var bill_amount = $('#bill_amount').val();
                            var advance = (json != null)? json:0;   
                            
                            bill_amount = bill_amount.replace(',','');

                            bill_amount = parseFloat(bill_amount) - parseFloat(advance);

                            $('#bill_amount').val(comma(round2Fixed(bill_amount)));
                        });
                    });
                });

                
                $('#cur_rdg').focus().select();
                $('#update').removeAttr('disabled');
            }
            
        }
          
     });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var bill_amount = $('#bill_amount').val();

        /*if(parseFloat(bill_amount) == 0){
            alert('Bill Amount is zero! Please check your Current Reading!');
            return false;
        }*/

        $.getJSON('<?php echo site_url('index.php/billing/check_schedule')?>',{datenow : $('#trans_date').val()},function(json){
            if(json == 0){
                alert('Setup Schedule is empty for this month! Please create schedules!');
                return false;
            }
        });

        $post = {
            id : $('#id').val(),
            prev_rdg : $('#prev_rdg').val(),
            cur_rdg : $('#cur_rdg').val(),
            usage : $('#usage').val(),
            bill_amount : $('#bill_amount').val(),
            orig_bill_amount : $('#bill_amount').attr('data-billamount'),
            posted : $('#posted').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/update_billing');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Successfully Save');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');
                window.location.href = "<?php echo site_url('index.php/home/billing_list');?>";             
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