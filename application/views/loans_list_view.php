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
                                <a href="<?php echo site_url('index.php/home/loans_add');?>" style="cursor:pointer;"><span class="btn btn-round btn-primary">Add Loans</span></a>
                            </div>
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                        <table id="loans_list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">RELEASED</th>
                                    <th class="text-center">NAME</th>
                                    <th class="text-center">LOAN #</th>
                                    <th class="text-center">PRINCIPAL</th>
                                    <th class="text-center">INTEREST %</th>
                                    <th class="text-center">INTEREST</th>
                                    <th class="text-center">DUE</th>
                                    <th class="text-center">BALANCE</th>
                                    <th class="text-center">LAST PAYMENT</th>
                                    <th class="text-center">STATUS</th>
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
    $('#loans_list_table').DataTable({keys:true});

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

        $.post('<?php echo site_url('index.php/loans/get_loan_list');?>',$post,function(response){
            if(response > '1'){
                $('.data_content').html(response);
            }
        });
    });

    $('body').on('click','#delete',function(){
        var id = $(this).attr('data-id');

        if(confirm('Are you sure you want to Cancel?')){
            $.post('<?php echo site_url('index.php/loans/delete');?>',{id:id},function(response){   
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

    $('body').on('click','#list',function(){
        var bool = confirm('Are you sure you want to View Details?');

        if(!bool){
            return false;
        }

        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/loans/lists');?>',{id:id},function(response){
            $.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
        });
    });
});
</script>