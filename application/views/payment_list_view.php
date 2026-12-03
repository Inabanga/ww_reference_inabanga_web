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
                                <div class="control-label" style="text-align:left;">Date From</div>
                                <input type="text" class="form-control date_from date-picker" value="<?php echo date('m'.'/01/'.'Y');?>">
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date To</div>
                                <input type="text" class="form-control date_to date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>

                            <div class="form-group inline">
                                <span id="filter" class="btn btn-round btn-primary">Search</button>
                            </div>

                            <!-- <div class="form-group inline">
                                <span id="compute" class="btn btn-round btn-info">Compute</button>
                            </div> -->

                            <!-- <div class="form-group inline">
                                <a href="<?php echo site_url('index.php/home/create_payment');?>" style="cursor:pointer;"><span class="btn btn-round btn-primary">Create Payment</span></a>
                            </div> -->
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">TRANS NO</th>
                                    <th class="text-center">TRANS DATE</th>
                                    <th class="text-center">CUSTOMER</th>
                                    <th class="text-center">PAYMENT AMOUNT</th>
                                    <th class="text-center">ACTION</th>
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

    $('.date_from').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#filter').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val()
        }

        $.post('<?php echo site_url('index.php/payment/get_payment_list');?>',$post,function(response){
            $('.data_content').html(response);
        });
    });

    $('body').on('click','#delete',function(){
        var id = $(this).attr('data-id');

        if(confirm('Are you sure you want to Cancel?')){
            $.post('<?php echo site_url('index.php/payment/delete');?>',{id:id},function(response){   
                if($.trim(response) == '1'){
                    alert('Successfully Deleted');
                    location.reload('true');             
                }
            }).error(function(x,e){ 
                if(x.status==0){
                    alert('You are offline!!\n Please Check Your Network.');
                }else if(x.status==404){
                    alert('Requested URL not found.');
                }else if(x.status==500){
                    alert('Internel Server Error.');
                }else if(e=='parsererror'){
                    alert('Error.\nParsing JSON Request failed.');
                }else if(e=='timeout'){
                    alert('Request Time out.');
                }else{
                    alert('Unknow Error.\n'+x.responseText);
                }
            });
        }
    });

    $('#compute').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val()
        }

        $.post('<?php echo site_url('index.php/payment/compute');?>',$post,function(response){   
            if($.trim(response) == '1'){
                alert('Successful.');
                location.reload('true');             
            }
        }).error(function(x,e){ 
            if(x.status==0){
                alert('You are offline!!\n Please Check Your Network.');
            }else if(x.status==404){
                alert('Requested URL not found.');
            }else if(x.status==500){
                alert('Internel Server Error.');
            }else if(e=='parsererror'){
                alert('Error.\nParsing JSON Request failed.');
            }else if(e=='timeout'){
                alert('Request Time out.');
            }else{
                alert('Unknow Error.\n'+x.responseText);
            }
        });
    });

    $('body').on('click','#print_payment',function(){
        var id = $(this).attr('data-id');

        window.open('<?php echo site_url('index.php/payment/print_payment');?>/'+id);
    });

    $('body').on('click','#print_cashiering',function(){
        var id = $(this).attr('data-id');

        window.open('<?php echo site_url('index.php/payment/print_cashiering');?>/'+id);
    });
});
</script>