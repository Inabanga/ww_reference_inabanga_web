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
                                    <option value="<?php echo $i; ?>" <?php if($i == date('Y')){ ?>selected="selected"<?php } ?>><?php echo $i; ?></option>
                                    <?php 
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Month:</div>
                                <select id="month" style="width:150px;">
                                    <option value="January" <?php if(date('F') == 'January'){ ?>selected="selected"<?php } ?>>January</option>
                                    <option value="February" <?php if(date('F') == 'February'){ ?>selected="selected"<?php } ?>>February</option>
                                    <option value="March" <?php if(date('F') == 'March'){ ?>selected="selected"<?php } ?>>March</option>
                                    <option value="April" <?php if(date('F') == 'April'){ ?>selected="selected"<?php } ?>>April</option>
                                    <option value="May" <?php if(date('F') == 'May'){ ?>selected="selected"<?php } ?>>May</option>
                                    <option value="June" <?php if(date('F') == 'June'){ ?>selected="selected"<?php } ?>>June</option>
                                    <option value="July" <?php if(date('F') == 'July'){ ?>selected="selected"<?php } ?>>July</option>
                                    <option value="August" <?php if(date('F') == 'August'){ ?>selected="selected"<?php } ?>>August</option>
                                    <option value="September" <?php if(date('F') == 'September'){ ?>selected="selected"<?php } ?>>September</option>
                                    <option value="October" <?php if(date('F') == 'October'){ ?>selected="selected"<?php } ?>>October</option>
                                    <option value="November" <?php if(date('F') == 'November'){ ?>selected="selected"<?php } ?>>November</option>
                                    <option value="December" <?php if(date('F') == 'December'){ ?>selected="selected"<?php } ?>>December</option>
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
                            <thead>
                                <tr>
                                    <th class="text-center">ZONE</th>
                                    <th class="text-center">BARANGAY</th>
                                    <th class="text-center">BEGINNING BALANCE</th>
                                    <th class="text-center">BILLED</th>
                                    <th class="text-center">COLLECTIONS</th>
                                    <th class="text-center">%</th>
                                    <th class="text-center">BALANCE</th>
                                    <th class="text-center">TOTAL COLLECTIONS</th>
                                    <th class="text-center">COLLECTIBLES</th>
                                    <th class="text-center">%</th>
                                    <th class="text-center">ENDING BALANCE COLLECTIBLES</th>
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
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
    $('#zone').select2();

    /*$('.date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });*/

    $("#date_from,#date_to").datepicker( {
        format: "yyyy-mm-dd"
    });

    $('#filter').on('click', function(){
        $post = {
            // date_from:  $('#date_from').val(),
            // date_to: $('#date_to').val(),
            // zone_id : $('#zone option:selected').attr('data-zone')
            year: $('#year option:selected').val(),
            month: $('#month option:selected').val()
        };

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_collection');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to Print?');

        if(!bool){
            return false;
        }

        // var date_from = $('#date_from').val();
        // var date_to = $('#date_to').val();
        // var zone_id = $('#zone option:selected').attr('data-zone');

        // if(zone_id == undefined){
        //     zone_id = '0';
        // }


        // window.open("<?php echo site_url('index.php/prints/collection_print')?>?date_from="+date_from+"&date_to="+date_to+"&zone_id="+zone_id,"_blank");

        var year = $('#year option:selected').val();
        var month = $('#month option:selected').val();

        window.open("<?php echo site_url('index.php/prints/collection_print')?>?year="+year+"&month="+month,"_blank");
    });

    $('#export').on('click',function(){        
        var bool = confirm('Are you sure you want to Export?');

        if(!bool){
            return false;
        }

        // var date_from = $('#date_from').val();
        // var date_to = $('#date_to').val();
        // var zone_id = $('#zone option:selected').attr('data-zone');

        // if(zone_id == undefined){
        //     zone_id = '0';
        // }
        
        // window.open("<?php echo site_url('index.php/billing/export_collection_report')?>?date_from="+date_from+'&date_to='+date_to+'&zone_id='+zone_id,"_blank");

        var year = $('#year option:selected').val();
        var month = $('#month option:selected').val();

        window.open("<?php echo site_url('index.php/billing/export_collection_report')?>?year="+year+'&month='+month,"_blank");
    });

});
</script>