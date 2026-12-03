<?php echo $this->load->view('home_view');?>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_content" style="height:100%;">
                <div class="x_title">
                </div>

                <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                    <input type="hidden" id="app_id" value="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Applicant Type</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="business_type" class="form-control col-md-7 col-xs-12"
                                        style="width:300px;" required>
                                        <option value="PERSON" selected="selected">PERSON</option>
                                        <option value="BUSINESS">BUSINESS</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Connection</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="settings" class="form-control col-md-7 col-xs-12" style="width:300px;"
                                        required>
                                        <option value="NEW" selected="selected">NEW</option>
                                        <option value="OLD">OLD</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Applicant Name</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="applicant" class="form-control col-md-7 col-xs-12"
                                        style="width:300px;" placeholder="LASTNAME, FIRSTNAME" value="">
                                </div>
                            </div>

                            <div class="form-group" style="display:none">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="applicant_old">Applicant
                                    Name(Old Record)</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="applicant_old" class="col-md-7 col-xs-12" style="width:310px;"
                                        disabled="disabled">
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="house_no" class="form-control col-md-7 col-xs-12"
                                        style="width:100px;" value="" placeholder="House No.">
                                    <input type="text" id="street_name" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;" value="" placeholder="Street Name">
                                    <input type="text" id="sitio" class="form-control col-md-7 col-xs-12"
                                        style="width:300px;" value="" placeholder="Subdivision / Village / Sitio">
                                    <select id="brgy" class="form-control col-md-7 col-xs-12" style="width:300px;"
                                        required="required">
                                        <option value="0"> - Barangay - </option>
                                        <?php
                                                    if(count($brgy) > 0){
                                                        foreach($brgy as $row){
                                                ?>
                                        <option value="<?php echo $row['brgy_code'];?>"><?php echo $row['brgy_name']; ?>
                                        </option>
                                        <!--other db-->
                                        <!-- <option value="<?php //echo $row['SysPK_Brgy'];?>"><?php //echo $row['brgy_name']; ?></option> -->
                                        <?php
                                                    }
                                                }
                                            ?>
                                    </select>
                                    <input type="text" id="town" class="form-control col-md-7 col-xs-12"
                                        style="width:150px;" value="Inabanga" placeholder="Town" required="required">
                                    <input type="text" id="province" class="form-control col-md-7 col-xs-12"
                                        style="width:150px;" value="Bohol" placeholder="Province" required="required">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact No</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="contact_no" class="form-control col-md-7 col-xs-12"
                                        style="width:300px;" value="" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-8 col-sm-8 col-xs-12">
                                    <input type="radio" id="search_account_no" name="search" class=""
                                        value="account_no" />&nbsp;Search Account No?
                                    <input type="radio" id="search_account_name" name="search" class=""
                                        value="account_name" />&nbsp;Search Account Name?
                                    <input type="radio" id="search_meter_no" name="search" class=""
                                        value="meter_no" />&nbsp;Search Meter No?
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Near</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="near" class="col-md-7 col-xs-12" value=""
                                        style="width:400px;">
                                    <input type="hidden" id="application" class="form-control col-md-7 col-xs-12"
                                        value="" style="width:350px;" disabled="disabled" /><br><br>
                                    <span id="display"></span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="radio" id="is_senior_citizen" name="is_sc_pwd" class=""
                                        value="" />&nbsp;Is Senior Citizen?
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Senior Citizen
                                    Expiry</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="senior_citizen_expiry"
                                        class="form-control col-md-7 col-xs-12" style="width:300px;" value=""
                                        readonly="readonly" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="radio" id="is_pwd" name="is_sc_pwd" class="" value="" />&nbsp;Is PWD?
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="checkbox" id="is_non_revenue" name="is_non_revenue" class=""
                                        value="" />&nbsp;Non-Revenue?
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group" style="display:none;">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>MATERIALS</u></label>
                            </div>

                            <div class="form-group" style="width:500px;display:none;">
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <input type="text" id="e24" class="form-control col-md-7 col-xs-12"
                                        style="width:100%;" placeholder="Type Item">
                                </div>
                            </div>
                            <div id="table" style="overflow-x:auto;display:none;">
                                <table class="table table-striped table-bordered" style="width:500px;">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center;width:10px;">&nbsp;</th>
                                            <th style="text-align:center;">ITEM NAME</th>
                                        </tr>
                                    </thead>
                                    <tbody class="itemtable">
                                    </tbody>
                                </table>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Oriented By </label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="oriented_by" class="form-control col-md-7 col-xs-12"
                                        style="width:300px;">
                                        <option value="0"> - Select - </option>
                                        <?php
                                                if(count($users) > 0){
                                                    foreach($users as $row){
                                            ?>
                                        <option value="<?php echo $row['id'];?>"><?php echo $row['user_fullname']; ?>
                                        </option>
                                        <?php
                                                    }
                                                }
                                            ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Orientation Date</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="orient_date" class="form-control col-md-7 col-xs-12"
                                        style="width:300px;" value="<?php echo date('m/d/Y');?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Started</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="time" id="orient_timeStarted" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;" value="<?php echo date('h:i');?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Finished</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="time" id="orient_timeFinished" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;" value="<?php echo date('h:i');?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>DISCOUNTS</u></label>
                            </div>

                            <div class="form-group" style="width:500px;">
                                <div class="col-md-12 col-sm-12 col-xs-12">
                                    <select id="discounts" class="form-control col-md-7 col-xs-12" style="width:100%;">
                                        <option value="0"> - Select - </option>
                                        <?php
                                                if(count($discount) > 0){
                                                    foreach($discount as $row){
                                            ?>
                                        <option value="<?php echo $row['id'];?>"
                                            data-percentage="<?php echo $row['discount_percentage'];?>">
                                            <?php echo $row['discount_name']; ?></option>
                                        <?php
                                                    }
                                                }
                                            ?>
                                    </select>
                                </div>
                            </div>

                            <div id="table" style="overflow-x:auto;">
                                <table class="table table-striped table-bordered" style="width:500px;">
                                    <thead>
                                        <tr>
                                            <th style="text-align:center;width:10px;">&nbsp;</th>
                                            <th style="text-align:center;">Discount Name</th>
                                            <th style="text-align:center;">Discount Percentage</th>
                                        </tr>
                                    </thead>
                                    <tbody class="discounttable">
                                    </tbody>
                                </table>
                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">

                        </div>
                        <div class="col-md-6">
                            <input type="button" class="btn btn-primary pull-right" id="save" value="Save">
                        </div>
                    </div>
                </form>

                <div class="ln_solid"></div>

                <div class="row">
                    <div id="table2" style="overflow-x:auto;">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function() {
    $('#datatable').DataTable({
        keys: true
    });
    $('#zone').select2();
    $('#applicant_old').select2();

    $('#senior_citizen_expiry,#orient_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    //display data
    $.post('<?php echo site_url('index.php/application_installation_setup/get_application_data');?>', function(
        response) {
        $('#table2').html(response);
    });

    $('#settings').on('change', function() {
        var settings = $('#settings option:selected').val();

        if (settings == 'NEW') {
            $('#applicant').removeAttr('disabled');
            $('#applicant_old').attr('disabled', 'disabled');
        } else {
            $('#applicant_old').removeAttr('disabled');
            $('#applicant').attr('disabled', 'disabled');

            $.fancybox.showLoading();
            $.getJSON(
                '<?php echo site_url("index.php/application_installation_setup/get_old_accounts");?>', {
                    business_type: $('#business_type option:selected').val()
                },
                function(json) {
                    $.fancybox.hideLoading();
                    $('#applicant_old option:gt(0)').remove();
                    $('#applicant_old option:first').val('0');
                    $('#applicant_old option:first').text(' - Select - ');
                    for (var i = 0; i < json.length; i++) {
                        $('<option/>').attr('value', json[i]['customer_id']).text(json[i][
                            'customer_name'
                        ]).appendTo($('#applicant_old'));
                    }
                });
        }
    });

    $("#near").select2({
        placeholder: "Search Account",
        allowClear: true,
        minimumInputLength: 2,
        ajax: {
            url: "<?php echo site_url('index.php/application_installation_setup/get_accounts');?>",
            dataType: 'json',
            type: "GET",
            quietMillis: 50,
            data: function(term) {
                return {
                    q: term,
                    search: $("input[name='search']:checked").val()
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
                            rate_id: item.rate_id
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
            $("#near").select2("val", "");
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
                rate_id: object.rate_id
            };

            $('#application').val(data.item_desc + '(METER NO:' + data.meter_no + ') (ACCOUNT NO:' +
                data.account_no + ')');
            $('#display').text(data.item_desc + '(METER NO:' + data.meter_no + ') (ACCOUNT NO:' +
                data.account_no + ')');
            $('#application').attr('data-id', data.item_no);
            $('#application').attr('data-accountno', data.account_no);
            $('#application').attr('data-zone', data.zone_id);
            $('#application').attr('data-book', data.book_id);
            $('#application').attr('data-senior', data.senior);
            $('#application').attr('data-pwd', data.pwd);
            $('#application').attr('data-rate', data.rate_id);
        }
    });

    $("#near").on('select2-opening', function(event) {
        $("#near").select2("val", "");
    });

    $('#acct_no').focus().select();

    $("#acct_no").select2({
        placeholder: "Search Account No",
        allowClear: true,
        minimumInputLength: 2,
        ajax: {
            url: "<?php echo site_url('index.php/application_installation_setup/get_acct_no');?>",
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
                            pwd: item.is_pwd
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
                .status + ']</span></span>'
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
                pwd: object.pwd
            };

            $('#account_no').val(data.account_no);

            var customer_id = data.item_no;

            $.post('<?php echo site_url('index.php/application_installation_setup/get_customer_data');?>', {
                customer_id: customer_id
            }, function(response) {
                $('#table2').html(response);
            });

        }
    });


    var d = new Date();
    //    var currentDate = d.getFullYear() + "/" + (d.getMonth()+1) + "/" + d.getDate();
    $('#e24').on('keypress', function(e) {
        var code = e.keyCode || e.which;

        if (code == '13') {
            var remove = '<span id="item_close" class="fa fa-close"></span>';
            var item_name = $('#e24').val();

            var new_row = '<tr><td style="text-align:center;width:10px;" class="pointer">' + remove +
                '</td><td>' + item_name + '</td>';
            $('.itemtable').append(new_row);

            $('#e24').focus();
            $('#e24').val('');
        }
    });

    $('body').on('click', '#item_close', function() {
        $(this).closest('tr').get(0).remove();
    });

    $('#is_senior_citizen').on('click', function() {
        var is_senior_citizen = $('#is_senior_citizen').is(':checked');

        if (is_senior_citizen == true) {
            $('#senior_citizen_expiry').removeAttr('readonly');
        } else {
            $('#senior_citizen_expiry').attr('readonly', 'readonly');
        }
    });

    $('#is_pwd').on('click', function() {
        var is_pwd = $('#is_pwd').is(':checked');

        if (is_pwd == true) {
            $('#senior_citizen_expiry').attr('readonly', 'readonly');
        } else {
            $("#senior_citizen").removeAttr('readonly');
        }
    });

    $('#discounts').on('change', function() {
        var bool = confirm('Are you sure to Add This Discount?');

        if (!bool) {
            return false;
        }

        var discount_id = $('#discounts option:selected').val();
        var remove = '<span id="item_close" data-discountid="' + discount_id +
            '"  class="fa fa-close"></span>';
        var discount_name = $('#discounts option:selected').text();
        var discount_percentage = $('#discounts option:selected').attr('data-percentage');

        var new_row = '<tr><td style="text-align:center;width:10px;" class="pointer">' + remove +
            '</td><td>' + discount_name + '</td><td style="text-align:center;">' + discount_percentage +
            '%</td>';
        $('.discounttable').append(new_row);

        $('#discounts').focus();
    });

    /*$('#near').on('click',function(){
        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/near');?>',function(response){
            $.fancybox(response,{
                width     : 600,
                fitToView : false,
                autoSize  : false,
            })
        });
    });*/

    //save application and installation setup
    $('#save').on('click', function() {
        var applicant = $('#applicant').val();
        var house_no = $('#house_no').val() + ' ';
        var street_name = $('#street_name').val() + ' ';
        var sitio = $('#sitio').val().trim();
        var brgy = $('#brgy option:selected').val();
        var town = $('#town').val().trim();
        var province = $('#province').val().trim();

        var address = house_no + street_name + $('#sitio').val() + ' ' + $('#brgy option:selected')
            .text() + ' ' + $('#town').val() + ' ' + $('#province').val();

        if (applicant == '') {
            alert('Applicant is empty! Please input again!');
            return false;
        }

        /*if (brgy == 0) {
            alert('Please select barangay.');
            return false;
        }*/

        /*if(sitio.length == 0){
            alert('Please complete the fields in address!');
            return false;
        }*/

        if (town.length == 0) {
            alert('Please complete the fields in address');
            return false;
        }

        if (province.length == 0) {
            alert('Please complete the fields in address');
            return false;
        }

        var bool = confirm('Are you sure to Proceed?');

        if (!bool) {
            return false;
        }

        var data2 = new Array();

        $('.discounttable tr').each(function(i, val) {
            var obj = {
                discount_id: $(val).find('#item_close').attr('data-discountid'),
                discount_name: $(val).find('td:eq(1)').text(),
                discount_percentage: $(val).find('td:eq(2)').text()
            }
            data2.push(obj);
        });

        $post = {
            data2: JSON.stringify(data2),
            applicant: $('#applicant').val(),
            address: address,
            brgy_id: $('#brgy option:selected').val(),
            contact_no: $('#contact_no').val(),
            near: $('#application').val(),
            //            application_date : currentDate,
            is_senior_citizen: $('#is_senior_citizen').is(':checked'),
            senior_citizen_expiry: $('#senior_citizen_expiry').val(),
            is_pwd: $('#is_pwd').is(':checked'),
            orient_date: $('#orient_date').val(),
            orient_tstarted: $('#orient_timeStarted').val(),
            orient_tfinished: $('#orient_timeFinished').val(),
            oriented_by: $('#oriented_by').val(),
            house_no: $('#house_no').val(),
            street_name: $('#street_name').val(),
            sitio: $('#sitio').val(),
            town: $('#town').val(),
            province: $('#province').val(),
            business_type: $('#business_type option:selected').val(),
            settings: $('#settings option:selected').val(),
            applicant_old_id: $('#applicant_old option:selected').val(),
            applicant_old: $('#applicant_old option:selected').text(),
            non_revenue: $('#is_non_revenue').is(':checked')
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/save');?>', $post,
            function(response) {
                if ($.trim(response) != '0') {
                    alert('Successfully Save');
                    $('#save').addClass('disabled');
                    $('#save').html('Successfully Saved');
                    window.location.reload(true);
                }
                //window.open('<?php echo site_url("index.php/prints/application_form_print");?>'+'?id='+response,'_blank');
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

    //reject
    $('body').on('click', '#reject', function() {
        var bool = confirm('Are you sure to reject application?');

        if (!bool) {
            return false;
        }

        $post = {
            id: $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/rejected_status');?>',
            $post,
            function(response) {
                if ($.trim(response) == '1') {
                    alert('Application rejected');
                    location.reload('true');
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

    //install
    $('body').on('click', '#activate', function() {
        var id = $(this).attr('data-id');

        var bool = confirm('Are you sure you want to set Installed this Applicant?');

        if (!bool) {
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/activate');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 1200,
                fitToView: false,
                autoSize: false,
            })
        });
    });

    //inspect
    $('body').on('click', '#inspect', function() {
        var id = $(this).attr('data-id');

        var bool = confirm('Are you sure you want to Inspect this Applicant?');

        if (!bool) {
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/inspect');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 1200,
                fitToView: false,
                autoSize: false,
            })
        });
    });

    //approve
    $('body').on('click', '#approve1', function() {
        var id = $(this).attr('data-id');

        var bool = confirm('Are you sure you want to Approve this Applicant?');

        if (!bool) {
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/approve');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 1200,
                fitToView: false,
                autoSize: false,
            })
        });
    });

    //view application form
    $('body').on('click', '#application_form', function() {
        var id = $(this).attr('data-id');

        var bool = confirm('Are you sure you want to Print Application Form?');

        if (!bool) {
            return false;
        }

        window.open('<?php echo site_url("index.php/prints/application_form_print");?>' + '?id=' + id,
            '_blank');
    });

    //view application details
    $('body').on('click', '#details', function() {
        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/details');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 1000,
                fitToView: false,
                autoSize: false,
            })
        });
    });

    //take picture
    $('body').on('click', '#picture', function() {
        var id = $(this).attr('data-id');

        var bool = confirm('Are you sure you want to Take Picture of this Applicant?');

        if (!bool) {
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/take_picture');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 1200,
                fitToView: false,
                autoSize: false,
            })
        });
    });

    //manual activation
    $('body').on('click', '#manual_activate', function() {
        var id = $(this).attr('data-id');

        var bool = confirm('Are you sure you want to Manually Activate this Applicant?');

        if (!bool) {
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/manual_activate');?>', {
            id: id
        }, function(response) {
            if ($.trim(response) == '1') {
                alert('Application Activated');
                location.reload('true');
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