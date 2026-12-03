<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-4" id="update_bill">
                        </div>

                        <div class="col-md-8" style="text-align:right;">
                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;"></div>
                                <select id="mode" class="form-control" style="width:200px;">
                                    <option value="all" > - All Mode - </option>
                                    <option value="meter_reading" selected="selected">Meter Reading</option>
                                    <option value="initial_reading">Initial Reading</option>
                                </select>
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;"></div>
                                <select id="zone" class="form-control" style="width:200px;">
                                    <option value="0" data-zone=""> - Select Zone - </option>
                                    <?php
                                        if(count($zone) > 0){
                                            foreach($zone as $row){
                                    ?>
                                    <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name']?>" data-book="<?php echo $row['book']?>"><?php echo $row['project_name'].$row['book'].' ('.$row['project_location'].')'; ?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>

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
                                <a href="<?php echo site_url('index.php/home/create_billing');?>" style="cursor:pointer;"><span class="btn btn-round btn-primary">Create Meter Reading</span></a>
                            </div>

                            <div class="form-group inline">
                                <span id="post" class="btn btn-round btn-primary" disabled="disabled">Post</span>
                            </div>

                            <div class="form-group inline">
                                <span id="multiple_delete" class="btn btn-round btn-danger" disabled="disabled">Delete</span>
                            </div>
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">&nbsp;</th>
                                    <th class="text-center">TRANS NO</th>
                                    <th class="text-center">TRANS DATE</th>
                                    <th class="text-center">CUSTOMER</th>
                                    <th class="text-center">Reading</th>
                                    <th class="text-center">PAYMENT STATUS</th>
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

    //display data (posted/unposted)
    $('#filter').on('click',function(){
        $post = {
            datefrom : $('.date_from').val(),
            dateto : $('.date_to').val(),
            zone_id : $('#zone option:selected').attr('data-zone'),
            mode : $('#mode option:selected').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_billing_list');?>',$post,function(response){
            if(response > '1'){
                $.fancybox.hideLoading();
                $('.data_content').html(response);
                $('#post').removeAttr('disabled');
                $('#multiple_delete').removeAttr('disabled');
            }
        });
    });

    //multiple delete meter reading
    $('#multiple_delete').on('click',function(){
        var bool = confirm('Are you sure you want to delete it?');

        if(!bool){
            return false;
        }

        var data = new Array();

        var oTable = $("#list_table").DataTable()

        $('.to_post:checkbox:checked',oTable.cells( ).nodes( )).each(function(i,val){
            var obj = {
                reading_id : $(val).closest('tr').find('.to_post').attr('data-id')
            }
            data.push(obj);
        });

        $post = {
            data : JSON.stringify(data)
        }


        if(data.length == 0){
            alert('No Selected Items! Please select at least one item!');
        }else{
            $.fancybox.showLoading();
            $.post('<?php echo site_url('index.php/billing/multiple_delete');?>',$post,function(response){
                if($.trim(response) == '1'){
                    $.fancybox.hideLoading();
                    alert('Successfully Deleted');
                    $('#post').addClass('disabled');
                    $('#multiple_delete').addClass('disabled');
                    window.location.href = "<?php echo site_url('index.php/home/billing_list');?>";             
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

    //post meter reading
    $('#post').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();

        var oTable = $("#list_table").DataTable()

        $('.to_post:checkbox:checked',oTable.cells( ).nodes( )).each(function(i,val){
            var obj = {
                reading_id : $(val).closest('tr').find('.to_post').attr('data-id'),
                amount : $(val).closest('tr').find('td:eq(11)').text(),
                usage : $(val).closest('tr').find('td:eq(9)').text()
            }
            data.push(obj);
        });

        $post = {
            data : JSON.stringify(data)
        }


        if(data.length == 0){
            alert('No Selected Items! Please select at least one item!');
        }else{
            $('#post').attr('disabled','disabled');

            $.fancybox.showLoading();
            $.post('<?php echo site_url('index.php/billing/save_posted');?>',$post,function(response){
                if($.trim(response) == '1'){
                    $.fancybox.hideLoading();
                    alert('Successfully Save');
                    $('#post').addClass('disabled');
                    $('#post').html('Successfully Posted');
                    window.location.href = "<?php echo site_url('index.php/home/billing_list');?>";             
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

    //delete meter reading
    $('body').on('click','#delete',function(){
        var id = $(this).attr('data-id');

        if(confirm('Are you sure you want to Cancel?')){
            $.post('<?php echo site_url('index.php/billing/delete');?>',{id:id},function(response){   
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

    $('body').on('click','#edit',function(){
        var id = $(this).attr('data-id');

        if(confirm('Are you sure you want to Edit?')){
            $.fancybox.showLoading();

            window.location.href = "<?php echo site_url('index.php/home/update_billing');?>?id=" + id;
            // $.post('<?php echo site_url('index.php/billing/get_billing');?>',{id:id},function(response){
            //     $.fancybox.hideLoading();
            //     $('.x_content').html(response);
            // }).error(function(x,e){ 
            //     if(x.status==0){
            //         alert('You are offline!!\n Please Check Your Network.');
            //     }else if(x.status==404){
            //         alert('Requested URL not found.');
            //     }else if(x.status==500){
            //         alert('Internel Server Error.');
            //     }else if(e=='parsererror'){
            //         alert('Error.\nParsing JSON Request failed.');
            //     }else if(e=='timeout'){
            //         alert('Request Time out.');
            //     }else{
            //         alert('Unknow Error.\n'+x.responseText);
            //     }
            // });
        }
    });

    $('body').on('click','#edit_manual',function(){
        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_edit_manual');?>',{id:id},function(response){
            $.fancybox(response,{
                width     : 500,
                fitToView : true,
                autoSize  : true,
            })
        });
    });

    $('body').on('click','#revert',function(){
         var id = $(this).attr('data-id');

        if(confirm('Are you sure you want to Revert to UNPOSTED?')){
            $.post('<?php echo site_url('index.php/billing/revert');?>',{id:id},function(response){   
                if($.trim(response) == '1'){
                    alert('Successfully Reverted');
                    //location.reload('true');             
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
</script>