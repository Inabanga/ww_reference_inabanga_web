<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-4">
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

                            <div class="form-group inline">
                                <span id="filter" class="btn btn-round btn-primary">Search</span>
                            </div>

                            <!-- <div class="form-group inline">
                                <span id="print" class="btn btn-round btn-primary">Print</span>
                            </div> -->

                        </div>
                    </div><br>

                    
                    <br><br>

                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Applicant No</th>
                                    <th class="text-center">Account No</th>
                                    <th class="text-center">Reference No</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Address</th>
                                    <th class="text-center">Zone</th>
                                    <th class="text-center">Book</th>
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

<script type="text/javascript">
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});

    $('.date_from,.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    //get applicants list (default)
    $post = {
        date_from: $('.date_from').val(),
        date_to: $('.date_to').val()
    }

    $.fancybox.showLoading();
    $.post('<?php echo site_url('index.php/application_installation_setup/get_applicants_list_default');?>',$post,function(response){
        $.fancybox.hideLoading();
        $('.data_content').html(response);
    });

    //get applicants list (filter)
    $('#filter').on('click', function(){
        $post = {
            date_from: $('.date_from').val(),
            date_to: $('.date_to').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/get_applicants_list');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    //print applicants list
    $('#print').on('click',function(){
        var date_from = $('.date_from').val();
        var date_to = $('.date_to').val();

        window.open("<?php echo site_url('index.php/prints/applicants_list')?>?date_from="+date_from+"&date_to="+date_to,"_blank");
    });

});
</script>