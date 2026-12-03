<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" id="meter_brand_id" name="meter_brand_id" value="<?php echo $id; ?>" />
                                    <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Meter Brand</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="meter_brand" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php if(!empty($list)){ echo $list['brand_name']; }?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-6 col-sm-6 col-xs-12" for="">Meter Brand Code</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="meter_brand_code" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php if(!empty($list)){ echo $list['brand_code']; }?>">
                                    </div>
                                </div>   
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:left;">
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                        <button type="button" id="update" class="btn btn-round btn-success" style="display:none;">Update</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="meter_brand_table" style="overflow-x:auto;">
                        <table id="meter_brand_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Meter Brand</th>
                                    <th>Action</th>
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


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#meter_brand_datatable').DataTable({keys:true});

    $('.select2').select2();

    //display data
    $.post('<?php echo site_url('index.php/water_rate_setup/get_all_brand_data');?>',function(response){
        $('#meter_brand_table').html(response);
    });

    <?php if(!empty($id)) { ?> 
        $('#save').attr('style','display:none;'); 
        $('#update').removeAttr('style'); 
    <?php } ?>

    //save meter brand
    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }
        
        //check duplicate brand
        $.getJSON('<?php echo site_url('index.php/water_rate_setup/check_duplicate_code');?>',{code : $('#meter_brand_code').val()},function(json){
            if(json >= '1'){
                alert('Duplicated Meter Brand Code!');
                return false;
            }else{
                $post = {
                    meter_brand : $('#meter_brand').val(),
                    meter_brand_code : $('#meter_brand_code').val()
                }

                $.post('<?php echo site_url('index.php/water_rate_setup/save_meter_brand');?>',$post,function(response){
                    if($.trim(response) == '1'){
                        alert('Successfully Save');
                        $('#save').addClass('disabled');
                        $('#save').html('Successfully Saved');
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

    //update meter brand
    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');
        
        window.location.href = "<?php echo site_url('index.php/home/meter_brand_setup');?>?id="+id;

    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }
        $get = {
            id : $('#meter_brand_id').val(),
            code : $('#meter_brand_code').val()
        }

        $.getJSON('<?php echo site_url('index.php/water_rate_setup/check_duplicate_code');?>',$get,function(json){
            if(json >= '1'){
                alert('Duplicated Meter Brand Code!');
                return false;
            }else{
                $post = {
                    id : $('#meter_brand_id').val(),
                    meter_brand : $('#meter_brand').val(),
                    meter_brand_code : $('#meter_brand_code').val()
                }

                $.post('<?php echo site_url('index.php/water_rate_setup/update_meter_brand');?>',$post,function(response){
                    if($.trim(response) == '1'){
                        alert('Successfully Update');
                        $('#update').addClass('disabled');
                        $('#update').html('Successfully Updated');
                        window.location.href = "<?php echo site_url('index.php/home/meter_brand_setup');?>";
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

    //delete meter brand
    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/water_rate_setup/delete_meter_brand');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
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