<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
					<?php 
						// $errors = $this->session->flashdata('errors');
						$success_msg = $this->session->flashdata('success_msg');
						
						if ( is_array($errors) && count($errors) ) { ?>
						<ul class="error">
							<?php foreach ( $errors AS $key => $error ) { ?>
								<li><?php echo $error; ?></li>
							<?php } ?>
						</ul>
					<?php 
						} 
						if ( trim($success_msg) != '' ) { ?>
						<div class="success">
							<?php echo $success_msg; ?>
						</div>
					<?php 
						} ?>
                    <form class="form-horizontal form-label-left" action="" method="POST">
						<div class="x_title">
							<h3>Loan Details</h3>
						</div>
                        <div class="row">
                            <div class="col-md-6">
								<div class="form-group">
                                    <input type="hidden" id="project_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Borrower</label>
									<div class="col-md-9 col-sm-9 col-xs-12">
										<div class="form-control" style="background: #ccc;"><?php echo "$loan_data->last_name, $loan_data->first_name";?></div>
									</div>
                                </div>
							
                                <div class="form-group">
                                    <input type="hidden" id="project_id" />
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Loan Amount</label>
									<div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="form-control" style="background: #ccc;"><?php echo number_format($loan_data->principal_amount, 2); ?></div>
									</div>
                                </div>
                            </div>
							<div class="col-md-6">
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Loan Status</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <div class="form-control" style="background: #ccc;"><?php echo $loan_data->status; ?></div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Loan Duration</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <div class="form-control" style="background: #ccc;"><?php echo $loan_data->loan_duration; ?>, <?php echo $loan_data->loan_duration_per; ?></div>
                                    </div>
                                </div>
							</div>
						</div>
						
						<div class="x_title">
							<h3>Collateral Details</h3>
						</div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="collateral_type">Type</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select id="collateral_type" name="collateral_type" class="form-control" required="required">
                                            <option value="">Select Collateral Type</option>
											<?php 
												foreach ( $collateral_types AS $c_type ) { ?>
													<option value="<?php echo $c_type->id; ?>" <?php echo ( $this->input->post('collateral_type') == $c_type->id ) ? 'selected="selected"' : ''; ?>><?php echo $c_type->type_name; ?></option>
											<?php 
												} ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="product_name">Product Name</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" id="product_name" name="product_name" class="form-control" required="required" value="<?php echo trim($this->input->post('product_name')); ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="register_date">Register Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="register_date" name="register_date" class="form-control" required="required" value="<?php echo trim($this->input->post('register_date')); ?>">
                                    </div>
                                </div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="value">Value</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" id="value" name="value" class="form-control" required="required" value="<?php echo trim($this->input->post('value')); ?>">
                                    </div>
                                </div>
								
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="collateral_status">Collateral Status</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <select id="collateral_status" name="collateral_status" class="form-control" required="required">
                                            <option value="">Select Collateral Status</option>
											<?php 
												foreach ( $collateral_status AS $c_status ) { ?>
													<option value="<?php echo $c_status->id; ?>" <?php echo ( $this->input->post('collateral_status') == $c_status->id ) ? 'selected="selected"' : ''; ?>><?php echo $c_status->status_description; ?></option>
											<?php 
												} ?>
                                        </select>
                                    </div>
                                </div>
								
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="collateral_status_date">Collateral Status Date</label>
                                    <div class="col-md-9 col-sm-9 col-xs-12">
                                        <input type="text" id="collateral_status_date" name="collateral_status_date" class="form-control" required="required" value="<?php echo trim($this->input->post('collateral_status_date')); ?>">
                                    </div>
                                </div>
                            </div>
						</div>
						
						<div class="x_title">
							<h3>Optional Fields</h3>
						</div>
                        <div class="row">
                            <div class="col-md-6">
                               
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="serial_no">Serial Number</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="serial_no" name="serial_no" class="form-control" value="<?php echo trim($this->input->post('serial_no')); ?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="model_name">Model Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="model_name" name="model_name" class="form-control" value="<?php echo trim($this->input->post('model_name')); ?>">
                                    </div>
                                </div>
								
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="model_no">Model Number</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="model_no" name="model_no" class="form-control" value="<?php echo trim($this->input->post('model_no')); ?>">
                                    </div>
                                </div>
								
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="color">Color</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="color" name="color" class="form-control" value="<?php echo trim($this->input->post('color')); ?>">
                                    </div>
                                </div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="date_of_manufacture">Date of Manufacture</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="date_of_manufacture" name="date_of_manufacture" class="form-control" value="<?php echo trim($this->input->post('date_of_manufacture'))?>">
                                    </div>
                                </div>
								
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="condition">Condition</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="condition" name="condition" class="form-control" value="<?php echo trim($this->input->post('condition')); ?>">
                                    </div>
                                </div>
								
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="address">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="address" name="address" class="form-control" value="<?php echo trim($this->input->post('address')); ?>">
                                    </div>
                                </div>
								
								<div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="description">Description</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
										<textarea id="description" name="description" class="form-control col-md-9 col-sm-9 col-xs-12"><?php echo trim($this->input->post('description')); ?></textarea>
                                    </div>
                                </div>
                            </div>
						</div>
						<div class="x_title">
							<h3>For Vehicles only (Optional)</h3>
						</div>
                        <div class="row">
                            <div class="col-md-6">
								<div class="form-group">
                                    <label class="control-label col-md-4 col-sm-4 col-xs-12" for="registeration_no">Registration Number</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="registeration_no" name="registeration_no" class="form-control" value="<?php echo trim($this->input->post('registeration_no')); ?>">
                                    </div>
                                </div>
								<div class="form-group">
                                    <label class="control-label col-md-4 col-sm-4 col-xs-12" for="mileage">Mileage</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="mileage" name="mileage" class="form-control" value="<?php echo trim($this->input->post('mileage')); ?>">
                                    </div>
                                </div>
								<div class="form-group">
                                    <label class="control-label col-md-4 col-sm-4 col-xs-12" for="engine_no">Engine Number</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="engine_no" name="engine_no" class="form-control" value="<?php echo trim($this->input->post('engine_no')); ?>">
                                    </div>
                                </div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<div class="text-right">
										<button type="submit" id="project_save" class="btn btn-round btn-success">Save</button>
										<a class="btn btn-round" href="<?php echo base_url(); ?>index.php/collateral">Cancel</a>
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

<script type="text/javascript" language="javascript">
	$(document).ready(function() { 
		$('#register_date, #collateral_status_date, #date_of_manufacture').daterangepicker({
			singleDatePicker: true,
			calender_style: "picker_4",
			format: 'YYYY-MM-DD'
		});
	});
</script>