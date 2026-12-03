<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <div id="penalty_table" style="overflow-x:auto;">
                        <table id="penalty_datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th class="text-center">Penalty</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    if(!empty($list)){
                                        foreach($list as $row){
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $row['penalty'].'%';?></td>
                                    <td class="text-center"><span class="btn btn-default btn-xs edit" data-id="<?php echo $row['id'];?>"><i class="fa fa-pencil"></i></span></td>
                                </tr>
                                <?php
                                        }
                                    }
                                ?>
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
    $('#penalty_datatable').DataTable({keys:true});

    //update penalty
    $('body').on('click','.edit',function(){
        var id = $(this).attr('data-id');
        
        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/penalty_setup/penalty_popup');?>',{id:id},function(response){
            $.fancybox(response,{
                width     : 500,
                height    : 200,
                fitToView : false,
                autoSize  : false,
            })
        }); 
    });
});
</script>