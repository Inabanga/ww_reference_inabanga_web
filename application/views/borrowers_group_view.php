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
                                    <input type="hidden" id="borrower_group_id" value="<?php ($list != '') ? $list['id'] : ''; ?>" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Group Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="group_name" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['group_name'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Collector Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="collector_name" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['collector_name'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meeting Sched</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="meeting_schedule" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['meeting_schedule'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Description</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="description" class="form-control col-md-7 col-xs-12" value="<?php ($list != '') ? $list['meeting_schedule'] : ''; ?>" style="width:350px;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Borrowers</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="borrowers" multiple="" style="width:350px;">
                                            <?php
                                                if(count($borrowers) > 0){
                                                    foreach($borrowers as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" <?php if($list != ''){ if($row['group_id'] == $list['id']){ ?>selected="selected"<?php }}} ?>><?php echo $row['first_name'].' '.$row['last_name'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Group Leader</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="group_leader" class="form-control" style="width:350px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($borrowers) > 0){
                                                    foreach($borrowers as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" <?php if($list != ''){ if($row['id'] == $list['leader_id']){ ?>selected="selected"<?php }} ?>><?php echo $row['first_name'].' '.$row['last_name'];?></option>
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
                                        <span id="save" class="btn btn-round btn-primary pointer" <?php if($method == 'MODIFY'){ ?>style="display:none;"<?php } ?>>Save</span>
                                        <span id="update" class="btn btn-round btn-primary pointer" <?php if($method == ''){ ?>style="display:none;"<?php } ?>>Update</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#borrowers').select2();

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var borrowers = new Array();

        $('#borrowers').each(function(i,val){
            var obj = {
                borrowers : $('#borrowers').select2('val'),
            }
            borrowers.push(obj);
        });


        $post = {
            leader_id : $('#group_leader option:selected').val(),
            group_name : $('#group_name').val(),
            collector_name : $('#collector_name').val(),
            meeting_sched : $('#meeting_schedule').val(),
            description : $('#description').val(),
            data : JSON.stringify(borrowers)
        }

        $.post('<?php echo site_url('index.php/borrowers/save_group');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                window.location.href = "<?php echo site_url('index.php/home/borrowers_group_list');?>";             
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

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var borrowers = new Array();

        $('#borrowers').each(function(i,val){
            var obj = {
                borrowers : $('#borrowers').select2('val'),
            }
            borrowers.push(obj);
        });

        $post = {
            id : $('#borrower_group_id').val(),
            group_name : $('#group_name').val(),
            collector_name : $('#collector_name').val(),
            meeting_sched : $('#meeting_schedule').val(),
            description : $('#description').val(),
            data : JSON.stringify(borrowers)
        }

        $.post('<?php echo site_url('index.php/borrowers/update_group');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');
                window.location.href = "<?php echo site_url('index.php/home/borrowers_group_list');?>";              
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