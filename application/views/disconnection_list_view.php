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
                            </div>-->

                            <div class="form-group inline">
                                <button id="filter" class="btn btn-round btn-success">Search</button>
                            </div>
                            <div class="form-group inline">
                                <button id="print" class="btn btn-round btn-primary">Print</button>
                            </div> 
                        </div>
                    </div>
                    <hr>
                    <div class="data_content table-responsive">

                        <div id="disconnection_table" style="overflow-x:auto;">
                            <table id="disconnection_datatable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Account No</th>
                                        <th>Customer</th>
                                        <th>Address</th>
                                        <th>Zone</th>
                                        <th>Classification</th>
                                        <th>Status</th>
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
    $('#zone').select2();
    $('#disconnection_datatable').DataTable({keys:true});

    $('#filter').on('click',function(){
        $post = {
            zone_id : $('#zone option:selected').attr('data-zone'),
            book_id : $('#zone option:selected').attr('data-book')
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_disconnection_list');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#print').on('click',function(){
        var zone_id = $('#zone option:selected').attr('data-zone');
        var book_id = $('#zone option:selected').attr('data-book');
        
        window.open('<?php echo site_url('index.php/prints/for_disconnection_print');?>?zone_id='+zone_id+'&book_id='+book_id);
    });

    $('body').on('click','#temp_disconn',function(){
        var name = $(this).attr('data-name');

        var bool = confirm('Are you sure you want to Temporary Disconnect this Customer '+name+'?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id'),
            disconn_status : 'TEMPORARY',
            status : 'ACTIVE'
        }

        $.post('<?php echo site_url('index.php/billing/manual_disconnect');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Disconnected');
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

    $('body').on('click','#perm_disconn',function(){
        var name = $(this).attr('data-name');

        var bool = confirm('Are you sure you want to Permanent Disconnect this Customer '+name+'?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id'),
            disconn_status : 'PERMANENT',
            status : 'INACTIVE'
        }

        $.post('<?php echo site_url('index.php/billing/manual_disconnect');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Disconnected');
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

    $('body').on('click','#disconn',function(){
        var name = $(this).attr('data-name');

        var bool = confirm('Are you sure you want to Permanent Disconnect this Customer '+name+'?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id'),
            disconn_status : 'DISCONNECTED',
            status : 'INACTIVE'
        }

        $.post('<?php echo site_url('index.php/billing/manual_disconnect');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Disconnected');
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
});
</script>