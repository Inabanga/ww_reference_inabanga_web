<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="data_content table-responsive">
                        <table id="tb-collaterals" class="table table-content table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th class="text-center">BORROWER</th>
									<th class="text-center">COLLATERAL TYPE</th>
                                    <th class="text-center">PRODUCT NAME</th>
                                    <th class="text-center">MODEL</th>
                                    <th class="text-center">SERIAL NUMBER</th>
                                    <th class="text-center">STATUS</th>
                                    <th class="text-center">VALUE</th>
                                    <th class="text-center">CONDITION</th>
                                    <th class="text-center">OPTIONS</th>
                                </tr>
                            </thead> 
							<tbody>
								<?php foreach ( $collaterals AS $collateral ) { ?>
									<tr>
										<td><?php echo "$collateral->last_name, $collateral->first_name"; ?></td>
										<td><?php echo $collateral->collateral_type; ?></td>
										<td><?php echo $collateral->product_name; ?></td>
										<td><?php echo $collateral->model_name; ?> (<?php echo $collateral->model_no; ?>)</td>
										<td><?php echo $collateral->serial_no; ?></td>
										<td><?php echo $collateral->collateral_status_name; ?></td>
										<td><?php echo number_format($collateral->value, 2); ?></td>
										<td><?php echo $collateral->condition; ?></td>
										<td class="text-center">
											<a class="btn btn-default btn-xs" id="btn-collaterals" href="<?php echo base_url(); ?>index.php/collateral/edit/<?php echo $collateral->id; ?>"><i class="fa fa-pencil"></i></a>
										</td>
									</tr>
								<?php } ?>
							</tbody>
                        </table>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script type="text/javascript" language="javascript">
$(document).ready(function(){
    $('#tb-collaterals').DataTable({keys:true});
});
</script>