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
                                <div class="control-label" style="text-align:left;">Date</div>
                                <input type="text" class="form-control date_to date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>

                            <div class="form-group inline">
                                <span id="filter" class="btn btn-round btn-primary">Search</button>
                            </div>

                            <div class="form-group inline">
                                <span id="print" class="btn btn-round btn-primary">Print</button>
                            </div>

                            <div class="form-group inline">
                                <span id="export" class="btn btn-round btn-success">Export</button>
                            </div>

                            <!-- <div class="form-group inline">
                                <span id="beg_balance" class="btn btn-round btn-info">Input Accounts Receivables</button>
                            </div> -->
                        </div>
                    </div>
                    <br><br><br>
                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center" colspan="4"></th>
                                    <!-- <th class="text-center">DISCOUNT</th> -->
                                    <th class="text-center" colspan="5" >Days in Arrears</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <tbody id="listtr">
                                <tr>
                                    <th class="text-center">Zone</th>
                                    <th class="text-center">Total Receivables</th>
                                    <th class="text-center">Current</th>
                                    <th class="text-center">Total Arrears</th>
                                    <th class="text-center">16 - 30</th>
                                    <th class="text-center">31 - 60</th>
                                    <th class="text-center">61 - 90</th>
                                    <th class="text-center">91 - 120</th>
                                    <th class="text-center">Over 120</th>
                                    <th class="text-center">No. of Conns</th>
                                </tr>  
                            </tbody>           
                        </table>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){

    $('.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    var temp = "ALL";

    $('body').on('click','#all-tab',function(){ temp = 'ALL'; });
    $('body').on('click','#active-tab',function(){ temp = 'ACTIVE'; });
    $('body').on('click','#inactive-tab',function(){ temp = 'INACTIVE'; });

    $('#filter').on('click',function(){
        var date = $('.date_to').val();

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_aging_account_receivable');?>',{date : date},function(response){
            if(response > '1'){
                $.fancybox.hideLoading();
                $('.data_content').html(response);
            }
        });
    });

    $('#beg_balance').on('click',function(){

        window.location.href = "<?php echo site_url('index.php/home/beg_balance')?>";
    });

    $('#print').on('click',function(){
        var date = $('.date_to').val();

        if(temp == 'ALL'){window.open("<?php echo site_url('index.php/prints/accounts_receivable_print_all')?>?date="+date,"_blank");}
        else if(temp == 'ACTIVE'){window.open("<?php echo site_url('index.php/prints/accounts_receivable_print_active')?>?date="+date,"_blank");}
        else if(temp == 'INACTIVE'){window.open("<?php echo site_url('index.php/prints/accounts_receivable_print_inactive')?>?date="+date,"_blank");}

    });

    $('#export').on('click',function(){
        var date = $('.date_to').val();

        if(temp == 'ALL'){window.open("<?php echo site_url('index.php/billing/export_accounts_receivable_all')?>?date="+date,"_blank");}
        else if(temp == 'ACTIVE'){window.open("<?php echo site_url('index.php/billing/export_accounts_receivable_active')?>?date="+date,"_blank");}
        else if(temp == 'INACTIVE'){window.open("<?php echo site_url('index.php/billing/export_accounts_receivable_inactive')?>?date="+date,"_blank");}

    });
});
</script>