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
                                    <input type="hidden" id="project_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Zone</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="project_name" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Book No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="book_no" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Location</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <!-- <input type="text" id="location" class="form-control col-md-7 col-xs-12" style="width:400px;" value=""> -->
                                        <select id="location" class="col-md-7 col-xs-12" style="width:400px;">
                                            <option value="0"> - Barangay - </option>
                                                <?php
                                                    if(count($brgy) > 0){
                                                        foreach($brgy as $row){
                                                ?>
                                                    <option value="<?php echo $row['brgy_code'];?>"><?php echo $row['brgy_name']; ?></option>
                                                    <!--other db-->
                                                    <!-- <option value="<?php echo $row['SysPK_Brgy'];?>"><?php echo $row['brgy_name']; ?></option> -->
                                                <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>

                                <div class="form-group" style="margin-top:20px;">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <button type="button" id="project_save" class="btn btn-round btn-success">Save</button>
                                        <button type="button" id="project_update" class="btn btn-round btn-success" style="display:none;">Update</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="project_table" style="overflow-x:auto;">
                        <table id="project_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Zone</th>
                                    <th>Book</th>
                                    <th>Location</th>
                                    <th>Status</th>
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
    $('#project_datatable').DataTable({keys:true});
    $('#location').select2();

    //display data
    $.post('<?php echo site_url('index.php/project_setup/get_all_data');?>',function(response){
        $('#project_table').html(response);
    });

    //save zone
    $('#project_save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            zone : $('#project_name').val(),
            book : $('#book_no').val()
        }

        $.getJSON('<?php echo site_url('index.php/project_setup/check_zone')?>',$post,function(json){
            if(json >= '1'){
                alert('Duplicated Zone!');
                return false;
             }else{
                $post = {
                    project_name : $('#project_name').val(),
                    location : $('#location option:selected').text(),
                    book_no : $('#book_no').val()
                }

                $.post('<?php echo site_url('index.php/project_setup/save_project');?>',$post,function(response){
                    if($.trim(response) == '1'){
                        alert('Successfully Save');
                        $('#project_save').addClass('disabled');
                        $('#project_save').html('Successfully Saved');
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


    //update zone
    $('body').on('click','#modify_project',function(){
        var id = $(this).attr('data-id');
        var project_name = $(this).attr('data-projectname');
        var location = $(this).attr('data-location');
        var book_no = $(this).attr('data-bookno');

        $('#project_id').val(id);
        $('#project_name').val(project_name);
        $('#location').val(location);
        $('#book_no').val(book_no);

        $('#project_save').attr('style','display:none;');
        $('#project_update').removeAttr('style');
    });

    $('#project_update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#project_id').val(),
            zone : $('#project_name').val(),
            book : $('#book_no').val()
        }

        $.getJSON('<?php echo site_url('index.php/project_setup/check_zone')?>',$post,function(json){
            if(json >= 1){
                alert('Duplicated Zone!');
                return false;
             }else{
                $post = {
                    id : $('#project_id').val(),
                    project_name : $('#project_name').val(),
                    location : $('#location option:selected').text(),
                    book : $('#book_no').val()
                }

                $.getJSON('<?php echo site_url('index.php/project_setup/check_zone')?>',{zone:$('#project_name').val()},function(json){
                    if(json > '1'){
                        alert('Duplicated Zone!');
                        return false;
                    }else{
                        $.post('<?php echo site_url('index.php/project_setup/update_project');?>',$post,function(response){
                            if($.trim(response) == '1'){
                                alert('Successfully Update');
                                $('#project_update').addClass('disabled');
                                $('#project_update').html('Successfully Updated');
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
            }
        });
    });

    //delete zone
    $('body').on('click','#delete_project',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/project_setup/delete_project');?>',$post,function(response){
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