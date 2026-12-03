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
                                <input type="text" class="form-control date-picker" id="month" value="<?php echo date('m/Y');?>">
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
                                <button id="print" class="btn btn-round btn-primary" data-name="zone">Print</button>
                            </div>
                            <div class="form-group inline">
                                <button id="export" class="btn btn-round btn-success" data-name="zone">Export</button>
                            </div>
                       </div>
                    </div>
                    <br><br><br>
                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">ZONE</th>
                                    <th class="text-center">USAGE (cu.m.)</th>
                                    <th class="text-center">WATER SALES</th>
                                    <th class="text-center">PENALTY</th>
                                    <th class="text-center">DISCOUNT</th>
                                    <th class="text-center">SENIOR CITIZEN</th>
                                    <th class="text-center">BILLS PAID IN ADVANCE</th>
                                    <th class="text-center">CONNECTIONS BILLED</th>
                                    <th class="text-center">BILLS ISSUED</th>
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

    $('#month').datepicker({
        format: "mm/yyyy",
        viewMode: "months",
        minViewMode: "months"
    });

    var month = $('#month').val();
    var res = month.split('/');
    var res0 = res[0];
    var res1 = res[1];

    $('#filter').on('click',function(){
        var month = $('#month').val();
        var res = month.split('/');
        var res0 = res[0];
        var res1 = res[1];

        $post = {
            monthly_bill : res0 + '/<?php echo date('d');?>/' + res1
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_monthly_billing');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    var temp = 'Zone';

    $('body').on('click','#byzone-tab',function(){ temp = 'Zone'; });

    $('body').on('click','#bydate-tab',function(){ temp = 'Date'; });

    $('#print').on('click',function(){

        var month = $('#month').val();
        var res = month.split('/');
        var res0 = res[0];
        var res1 = res[1];

        var bool = confirm('Are you sure you want to print Monthly Billing by ' + temp + '?');

        if(!bool){
            return false;
        }

        if(temp == 'Zone'){
            window.open('<?php echo site_url("index.php/prints/monthly_billing_byzone_print");?>'+'?month='+ res0 + '/<?php echo date('d');?>/' + res1,'_blank');
        }else if(temp == 'Date'){
            window.open('<?php echo site_url("index.php/prints/monthly_billing_bydate_print");?>'+'?month='+ res0 + '/<?php echo date('d');?>/' + res1,'_blank');
        }

        // var datefrom = $('.datefrom').val();
        // var dateto = $('.dateto').val();

        // window.open('<?php echo site_url("index.php/prints/daily_collection_print");?>'+'?datefrom='+datefrom+'&dateto='+dateto,'_blank');
    });

    $('#export').on('click',function(){
        var month = $('#month').val();
        var res = month.split("/");
        var res0 = res[0];
        var res1 = res[1];
        
        var bool = confirm('Are you sure you want to Export?');

        if(!bool){
            return false;
        }
        
        if(temp == 'Zone'){
            document.location.href = "<?php echo site_url('index.php/billing/export_monthly_billing_byzone?month=');?>" + res0 + '/<?php echo date('d');?>/' + res1;
        }else if(temp == 'Date'){
            document.location.href = "<?php echo site_url('index.php/billing/export_monthly_billing_bydate?month=');?>" + res0 + '/<?php echo date('d');?>/' + res1;
        }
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
    });*/

});
</script>