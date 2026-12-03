<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-4">
                        </div>

                        <div class="col-md-8" style="text-align:right;">
                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date</div>
                                <input type="text" class="form-control date date-picker" value="<?php echo date('m/d/Y');?>">
                            </div>

                            <div class="form-group inline">
                                <span id="generate" class="btn btn-round btn-primary">Generate</button>
                            </div>

                            <div class="form-group inline" style="display:none;">
                                <span id="regenerate" class="btn btn-round btn-primary">Regenerate</button>
                            </div>
                        </div>
                    </div><hr>

                    <div class="form-group inline zone" style="display:block;">
                        <div class="control-label" style="text-align:left;">Zone</div>
                        <select id="zoneid" style="width:350px;" class="select2">
                            <option value="0"> - Select - </option>
                            <option value="all" selected="selected">All</option>
                            <?php
                                if(!empty($zone)){
                                    foreach($zone as $row){
                            ?>
                            <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" data-book="<?php echo $row['book']; ?>"><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></option>
                            <?php
                                    }
                                }
                            ?>
                        </select>

                        <div class="form-group inline">
                            <span id="filter" class="btn btn-round btn-primary">Search</span>
                        </div>
                    </div>
                    <br><br>

                    <div class="data_content table-responsive">
                        <table id="list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">ACCOUNT NO</th>
                                    <th class="text-center">NAME</th>
                                    <th class="text-center">ADDRESS</th>
                                    <th class="text-center">RATE NAME</th>
                                    <th class="text-center">METER NO</th>
                                    <th class="text-center">METER BRAND</th>
                                    <th class="text-center">SEQ. NO</th>
                                    <th class="text-center">AVE. USAGE</th>
                                    <th class="text-center">PREV. READING DATE</th>
                                    <th class="text-center">PRESENT READING DATE</th>
                                    <th class="text-center">DUE DATE</th>
                                    <th class="text-center">DISCONNECTION DATE</th>
                                    <th class="text-center">PENALTY DATE</th>
                                    <th class="text-center">METER READER</th>
                                    <th class="text-center">STATUS</th>
                                    <th class="text-center">ACTION</th>
                                </tr>
                            </thead>                            
                        </table>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script type="text/javascript">
$(document).ready(function(){
    $('#list_table').DataTable({keys:true});
    $('.select2').select2();

    $('.date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    //generate proplist
    $('#generate').on('click',function(){
        var date = $('.date').val();


        var bool = confirm('Are you sure to Generate '+date+'?');

        if(!bool){
            return false;
        }

        //check if available schedule
        $.getJSON('<?php echo site_url('index.php/billing/check_reading_schedule');?>',{date:date,mode:$('#zoneid option:selected').val(),zone:$('#zoneid option:selected').attr('data-zone'),book:$('#zoneid option:selected').attr('data-book')},function(json){
            if(json == '0'){
                alert('No available schedule!');
                return false;
            }
        });

        //check if existing schedule on proplist
        $.getJSON('<?php echo site_url('index.php/billing/check_reading_schedule_duplicate');?>',{date:date,mode:$('#zoneid option:selected').val(),zone:$('#zoneid option:selected').attr('data-zone'),book:$('#zoneid option:selected').attr('data-book')},function(json){
            if(json == '1'){
                alert('You have already generated Reading Schedule this month for this Zone!');
                return false;
            }
        });
       
        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/generate');?>',{date:date,mode:$('#zoneid option:selected').val(),zone:$('#zoneid option:selected').attr('data-zone'),book:$('#zoneid option:selected').attr('data-book')},function(response){
            if($.trim(response) == '1'){ 
                $.fancybox.hideLoading();
                alert('Successfully Generated');
                window.location.reload(true);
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

    //regenerate proplist
    $('#regenerate').on('click',function(){
        var date = $('.date').val();

        var bool = confirm('Are you sure to regenerate '+date+'?');

        if(!bool){
            return false;
        }

        //check if available schedule
        $.getJSON('<?php echo site_url('index.php/billing/check_reading_schedule');?>',{date:date,mode:$('#zoneid option:selected').val(),zone:$('#zoneid option:selected').attr('data-zone'),book:$('#zoneid option:selected').attr('data-book')},function(json){
            if(json == '0'){
                alert('No available schedule!');
                return false;
            }
        });

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/regenerate');?>',{date:date,mode:$('#zoneid option:selected').val(),zone:$('#zoneid option:selected').attr('data-zone'),book:$('#zoneid option:selected').attr('data-book')},function(response){
            if($.trim(response) == '1'){ 
                $.fancybox.hideLoading();
                alert('Regenerated.');
                window.location.reload(true);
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

    //display data
    $('#filter').on('click', function(){
        $post = {
            zone_id: $('#zoneid option:selected').attr('data-zone'),
            book_id: $('#zoneid option:selected').attr('data-book')
        };

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/get_proplist_byzone');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    //update proplist
    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');

        $.fancybox.showLoading();
        window.location.href = "<?php echo site_url('index.php/home/update_prop')?>?id=" + id;
    });
});
</script>