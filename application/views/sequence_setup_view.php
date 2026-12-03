<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:auto;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" id="sequence_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Zone</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="zone" class="select2" style="width:400px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($zone) > 0){
                                                    foreach($zone as $row){
                                            ?>
                                            <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name']?>" data-book="<?php echo $row['book']?>"><?php echo $row['project_name'].$row['book'].' - '.$row['project_location']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        &nbsp;
                                    </div>
                                </div>
                                

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer: </label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div id="sequence_table" style="height:auto;width:400px;">
                                            <table id="sequence_datatable" class="table table-striped table-bordered table-responsive">
                                                <tbody id="demo">
                                                   
                                                </tbody>
                                            </table>
                                        </div>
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
                                        <button type="button" id="save" class="btn btn-round btn-success">Update</button>
                                        <button type="button" id="update" class="btn btn-round btn-success" style="display:none;">Update</button>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('.select2').select2();

    //event upon changing of zones sort sequence of customers
    $('#zone').on('change',function(){
        var zone = $('#zone option:selected').attr('data-zone');
        var book = $('#zone option:selected').attr('data-book');

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/sequence_setup/get_customers');?>',{zone:zone,book:book},function(response){
            $.fancybox.hideLoading();
            $('#sequence_table').html(response);
        });

        /*$.getJSON("<?php echo site_url('index.php/sequence_setup/get_customers');?>",{zone:zone, book:book},function(json){

            console.log(json);
            for(var i = 0; i < json.length; i++){
                var new_row = '<tr class="draggable-element pointer form-label"><td data-customerid="'+json[i]['id']+'">'+json[i]['sequence_no']+'. '+json[i]['applicant']+'</td></tr>';

                $('#demo').append(new_row);
            }

            $('.draggable-element').arrangeable();
        });*/
    });

    //save sequence
    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();

        $('#demo tr').each(function(i,val){
            var obj = {
                customer_id : $(val).closest('tr').find('td:eq(0)').attr('data-customerid')
            }
            data.push(obj);
        });

        $post = {
           data : JSON.stringify(data)
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/sequence_setup/save');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Updated');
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