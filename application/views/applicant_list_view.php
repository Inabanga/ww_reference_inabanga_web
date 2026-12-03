<?php echo $this->load->view('home_view');?>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_content" style="height:auto;">
                <div class="x_title">
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="row form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12 text-right" for=""></label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select id="zone" style="width:400px;">
                                    <option value="0"> - Select Zone - </option>
                                    <?php
                                            if(count($zone) > 0){
                                                foreach($zone as $row){
                                        ?>
                                    <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name']?>" data-book="<?php echo $row['book']?>"><?php echo $row['project_name'].$row['book'].' ('.$row['project_location'].')'; ?></option>
                                    <?php
                                                }
                                            }
                                        ?>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12 text-right" for="">Type</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select id="type" class="select2" style="width:350px;">
                                    <option value="PERSON">PERSON</option>
                                    <option value="BUSINESS">BUSINESS</option>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12 text-right" for="">Filter</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select id="filter" class="select2" style="width:350px;">
                                    <option value="reference_no">Reference No</option>
                                    <option value="account_no">Account No</option>
                                    <option value="account_name">Account Name</option>
                                </select>
                            </div>
                        </div>

                        <div class="row form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12 text-right" for="">Search</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="search" class="form-control col-md-7 col-xs-12" value=""
                                    style="width:350px;">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6"><br><br>
                        <div class="row form-group">
                            <span id="add_customer" class="btn btn-round btn-success" style="float:right;">Add Existing
                                Consumer</span>
                            <span id="export" class="btn btn-round btn-primary" style="float:right;">Export</span>
                            <span id="print" class="btn btn-round btn-primary" style="float:right;">Print</span>
                        </div>

                        <!--  <div class="form-group">
                                <span id="acct_name" class="col-md-7 col-xs-12" style="width:700px;font-weight:bold;font-size:18px;"></span>
                            </div> -->
                    </div>
                </div><br />

                <span id="acct_name" class="col-md-7 col-xs-12"
                    style="width:500px;font-weight:bold;font-size:18px;"></span>

                <div style="height:20px;"></div>

                <div class="ln_solid"></div>

                <div class="row">
                    <div id="table2" class="table-responsive">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#applicanttable').DataTable({
        keys: true
    });
    $('#zone').select2();
    $('#filter').select2();

    $('#zone').on('change', function() {
        $post = {
            zone_id: $('#zone option:selected').attr('data-zone'),
            book_id: $('#zone option:selected').attr('data-book'),
            type: $('#type option:selected').val()
        }
        $.post('<?php echo site_url('index.php/application_installation_setup/get_active_application');?>',
            $post,
            function(response) {
                $('#table2').html(response);
            });
    });

    $('#search').on('keypress', function(e) {
        var code = e.keyCode || e.which;

        if (code == '13') {
            var search = $('#search').val();
            var filter = $('#filter option:selected').val();

            if (filter == 'reference_no') {
                ref_no();
            } else if (filter == 'account_no') {
                account_no();
            } else if (filter == 'account_name') {
                $.fancybox.showLoading();
                $.post('<?php echo site_url('index.php/payment/getsearch');?>', {
                    search: search,
                    filter: filter,
                    mode: "PAYMENT"
                }, function(response) {
                    $.fancybox(response, {
                        width: 1200,
                        fitToView: false,
                        autoSize: false,
                    })
                });
            }
            $('#total_amount_paid').focus();
        }
    });

    $('body').on('click', '.customer', function() {
        var account_no = $(this).attr('data-accountno');
        var customer_name = $(this).attr('data-customer');
        var customer_id = $(this).attr('data-id');

        $('#account_no').val(account_no);
        $('#acct_name').html(customer_name);

        $.post('<?php echo site_url('index.php/application_installation_setup/get_customer_application');?>', {
            customer_id: customer_id
        }, function(response) {
            $('#table2').html(response);
        });

        $.fancybox.close();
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
                pwd: object.pwd
            };

            $('#account_no').val(data.account_no);
            $('#acct_name').html(data.item_desc);

            var customer_id = data.item_no;

            $.post('<?php echo site_url('index.php/application_installation_setup/get_customer_application');?>', {
                customer_id: customer_id
            }, function(response) {
                $('#table2').html(response);
            });

        }
    });

    $("#acctname").on('select2-opening', function(event) {
        $("#acctname").select2("val", "");
    });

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
            $('#acct_name').html(data.item_desc);

            var customer_id = data.item_no;

            $.post('<?php echo site_url('index.php/application_installation_setup/get_customer_application');?>', {
                customer_id: customer_id
            }, function(response) {
                $('#table2').html(response);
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
                pwd: object.pwd
            };

            $('#account_no').val(data.account_no);
            $('#acct_name').html(data.item_desc);

            var customer_id = data.item_no;

            $.post('<?php echo site_url('index.php/application_installation_setup/get_customer_application');?>', {
                customer_id: customer_id
            }, function(response) {
                $('#table2').html(response);
            });

        }
    });

    $("#ref_no").on('select2-opening', function(event) {
        $("#ref_no").select2("val", "");
    });

    $('body').on('click', '#modify', function() {
        var customer_id = $(this).attr('data-id');
        var bool = confirm('Are you sure you want to Edit this Consumer?');

        if (!bool) {
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/edit');?>', {
            id: customer_id
        }, function(response) {
            $.fancybox(response, {
                width: 1200,
                fitToView: false,
                autoSize: false,
            })
        });
    });

    $('body').on('click', '#update', function() {
        var customer_id = $(this).attr('data-id');
        var bool = confirm('Are you sure you want to Edit this Consumer Name/Address?');

        if (!bool) {
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/edit_name');?>', {
            id: customer_id
        }, function(response) {
            $.fancybox(response, {
                width: 800,
                fitToView: true,
                autoSize: true,
            })
        });
    });

    $('body').on('click', '#manual_activation', function() {
        var name = $(this).attr('data-name');
        var bool = confirm('Are you sure you want to Activate this Applicant ' + name + '?');

        if (!bool) {
            return false;
        }
        $post = {
            id: $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/manual_activation');?>',
            $post,
            function(response) {
                if ($.trim(response) == '1') {
                    alert('Successfully Activated!');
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

    $('body').on('click', '#details', function() {
        // var id = $(this).attr('data-id');

        // var bool = confirm('Are you sure you want to View Customer?');

        // if(!bool){
        //     return false;
        // }

        // $.fancybox.showLoading();
        // $.post('<?php echo site_url('index.php/application_installation_setup/view');?>',{id:id},function(response){
        //     $.fancybox(response,{
        //         width     : 1200,
        //         fitToView : false,
        //         autoSize  : false,
        //     })
        // });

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

    $('#export').on('click', function() {
        var bool = confirm('Are you sure you want to Export?');

        if (!bool) {
            return false;
        }

        var zone_id = $('#zone option:selected').attr('data-zone');
        var book_id = $('#zone option:selected').attr('data-book');

        document.location.href =
            "<?php echo site_url('index.php/application_installation_setup/run_export?zone_id=');?>" +
            zone_id + "&book_id=" + book_id;
    });

    $('#print').on('click', function() {
        var zone_id = $('#zone option:selected').attr('data-zone');
        var book_id = $('#zone option:selected').attr('data-book');
        var business_person = $('#type option:selected').val();



        window.open(
            '<?php echo site_url('index.php/application_installation_setup/print_customer_list');?>/' +
            zone_id + '/' + book_id + '/' + business_person);
    });

    $('body').on('click', '#upload_picture', function() {
        var id = $(this).attr('data-id');

        var bool = confirm('Are you sure you want to Upload Picture of this Consumer?');

        if (!bool) {
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/upload_picture');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 1200,
                fitToView: false,
                autoSize: false,
            })
        });
    });

    $('body').on('click', '#except_penalty', function() {
        var id = $(this).attr('data-id');
        var status = "";

        if ($(this).is(":checked")) {
            status = 'YES';
        } else {
            status = 'NO';
        }

        var bool = confirm('Are you sure you want to except penalty this Consumer?');

        if (!bool) {
            return false;
        }

        $post = {
            id: $(this).attr('data-id'),
            except_penalty: status
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/update_penalty_exception');?>',
            $post,
            function(response) {
                if ($.trim(response) == '1') {
                    $.fancybox.hideLoading();
                    alert('Successfully Updated!');
                }
            });

    });

    $('body').on('click', '#is_senior_citizen', function() {
        var id = $(this).attr('data-id');
        var status = "";

        if ($(this).is(":checked")) {
            status = 'YES';
        } else {
            status = 'NO';
        }

        var bool = confirm('Are you sure you want to set to Senior Citizen this Consumer?');

        if (!bool) {
            return false;
        }

        $post = {
            id: $(this).attr('data-id'),
            is_senior_citizen: status
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/update_senior_citizen');?>',
            $post,
            function(response) {
                if ($.trim(response) == '1') {
                    $.fancybox.hideLoading();
                    alert('Successfully Updated!');
                }
            });

    });

    $('body').on('click', '#non_revenue', function() {
        var id = $(this).attr('data-id');
        var status = "";

        if ($(this).is(":checked")) {
            status = 'YES';
        } else {
            status = 'NO';
        }

        var bool = confirm('Are you sure you want to set to Non-Revenue this Consumer?');

        if (!bool) {
            return false;
        }

        $post = {
            id: $(this).attr('data-id'),
            non_revenue: status
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/update_non_revenue');?>',
            $post,
            function(response) {
                if ($.trim(response) == '1') {
                    $.fancybox.hideLoading();
                    alert('Successfully Updated!');
                }
            });

    });

    $('#add_customer').on('click', function() {
        $.fancybox.showLoading();
        window.location.href = "<?php echo site_url('index.php/home/add_customer');?>";
    });


    $('body').on('click', '#add', function() {
        var bool = confirm('Are you sure you want to add discounted usage to this Consumer?');

        if (!bool) {
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/add_free_usage');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 800,
                fitToView: true,
                autoSize: true,
            })
        });
    });

    $('body').on('click', '#delete', function() {
        var bool = confirm('Are you sure you want to Delete this Consumer?');

        if (!bool) {
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/delete_customer');?>', {
            id: id
        }, function(response) {
            if ($.trim(response) == '1') {
                $.fancybox.hideLoading();
                alert('Successfully Deleted!');
            }
        });
    });

    $('body').on('click', '#hard_delete', function() {
        var bool = confirm('Are you sure you want to Hard Delete this Consumer?');

        if (!bool) {
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/hard_delete_customer');?>', {
            id: id
        }, function(response) {
            if ($.trim(response) == '1') {
                $.fancybox.hideLoading();
                alert('Successfully Hard Deleted!');
            }
        });
    });

    $('body').on('click', '#manual_disconnection', function() {
        var bool = confirm('Are you sure you want to Manual Disconnect this Consumer?');

        if (!bool) {
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/manual_disconnect_customer');?>', {
            id: id
        }, function(response) {
            if ($.trim(response) == '1') {
                $.fancybox.hideLoading();
                alert('Successfully Manual Disconnected!');
            }
        });
    });

    $('body').on('click', '#reopen', function() {
        var bool = confirm('Are you sure you want to Reopen this Consumer?');

        if (!bool) {
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/reopen_customer');?>', {
            id: id
        }, function(response) {
            if ($.trim(response) == '1') {
                $.fancybox.hideLoading();
                alert('Successfully Reopenned!');
            }
        });
    });

    $('body').on('click', '#manual_payment', function() {
        var bool = confirm('Are you sure you want to use Manual Payment?');

        if (!bool) {
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/manual_payment');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 1000,
                fitToView: true,
                autoSize: true,
            })
        });

        /*$post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/manual_payment');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Success!');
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
      });*/
    });

    $('body').on('click', '#meter_reading', function() {
        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/reading');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 1500,
                fitToView: true,
                autoSize: false,
            })
        });
    });
});

function ref_no() {
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byznacctno");?>', {
        search: search
    }, function(json) {
        if (json != null) {
            var customer_id = json['id'];

            $('#account_no').val(json['account_no']);
            $('#acct_name').html(json['applicant']);

            $.post('<?php echo site_url('index.php/application_installation_setup/get_customer_application');?>', {
                customer_id: customer_id
            }, function(response) {
                $('#table2').html(response);
            });
        } else {
            alert('Consumer Not Found.');
        }
    });
    $('#search').val("");
}

function account_no() {
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byaccountno");?>', {
        search: search
    }, function(json) {
        if (json != null) {
            var customer_id = json['id'];

            $('#account_no').val(json['account_no']);
            $('#acct_name').html(json['applicant']);

            $.post('<?php echo site_url('index.php/application_installation_setup/get_customer_application');?>', {
                customer_id: customer_id
            }, function(response) {
                $('#table2').html(response);
            });
        } else {
            alert('Consumer Not Found.');
        }
    });
    $('#search').val("");
}
</script>