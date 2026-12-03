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
                                    <input type="hidden" id="book_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Book</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="name" class="form-control col-md-7 col-xs-12" style="width:400px;" value="">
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
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                        <button type="button" id="update" class="btn btn-round btn-success" style="display:none;">Update</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="book_table" style="overflow-x:auto;">
                        <table id="book_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Book</th>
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
    $('#book_datatable').DataTable({keys:true});

    $.post('<?php echo site_url('index.php/book_setup/get_all_data');?>',function(response){
        $('#book_table').html(response);
    });

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            book_name : $('#name').val()
        }

        $.post('<?php echo site_url('index.php/book_setup/save_book');?>',$post,function(response){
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
        var book_name = $(this).attr('data-bookname');

        $('#book_id').val(id);
        $('#name').val(book_name);

        $('#save').attr('style','display:none;');
        $('#update').removeAttr('style');
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $('#book_id').val(),
            book_name : $('#name').val()
        }

        $.post('<?php echo site_url('index.php/book_setup/update_book');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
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
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/book_setup/delete_book');?>',$post,function(response){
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