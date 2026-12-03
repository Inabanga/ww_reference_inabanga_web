<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-12">
                            <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date From</div>
                                <input type="text" class="form-control date_from date-picker" value="<?php echo date('m'.'/01/'.'Y');?>">
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date To</div>
                                <input type="text" class="form-control date_to date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>
 -->
                            <!-- <div class="form-group inline">
                                <p class="control-label" style="text-align:left;">Application Form</p>
                            </div>
 -->
                            <div class="form-group inline">
                                <span id="print" class="btn btn-round btn-primary">Print Application Form</button>
                            </div>
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    /*$('#customer').select2();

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
*/
    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to Print Application Form?');

        if(!bool){
            return false;
        }

        window.open('<?php echo site_url("index.php/prints/application_form_print");?>');
    });
});
</script>