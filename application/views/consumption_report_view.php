<?php echo $this->load->view('home_view');?>

<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_content">
                <div class="row">
                    <div class="col-md-4">
                    </div>

                    <div class="col-md-8" style="text-align:right;">
                        <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date From:</div>
                                <input type="text" id="date_from" class="form-control date-picker" style="width:200px;" value="<?php echo date('Y-m-01');?>">
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date To:</div>
                                <input type="text" id="date_to" class="form-control date-picker" style="width:200px;" value="<?php echo date('Y-m-31');?>">
                            </div>

                            <div class="form-group inline zone">
                                <div class="control-label" style="text-align:left;">Zone</div>
                                <select id="zone" style="width:150px;">
                                    <option value="0" data-zome="0">ALL</option>
                                    <?php
                                        if(count($zone) > 0){
                                            foreach($zone as $row){
                                    ?>
                                    <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" ><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div> -->

                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">Year:</div>
                            <select id="year" style="width:150px;">
                                <?php 
                                        $base_year = 2012;
                                        $start_year = 2000;
                                        $end_year = date('Y');
                                        for($i = $end_year; $i >= $start_year; $i--){
                                    ?>
                                <option value="<?php echo $i; ?>" <?php if($i == date('Y')){ ?>selected="selected"
                                    <?php } ?>><?php echo $i; ?></option>
                                <?php 
                                        }
                                    ?>
                            </select>
                        </div>

                        <div class="form-group inline zone">
                            <div class="form-group inline">
                                <span id="filter" class="btn btn-round btn-primary">Search</span>
                                <span id="print" class="btn btn-round btn-primary">Print</span>
                                <span id="export" class="btn btn-round btn-success">Export</span>
                            </div>
                        </div>
                    </div>
                </div><br>


                <br><br>

                <div class="data_content table-responsive">
                    <table id="list_table" class="table table-content table-striped table-bordered">
                        <!-- <thead>
                                <tr>
                                    <th class="text-center">ZONE</th>
                                    <th class="text-center">TOTAL CONSUMPTION</th>
                                    <th class="text-center">TOTAL BILLING</th>
                                    <th class="text-center">COLLECTIONS</th>
                                    <th class="text-center">COLLECTIBLES</th>
                                </tr>
                            </thead> -->
                        <thead>
                            <tr>
                                <th class="text-center">ZONE</th>
                                <th class="text-center">BARANGAY</th>
                                <th class="text-center">JANUARY</th>
                                <th class="text-center">FEBRUARY</th>
                                <th class="text-center">MARCH</th>
                                <th class="text-center">APRIL</th>
                                <th class="text-center">MAY</th>
                                <th class="text-center">JUNE</th>
                                <th class="text-center">JULY</th>
                                <th class="text-center">AUGUST</th>
                                <th class="text-center">SEPTEMBER</th>
                                <th class="text-center">OCTOBER</th>
                                <th class="text-center">NOVEMBER</th>
                                <th class="text-center">DECEMBER</th>
                                <th class="text-center">TOTAL</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('footers/footer_view'); ?>

<script type="text/javascript">
$(document).ready(function() {
    $('#list_table').DataTable({
        keys: true
    });
    $('#zone').select2();

    /*$('.date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });*/

    $("#date_from,#date_to").datepicker({
        format: "yyyy-mm-dd"
    });

    $('#filter').on('click', function() {
        $post = {
            // date_from:  $('#date_from').val(),
            // date_to: $('#date_to').val(),
            // zone_id : $('#zone option:selected').attr('data-zone')
            year: $('#year option:selected').val()
        };

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_consumption');?>', $post, function(
            response) {
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#print').on('click', function() {
        var bool = confirm('Are you sure you want to Print?');

        if (!bool) {
            return false;
        }

        // var date_from = $('#date_from').val();
        // var date_to = $('#date_to').val();
        // var zone_id = $('#zone option:selected').attr('data-zone');

        // if(zone_id == undefined){
        //     zone_id = '0';
        // }


        // window.open("<?php echo site_url('index.php/prints/consumption_print')?>?date_from="+date_from+"&date_to="+date_to+"&zone_id="+zone_id,"_blank");

        var year = $('#year option:selected').val();
        window.open("<?php echo site_url('index.php/prints/consumption_print')?>?year=" + year,
            "_blank");
    });

    $('#export').on('click', function() {
        var bool = confirm('Are you sure you want to Export?');

        if (!bool) {
            return false;
        }

        // var date_from = $('#date_from').val();
        // var date_to = $('#date_to').val();
        // var zone_id = $('#zone option:selected').attr('data-zone');

        // if(zone_id == undefined){
        //     zone_id = '0';
        // }

        // window.open("<?php echo site_url('index.php/billing/export_consumption_report')?>?date_from="+date_from+'&date_to='+date_to+'&zone_id='+zone_id,"_blank");

        var year = $('#year option:selected').val();

        window.open("<?php echo site_url('index.php/billing/export_consumption_report')?>?year=" + year,
            "_blank");
    });

});
</script>