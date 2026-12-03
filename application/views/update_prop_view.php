<?php echo $this->load->view('home_view');?>

  	<div class="row">
        <h1 style="font-weight:bold;font-size:14px;color:red;">Note: Please press Enter Key after inputing the Meter Reader!</h1>
    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <?php if(!empty($prop)){
                            foreach($prop as $row){
                        ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="account_no" class="form-control col-md-7 col-xs-12" value="<?php echo $row['account_no'];?>" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="applicant" class="form-control col-md-7 col-xs-12" value="<?php echo $row['customer_name'];?>" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="addr" class="form-control col-md-7 col-xs-12" value="<?php echo $row['customer_address'];?>" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Rate Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text"  id="rate_name" class="form-control col-md-7 col-xs-12" value="<?php echo $row['rate_name'];?>" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="meter_no" class="form-control col-md-7 col-xs-12" value="<?php echo $row['meter_no'];?>" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                 <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter Brand</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="meter_brand" class="form-control col-md-7 col-xs-12" value="<?php echo $row['meter_brand'];?>" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Sequence No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="seq_no" class="form-control col-md-7 col-xs-12" value="<?php echo $row['sequence_no'];?>" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Average Usage</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="ave_usage" class="form-control col-md-7 col-xs-12" value="<?php echo $row['average_usage'];?>" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Previous Reading Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="prev_reading_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y',strtotime($row['previous_reading_date']));?>" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Present Reading Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="cur_reading_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y',strtotime($row['present_reading_date']));?>" style="width:350px;">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Due Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="due_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y',strtotime($row['due_date']));?>" disabled="disabled" style="width:350px;">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Penalty Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="penalty_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y',strtotime($row['penalty_date']));?>" disabled="disabled" style="width:350px;">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Disconnection Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="discon_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y',strtotime($row['disconnection_date']));?>" disabled="disabled" style="width:350px;">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter Reader</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="m_reader" class="form-control col-md-7 col-xs-12" value="<?php echo $row['m_reader'];?>" style="width:350px;" />
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span id="update" class="btn btn-round btn-primary pointer" data-id="<?php echo $row['id'];?>">Update</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                            }
                        } ?>
                    </form>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script type="text/javascript">
    $(document).ready(function(){


        $("#cur_reading_date").daterangepicker({
            singleDatePicker: true,
            calender_style: "picker_4"
        }, function(start, end, label) {
            console.log(start.toISOString(), end.toISOString(), label);
        });

        $('#update').on('click',function(){
            $post = {
                id: $(this).attr('data-id'),
                cur_reading_date:$("#cur_reading_date").val()
                // m_reader: $('#m_reader').val()
            };

            $.fancybox.showLoading();
            $.post('<?php echo site_url('index.php/billing/update_prop');?>',$post,function(response){
                $.fancybox.hideLoading();
                if($.trim(response) == '1'){
                    $.fancybox.hideLoading();
                    alert('Successfully Updated');
                    window.location.href = "<?php echo site_url('index.php/home/proplist');?>";
                }
            });
        });
    });
</script>