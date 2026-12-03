<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-2">
                        </div>

                        <div class="col-md-10" style="text-align:right;">
                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">As Of:</div>
                                <input type="text" id="date" class="form-control date-picker" style="width:200px;" value="<?php echo date('m/d/Y');?>">
                            </div>

                            <div class="form-group inline zone">
                                <div class="control-label" style="text-align:left;">Zone</div>
                                <select id="zone" style="width:150px;">
                                    <option value="0" data-zone='0'>ALL</option>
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
                                    <div class="control-label" style="text-align:left;">Status</div>
                                    <select id="status" style="width:150px;">
                                        <option value="ACTIVE" selected="selected">ACTIVE</option>
                                        <option value="DISCONNECTED">DISCONNECTED</option>
                                        <option value="INACTIVE">INACTIVE</option>
                                    </select>
                                </div>

                                <div class="form-group inline">
                                    <span id="filter" class="btn btn-round btn-primary">Filter</span>
                                    <span id="print" class="btn btn-round btn-primary">Print</span>
                                    <span id="export" class="btn btn-round btn-success">Export</span>
                                </div>
                            </div>
                        </div>
                    </div><br>

                    
                    <br><br>

                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">ACCOUNT NO</th>
                                    <th class="text-center">REFERENCE NO.</th>
                                    <th class="text-center">NAME</th>
                                    <th class="text-center">AMOUNT</th>
                                    <th class="text-center">DUE DATE</th>
                                </tr>
                            </thead>                            
                        </table>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script type="text/javascript">
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
    $('#zone').select2();
    $('#status').select2();

    // $('.date').daterangepicker({
    //     singleDatePicker: true,
    //     calender_style: "picker_4"
    // }, function(start, end, label) {
    //     console.log(start.toISOString(), end.toISOString(), label);
    // });

    $("#date").datepicker( {
        format: "mm/dd/yyyy"
    });

    $('#filter').on('click', function(){
        $post = {
            date:  $('#date').val(),
            zone_id : $('#zone option:selected').attr('data-zone')
        };

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_delinquincy');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var date = $('#date').val();
        var zone_id = $('#zone option:selected').attr('data-zone');

        window.open("<?php echo site_url('index.php/prints/delinquincy_print')?>?date="+date+'&zone_id='+zone_id,"_blank");
    });

    $('#export').on('click',function(){
        var date = $('#date').val();
        var zone_id = $('#zone option:selected').attr('data-zone');
        
        var bool = confirm('Are you sure you want to Export?');

        if(!bool){
            return false;
        }

        document.location.href = "<?php echo site_url('index.php/billing/export_delinquency_report?date=');?>"+date+'&zone_id='+zone_id;
    });


    $('body').on('click','#print_i',function(){
        var id = $(this).attr('data-id');

        window.open("<?php echo site_url('index.php/prints/delinquincy_i_print')?>?id="+id,"_blank");
    });
});
</script>