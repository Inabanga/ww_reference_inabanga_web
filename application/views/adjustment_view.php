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
                            <!-- <div class="form-group">
                                <input type="text" id="acct_no" class="col-md-7 col-xs-12" value=""
                                    style="width:700px;">
                            </div> -->

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="ref_no">Search</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="ref_no" class="col-md-6 col-xs-12" value=""
                                        style="width:350px;" />
                                </div>
                                <!-- <label class="control-label col-md-2 col-sm-2 col-xs-12" for="ref_no">Search</label>
                                <input type="text" id="ref_no" class="col-md-6 col-xs-12" value=""
                                    style="margin-left:100px; width:300px;"> -->
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No.</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="account_no" class="form-control col-md-7 col-xs-12" value=""
                                        style="width:350px;" disabled="disabled" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference No.</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="reference_no" class="form-control col-md-7 col-xs-12"
                                        value="" style="width:350px;" disabled="disabled" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter No.</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="meter_no" class="form-control col-md-7 col-xs-12" value=""
                                        style="width:350px;" disabled="disabled" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="application" class="form-control col-md-7 col-xs-12" value=""
                                        style="width:350px;" disabled="disabled" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Bill No</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="bill_no" style="width:300px;">
                                        <option value="0"> - Select - </option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Bill Date</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="bill_date" class="form-control col-md-7 col-xs-12" value=""
                                        style="width:300px;" readonly="readonly">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Bill Usage</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="bill_usage" class="form-control col-md-7 col-xs-12" value="0"
                                        style="width:300px;" readonly="readonly">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Bill Amount</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="bill_amount" class="form-control col-md-7 col-xs-12"
                                        value="0.00" style="width:300px;" readonly="readonly">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Bill Discount</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="bill_discount" class="form-control col-md-7 col-xs-12"
                                        value="0.00" style="width:300px;" readonly="readonly">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Trans Date</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="trans_date" class="form-control col-md-7 col-xs-12"
                                        value="<?php echo date('m/d/Y');?>" style="width:300px;">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Previous Reading</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="previous_reading" class="form-control col-md-7 col-xs-12"
                                        value="0" style="width:300px;" readonly="readonly">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Current Reading</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="current_reading" class="form-control col-md-7 col-xs-12"
                                        value="0" style="width:300px;" readonly="readonly">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">New Reading</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input title="Press
                                    enter to calculate" type="text" id="new_reading"
                                        class="form-control col-md-7 col-xs-12" value="0" style="width:300px;">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Adjustment Usage</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="adjustment_usage" class="form-control col-md-7 col-xs-12"
                                        value="0" style="width:300px;" readonly="readonly">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">New Total Amount</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="total_amount" class="form-control col-md-7 col-xs-12"
                                        value="0.00" style="width:300px;" readonly="readonly">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <span id="save" class="btn btn-round btn-primary pointer">Save</span>
                                    <span id="update" class="btn btn-round btn-primary pointer"
                                        style="display:none;">Update</span>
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
$(document).ready(function() {

    $('#trans_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#bill_no').select2();
    $('#acct_no').focus().select();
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
            data: function(term) {
                return {
                    q: term
                };
            },
            results: function(data) {
                return {
                    results: $.map(data, function(item) {
                        return {
                            text: item.applicant,
                            slug: item.applicant,
                            id: item.id,
                            item_desc: item.applicant,
                            item_no: item.id,
                            status: item.status,
                            address: item.address,
                            account_no: item.account_no,
                            meter_no: item.mtr_no,
                            zone_id: item.zone_id,
                            book_id: item.book_id,
                            senior: item.is_senior_citizen,
                            pwd: item.is_pwd,
                            acct_no: item.acct_no,
                            rate_id: item.rate_id,
                            rate: item.rate
                        }
                    })
                };
            }
        },
        formatResult: function(object) {
            if (!object.id) {
                return object.text;
            }
            var $item = "";
            $item = $(
                '<span>' + object.text + ' <span class="label label-primary"> {METER NO:' +
                object.meter_no + '}</span>' + ' <span class="label label-success"> (' + object
                .account_no + ')</span>' + ' <span class="label label-default"> [' + object
                .status + ']</span><span class="label label-warning">' + object.acct_no +
                '</span></span>'
            );
            return $item;
        },
        formatSelection: function(object, container) {
            $("#acct_no").select2("val", "");
            var data = {
                item_desc: object.item_desc,
                item_no: object.item_no,
                status: object.status,
                address: object.address,
                account_no: object.account_no,
                meter_no: object.meter_no,
                zone_id: object.zone_id,
                book_id: object.book_id,
                senior: object.senior,
                pwd: object.pwd,
                acct_no: object.acct_no,
                rate_id: object.rate_id,
                rate: object.rate
            };

            $('#account_no').val(data.account_no);
            $('#reference_no').val(data.acct_no);
            $('#meter_no').val(data.meter_no);
            $('#application').val(data.item_desc);
            $('#application').attr('data-id', data.item_no);
            $('#application').attr('data-zone', data.zone_id);
            $('#application').attr('data-book', data.book_id);
            $('#application').attr('data-senior', data.senior);
            $('#application').attr('data-pwd', data.pwd);
            $('#application').attr('data-rate', data.rate_id);
            $('#application').attr('data-size', data.rate);

            var customer_id = data.item_no;
            $.getJSON('<?php echo site_url("index.php/adjustment/get_bills");?>', {
                id: customer_id
            }, function(json) {
                $('#bill_no option:gt(0)').remove();
                $('#bill_no option:first').val('0');
                $('#bill_no option:first').text(' - Select - ');
                for (var i = 0; i < json.length; i++) {
                    $('<option/>').attr('value', json[i]['trans_id']).attr('data-transno',
                            json[i]['trans_no']).attr('data-previous', json[i][
                            'previous_reading'
                        ]).attr('data-current', json[i]['current_reading']).attr(
                            'data-date', json[i]['trans_date']).attr('data-readingdate',
                            json[i]['reading_date']).attr('data-duedate', json[i][
                            'due_date'
                        ]).attr('data-penaltydate', json[i]['penalty_date'])
                        .attr('data-usage', json[i]['usage']).attr('data-balance', json[i][
                            'reference_amount'
                        ]).attr('data-discount', json[i]['reference_discount']).attr(
                            'data-debit', json[i]['debit']).attr('data-status', json[i][
                            'trans_status'
                        ]).text(json[i]['trans_no'] + ' (' + json[i]['trans_date'] + ') {' +
                            comma(round2Fixed(json[i]['trans_balance'])) + '}').appendTo($(
                            '#bill_no'));
                }
            });
        }
    });

    $("#acct_no").on('select2-opening', function(event) {
        $("#acct_no").select2("val", "");
    });

    $("#ref_no").select2({
        placeholder: "Name or Account No",
        allowClear: true,
        minimumInputLength: 1,
        ajax: {
            url: "<?php echo site_url('index.php/payment/get_ref_no');?>",
            dataType: 'json',
            type: "GET",
            quietMillis: 50,
            data: function(term) {
                return {
                    q: term
                };
            },
            results: function(data) {
                return {
                    results: $.map(data, function(item) {
                        return {
                            text: item.applicant,
                            slug: item.applicant,
                            id: item.id,
                            item_desc: item.applicant,
                            item_no: item.id,
                            status: item.status,
                            address: item.address,
                            account_no: item.account_no,
                            meter_no: item.mtr_no,
                            zone_id: item.zone_id,
                            book_id: item.book_id,
                            senior: item.is_senior_citizen,
                            pwd: item.is_pwd,
                            acct_no: item.acct_no,
                            rate_id: item.rate_id,
                            rate: item.rate
                        }
                    })
                };
            }
        },
        formatResult: function(object) {
            if (!object.id) {
                return object.text;
            }
            var $item = "";
            $item = $(
                '<span>' + object.text + ' <span class="label label-primary"> {METER NO:' +
                object.meter_no + '}</span>' + ' <span class="label label-success"> (' + object
                .account_no + ')</span>' + ' <span class="label label-default"> [' + object
                .status + ']</span><span class="label label-warning">' + object.acct_no +
                '</span></span>'
            );
            return $item;
        },
        formatSelection: function(object, container) {
            $("#ref_no").select2("val", "");
            var data = {
                item_desc: object.item_desc,
                item_no: object.item_no,
                status: object.status,
                address: object.address,
                account_no: object.account_no,
                meter_no: object.meter_no,
                zone_id: object.zone_id,
                book_id: object.book_id,
                senior: object.senior,
                pwd: object.pwd,
                acct_no: object.acct_no,
                rate_id: object.rate_id,
                rate: object.rate
            };

            $('#account_no').val(data.account_no);
            $('#reference_no').val(data.acct_no);
            $('#meter_no').val(data.meter_no);
            $('#application').val(data.item_desc);
            $('#application').attr('data-id', data.item_no);
            $('#application').attr('data-zone', data.zone_id);
            $('#application').attr('data-book', data.book_id);
            $('#application').attr('data-senior', data.senior);
            $('#application').attr('data-pwd', data.pwd);
            $('#application').attr('data-rate', data.rate_id);
            $('#application').attr('data-size', data.rate);

            var customer_id = data.item_no;
            $.getJSON('<?php echo site_url("index.php/adjustment/get_bills");?>', {
                id: customer_id
            }, function(json) {
                $('#bill_no option:gt(0)').remove();
                $('#bill_no option:first').val('0');
                $('#bill_no option:first').text(' - Select - ');
                for (var i = 0; i < json.length; i++) {
                    $('<option/>').attr('value', json[i]['trans_id']).attr('data-transno',
                            json[i]['trans_no']).attr('data-previous', json[i][
                            'previous_reading'
                        ]).attr('data-current', json[i]['current_reading']).attr(
                            'data-date', json[i]['trans_date']).attr('data-readingdate',
                            json[i]['reading_date']).attr('data-duedate', json[i][
                            'due_date'
                        ]).attr('data-penaltydate', json[i]['penalty_date'])
                        .attr('data-usage', json[i]['usage']).attr('data-balance', json[i][
                            'reference_amount'
                        ]).attr('data-discount', json[i]['reference_discount']).attr(
                            'data-debit', json[i]['debit']).attr('data-status', json[i][
                            'trans_status'
                        ]).text(json[i]['trans_no'] + ' (' + json[i]['trans_date'] + ') {' +
                            comma(round2Fixed(json[i]['trans_balance'])) + '}').appendTo($(
                            '#bill_no'));
                }
            });
        }
    });

    $("#ref_no").on('select2-opening', function(event) {
        $("#ref_no").select2("val", "");
    });

    $('#bill_no').on('change', function() {
        var trans_date = $('#bill_no option:selected').attr('data-date');
        var usage = $('#bill_no option:selected').attr('data-usage');
        var balance = $('#bill_no option:selected').attr('data-balance');
        var discount = $('#bill_no option:selected').attr('data-discount');
        var previous = $('#bill_no option:selected').attr('data-previous');
        var current = $('#bill_no option:selected').attr('data-current');
        var status = $('#bill_no option:selected').attr('data-status');

        if (status == 'PAID') {
            balance = $('#bill_no option:selected').attr('data-debit');
        }


        $('#bill_date').val(trans_date);
        $('#bill_usage').val(usage);
        $('#bill_amount').val((balance == null) ? '0.00' : round2Fixed(balance));
        $('#bill_discount').val((discount == null) ? '0.00' : round2Fixed(discount));
        $('#previous_reading').val((previous == null) ? '0' : previous);
        $('#current_reading').val((current == null) ? '0' : current);
    });

    $('#new_reading').on('click', function() {
        $('#new_reading').select().focus();
    });

    $('#new_reading').tooltip({
        'trigger': 'focus',
        'title': ''
    });

    $('#new_reading').on('keypress', function(e) {
        var code = e.keyCode || e.which;

        if (code == '13') {
            var previous = $('#previous_reading').val();
            var current = $('#current_reading').val();
            var new_reading = $('#new_reading').val();
            var customer = $('#application').attr('data-id');
            var rate_id = $('#application').attr('data-rate');
            var rate = $('#application').attr('data-size');
            var is_senior = $('#application').attr('data-senior');
            var is_pwd = $('#application').attr('data-pwd');
            var bill_amount = $('#bill_amount').val();
            var discount = $('#bill_discount').val();
            var usage = 0;
            var new_usage = 0;

            previous = previous.replace(',', '');
            current = current.replace(',', '');
            new_reading = new_reading.replace(',', '');
            bill_amount = bill_amount.replace(',', '');

            if (parseFloat(new_reading) < parseFloat(previous)) {
                alert("New Reading is lesser than the Previous Reading! Please input again!");
                $('#new_reading').val('0').select().focus();
                return false;
            }

            new_usage = parseFloat(new_reading) - parseFloat(current);

            $('#adjustment_usage').val(new_usage);

            usage = parseFloat(new_reading) - parseFloat(previous);

            $('#adjustment_usage').attr('data-usage', usage);

            $.getJSON('<?php echo site_url('index.php/billing/get_classification')?>', {
                class_code: rate_id
            }, function(json) {

                $.getJSON('<?php echo site_url("index.php/billing/get_rate");?>', {
                    rate_id: json['id'],
                    rate: rate
                }, function(json) {

                    var minimum_charge = parseFloat(json['minimum_charge']);
                    var comCharge1120 = 0;
                    var comCharge2130 = 0;
                    var comCharge3140 = 0;
                    var comCharge41up = 0;
                    var totalPayment = 0;
                    var daysbracket = 0;
                    var totalDiscount = 0
                    var rebates = 0;

                    daysbracket = usage / 10;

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
                    /*if(usage > 0 && usage <= 10){
                        totalPayment = usage * json['minimum_charge'];
                    }else if(usage >= 11 && usage <= 20){
                        totalPayment = usage * json['commodity_charge1120'];
                    }else if(usage >= 21 && usage <= 30){
                        totalPayment = usage * json['commodity_charge2130'];
                    }else if(usage >= 31){
                        totalPayment = usage * json['commodity_charge3140'];
                    }*/

                    if (usage > 0 && usage <= 5) {
                        totalPayment = json['minimum_charge'];
                    } else if (usage >= 6 && usage <= 15) {
                        totalPayment = usage * json['commodity_charge1120'];
                    } else if (usage >= 16 && usage <= 25) {
                        totalPayment = usage * json['commodity_charge2130'];
                    } else if (usage >= 26 && usage <= 35) {
                        totalPayment = usage * json['commodity_charge3140'];
                    } else if (usage >= 36 && usage <= 50) {
                        totalPayment = usage * json['commodity_charge41up'];
                    } else if (usage >= 51) {
                        totalPayment = usage * json['commodity_chargeabove'];
                    }


                    $('#total_amount').val(comma(round2Fixed(totalPayment)));
                });
            });
        }
    });

    $('#save').on('click', function() {
        var bool = confirm('Are you sure to Proceed?');

        if (!bool) {
            return false;
        }

        $post = {
            trans_date: $('#trans_date').val(),
            customer_id: $('#application').attr('data-id'),
            bill_id: $('#bill_no option:selected').val(),
            bill_no: $('#bill_no option:selected').attr('data-transno'),
            bill_date: $('#bill_no option:selected').attr('data-date'),
            bill_due_date: $('#bill_no option:selected').attr('data-duedate'),
            bill_reading_date: $('#bill_no option:selected').attr('data-readingdate'),
            bill_penalty_date: $('#bill_no option:selected').attr('data-penaltydate'),
            bill_usage: $('#bill_usage').val(),
            bill_amount: $('#bill_amount').val(),
            previous_reading: $('#previous_reading').val(),
            current_reading: $('#current_reading').val(),
            new_reading: $('#new_reading').val(),
            usg: $('#adjustment_usage').attr('data-usage'),
            adjustment_usage: $('#adjustment_usage').val(),
            total_amount: $('#total_amount').val()

        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/adjustment/save');?>', $post, function(response) {
            if ($.trim(response) == '1') {
                $.fancybox.hideLoading();
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                window.location.href =
                    "<?php echo site_url('index.php/home/adjustment_list');?>";
            }
        }).error(function(x, e) {
            if (x.status == 0) {
                alert('You are offline!!\n Please Check Your Network.');
            } else if (x.status == 404) {
                alert('Requested URL not found.');
            } else if (x.status == 500) {
                alert('Internel Server Error.');
            } else if (e == 'parsererror') {
                alert('Error.\nParsing JSON Request failed.');
            } else if (e == 'timeout') {
                alert('Request Time out.');
            } else {
                alert('Unknow Error.\n' + x.responseText);
            }
        });

    });

});
</script>