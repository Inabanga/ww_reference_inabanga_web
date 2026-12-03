<?php echo $this->load->view('home_view');?>

<div class="row">

    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_content" style="height:100%;">
                <div class="x_title">
                </div>

                <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <input type="hidden" id="water_rate_id" value="<?php echo $id;?>" />
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Classification</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="classification" class="select2" style="width:400px;">
                                        <option value="">Select</option>
                                        <?php
                                                if(count($classification) > 0){
                                                    foreach($classification as $row){
                                            ?>
                                        <option value="<?php echo $row['id'];?>"
                                            <?php if(!empty($list)){ if($list['classification_id'] == $row['id']){ ?>selected="selected"
                                            <?php } } ?>><?php echo $row['classification_name'];?></option>
                                        <?php
                                                    }
                                                }
                                            ?>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group" style="display:none;">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Sizes Code</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="sizes_code" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;"
                                        value="<?php if(!empty($list)){ echo $list['sizes_code']; }?>">
                                </div>
                            </div>

                            <div class="form-group" style="display:none;">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Sizes</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="sizes" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;" value="<?php if(!empty($list)){ echo $list['sizes']; }?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Minimum Charge</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="minimum_charge" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;"
                                        value="<?php if(!empty($list)){ echo $list['minimum_charge']; }?>">
                                </div>
                            </div>

                            <div class="form-group" style="display:none;">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Commodity Charge
                                    11-20</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="commodity_charge1120" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;"
                                        value="<?php if(!empty($list)){ echo $list['commodity_charge1120']; }?>">
                                </div>
                            </div>

                            <div class="form-group" style="display:none;">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Commodity Charge
                                    21-30</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="commodity_charge2130" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;"
                                        value="<?php if(!empty($list)){ echo $list['commodity_charge2130']; }?>">
                                </div>
                            </div>

                            <div class="form-group" style="display:none;">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Commodity Charge
                                    31-40</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="commodity_charge3140" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;"
                                        value="<?php if(!empty($list)){ echo $list['commodity_charge3140']; }?>">
                                </div>
                            </div>

                            <div class="form-group" style="display:none;">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Commodity Charge
                                    41-Up</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="commodity_charge41up" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;"
                                        value="<?php if(!empty($list)){ echo $list['commodity_charge41up']; }?>">
                                </div>
                            </div>

                            <div class="form-group" style="display:none;">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Commodity Charge
                                    Above</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="commodity_chargeabove"
                                        class="form-control col-md-7 col-xs-12" style="width:200px;"
                                        value="<?php if(!empty($list)){ echo $list['commodity_chargeabove']; }?>">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Rate Interval</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="rate_interval" class="form-control col-md-7 col-xs-12"
                                        style="width:200px;"
                                        value="<?php if(!empty($list)){ echo $list['rate_interval']; }?>">
                                </div>
                            </div>

                            <div class="form-group" style="margin-top:20px;float:right;">
                                <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:left;">
                                    <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                    <button type="button" id="update" class="btn btn-round btn-success"
                                        style="display:none;">Update</button>
                                </label>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    &nbsp;
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    &nbsp;
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    &nbsp;
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    &nbsp;
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    &nbsp;
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    &nbsp;
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    &nbsp;
                                </div>
                            </div>


                        </div>
                    </div>
                </form>

                <div class="ln_solid"></div>

                <div id="water_rate_table" style="overflow-x:auto;">
                    <table id="water_rate_datatable" class="table table-striped">
                        <thead>
                            <tr>
                                <th>Classification</th>
                                <th>Sizes Code</th>
                                <th>Sizes</th>
                                <th>Minimum Charge</th>
                                <th>11-20</th>
                                <th>21-30</th>
                                <th>31-40</th>
                                <th>41-Up</th>
                                <th>Above</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function() {
    $('#water_rate_datatable').DataTable({
        keys: true
    });

    $('.select2').select2();

    //display data
    $.post('<?php echo site_url('index.php/water_rate_setup/get_all_data');?>', function(response) {
        $('#water_rate_table').html(response);
    });

    <?php if(!empty($id)) { ?>
    $('#save').attr('style', 'display:none;');
    $('#update').removeAttr('style');
    <?php } ?>

    //save water rate
    $('#save').on('click', function() {
        var bool = confirm('Are you sure to Proceed?');

        if (!bool) {
            return false;
        }

        $post = {
            class_id: $('#classification option:selected').val(),
            sizes_code: $('#sizes_code').val()
        }

        $.getJSON('<?php echo site_url('index.php/water_rate_setup/check_class_sizescode')?>', $post,
            function(json) {
                if (json >= '1') {
                    alert('Duplicated Classification and Size Code!');
                    return false;
                } else {
                    var class_name = $('#classification option:selected').text();

                    $post = {
                        classification: $('#classification option:selected').val(),
                        sizes_code: $('#sizes_code').val(),
                        sizes: $('#sizes').val(),
                        class_name: class_name,
                        minimum_charge: $('#minimum_charge').val(),
                        commodity_charge1120: $('#commodity_charge1120').val(),
                        commodity_charge2130: $('#commodity_charge2130').val(),
                        commodity_charge3140: $('#commodity_charge3140').val(),
                        commodity_charge41up: $('#commodity_charge41up').val(),
                        commodity_chargeabove: $('#commodity_chargeabove').val(),
                        rate_interval: $('#rate_interval').val()
                    }

                    $.post('<?php echo site_url('index.php/water_rate_setup/save_water_rate');?>',
                        $post,
                        function(response) {
                            if ($.trim(response) == '1') {
                                alert('Successfully Save');
                                $('#save').addClass('disabled');
                                $('#save').html('Successfully Saved');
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
                }
            });
    });

    $('body').on('click', '#view', function() {
        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/water_rate_setup/rate_details');?>', {
            id: id
        }, function(response) {
            $.fancybox(response, {
                width: 400,
                fitToView: false,
                autoSize: false,
            })
        });
    });

    //update water rate
    $('body').on('click', '#modify', function() {
        var id = $(this).attr('data-id');

        window.location.href = "<?php echo site_url('index.php/home/water_rate_setup');?>?id=" + id;

    });

    $('#update').on('click', function() {
        var bool = confirm('Are you sure to Proceed?');

        if (!bool) {
            return false;
        }

        $post = {
            id: $('#water_rate_id').val(),
            class_id: $('#classification option:selected').val(),
            sizes_code: $('#sizes_code').val()
        }

        $.getJSON('<?php echo site_url('index.php/water_rate_setup/check_class_sizescode')?>', $post,
            function(json) {
                if (json >= '1') {
                    alert('Duplicated Classification and Size Code!');
                    return false;
                } else {
                    $post = {
                        id: $('#water_rate_id').val(),
                        classification: $('#classification option:selected').val(),
                        sizes_code: $('#sizes_code').val(),
                        sizes: $('#sizes').val(),
                        minimum_charge: $('#minimum_charge').val(),
                        commodity_charge1120: $('#commodity_charge1120').val(),
                        commodity_charge2130: $('#commodity_charge2130').val(),
                        commodity_charge3140: $('#commodity_charge3140').val(),
                        commodity_charge41up: $('#commodity_charge41up').val(),
                        commodity_chargeabove: $('#commodity_chargeabove').val(),
                        rate_interval: $('#rate_interval').val()
                    }

                    $.post('<?php echo site_url('index.php/water_rate_setup/update_water_rate');?>',
                        $post,
                        function(response) {
                            if ($.trim(response) == '1') {
                                alert('Successfully Update');
                                $('#update').addClass('disabled');
                                $('#update').html('Successfully Updated');
                                window.location.href =
                                    "<?php echo site_url('index.php/home/water_rate_setup');?>";
                                //location.reload('true');            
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
                }
            });
    });

    //delete water rate
    $('body').on('click', '#delete', function() {
        var bool = confirm('Are you sure to Proceed?');

        if (!bool) {
            return false;
        }

        $post = {
            id: $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/water_rate_setup/delete_water_rate');?>', $post,
            function(response) {
                if ($.trim(response) == '1') {
                    alert('Successfully Delete');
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