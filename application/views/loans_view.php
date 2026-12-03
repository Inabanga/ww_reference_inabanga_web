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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Loan Products</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="products" style="width:350px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($products) > 0){
                                                    foreach($products as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>"><?php echo $row['product_name'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Borrowers</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="borrowers" style="width:350px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($borrowers) > 0){
                                                    foreach($borrowers as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>"><?php echo $row['first_name'].' '.$row['last_name'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Disbursed By</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="disbursed_by" class="form-control" style="width:350px;">
                                            <option value="CASH">Cash</option>
                                            <option value="CHEQUE">Cheque</option>
                                            <option value="WIRE TRANSFER">Wire Transfer</option>
                                            <option value="ONLINE TRANSFER">Online Transfer</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Principal Amount</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="principal_amount" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Loan Release Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="loan_date" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Guarantor</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="guarantor" style="width:350px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($borrowers) > 0){
                                                    foreach($borrowers as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>"><?php echo $row['first_name'].' '.$row['last_name'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Loan Status</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="loan_status" class="form-control" style="width:350px;">
                                            <option value="OPEN">Open</option>
                                            <option value="PROCESSING">Processing</option>
                                            <option value="DEFAULTED">Defaulted</option>
                                            <option value="FRAUD">Fraud</option>
                                            <option value="DENIED">Denied</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Description</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="description" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Interest Method</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="interest_method" class="form-control" style="width:350px;">
                                            <option value="FLAT RATE">Flat Rate</option>
                                            <!-- <option value="REDUCING BALANCE - EQUAL INSTALLMENTS">Reducing Balance - Equal Installments</option>
                                            <option value="REDUCING BALANCE - EQUAL PRINCIPAL">Reducing Balance - Equal Principal</option>
                                            <option value="INTEREST-ONLY">Interest-Only</option>
                                            <option value="COMPOUND INTEREST">Compound Interest</option> -->
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Interest Type</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="interest_type" class="form-control" style="width:350px;">
                                            <option value="PERCENTAGE">I want Interest to be percentage % based</option>
                                            <option value="AMOUNT">I want Interest to be a fixed amount Per Cycle</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Loan Interest %</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" id="loan_interest" class="form-control col-md-7 col-xs-12" value="">
                                            </div>

                                            <div class="col-md-6">
                                                <select id="loan_interest_per" class="form-control" >
                                                    <option value="PER DAY">Per Day</option>
                                                    <option value="PER WEEK">Per Week</option>
                                                    <option value="PER MONTH">Per Month</option>
                                                    <option value="PER YEAR">Per Year</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Loan Duration</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <input type="text" id="loan_duration" class="form-control col-md-7 col-xs-12" value="">
                                            </div>

                                            <div class="col-md-6">
                                                <select id="loan_duration_per" class="form-control" >
                                                    <option value="DAY">Day/s</option>
                                                    <option value="WEEK">Week/s</option>
                                                    <option value="MONTH">Month/s</option>
                                                    <option value="YEAR">Year/s</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Repayment Cycle</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="repayment_cycle" class="form-control" style="width:350px;">
                                            <option value="DAILY">Daily</option>
                                            <option value="WEEKLY">Weekly</option>
                                            <option value="MONTHLY">Monthly</option>
                                            <option value="YEARLY">Yearly</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">No. of Repayments</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="no_repayments" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span id="save" class="btn btn-round btn-primary pointer">Save</span>
                                        <span id="update" class="btn btn-round btn-primary pointer" style="display:none;">Update</span>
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
    $('#borrowers,#guarantor,#products').select2();

    $('#loan_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#loan_interest_per').on('change',function(){
        var value = $('#loan_interest_per option:selected').val();

        switch(value){
            case 'PER DAY':
                $('#loan_duration_per').val('DAY').attr('selected','selected');
                $('#repayment_cycle').val('DAILY').attr('selected','selected');
                break;
            case 'PER WEEK':
                $('#loan_duration_per').val('WEEK').attr('selected','selected');
                $('#repayment_cycle').val('WEEKLY').attr('selected','selected');
                break;
            case 'PER MONTH':
                $('#loan_duration_per').val('MONTH').attr('selected','selected');
                $('#repayment_cycle').val('MONTHLY').attr('selected','selected');
                break;
            case 'PER YEAR':
                $('#loan_duration_per').val('YEAR').attr('selected','selected');
                $('#repayment_cycle').val('YEARLY').attr('selected','selected');
                break;
        }
    });

    $('#loan_duration_per').on('change',function(){
        var value = $('#loan_duration_per option:selected').val();

        switch(value){
            case 'DAY':
                $('#loan_interest_per').val('PER DAY').attr('selected','selected');
                $('#repayment_cycle').val('DAILY').attr('selected','selected');
                break;
            case 'WEEK':
                $('#loan_interest_per').val('PER WEEK').attr('selected','selected');
                $('#repayment_cycle').val('WEEKLY').attr('selected','selected');
                break;
            case 'MONTH':
                $('#loan_interest_per').val('PER MONTH').attr('selected','selected');
                $('#repayment_cycle').val('MONTHLY').attr('selected','selected');
                break;
            case 'YEAR':
                $('#loan_interest_per').val('PER YEAR').attr('selected','selected');
                $('#repayment_cycle').val('YEARLY').attr('selected','selected');
                break;
        }
    });

    $('#repayment_cycle').on('change',function(){
        var value = $('#repayment option:selected').val();

        switch(value){
            case 'DAILY':
                $('#loan_duration_per').val('DAY').attr('selected','selected');
                $('#loan_interest_per').val('DAILY').attr('selected','selected');
                break;
            case 'WEEKLY':
                $('#loan_duration_per').val('WEEK').attr('selected','selected');
                $('#loan_interest_per').val('WEEKLY').attr('selected','selected');
                break;
            case 'MONTHLY':
                $('#loan_duration_per').val('MONTH').attr('selected','selected');
                $('#loan_interest_per').val('MONTHLY').attr('selected','selected');
                break;
            case 'YEARLY':
                $('#loan_duration_per').val('YEAR').attr('selected','selected');
                $('#loan_interest_per').val('YEARLY').attr('selected','selected');
                break;
        }
    });

    $('#loan_duration').on('keyup',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var loan_duration = $('#loan_duration').val();

            $('#no_repayments').val(loan_duration);
        }
    });

    $('#no_repayments').on('keyup',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var repayments = $('#no_repayments').val();

            $('#loan_duration').val(repayments);
        }
    });

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            product_id : $('#products option:selected').val(),
            borrower_id : $('#borrowers option:selected').val(),
            disbursed_by : $('#disbursed_by option:selected').val(),
            principal_amount : $('#principal_amount').val(),
            loan_date : $('#loan_date').val(),
            guarantor_id : $('#guarantor option:selected').val(),
            loan_status : $('#loan_status option:selected').val(),
            description : $('#description').val(),
            interest_method : $('#interest_method option:selected').val(),
            interest_type : $('#interest_type option:selected').val(),
            loan_interest : $('#loan_interest').val(),
            loan_interest_per : $('#loan_interest_per option:selected').val(),
            loan_duration : $('#loan_duration').val(),
            loan_duration_per : $('#loan_duration_per option:selected').val(),
            repayment_cycle : $('#repayment_cycle option:selected').val(),
            no_repayments : $('#no_repayments').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/loans/save');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                window.location.href = "<?php echo site_url('index.php/home/loans_list');?>";             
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