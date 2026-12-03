<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-6">
                        </div>

                        <div class="col-md-6" style="text-align:right;">
                            <div class="form-group inline">
                                <a href="<?php echo site_url('index.php/home/borrowers_group_add');?>" style="cursor:pointer;"><span class="btn btn-round btn-primary">Add Borrowers Group</span></a>
                            </div>
                        </div>
                    </div>

                    <div class="data_content table-responsive">
                        <table id="borrower_group_list_table" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">GROUP NAME</th>
                                    <th class="text-center">BORROWERS</th>
                                    <th class="text-center">GROUP LEADER</th>
                                    <th class="text-center">COLLECTOR</th>
                                    <th class="text-center">MEETING</th>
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

<script>
$(document).ready(function(){
    $('#borrower_group_list_table').DataTable({keys:true});

    $.post('<?php echo site_url('index.php/borrowers/get_borrowers_group_list');?>',function(response){
        if(response > '1'){
            $('.data_content').html(response);
        }
    });

    $('body').on('click','#modify',function(){
        var id = $(this).attr('data-id');
        
        window.location.href = "<?php echo site_url('index.php/home/add_group_borrowers');?>?id="+id+"&method=MODIFY";
    });

    $('body').on('click','#delete',function(){
        var id = $(this).attr('data-id');

        if(confirm('Are you sure you want to Delete?')){
            $.post('<?php echo site_url('index.php/borrowers/delete_group');?>',{id:id},function(response){   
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
        }
    });
});
</script>