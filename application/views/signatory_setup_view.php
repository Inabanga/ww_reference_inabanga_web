<?php echo $this->load->view('home_view');?>

    <div class="row">

        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_content">
                    <div class="x_title">
                        
                    </div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" id="signatory_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Signatory Type</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                       <select id="type" class="form-control">
                                            <option value="">Select Project</option>
                                            <option value="PREPARED BY">PREPARED BY</option>
                                            <option value="CHECKED BY">CHECKED BY</option>
                                            <option value="APPROVED BY">APPROVED BY</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Signatory Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="name" class="form-control col-md-7 col-xs-12" style="width:300px;" />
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
                                    <div style="text-align:right;">
                                        <button type="button" id="save" class="btn btn-round btn-primary">Save</button>
                                        <button type="button" id="update" class="btn btn-round btn-primary" style="display:none;">Update</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="ln_solid"></div>

                    <div id="signatory_table" style="overflow-x:auto;">
                        <table id="signatory_datatable" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Signatory Type</th>
                                    <th>Signatory Name</th>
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
    $('#signatory_datatable').DataTable({keys:true});

    $.post('<?php echo site_url('index.php/signatory_setup/get_signatory');?>',function(response){
        $('#signatory_table').html(response);
    })

    $('#save').on('click',function(){
        $post = {
            signatory_type : $('#type option:selected').val(),
            signatory_name : $('#name').val()
        }

        $.post('<?php echo site_url('index.php/signatory_setup/signatory_save');?>',$post,function(response){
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

    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');
        var type = $(this).attr('data-type');
        var name = $(this).attr('data-name');

        $('#signatory_id').val(id);
        $('#type').attr('selected','selected').val(type);
        $('#name').val(name);

        $('#save').attr('style','display:none;');
        $('#update').removeAttr('style');
    });

    $('#update').on('click',function(){
        $post = {
            signatory_id : $('#signatory_id').val(),
            type : $('#type option:selected').val(),
            name : $('#name').val()
        }

        $.post('<?php echo site_url('index.php/signatory_setup/signatory_update');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Updated');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');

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

    $('body').on('click','#delete',function(){
        var id = $(this).attr('data-id');

        $.post('<?php echo site_url('index.php/signatory_setup/signatory_delete');?>',{id:id},function(response){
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
    });
        
});
</script>