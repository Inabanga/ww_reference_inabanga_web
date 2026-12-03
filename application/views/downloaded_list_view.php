<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-4">
                        </div>

                        
                    </div>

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
                            <span id="revert" class="btn btn-round btn-primary">Revert</span>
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
                                    <th class="text-center">REVERT</th>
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
    $('.select2').select2();

    $('.date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    //display data
    $('#filter').on('click', function(){
        $post = {
            zone_id: $('#zoneid option:selected').attr('data-zone'),
            book_id: $('#zoneid option:selected').attr('data-book')
        };

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/home/get_downloadedlist_byzone');?>',$post,function(response){
            $.fancybox.hideLoading();
            $('.data_content').html(response);
        });
    });

    $('#revert').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var data = new Array();

        var oTable = $("#list_table").DataTable()

        $('.to_revert:checkbox:checked',oTable.cells( ).nodes( )).each(function(i,val){
            var obj = {
                id : $(val).closest('tr').find('.to_revert').attr('data-id'),
            }
            data.push(obj);
        });

        $post = {
            data : JSON.stringify(data)
        }


        if(data.length == 0){
            alert('No Selected Items! Please select at least one item!');
        }else{
            $.fancybox.showLoading();
            $.post('<?php echo site_url('index.php/home/update_status');?>',$post,function(response){
                if($.trim(response) == '1'){
                    $.fancybox.hideLoading();
                    alert('Successfully Save');
                    $('#revert').addClass('disabled');
                    $('#revert').html('Successfully Posted');
                    window.location.href = "<?php echo site_url('index.php/home/downloaded_list');?>";             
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
</script>