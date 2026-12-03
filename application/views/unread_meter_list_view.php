<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-4" id="update_bill">
                        </div>

                        <div class="col-md-8" style="text-align:right;">
                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date From</div>
                                <input type="text" class="form-control date_from date-picker" value="<?php echo date('m'.'/01/'.'Y');?>">
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date To</div>
                                <input type="text" class="form-control date_to date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>

                            <div class="form-group inline zone">
                                <div class="control-label" style="text-align:left;">Zone</div>
                                <select id="zoneid" style="width:350px;">
                                    <option value="0"> - Select - </option>
                                    <?php
                                        if(!empty($zone)){
                                            foreach($zone as $row){
                                    ?>
                                    <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" data-book="<?php echo $row['book']; ?>"><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group inline">
                                <span id="filter" class="btn btn-round btn-primary">Search</span>
                            </div>

                            <div class="form-group inline">
                                <span id="print" class="btn btn-round btn-primary">Print</span>
                            </div>
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Account No</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Address</th>
                                    <th class="text-center">Rate</th>
                                    <th class="text-center">Meter No.</th>
                                    <th class="text-center">Meter Brand</th>
                                    <th class="text-center">Sequence No.</th>
                                    <th class="text-center">Ave. Usage</th>
                                    <th class="text-center">Prev. Reading Date</th>
                                    <th class="text-center">Present Reading Date</th>
                                    <th class="text-center">Due Date</th>
                                    <th class="text-center">Disconnection Date</th>
                                    <th class="text-center">Penalty Date</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>                            
                        </table>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
    $('#zoneid').select2();

    $('.date_from').daterangepicker({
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
    });

    //filter unread meters
    $('#filter').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val(),
            zone_id : $('#zoneid option:selected').attr('data-zone'),
            book_id : $('#zoneid option:selected').attr('data-book')
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_unread_meters');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    //print unread meters list
    $('#print').on('click',function(){
        $datefrom = $('.date_from').val();
        $dateto = $('.date_to').val();
        $zone_id = $('#zoneid option:selected').attr('data-zone');
        $book_id = $('#zoneid option:selected').attr('data-book');
        
        window.open("<?php echo site_url('index.php/prints/unread_meter_list');?>?date_from="+$datefrom+"&date_to="+$dateto+"&zone_id="+$zone_id+"&book_id="+$book_id,"_blank");
    });
});
</script>