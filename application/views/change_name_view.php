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
                                <input type="text" id="acct_no" class="col-md-7 col-xs-12" value=""
                                    style="width:700px;">
                            </div>

                            <div class="form-group inline">
                                <input type="text" id="ref_no" class="col-md-7 col-xs-12" value="" style="width:700px;">
                            </div>

                            <div class="form-group inline">
                                <input type="text" id="acctname" class="col-md-7 col-xs-12" value=""
                                    style="width:700px;">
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
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="customer" class="form-control col-md-7 col-xs-12" value=""
                                        style="width:350px;" />
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="address">Address</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="address" class="form-control col-md-7 col-xs-12"
                                        style="width:350px;" value="" disabled>
                                    <input type="text" id="house_no" class="form-control col-md-7 col-xs-12"
                                        style="width:125px;" value="" placeholder="House No.">
                                    <input type="text" id="street_name" class="form-control col-md-7 col-xs-12"
                                        style="width:225px;" value="" placeholder="Street Name">
                                    <input type="text" id="sitio" class="form-control col-md-7 col-xs-12"
                                        style="width:350px;" value="" placeholder="Subdivision / Village / Sitio"
                                        required>
                                    <select id="brgy" class="form-control col-md-7 col-xs-12" style="width:350px;"
                                        required>
                                        <option value="0"> - Barangay - </option>
                                        <?php
                                                    if(count($brgy) > 0){
                                                        foreach($brgy as $row){
                                                ?>
                                        <option value="<?php echo $row['brgy_code'];?>"><?php echo $row['brgy_name']; ?>
                                        </option>
                                        <?php
                                                    }
                                                }
                                            ?>
                                    </select>
                                    <input type="text" id="town" class="form-control col-md-7 col-xs-12"
                                        style="width:175px;" value="" placeholder="Town" required>
                                    <input type="text" id="province" class="form-control col-md-7 col-xs-12"
                                        style="width:175px;" value="" placeholder="Province" required>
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
$(document).ready(function() {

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
                            brgy: item.brgy_id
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
                brgy: object.brgy
            };

            $('#account_no').val(data.account_no);
            $('#reference_no').val(data.acct_no);
            $('#customer').val(data.item_desc);
            $('#customer').attr('data-name', data.item_desc);
            $('#customer').attr('data-id', data.item_no);
            $('#address').val(data.address);
            $('#address').attr('data-address', data.address);
            $('#brgy').val(data.brgy);

            $('#house_no').val('');
            $('#street_name').val('');
            $('#sitio').val('');
            $('#town').val('');
            $('#province').val('');

            //get address
            $.getJSON("<?php echo site_url('index.php/change/get_addr_details');?>", {
                id: data.item_no
            }, function(json) {
                if (json != null) {
                    $('#house_no').val(json['house_no']);
                    $('#street_name').val(json['street_name']);
                    $('#sitio').val(json['sitio']);
                    $('#town').val(json['town']);
                    $('#province').val(json['province']);
                }
            });
        }
    });

    $("#acct_no").on('select2-opening', function(event) {
        $("#acct_no").select2("val", "");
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
                            brgy: item.brgy_id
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
                brgy: object.brgy
            };

            $('#account_no').val(data.account_no);
            $('#reference_no').val(data.acct_no);
            $('#customer').val(data.item_desc);
            $('#customer').attr('data-name', data.item_desc);
            $('#customer').attr('data-id', data.item_no);
            $('#address').val(data.address);
            $('#address').attr('data-address', data.address);
            $('#brgy').val(data.brgy);

            $('#house_no').val('');
            $('#street_name').val('');
            $('#sitio').val('');
            $('#town').val('');
            $('#province').val('');

            //get address    
            $.getJSON("<?php echo site_url('index.php/change/get_addr_details');?>", {
                id: data.item_no
            }, function(json) {
                if (json != null) {
                    $('#house_no').val(json['house_no']);
                    $('#street_name').val(json['street_name']);
                    $('#sitio').val(json['sitio']);
                    $('#town').val(json['town']);
                    $('#province').val(json['province']);
                }
            });
        }
    });

    $("#ref_no").on('select2-opening', function(event) {
        $("#ref_no").select2("val", "");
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
                            brgy: item.brgy_id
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
            $("#acctname").select2("val", "");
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
                brgy: object.brgy
            };

            $('#account_no').val(data.account_no);
            $('#reference_no').val(data.acct_no);
            $('#customer').val(data.item_desc);
            $('#customer').attr('data-name', data.item_desc);
            $('#customer').attr('data-id', data.item_no);
            $('#address').val(data.address);
            $('#address').attr('data-address', data.address);
            $('#brgy').val(data.brgy);

            $('#house_no').val('');
            $('#street_name').val('');
            $('#sitio').val('');
            $('#town').val('');
            $('#province').val('');

            //get address
            $.getJSON("<?php echo site_url('index.php/change/get_addr_details');?>", {
                id: data.item_no
            }, function(json) {
                if (json != null) {
                    $('#house_no').val(json['house_no']);
                    $('#street_name').val(json['street_name']);
                    $('#sitio').val(json['sitio']);
                    $('#town').val(json['town']);
                    $('#province').val(json['province']);
                }
            });

        }
    });

    $("#acctname").on('select2-opening', function(event) {
        $("#acctname").select2("val", "");
    });

    //update customer name
    $('#update').on('click', function() {
        var house_no = $('#house_no').val() + ' ';
        var street_name = $('#street_name').val() + ' ';
        var sitio = $('#sitio').val().trim();
        var brgy = $('#brgy option:selected').val();
        var town = $('#town').val().trim();
        var province = $('#province').val().trim();

        var address = house_no + street_name + $('#sitio').val() + ' ' + $('#brgy option:selected')
            .text() + ' ' + $('#town').val() + ' ' + $('#province').val();

        /*if (sitio.length <= 0) {
            alert("Sitio is empty! Please fill it again.");
            return false;
        }

        if (town.length <= 0) {
            alert("Town is empty! Please fill it again.");
            return false;
        }

        if (province.length <= 0) {
            alert("Province is empty! Please fill it again.");
            return false;
        }*/

        if ($('#brgy').is(':empty')) {
            alert("Please select barangay.");
            return false;
        }

        var bool = confirm('Are you sure to Proceed?');
        if (!bool) {
            return false;
        }


        $post = {
            id: $('#customer').attr('data-id'),
            orig_name: $('#customer').attr('data-name'),
            name: $('#customer').val(),
            orig_address: $('#address').attr('data-address'),
            address: address,
            ref_no: $('#reference_no').val(),
            house_no: $('#house_no').val(),
            street_name: $('#street_name').val(),
            sitio: $('#sitio').val(),
            brgy: $('#brgy option:selected').val(),
            town: $('#town').val(),
            province: $('#province').val()
        }

        $.post('<?php echo site_url('index.php/change/update_name');?>', $post, function(response) {
            if ($.trim(response) == '1') {
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Updated');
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