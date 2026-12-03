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
                                <input type="text" id="read_date" class="form-control date-picker" style="width:200px;" value="<?php echo date('m/Y');?>">
                            </div>

                            <div class="form-group inline zone">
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

                                <div class="form-group inline">
                                    <span id="filter" class="btn btn-round btn-primary">Search</span>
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
                                    <th class="text-center">NAME</th>
                                    <th class="text-center">REFERENCE NO.</th>
                                    <th class="text-center">READING</th>
                                    <th class="text-center">USAGE</th>
                                    <th class="text-center">BILL AMOUNT</th>
                                    <th class="text-center">ARREARS</th>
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

    // $('.date').daterangepicker({
    //     singleDatePicker: true,
    //     calender_style: "picker_4"
    // }, function(start, end, label) {
    //     console.log(start.toISOString(), end.toISOString(), label);
    // });

    $("#read_date").datepicker( {
        format: "mm/yyyy",
        viewMode: "months", 
        minViewMode: "months"
    });

    $('#filter').on('click', function(){
        var month = $('#read_date').val();
        var res = month.split("/");
        var res0 = res[0];
        var res1 = res[1];

        $post = {
            zone_id: $('#zone option:selected').attr('data-zone'),
            book: $('#zone option:selected').attr('data-book'),
            date:  res0+'/01/'+res1
        };

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_billing_prooflist');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var month = $('#read_date').val();
        var res = month.split("/");
        var res0 = res[0];
        var res1 = res[1];

        var zone_id = $('#zone option:selected').attr('data-zone');
        var book = $('#zone option:selected').attr('data-book');
        var date = res0+'/01/'+res1;

        window.open("<?php echo site_url('index.php/prints/billing_prooflist_print')?>?zone_id="+zone_id+'&book='+book+'&date='+date,"_blank");
    });

    $('#export').on('click',function(){
        var month = $('#read_date').val();
        var res = month.split("/");
        var res0 = res[0];
        var res1 = res[1];
        
        var bool = confirm('Are you sure you want to Export?');

        if(!bool){
            return false;
        }
        
        var zone_id = $('#zone option:selected').attr('data-zone');
        var book = $('#zone option:selected').attr('data-book');
        var date = res0+'/01/'+res1;

        document.location.href = "<?php echo site_url('index.php/billing/export_billing_prooflist?zone_id=');?>"+zone_id+'&book_id='+book+'&read_date='+date;
    });

});
</script>