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
                                <div class="control-label" style="text-align:left;">Month</div>
                                <input type="text" class="form-control month date-picker" value="<?php echo date('m/Y');?>">
                            </div> -->

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date</div>
                                <input type="text" class="form-control date date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>
 
                            <div class="form-group inline">
                                <span id="filter" class="btn btn-round btn-primary">Search</button>
                            </div>

                            <div class="form-group inline">
                                <span id="print" class="btn btn-round btn-primary">Print</button>
                            </div>
                        </div>
                    </div>
                    <br><br><br>
                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Classification</th>
                                    <th class="text-center">Total</th>
                                    <th class="text-center">0-10</th>
                                    <th class="text-center">11-20</th>
                                    <th class="text-center">21-30</th>
                                    <th class="text-center">31-40</th>
                                    <th class="text-center">41 Up</th>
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

    $('.date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#filter').on('click',function(){
        $post = {
            daily : $('.date').val()
        }

        $.post('<?php echo site_url('index.php/home/get_consumption_pattern');?>',$post,function(response){
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to print Consumption Pattern?');

        if(!bool){
            return false;
        }

        var date = $('.date').val();

        window.open('<?php echo site_url("index.php/prints/consumption_pattern_print");?>'+'?date='+date,'_blank');
    });
});
</script>