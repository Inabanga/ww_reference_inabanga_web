<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-10" style="text-align:right;">
                           <div class="form-group">
                                <input type="hidden" id="orno_id" />
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Payment Transaction Date</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" class="form-control date_to date-picker" value="<?php echo (!empty($list))? date('m/d/Y',strtotime($list['trans_date'])):date('m/d/Y');?>">
                                </div>
                            </div>
                            <?php if(!empty($list)){ ?>
                                <span type="button" id="update" class="btn btn-round btn-success" data-id="<?php echo $id;?>">Update</span>
                            <?php }else{ ?>
                                 <button type="button" id="save" class="btn btn-round btn-success">Save</button>   
                            <?php } ?>
                        </div>
                    </div><hr>

                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">TRANS DATE</th>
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
    var id = "<?php echo $this->session->userdata('id');?>";

    $('#list_table').DataTable();

    $('.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    //display data
    $.post('<?php echo site_url('index.php/payment_transdate_setup/get_all_data');?>',function(response){
        $('.data_content').html(response);
    });

    //update payment trans date setup
    $('#update').on('click',function(){
        $post = {
            id : $(this).attr('data-id'),
            date : $('.date_to').val(),
            user_id : id
        }

        $.post('<?php echo site_url('index.php/payment_transdate_setup/update_payment_transdate');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Updated');
                window.location.href = "<?php echo site_url('index.php/home/paymentsched_setup');?>";             
            }
        });
    });

    //save payment trans date setup
    $('body').on('click','#save',function(){
        //check db if exist
        $.post('<?php echo site_url('index.php/payment_transdate_setup/check_data');?>',function(response){
            if(response > 0){
                alert('Transaction Date already set.');
                return false;
            }else{
            	$post = {
            		id : id,
            		date : $('.date_to').val()
            	}

                //save
                $.post('<?php echo site_url('index.php/payment_transdate_setup/save_payment_transdate');?>',$post,function(response){
                    if($.trim(response) == '1'){
                        alert('Successfully Save');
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
    });

    //delete payment trans date setup
    $('body').on('click','#delete',function(){
        var id = $(this).attr('data-id');

        $.post('<?php echo site_url('index.php/payment_transdate_setup/delete');?>',{id : id},function(response){
            if($.trim(response) == '1'){
                alert('Successfully Deleted!');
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

    $('body').on('click','#edit',function(){
        var id = $(this).attr('data-id');

        window.location.href = "<?php echo site_url('index.php/home/paymentsched_setup');?>?id=" + id;
    });
});
</script>