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

                            <div class="form-group inline">
                                <a href="<?php echo site_url('index.php/home/create_promissory');?>" style="cursor:pointer;"><span class="btn btn-round btn-primary">Create Promissory</span></a>
                            </div>
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">TRANS NO</th>
                                    <th class="text-center">TRANS DATE</th>
                                    <th class="text-center">CUSTOMER</th>
                                    <th class="text-center">AMOUNT</th>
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

        $.post('<?php echo site_url('index.php/promissory/get_promissory_list');?>',$post,function(response){
            if(response > '1'){
                $('.data_content').html(response);
            }
        });
    });

    $('body').on('click','#delete',function(){
        var id = $(this).attr('data-id');

        if(confirm('Are you sure you want to Cancel?')){
            $.post('<?php echo site_url('index.php/promissory/delete');?>',{id:id},function(response){   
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

    $('body').on('click','#details',function(){
        var id = $(this).attr('data-id');
        var customer_id = $(this).attr('data-customerid');

        var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/promissory/details');?>',{id:id,customer_id:customer_id},function(response){
            $.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
        });
    });

    $('body').on('click','.update_term',function(){
        var term_date = $(this).closest('tr').find('.term_date').val();
        var id = $(this).attr('data-id');
        var trans_id = $(this).attr('data-transid');
        var trans_date = $(this).attr('data-transdate');
        var customer_id = $(this).attr('data-customerid');

        var bool = confirm('Are you sure you want to Update Date?');

        if(!bool){
            return false;
        }

        $post = {
            term_date : term_date,
            id : id,
            trans_id : trans_id,
            trans_date : trans_date,
            customer_id : customer_id
        }

        $.post('<?php echo site_url('index.php/promissory/update_term_date');?>',$post,function(response){   
            if($.trim(response) == '1'){
                alert('Successfully Updated Term Date!');
                $.fancybox.close();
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
});
</script>