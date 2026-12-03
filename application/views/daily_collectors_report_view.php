<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-4">
                        </div>

                        <div class="col-md-8" style="text-align:right;">
                            <div class="form-group inline" style="display:none;">
                                <div class="control-label" style="text-align:left;">Teller</div>
                                <select id="teller" style="width:350px;">
                                    <option value="0">All</option>
                                    <?php
                                        if(!empty($teller)){
                                            foreach($teller as $row){
                                    ?>
                                    <option value="<?php echo $row['id'];?>"><?php echo $row['user_fullname'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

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
                                    <th class="text-center">Account No.</th>
                                    <th class="text-center">Customer Name</th>
                                    <th class="text-center">Ref No.</th>
                                    <th class="text-center">Amount Collected</th>
                                    <th class="text-center">Current</th>
                                    <th class="text-center">Current Yr.</th>
                                    <th class="text-center">Previous Yrs.</th>
                                    <th class="text-center">Penalty</th>
                                    <th class="text-center">Discount</th>
                                    <th class="text-center">Advances</th>
                                    <th class="text-center">Others</th>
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
    $('#teller').select2();

    $('.date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#filter').on('click',function(){
        $post = {
            daily : $('.date').val(),
            teller : $('#teller option:selected').val()
        }

        $.post('<?php echo site_url('index.php/payment/get_daily_report');?>',$post,function(response){
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to print Daily Collectors Report?');

        if(!bool){
            return false;
        }

        var date = $('.date').val();
        var teller = $('#teller option:selected').val();

        window.open('<?php echo site_url("index.php/prints/daily_collectors_report_print");?>'+'?date='+date+'&teller='+teller,'_blank');
    });

    $('#export').on('click',function(){
        var date = $('.date').val();
        var teller = $('#teller option:selected').val();
        
        var bool = confirm('Are you sure you want to Export?');

        if(!bool){
            return false;
        }

        document.location.href = "<?php echo site_url('index.php/payment/export_daily_collectors_report?date=');?>"+date+'&teller='+teller;
    });

    /*$('#filter').on('click',function(){
        $post = {
            datefrom : $('.datefrom').val(),
            dateto : $('.dateto').val()
        }

        $.post('<?php echo site_url('index.php/payment/get_daily_collection');?>',$post,function(response){
            $('.data_content').html(response);
        });
    });

    */
});
</script>