<?php echo $this->load->view('home_view');?>


    <div class="row">

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_content" style="height:1000px;">
                    <div class="x_title">
                    </div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <input type="hidden" id="area_id" />
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Module</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="module" name="module" class="select2" style="width:400px;">
                                            <option value="DASHBOARD">DASHBOARD</option>
                                            <option value="SETUP">SETUP</option>
                                            <option value="GENERATION">GENERATION</option>
                                            <option value="LIST">LIST</option>
                                            <option value="TRANSACTION">TRANSACTION</option>
                                            <option value="REPORT">REPORT</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Level</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="users" name="users" class="select2" style="width:400px;">
                                            <?php
                                                if(!empty($level)){
                                                    foreach($level as $row){
                                            ?>
                                            <option value="<?php echo $row->id; ?>"><?php echo $row->level_name; ?></option>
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
                                    &nbsp;
                                </div>

                                <div class="form-group">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
    
                    <div class="ln_solid"></div>

                    <div id="restriction_table" style="overflow-x:auto;">
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $this->load->view('footers/footer_view'); ?>
<script>
$(document).ready(function(){
    $('.select2').select2();

    //display data
    $.post('<?php echo site_url('index.php/restriction_setup/get_all_data');?>',function(response){
        $('#restriction_table').html(response);
    });

    //save restriction
    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            user_id : $('#users option:selected').val(),
            module : $('#module option:selected').val()
        }

        $.post('<?php echo site_url('index.php/restriction_setup/save_restriction');?>',$post,function(response){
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
    });

    //delete restriction
    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/restriction_setup/delete_restriction');?>',$post,function(response){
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