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

                            <div class="form-group inline zone">
                                <div class="control-label" style="text-align:left;">Zone</div>
                                <select id="zone" style="width:150px;">
                                    <option value="0" data-zone="0">ALL</option>
                                    <?php
                                        if(count($zone) > 0){
                                            foreach($zone as $row){
                                    ?>
                                    <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" ><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>

                                <div class="form-group inline">
                                    <span id="filter" class="btn btn-round btn-primary">Search</span>
                                    <span id="print" class="btn btn-round btn-primary">Print</span> </span>
                                    <!-- <span id="export" class="btn btn-round btn-success">Export</span> -->
                                </div>
                            </div>

                        </div>
                    </div>
                    <br><br><br>
                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center" colspan="6"></th>
                                    <!-- <th class="text-center">DISCOUNT</th> -->
                                    <th class="text-center" colspan="5" >Days in Arrears</th>
                                </tr>
                            </thead>
                            <tbody id="listtr">
                                <tr>
                                    <th class="text-center">Account No.</th>
                                    <th class="text-center">Reference No.</th>
                                    <th class="text-center">Name</th>
                                    <th class="text-center">Total Receivables</th>
                                    <th class="text-center">Current</th>
                                    <th class="text-center">16 - 30</th>
                                    <th class="text-center">31 - 60</th>
                                    <th class="text-center">61 - 90</th>
                                    <th class="text-center">91 - 120</th>
                                    <th class="text-center">Over 120</th>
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
    $('#zone').select2();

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
        var project_id = $('#zone option:selected').val();
        var zone_id = $('#zone option:selected').attr('data-zone');
        // var book_id = $('#zone option:selected').attr('data-book');

        $post = {
            date : date,
            zone_id : zone_id,
            project_id : project_id
            // book_id : book_id
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_aging_ar_details');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#beg_balance').on('click',function(){

        window.location.href = "<?php echo site_url('index.php/home/beg_balance')?>";
    });

    $('#print').on('click',function(){
        var date = $('.date_to').val();
        var project_id = $('#zone option:selected').val();
        var zone_id = $('#zone option:selected').attr('data-zone');

        window.open("<?php echo site_url('index.php/prints/aging_ar_print')?>?date="+date+'&project_id='+project_id+'&zone_id='+zone_id,"_blank");

        /*if(temp == 'ALL'){window.open("<?php echo site_url('index.php/prints/accounts_receivable_print_all')?>?date="+date,"_blank");}
        else if(temp == 'ACTIVE'){window.open("<?php echo site_url('index.php/prints/accounts_receivable_print_active')?>?date="+date,"_blank");}
        else if(temp == 'INACTIVE'){window.open("<?php echo site_url('index.php/prints/accounts_receivable_print_inactive')?>?date="+date,"_blank");}*/

    });

    $('#export').on('click', function() {
        var bool = confirm('Are you sure you want to Export?');
        if (!bool) {
            return false;
        }

        var date = $('.date_to').val();
        var project_id = $('#zone option:selected').val();
        var zone_id = $('#zone option:selected').attr('data-zone');
        // var book_id = $('#zone option:selected').attr('data-book');

        $post = {
            date : date,
            zone_id : zone_id,
            project_id : project_id
            // book_id : book_id
        }

        // document.location.href =
        //     "<?php echo site_url('index.php/billing/run_export/');?>" +  zone_id + "&book_id=" + book_id;

    });

});
</script>