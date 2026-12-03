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
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Filter</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="filter" class="select2" style="width:350px;">
                                            <option value="reference_no">Reference No</option>
                                            <option value="account_no">Account No</option>
                                            <option value="account_name">Account Name</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Search</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="search" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="account_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="reference_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text"  id="application" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Transaction No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="trans_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;"/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Transaction Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="trans_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y');?>" style="width:350px;"/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Balance</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="trans_balance" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Due Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="due_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y');?>" style="width:350px;"/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span id="save" class="btn btn-round btn-primary pointer">Save</span>
                                    </div>
                                </div>

                                
                            </div>

                            <!-- <div class="col-md-6">

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Zone</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="zone" class="select2" style="width:350px;">
                                            <option value="">Select</option>
                                            <?php
                                                if(count($zone) > 0){
                                                    foreach($zone as $row){
                                            ?>
                                            <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" data-book="<?php echo $row['book'];?>"><?php echo $row['project_name'].$row['book']." - ".$row['project_location'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Book</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="book" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="contact_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Installation Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="inst_date" class="form-control col-md-7 col-xs-12" style="width:350px;" value="<?php echo date('m/d/Y');?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="radio" id="is_senior_citizen" name="is_sc_pwd" class="" value="" />&nbsp;Is Senior Citizen?
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Senior Citizen Expiry</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="senior_citizen_expiry" class="form-control col-md-7 col-xs-12" style="width:350px;" value="" readonly="readonly" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="radio" id="is_pwd" name="is_sc_pwd" class="" value="" />&nbsp;Is PWD?
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Sequence No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="sequence_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                            </div> -->
                        </div>
                    </form>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#filter').select2();
    $('#search').focus();

    $('#trans_date,#due_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#search').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var search = $('#search').val();
            var filter = $('#filter option:selected').val();

            if(filter == 'reference_no'){
                ref_no();
            }else if(filter == 'account_no'){
                account_no();
            }else if(filter == 'account_name'){
                $.fancybox.showLoading();
                $.post('<?php echo site_url('index.php/payment/getsearch');?>',{search:search,filter:filter,mode:"PAYMENT"},function(response){
                    $.fancybox(response,{
                        width     : 1200,
                        fitToView : false,
                        autoSize  : false,
                    })
                }); 
            }
            $('#total_amount_paid').focus();        
        }
    });

    $('body').on('click','.customer',function(){
        var bool = confirm('Are you sure to select this customer?');

        if(!bool){
            return false;
        }

        var customer_id = $(this).attr('data-id');
        var customer_name = $(this).attr('data-customer');
        var account_no = $(this).attr('data-accountno');
        var reference_no = $(this).attr('data-referenceno');

        $('#account_no').val(account_no);
        $('#reference_no').val(reference_no);
        $('#application').val(customer_name);
        $('#application').attr('data-id',customer_id);

        $.fancybox.close();
        $('#search').val('');

    });

    $('#save').on('click',function(){
        var ref_no = $('#reference_no').val();
        var customer_name = $('#application').val();
        var customer_id = $('#application').attr('data-id');
        var trans_no = $('#trans_no').val();
        var trans_date = $('#trans_date').val();
        var balance = $('#trans_balance').val();
        var due_date = $('#due_date').val();

        if(customer_id == ''){
            alert('Please search Customer!');
            return false;
        }

        if(balance == ''){
            alert('Please input balance!');
            return false;
        }

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            ref_no : ref_no,
            customer_name : customer_name,
            customer_id : customer_id,
            trans_no : trans_no,
            trans_date : trans_date,
            balance : remove_comma(balance),
            due_date : due_date
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/beg_balance');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Successfully Save');
                window.location.href = "<?php echo site_url('index.php/home/aging_account_receivable');?>";             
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

function ref_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byznacctno");?>',{search: search },function(json){
        if(json != null){
            $('#account_no').val(json['account_no']);
            $('#reference_no').val(json['acct_no']);
            $('#application').val(json['applicant']);
            $('#application').attr('data-id',json['id']);

        }else{
            alert('Customer Not Found.');
        }
    });

    $('#search').val('');
}
function account_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byaccountno");?>',{search: search },function(json){
        if(json != null){
            $('#account_no').val(json['account_no']);
            $('#reference_no').val(json['acct_no']);
            $('#application').val(json['applicant']);
            $('#application').attr('data-id',json['id']);

        }else{
            alert('Customer Not Found.');
        }
    });

    $('#search').val('');
}
</script>