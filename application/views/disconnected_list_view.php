<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-12">
                           <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Zone</div>
                                <select id="zone" style="width:350px;">
                                    <option value="0"> - Select - </option>
                                    <?php
                                        if(count($zone) > 0){
                                            foreach($zone as $row){
                                    ?>
                                    <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" data-book="<?php echo $row['book'];?>"><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div> -->

                            <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Book</div>
                                <select id="book" style="width:350px;">
                                    <option value="0"> - Select - </option>
                                    <?php
                                        if(count($book) > 0){
                                            foreach($book as $row){
                                    ?>
                                    <option value="<?php echo $row['id'];?>"><?php echo $row['book_name'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div> -->
                        </div>

                        <div class="col-md-12" style="text-align:right;">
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

                            <div class="form-group inline">
                                <button id="print" class="btn btn-round btn-success">Print</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="data_content table-responsive">

                        <div id="disconnected_table" style="overflow-x:auto;">
                            <table id="disconnected_datatable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ACCOUNT NO</th>
                                        <th>CUSTOMER</th>
                                        <th>CONTACT No</th>
                                        <th>ADDRESS</th>
                                        <th>TELLER REMINDER</th>
                                        <th>STAG PAY</th>
                                        <th>METER INFO</th>
                                        <th>PRDG</th>
                                        <th>BALANCE</th>
                                        <th>PRVPYMT</th>
                                        <th>STATUS</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                </tbody>
                            </table>
                        </div>

                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#zone,#book').select2();
    $('#disconnected_datatable').DataTable({keys:true});

    $('.date_from,.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#filter').on('click',function(){
         $post = {
            date_from : $('.date_from').val(),
            date_to : $('.date_to').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_disconnected_list_bymonth');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to Print Disconnected List?');

        if(!bool){
            return false;
        }

        var date_from = $('.date_from').val();
        var date_to = $('.date_to').val();

        // var zone_id = $('#zone option:selected').attr('data-zone');
        // var book_id = $('#zone option:selected').attr('data-book');

        window.open('<?php echo site_url("index.php/prints/disconnected_print");?>'+'?date_from='+date_from+'&date_to='+date_to,'_blank');
    });

    $('body').on('click','#reopen',function(){
        var bool = confirm('Are you sure to reconnect this Consumer ?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id'),
            name : $(this).attr('data-name')
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/reconnect');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Consumer Successfully Reconnected!');
                window.location.href = "<?php echo site_url('index.php/home/disconnected_list');?>";             
            }
        });
    });

    // $('#zone').on('change',function(){
    //     $post = {
    //         zone_id : $('#zone option:selected').attr('data-zone'),
    //         book_id : $('#zone option:selected').attr('data-book')
    //     }

    //     $.fancybox.showLoading();
    //     $.post('<?php echo site_url('index.php/billing/get_disconnected_list');?>',$post,function(response){
    //         $.fancybox.hideLoading();
    //         $('.data_content').html(response);
    //     });
    // });
});
</script>