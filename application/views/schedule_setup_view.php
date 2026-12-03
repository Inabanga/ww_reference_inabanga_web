<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:2000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-10">
                                <div class="form-group">
                                    <input type="hidden" id="schedule_id" value="<?php echo $id; ?>" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Month</label>
                                    <div class="col-md-8 col-sm-8 col-xs-12">
                                        <input type="text" id="month" class="form-control col-md-7 col-xs-12 date-picker" style="width:200px;" value="<?php echo date('m/Y');?>">
                                        <button type="button" id="create" class="btn btn-round btn-success">Create</button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <div class="form-group">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <?php if(empty($id)){ ?>
                                        <button type="button" id="save" class="btn btn-round btn-primary">Save</button>
                                        <?php }else{ ?>
                                        <button type="button" id="update" class="btn btn-round btn-primary">Update</button>    
                                        <?php } ?>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>

                    <div class="ln_solid"></div>

                    <div id="schedule" style="overflow-x:auto;overflow-y:auto;height:500px;">
                        <table id="sched" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Zone</th>
                                    <th>Reading Date</th>
                                    <th>Due Date</th>
                                    <th>Penalty Date</th>
                                    <th>Disconnection Date</th>
                                    <th>M Reader</th>
                                </tr>
                            </thead>
                            <tbody id="sched_contents">
                                <?php
                                    if(!empty($id)){
                                ?>
                                <tr>
                                    <td data-id="<?php echo $list['zone_id']; ?>"><?php echo $zone['project_name']; ?></td>
                                    <td style="text-align:center;"><input type="text" style="text-align:center;" class="reading_date" value="<?php echo date('m/d/Y',strtotime($list['reading_date'])); ?>" /></td>
                                    <td style="text-align:center;"><input type="text" style="text-align:center;" class="due_date" value="<?php echo date('m/d/Y',strtotime($list['due_date'])); ?>" /></td>
                                    <td style="text-align:center;"><input type="text" style="text-align:center;" class="penalty_date" value="<?php echo date('m/d/Y',strtotime($list['penalty_date'])); ?>" /></td>
                                    <td style="text-align:center;"><input type="text" style="text-align:center;" class="disconnection_date" value="<?php echo date('m/d/Y',strtotime($list['disconnection_date'])); ?>" /></td>
                                    <td style="text-align:center;"><input type="text" style="text-align:center;" class="m_reader" value="<?php echo $list['m_reader']; ?>" /></td>
                                </tr>
                                <?php
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
	
                    <div class="ln_solid"></div>

                    <div class="row" style="text-align:right;">
                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">Month</div>
                            <input type="text" id="month_search" class="form-control col-md-7 col-xs-12 date-picker" style="width:200px;" value="<?php echo date('m/Y');?>">
                            <button type="button" id="filter" class="btn btn-round btn-primary">Search</button>
                        </div>
                    </div><br>

                    <div id="schedule_table" style="overflow-x:auto;">
                        <table id="schedule_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Zone</th>
                                    <th>Location</th>
                                    <th>Reading Date</th>
                                    <th>Due Date</th>
                                    <th>Penalty Date</th>
                                    <th>Disconnection Date</th>
                                    <th>M Reader</th>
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
    $('#schedule_datatable').DataTable({keys:true});

    $('.select2').select2();

    $(".reading_date,.due_date,.penalty_date,.disconnection_date").daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $("#month,#month_search").datepicker( {
        format: "mm/yyyy",
        viewMode: "months", 
        minViewMode: "months"
    });

    //display data
    $('#filter').on('click',function(){
        var month = $('#month_search').val();
        var res = month.split("/");
        var res0 = res[0];
        var res1 = res[1];

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/schedule_setup/get_all_data');?>',{month: res0+'/01/'+res1},function(response){
            $.fancybox.hideLoading();
            $('#schedule_table').html(response);
        });
    });

    //generate schedule per zone
    $('#create').on('click',function(){
        var month = $('#month').val();
        var res = month.split("/");
        var res0 = res[0];
        var res1 = res[1];

        $.getJSON('<?php echo site_url('index.php/schedule_setup/check_schedule');?>',{reading_date:res0+'/<?php echo date("d");?>/'+res1},function(json){
            if(json == "YES"){
                alert('Duplicate Entries! No need to create!');
                return false;
            }else{
                var bool = confirm('Are you sure you want to Create Schedule?');

                if(!bool){
                    return false;
                }

                $post = {
                    reading_date : res0+'/<?php echo date("d");?>/'+res1
                };

                $.fancybox.showLoading();
                $.post('<?php echo site_url('index.php/schedule_setup/save_compute_date');?>',$post,function(response){
                    $.fancybox.hideLoading();
                    $(".reading_date,.due_date,.penalty_date,.disconnection_date").daterangepicker("destroy");
                    $('#sched').html(response);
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


        /*$('#sched_contents').empty();
        $.fancybox.showLoading();
        $.getJSON('<?php echo site_url('index.php/schedule_setup/get_zones');?>',function(json){
            $.fancybox.hideLoading();
            for(var i = 0; i < json.length; i++){
                var new_row = '<tr id="row'+i+'"><td style="text-align:right;" data-id="'+json[i]['project_id']+'" class="id">'+json[i]['project_name']+'</td><td style="text-align:center;"><input type="text" class="reading_date" value="'+res0+'/<?php echo date('d');?>/'+res1+'" style="text-align:center;" /></td><td style="text-align:center;"><input type="text" class="due_date" style="text-align:center;" /></td><td style="text-align:center;"><input type="text" class="penalty_date" style="text-align:center;" /></td><td style="text-align:center;"><input type="text" class="disconnection_date" style="text-align:center;" /></td><td style="text-align:center;"><input type="text" class="m_reader" /></td></tr>';
                $('#sched_contents').append(new_row);

                $.post('<?php echo site_url('index.php/schedule_setup/get_computation_date');?>',{reading_date:res0+'/<?php echo date("d");?>/'+res1},function(json){
                    $('.due_date').val(json['due_date']);
                    $('.penalty_date').val(json['penalty_date']);
                    $('.disconnection_date').val(json['disconnection_date']);
                });

                $(".reading_date,.due_date,.penalty_date,.disconnection_date").daterangepicker({
                    singleDatePicker: true,
                    calender_style: "picker_4"
                }, function(start, end, label) {
                        
                    date = start.format('MM/DD/YYYY');

                    var due_date;
                    var pos;

                    $.post('<?php echo site_url('index.php/schedule_setup/get_due_date');?>',{reading_date:date},function(jsn){
                        due_date = jsn;
                    });

                    $(".reading_date").click(function(){
                        pos = $(".reading_date").index(this);
                    });

                    $(".due_date").eq(pos).val(jsn); 
                });
            }
        });*/
    });

    //save schedule
    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();

        $('#sched_contents tr').each(function(i,val){
            var obj = {
                id : $(val).closest('tr').find('td:eq(0)').attr('data-ids'),
                zone_id : $(val).closest('tr').find('td:eq(0)').attr('data-id'),
                reading_date : $(val).closest('tr').find('.reading_date').val(),
                due_date : $(val).closest('tr').find('.due_date').val(),
                penalty_date : $(val).closest('tr').find('.penalty_date').val(),
                disconnection_date : $(val).closest('tr').find('.disconnection_date').val(),
                m_reader : $(val).closest('tr').find('.m_reader').val()
            }
            data.push(obj);
        });

        $post = {
            data : JSON.stringify(data)
        }

        $.post('<?php echo site_url('index.php/schedule_setup/save_schedule');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                window.location.href = "<?php echo site_url('index.php/home/schedule_setup');?>";             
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

    //update schedule per zone
    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');

        window.location.href = "<?php echo site_url('index.php/home/schedule_setup');?>?id="+id;
    });

    $('#update').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();

        $('#sched_contents tr').each(function(i,val){
            var obj = {
                zone_id : $(val).closest('tr').find('td:eq(0)').attr('data-id'),
                reading_date : $(val).closest('tr').find('.reading_date').val(),
                due_date : $(val).closest('tr').find('.due_date').val(),
                penalty_date : $(val).closest('tr').find('.penalty_date').val(),
                disconnection_date : $(val).closest('tr').find('.disconnection_date').val(),
                m_reader : $(val).closest('tr').find('.m_reader').val()
            }
            data.push(obj);
        });

        $post = {
            id : $('#schedule_id').val(),
            data : JSON.stringify(data)
        }

        $.post('<?php echo site_url('index.php/schedule_setup/update_schedule');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Update');
                $('#update').addClass('disabled');
                $('#update').html('Successfully Updated');
                window.location.href = "<?php echo site_url('index.php/home/schedule_setup');?>";             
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

    //delete schedule
    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/schedule_setup/delete_schedule');?>',$post,function(response){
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