<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-12">
                           <div class="form-group inline">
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
                            </div>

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

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date</div>
                                <input type="text" class="form-control datem date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>

                            <div class="form-group inline">
                                <button id="search" class="btn btn-round btn-success">Search</button>
                                <button id="print" class="btn btn-round btn-success">Print</button>
                                <button id="exception" class="btn btn-round btn-success">Penalty Deactivation</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="data_content table-responsive">

                        <div id="penalty_table" style="overflow-x:auto;">
                            <table id="penalty_datatable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Account No</th>
                                        <th>Customer Name/Address</th>
                                        <th>Meter No/Brand</th>
                                        <th>Water Rate</th>
                                        <th>Current Reading</th>
                                        <th>Previous Reading</th>
                                        <th>Usage</th>
                                        <th>Amount</th>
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
    $('#penalty_datatable').DataTable({keys:true});
    $('.datem').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to Print Penalty List?');

        if(!bool){
            return false;
        }

        var zone_id = $('#zone option:selected').attr('data-zone');
        var book_id = $('#zone option:selected').attr('data-book');
        var datem = $('.datem').val();

        window.open('<?php echo site_url("index.php/prints/penalty_print");?>'+'?zone_id='+zone_id+'&book_id='+book_id+'&datem='+datem,'_blank');
    });

    $('#search').on('click',function(){
        $post = {
            zone_id : $('#zone option:selected').attr('data-zone'),
            book_id : $('#zone option:selected').attr('data-book'),
            datem : $('.datem').val()
        } 

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_penalty_list');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#exception').on('click',function(){
        var bool = confirm('Are you sure you want to Deactivate Penalty?');

        if(!bool){
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/deactivate_penalty');?>',function(response){
            $.fancybox.hideLoading();
            if(response != '0'){
                alert("Penalty Deactivate!");
            }
        });
    });

});
</script>