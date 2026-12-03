<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Zone</div>
                                <select id="zone" style="width:350px;">
                                    <option value="0" data-zone="0"> -Select- </option>
                                    <?php
                                        if(count($zone) > 0){
                                            foreach($zone as $row){
                                    ?>
                                    <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" data-book="<?php echo $row['book'];?>"><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

                            <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Book</div>
                                <select id="book" style="width:350px;">
                                    <option value="0"> - Select - </option>
                                    <?php
                                        if(count($book) > 0){
                                            foreach($book as $row){
                                    ?>
                                    <option value="<?php echo $row['id'];?>"><?php echo $row['book_name'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div> -->

                            <div class="form-group inline" style="display:none;">
                                <div class="control-label" style="text-align:left;">Date</div>
                                <input type="text" class="form-control datem date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>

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

                            <div class="form-group inline">
                                <button id="search" class="btn btn-round btn-success">Search</button>
                                <button id="print" class="btn btn-round btn-success">Print</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="data_content table-responsive">

                        <div id="meter_reading_table" style="overflow-x:auto;">
                            <table id="meter_reading_datatable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Account No</th>
                                        <th>Customer Name/Address</th>
                                        <th>Meter No/Brand</th>
                                        <th>Water Rate</th>
                                        <th>Current Reading</th>
                                        <th>Previous Reading</th>
                                        <th>Usage</th>
                                        <th>Arrears</th>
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
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#zone').select2();
    $('#year').select2();
    $('#month').select2();
    $('#meter_reading_datatable').DataTable({keys:true});
    $('.datem').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

   /* $('.date_from').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });*/

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to Print Meter Reading Form?');

        if(!bool){
            return false;
        }

        var zone_id = $('#zone option:selected').attr('data-zone');
        var book_id = $('#zone option:selected').attr('data-book');
        var datem = $('.datem').val();
        var year = $('#year option:selected').val();
        var month = $('#month option:selected').val();

        window.open('<?php echo site_url("index.php/prints/meter_reading_form_print");?>'+'?zone_id='+zone_id+'&book_id='+book_id+'&datem='+datem+'&year='+year+'&month='+month,'_blank');
    });

    $('#search').on('click',function(){
        $post = {
            zone_id : $('#zone option:selected').attr('data-zone'),
            book_id : $('#zone option:selected').attr('data-book'),
            datem : $('.datem').val(),
            year : $('#year option:selected').val(),
            month : $('#month option:selected').val() 
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_meter_reading_form');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

});
</script>