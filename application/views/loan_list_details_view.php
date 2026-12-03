<div class="row">

	<div class="col-md-12 col-sm-12 col-xs-12">
  		<div class="x_panel">
    		<div class="x_content">
    			<div class="" role="tabpanel" data-example-id="togglable-tabs">
                    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist">
                        <li role="presentation" class="active"><a href="#tab_content1" id="loan-schedule" role="tab" data-toggle="tab" aria-expanded="true">Loan Schedule</a></li>
                        <li role="presentation" class=""><a href="#tab_content2" id="repayments" role="tab" data-toggle="tab" aria-expanded="false">Repayments</a></li>
                        <li role="presentation" class=""><a href="#tab_content3" role="tab" id="profile-tab2" data-toggle="tab" aria-expanded="false">Profile</a></li>
                    </ul>
                    <div id="myTabContent" class="tab-content">
                        <div role="tabpanel" class="tab-pane fade active in" id="tab_content1" aria-labelledby="loan-schedule">
                            <table id="loans_schedule_table" class="table table-content table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="text-center">#</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">Description</th>
                                        <th class="text-center">Principal</th>
                                        <th class="text-center">Interest</th>
                                        <th class="text-center">Fees</th>
                                        <th class="text-center">Penalty</th>
                                        <th class="text-center">Due</th>
                                        <th class="text-center">Paid</th>
                                        <th class="text-center">Pending Due</th>
                                        <th class="text-center">Total Due</th>
                                        <th class="text-center">Principal Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td class="text-right"><?php echo number_format($details['principal_amount'],2);?></td>
                                    </tr>
                                    <?php
                                        $total_payment = 0;
                                        if(count($payment) > 0){
                                            foreach($payment as $row){
                                                $total_payment += $row['repayment_amount'];
                                    ?>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td><?php echo date('m/d/Y',strtotime($row['collection_date']));?></td>
                                        <td>Payment</td>
                                        <td class="text-right">&nbsp;</td>
                                        <td class="text-right">&nbsp;</td>
                                        <td class="text-right">&nbsp;</td>
                                        <td class="text-right">&nbsp;</td>
                                        <td class="text-right">&nbsp;</td>
                                        <td class="text-right"><?php echo round($row['repayment_amount'],2);?></td>
                                        <td class="text-right">&nbsp;</td>
                                        <td class="text-right">&nbsp;</td>
                                        <td class="text-right">&nbsp;</td>
                                    </tr>
                                    <?php
                                            }
                                        }
                                    ?>
                                    <?php
                                        $total_principal = 0;
                                        $total_interest = 0;
                                        $total_due = 0;
                                        $total_pending_due = 0;
                                        if(count($loan_schedule) > 0){
                                            foreach($loan_schedule as $row){
                                                $total_principal += $row['principal'];
                                                $total_interest += $row['interest'];
                                                $total_due += $row['due'];
                                                $total_pending_due += $row['pending_due'];
                                    ?>
                                    <tr>
                                        <td><?php echo $row['no'];?></td>
                                        <td><?php echo date('m/d/Y',strtotime($row['date']));?></td>
                                        <td><?php echo $row['description'];?></td>
                                        <td class="text-right"><?php echo $row['principal'];?></td>
                                        <td class="text-right"><?php echo $row['interest']; ?></td>
                                        <td class="text-right"><?php echo $row['fees'];?></td>
                                        <td class="text-right"><?php echo $row['penalty'];?></td>
                                        <td class="text-right"><?php echo $row['due'];?></td>
                                        <td class="text-right">&nbsp;</td>
                                        <td class="text-right" style="font-weight:bold;"><?php echo round($row['pending_due'],2);?></td>
                                        <td class="text-right"><?php echo $row['total_due'];?></td>
                                        <td class="text-right"><?php echo $row['principal_balance'];?></td>
                                    </tr>
                                    <?php
                                            }
                                        }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td style="font-weight:bold;">Total Due</td>
                                        <td class="text-right"><?php echo round($total_principal,2);?></td>
                                        <td class="text-right"><?php echo round($total_interest,2);?></td>
                                        <td>&nbsp;</td>
                                        <td>&nbsp;</td>
                                        <td class="text-right" style="font-weight:bold;"><?php echo round($total_due,2);?></td>
                                        <td class="text-right" style="font-weight:bold;"><?php echo round($total_payment,2);?></td>
                                        <td class="text-right" style="font-weight:bold;"><?php echo round($details['balance'],2);?></td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="tab_content2" aria-labelledby="repayments">
                            <input type="hidden" id="loan_id" value="<?php echo $details['id'];?>" />
                            <form id="form1" action="" class="form-horizontal form-label-left">
                            <div class="row" id="repayment_form" style="display:none;">
                                <div class="col-md-6">
                                    <div class="form-group inline">
                                        <label class="control-label" for="">Repayment Amount</label>
                                        <div>
                                            <input type="text" id="repayment_amount" class="form-control" value="" style="width:350px;">
                                        </div>
                                    </div>

                                    <div class="form-group inline">
                                        <label class="control-label" for="">Repayment Method</label>
                                        <div>
                                            <select id="repayment_method" class="form-control" style="width:350px;">
                                                <option value="CASH">Cash</option>
                                                <option value="CHEQUE">Cheque</option>
                                                <option value="WIRE TRANSFER">Wire Transfer</option>
                                                <option value="ONLINE TRANSFER">Online Transfer</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-group inline">
                                        <label class="control-label" for="">No. of Payments</label>
                                        <div>
                                            <input type="text" id="no_payments" class="form-control" value="1" style="width:350px;">
                                        </div>
                                    </div>

                                    <div class="form-group inline">
                                        <label class="control-label" for="">Collection Date</label>
                                        <div>
                                            <input type="text" id="collection_date" class="form-control datepick" value="" placeholder="mm/dd/yyyy" style="width:350px;">
                                        </div>
                                    </div>

                                    <div class="form-group inline">
                                        <label class="control-label" for="">Collection By</label>
                                        <div>
                                            <input type="text" id="collection_by" class="form-control" value="" style="width:350px;">
                                        </div>
                                    </div>

                                    <div class="form-group inline">
                                        <label class="control-label" for="">&nbsp;</label>
                                        <div>
                                            <span id="save" class="btn btn-xs btn-round btn-primary pointer">Save</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            </form>
                            <span id="add_repayment" class="btn btn-xs btn-round btn-primary" style="float:right;">Add Repayment</span>

                            <table id="repayment_list_table" class="table table-content table-striped table-bordered" style="width:100%;">
                                <thead>
                                    <tr>
                                        <th class="text-center">COLLECTION DATE</th>
                                        <th class="text-center">COLLECTED BY</th>
                                        <th class="text-center">METHOD</th>
                                        <th class="text-center">AMOUNT</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        if(count($payment) > 0){
                                            foreach($payment as $row){
                                    ?>
                                    <tr>
                                        <td class="text-center"><?php echo date('m/d/Y',strtotime($row['collection_date']));?></td>
                                        <td><?php echo $row['collected_by']; ?></td>
                                        <td><?php echo $row['repayment_method'];?></td>
                                        <td class="text-right"><?php echo $row['repayment_amount'];?></td>
                                    </tr>
                                    <?php
                                            }
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <div role="tabpanel" class="tab-pane fade" id="tab_content3" aria-labelledby="profile-tab">
                        <p>xxFood truck fixie locavore, accusamus mcsweeney's marfa nulla single-origin coffee squid. Exercitation +1 labore velit, blog sartorial PBR leggings next level wes anderson artisan four loko farm-to-table craft beer twee. Qui photo
                        booth letterpress, commodo enim craft beer mlkshk </p>
                        </div>
                    </div>
                </div>
  			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
$(document).ready(function(){
    $('.datepick').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#repayment_list_table').DataTable({keys:true,"order":[[0,'desc']]});
    $('#loans_schedule_table').DataTable({keys:true,"paging":false,"order":[[1,'asc']]});

    $('#add_repayment').on('click',function(){
        $('#repayment_form').removeAttr('style');
        $('#add_repayment').attr('style','display:none;');
    });

    $('#save').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            loan_id : $('#loan_id').val(),
            repayment_amount : $('#repayment_amount').val(),
            repayment_method : $('#repayment_method option:selected').val(),
            no_payments : $('#no_payments').val(),
            collection_date : $('#collection_date').val(),
            collection_by : $('#collection_by').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/loans/save_repayments');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');

                /*var id = $('#loan_id').val('data-id');

                $.post('<?php echo site_url('index.php/loans/lists');?>',{id:id},function(resp){
                    $.fancybox(resp,{
                        width     : 1200,
                        fitToView : false,
                        autoSize  : false,
                    })
                });*/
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
});
</script>