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
                                <input type="text" id='month' class="form-control date-picker" value="<?php echo date('m/Y');?>">
                            </div>

                            <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date</div>
                                <input type="text" class="form-control dateto date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>
 -->
                            <div class="form-group inline">
                                <span id="filter" class="btn btn-round btn-primary">Search</button>
                            </div>

                            <div class="form-group inline">
                                <span id="print" class="btn btn-round btn-primary">Print</button>
                            </div>

                            <div class="form-group inline">
                                <span id="export" class="btn btn-round btn-success">Export</button>
                            </div>
                        </div>
                    </div>
                    <br><br><br>
                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">Date</th>
                                    <th class="text-center">BAM No.</th>
                                    <th class="text-center">Account No.</th>
                                    <th class="text-center">Customer Name</th>
                                    <th class="text-center">Adjusted Usage</th>
                                    <th class="text-center">Adjusted Amount</th>
                                    <th class="text-center">Penalty</th>
                                    <th class="text-center">Amount Paid</th>
                                    <th class="text-center">Rebates</th>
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

    $('#month').datepicker({
        format: "mm/yyyy",
        viewMode: "months",
        minViewMode: "months"
    });

    var month = "";
    var res = "";
    var res0 = "";
    var res1 = "";

    $('#filter').on('click',function(){
        month = $('#month').val();
        res = month.split('/');
        res0 = res[0];
        res1 = res[1];

        $post = {
            monthly_adjust : res0 + '/<?php echo date('d');?>/' + res1
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_monthly_billing_adjustment');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to print Monthly Billing Adjustment Summary?');

        if(!bool){
            return false;
        }

        var monthly = res0 + '/<?php echo date('d');?>/' + res1;

        window.open('<?php echo site_url("index.php/prints/monthly_billing_adjustment");?>'+'?month='+monthly,'_blank');
    });

    // $('.datefrom,.dateto').daterangepicker({
    //     singleDatePicker: true,
    //     calender_style: "picker_4"
    // }, function(start, end, label) {
    //     console.log(start.toISOString(), end.toISOString(), label);
    // });

    $('#export').on('click',function(){
        month = $('#month').val();
        res = month.split('/');
        res0 = res[0];
        res1 = res[1];
        
        var bool = confirm('Are you sure you want to Export?');

        if(!bool){
            return false;
        }
        
        var date = res0+'/01/'+res1;

        document.location.href = "<?php echo site_url('index.php/billing/export_monthly_billing_adjustment?date=');?>"+date;
    });

    
});
</script>