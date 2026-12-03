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
                                <div class="control-label" style="text-align:left;">Month</div>
                                <input type="text" class="form-control month date-picker" value="<?php echo date('m/Y');?>">
                            </div>

                            <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date</div>
                                <input type="text" class="form-control dateto date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>
 -->
                            <div class="form-group inline">
                                <span id="filter" class="btn btn-round btn-primary">Search</button>
                            </div>

                            <!-- <div class="form-group inline">
                                <span id="print" class="btn btn-round btn-primary">Print</button>
                            </div>
 -->                        </div>
                    </div>
                    <br><br><br>
                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">TELLER</th>
                                    <th class="text-center">PAYMENT</th>
                                    <th class="text-center">CURRENT</th>
                                    <th class="text-center">CURRENT YR.</th>
                                    <th class="text-center">PREVIOUS YR.</th>
                                    <th class="text-center">PENALTY</th>
                                    <th class="text-center">DISC</th>
                                    <th class="text-center">ADVANCES</th>
                                    <th class="text-center">OTHERS</th>
                                    <th class="text-center">BILL COLL.</th>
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
    $('#list_table1').DataTable({keys:true});

    $('.month').datepicker({
        format: "mm/yyyy",
        viewMode: "months",
        minViewMode: "months"
    });

    $('#filter').on('click',function(){
        var month = $('.month').val();
        var res = month.split('/');
        var res0 = res[0];
        var res1 = res[1];
        
        $post = {
            monthly_coll : res0 + '/<?php echo date('d');?>/' + res1
        }

        $.post('<?php echo site_url('index.php/payment/get_monthly_collection');?>',$post,function(response){
            $('.data_content').html(response);
        });
    });

    // $('.datefrom,.dateto').daterangepicker({
    //     singleDatePicker: true,
    //     calender_style: "picker_4"
    // }, function(start, end, label) {
    //     console.log(start.toISOString(), end.toISOString(), label);
    // });

    /*$('#filter').on('click',function(){
        $post = {
            datefrom : $('.datefrom').val(),
            dateto : $('.dateto').val()
        }

        $.post('<?php echo site_url('index.php/payment/get_daily_collection');?>',$post,function(response){
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to Monthly Billing?');

        if(!bool){
            return false;
        }

        var datefrom = $('.datefrom').val();
        var dateto = $('.dateto').val();

        window.open('<?php echo site_url("index.php/prints/daily_collection_print");?>'+'?datefrom='+datefrom+'&dateto='+dateto,'_blank');
    });*/
});
</script>