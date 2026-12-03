<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
                        <span style="font-weight:bold;color:red;">Note: Please press Enter Key after inputing Total Amount Paid!</span><span class="btn btn-xs btn-round btn-primary reset" style="float:right;">RESET</span>
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-4">
                                <!-- <div class="form-group">
                                    <input type="text" id="acct_no" class="col-md-7 col-xs-12" value="" style="width:700px;">
                                </div>

                                <div class="form-group">
                                    <input type="text" id="ref_no" class="col-md-7 col-xs-12" value="" style="width:700px;">
                                </div>

                                <div class="form-group">
                                    <input type="text" id="acct_name" class="col-md-7 col-xs-12" value="" style="width:700px;">
                                </div> -->

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Filter</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="filter" class="select2" style="width:350px;">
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

                                <div class="form-group" style="display:none">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="meter_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <!-- <select id="application" style="width:350px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($application) > 0){
                                                    foreach($application as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-zone="<?php echo $row['zone_id'];?>" data-book="<?php echo $row['book_id'];?>" data-senior="<?php echo $row['is_senior_citizen'];?>" data-pwd="<?php echo $row['is_pwd'];?>"><?php echo $row['applicant'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select> -->
                                        <input type="text"  id="application" class="form-control col-md-7 col-xs-12" value="" style="width:350px;"/>
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="address" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <!-- <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="application" style="width:300px;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($application) > 0){
                                                    foreach($application as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>"><?php echo $row['applicant'].' ('.$row['acct_no'].') {'.$row['status'].'}'; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div> -->

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Promissory</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="promissory" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Arrear</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="arrear" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Particulars</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="particulars" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Trans Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="trans_date" class="form-control col-md-7 col-xs-12" value="<?php echo (!empty($trans_date))? date('Y-m-d',strtotime($trans_date['trans_date'])):date('Y-m-d'); ?>" style="width:350px;" >
                                    </div>
                                </div>

                                <center>
                                    <div class="form-group" style="width:600px;">
                                        <select id="payment_account" style="width:300px;">
                                            <option value="0"> - Select Items - </option>
                                            <?php
                                                if(!empty($accounts)){
                                                    foreach($accounts as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-amount="<?php echo $row['amount'];?>"><?php echo $row['payment_account']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <!-- <input type="text" id="e24" style="width:100%;" placeholder="Search Item"> -->
                                    </div>
                                    <div class="item_contents" style="display:none;">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Item Name</label>
                                            <select id="item_name" class="col-md-7 col-xs-12" style="width:300px;">
                                                <option value="0"> - Select Items - </option>
                                                <?php
                                                    if(!empty($materials)){
                                                        foreach($materials as $row){
                                                ?>
                                                <option value="<?php echo $row['description'];?>"><?php echo $row['description']; ?></option>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Quantity</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="qty" class="form-control col-md-7 col-xs-12" value="" style="width:100px;">
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Price</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="price" class="form-control col-md-7 col-xs-12" value="" style="width:100px;">
                                                <span id="add_item" class="btn btn-round btn-primary pointer" style="float:right;">Add Item</span>
                                            </div>
                                        </div>
                                    </div>
                                </center>

                                <div class="form-group">
                                    <table class="table table-responsive table-striped table-bordered">
                                        <thead>
                                            <tr>
                                                <td style="text-align:center;"></td>
                                                <td style="text-align:center;">TRANS NO</td>
                                                <td style="text-align:center;">TRANS DATE</td>
                                                <td style="text-align:center;">PARTICULARS</td>
                                                <td style="text-align:center;">AMOUNT</td>
                                                <td style="text-align:center;">TYPE</td>
                                                <td style="text-align:center;">PAID</td>
                                            </tr>
                                        </thead>
                                        <tbody id="bill_list">

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="7"><a href="javascript:void(0)" class="add_row_payment">add row</a></td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                    <table style="display:none;">
                                        <thead>
                                            <th>TOTAL AMOUNT</th>
                                            <th>DISCOUNT AMOUNT</th>
                                            <th>DISCOUNT NAME</th>
                                        </thead>
                                        <tbody id="discount_list">

                                        </tbody>
                                    </table>
                                </div>

                                <!-- <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Total Amount Paid</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="total_amount_paid" class="form-control col-md-7 col-xs-12" value="" style="width:300px;" >
                                    </div>
                                </div>
 -->
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="" style="display:none;">Change/Balance</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12" style="display:none;">
                                        <input type="text" id="balance" class="form-control col-md-7 col-xs-12" value="0.00" style="width:300px;" readonly="readonly" style="display:none;">
                                    </div>
                                </div>

                                <div class="form-group" style="display:none;">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Advanced?</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="checkbox" id="advance_payment" style="float:left;margin-top:10px;" readonly="readonly">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6" style="float:right;">
                                <br>
                                
                                <div class="row">
                                    <div class="col" style="float:left">
                                        <p style="font-size: 20px;font-weight:bold;">OR NO :</p>
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="or_no" class="form-control col-md-7 col-xs-12" style="width:150px; height: 40px; font-size: 20px;" value="" />
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col" style="float:left">
                                        <p style="font-size: 20px;font-weight:bold;">GROSS AMOUNT :</p>
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="total_amount" class="form-control col-md-7 col-xs-12" style="width:150px; height: 40px; font-size: 20px;" value="0" readonly="readonly" />
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col" style="float:left">
                                        <p style="font-size: 20px;font-weight:bold;">DISCOUNT :</p>
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="discount" class="form-control col-md-7 col-xs-12" style="width:150px; height: 40px; font-size: 20px;" value="0" disabled="disabled" />
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col" style="float:left">
                                        <p style="font-size: 20px;font-weight:bold;">SPECIAL DISCOUNT :</p>
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="special_discount" class="form-control col-md-7 col-xs-12" style="width:150px; height: 40px; font-size: 20px;" value="0" disabled="disabled" />
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col" style="float:left">
                                        <p style="font-size: 20px;font-weight:bold;">PENALTY :</p>
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="penalty" class="form-control col-md-7 col-xs-12" style="width:150px; height: 40px; font-size: 20px;" value="0" />
                                    </div>
                                </div>

                                <br>

                                <div class="row">
                                    <div class="col" style="float:left">
                                        <p style="font-size: 20px;font-weight:bold;">WITHOLDING TAX :</p>
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="w_tax" class="form-control col-md-7 col-xs-12" style="width:150px; height: 40px; font-size: 20px;" value="0" />
                                    </div>
                                </div>

                                <hr>

                                <div class="row">
                                    <div class="col" style="float: left;">
                                        <p style="font-size: 30px;font-weight:bold;">NET AMOUNT:</p>                                    
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="total_amount_display" class="form-control col-md-7 col-xs-12" style="width:150px; height: 50px; font-size: 30px;" value="0" readonly="readonly">
                                    </div>
                                </div>
                                
                                <br>
                                
                                <div class="row">
                                    <div class="col" style="float: left;">
                                        <p style="font-size: 30px;font-weight:bold;">TOTAL AMOUNT PAID:</p>                                    
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="hidden" id="date_due">
                                        <input type="text" id="total_amount_paid" class="form-control col-md-7 col-xs-12" style="width:150px; height: 50px; font-size: 30px;" value="">
                                    </div>
                                </div>
                                
                                <hr>
                                
                                <div class="row">
                                    <div class="col" style="float: left;">
                                        <p style="font-size: 30px;font-weight:bold;">CHANGE:</p>                                
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="change_display" class="form-control col-md-7 col-xs-12" style="width:150px; height: 50px; font-size: 30px;" value="0" readonly="readonly">
                                    </div>
                                </div>

                                <br>
                                
                                <div class="row">
                                    <div class="col" style="float: left;">
                                        <p style="font-size: 30px;font-weight:bold;">ADVANCE:</p>                                
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="advance" class="form-control col-md-7 col-xs-12" style="width:150px; height: 50px; font-size: 30px;" value="">
                                    </div>
                                </div>

                                <br>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span id="save" class="btn btn-round btn-primary pointer" style="display:none;">Save</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <hr>
                    <div class="row">
                        <div class="col-md-3"></div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <span id="view_ledger" class="btn btn-round btn-success pointer">View Ledger</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <h5><b>OR Issued:</b></h5>
                            <h5><b>Total Amount:</b></h5>
                        </div>
                        <div class="col-md-3">
                            <h5 id="total_or_issued"></h5>
                            <h5 id="total_amount_collected"></h5>
                        </div>
                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){

    $('#advance').val(0);

    $.getJSON('<?php echo site_url("index.php/payment/get_orno");?>',function(json){
        $('#or_no').val(json['or_no']);
    });

    var trans_date = $('#trans_date').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_collection");?>',{date: trans_date},function(json){
        $('#total_amount_collected').text(comma(round2Fixed(json['total_amount_collected'])));
        $('#total_or_issued').text(json['total_or']);
    });

    var amount_for_advance;
    $('#search').focus();
    $('#item_name').select2();
    $('#term').select2();
    $('#payment_account').select2();
    $('#filter').select2();

    $('#trans_date').daterangepicker({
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
        var meter_no = $(this).attr('data-meterno');
        var reference_no = $(this).attr('data-referenceno');
        var address = $(this).attr('data-address');
        var zone = $(this).attr('data-zone');
        var book = $(this).attr('data-book');
        var senior = $(this).attr('data-senior');
        var pwd = $(this).attr('data-pwd');
        var mode = $(this).attr('data-mode');

        $('#view_ledger').attr('data-id',customer_id);
        $('#account_no').val(account_no);
        $('#reference_no').val(reference_no);
        $('#meter_no').val(meter_no);
        $('#application').val(customer_name);
        $('#address').val(address);
        $('#application').attr('data-id',customer_id);
        $('#application').attr('data-zone',zone);
        $('#application').attr('data-book',book);
        $('#application').attr('data-senior',senior);
        $('#application').attr('data-pwd',pwd);

        $('.add_row_payment').attr('data-id',customer_id);

        if(mode == 'PAYMENT'){
            $('#particulars').val('COLLECTION OF WATER BILLS');

            if(senior == 'YES'){ $('#special_discount').val('SC');
            }else{ $('#special_discount').val(''); }

            if(pwd == 'YES'){ $('#special_discount').val('PWD');
            }else{ $('#special_discount').val(''); }

            $('#total_amount_paid').val(0);
            $('#balance').val(0);
            $('#total_amount').val(0);
            $('#total_amount_display').val(0);
            $('#advance').val(0);

            var bill_total_amount = 0;

            get_billing_customer(customer_id);
        }

        $.fancybox.close();
        $('#search').val("");
        $('#total_amount_paid').val('');
        $('#total_amount_paid').focus();
    });

    $("#e24").select2({
            placeholder: "Search Items",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: '<?php echo site_url("index.php/payment/get_accounts");?>',
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (term) {
                    return {
                        q : term
                    };
                },
                results: function (data){
                    return {
                        results: $.map(data, function (item) {                          
                            return {
                                text : item.payment_account,
                                slug : item.payment_account,
                                id : item.id,
                                item_desc :  item.payment_account,
                                item_no :  item.id,
                                amount : item.amount                   
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-default">'+ object.amount+'</span</span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#e24").select2("val","");
                var data = {
                    item_desc : object.item_desc,
                    item_no : object.item_no,
                    amount : object.amount
                };

                var newrow = '<tr><td style="float:right;"><input type="checkbox" class="amount_paid" data-duedate="" checked="checked" /></td><td style="text-align:center;" data-id="'+data.item_no+'" data-transid="" data-transtype="ACCOUNTS" data-type="">'+data.item_desc+'</td><td style="text-align:center;">'+'<?php echo date('Y-m-d');?>'+'</td><td>&nbsp;</td><td style="text-align:right;" data-totaldue="0.00">'+comma(round2Fixed(data.amount))+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
                $('#bill_list').append(newrow);
            }
    });
    
    $("#e24").on('select2-opening',function(event){     
        $("#e24").select2("val","");    
    });

    $('#add_item').on('click',function(){
        var item_name = $('#item_name').val();
        var qty = $('#qty').val();
        var price = $('#price').val();
        var amount = 0;
        var item_no = 0;

        price = price.replace(',','');

        amount = parseFloat(qty) * parseFloat(price);

        var new_row = '<tr><td>'+item_name+'</td><td class="text-center">'+qty+'</td><td class="text-right">'+price+'</td><td class="text-right">'+amount+'</td></tr>';
        $('#item_list').append(new_row);

        var newrow1 = '<tr><td style="float:right;"><input type="checkbox" class="amount_paid" data-duedate="" /></td><td style="text-align:center;" data-id="'+item_no+'" data-transid="" data-transtype="ACCOUNTS" data-type="">&nbsp;</td><td style="text-align:center;">'+'<?php echo date('Y-m-d');?>'+'</td><td>'+item_name+'</td><td style="text-align:right;" data-totaldue="0.00" class="editable_amt">'+comma(round2Fixed(amount))+'</td><td style="text-align:center;">MATERIALS</td><td>&nbsp;</td></tr>';
        $('#bill_list').append(newrow1);

        if($('.amount_paid').is(':checked')) {
            var total_amount = $('#total_amount').val();
            var due_date = '';
            var trans_type = 'ACCOUNTS';
            var type = "";

            total_amount = total_amount.replace(',','');

            total_amount = round2Fixed(parseFloat(total_amount) + parseFloat(amount));

            $('#total_amount').val(comma(round2Fixed(total_amount)));    
            $('#total_amount_display').val(comma(round2Fixed(total_amount)));    
        }else{
            var total_amount = $('#total_amount').val();
            var discount = $('#discount').val();
            var due_date = '';
            var trans_type = 'ACCOUNTS';
            var total_due = 0.00;
            var type = "";

            total_amount = total_amount.replace(',','');
            discount = discount.replace(',','');
           
            total_amount = parseFloat(total_amount) - parseFloat(amount);

            $('#total_amount').val(comma(round2Fixed(total_amount)));
            $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                
        }

        $('#item_name').val('');
        $('#qty').val('');
        $('#price').val('');
    });


    $('#payment_account').on('change',function(){
        var item_no = $('#payment_account option:selected').val();
        var item_desc = $('#payment_account option:selected').text();
        var amount = $('#payment_account option:selected').attr('data-amount');

        $('.item_contents').attr('style','display:none;');
        var bool = confirm('Are you sure  to add this Item '+item_desc+' ?');

        if(!bool){
            return false;
        }

        var newrow = '<tr><td style="float:right;"><input type="checkbox" class="amount_paid" data-duedate="" checked="checked" /></td><td style="text-align:center;" data-id="'+item_no+'" data-transid="0" data-transtype="ACCOUNTS" data-type="">&nbsp;</td><td style="text-align:center;">'+'<?php echo date('Y-m-d');?>'+'</td><td>'+item_desc+'</td><td style="text-align:right;" data-totaldue="0.00" class="editable_amt">'+comma(round2Fixed(amount))+'</td><td>&nbsp;</td><td>&nbsp;</td></tr>';
        $('#bill_list').append(newrow);

        gettotal();

        $('.editable_amt').editable(function(value,setting){
            var particulars = $(this).closest('tr').find('td:eq(3)').text();
            var amount = value;
            var type = "";

            switch(particulars){
                case "APPLICATION FEE":
                        type = "APPLICATION";
                    break;
                case "INSTALLATION FEE":
                        type = "INSTALLATION";
                    break;
                case "RECONNECTION/REINSTALLATION":
                        type = "RECONNECTION/REINSTALLATION";
                    break;
                case "INSPECTION":
                        type = "INSPECTION";
                    break;
                case "INSTALLATION":
                        type = "INSTALLATION";
                    break;
                case "LEAKING FAUCET (PLUMBING PERMIT)":
                        type = "PLUMBING PERMIT";
                    break;
                case "REPAIR OF PIPE LINES (PLUMBING PERMIT)":
                        type = "PLUMBING PERMIT";
                    break;
                case "REPAIR OF WATER METER (PLUMBING PERMIT)":
                        type = "PLUMBING PERMIT";
                    break
                case "OTHER REPAIRS (PLUMBING PERMIT)":
                        type = "PLUMBLING PERMIT";
                    break;
                case "INSTALLATION/REINSTALLATION OF PIPES":
                        type = "INSTALLATION/REINSTALLATION";
                    break;
                case "TAPPING FEE (1/4 INCH)":
                        type = "TAPPING FEE";
                    break;
                case "TAPPING FEE (1/2 INCH)":
                        type = "TAPPING FEE";
                    break;
                case "TAPPING FEE (1 INCH)":
                        type = "TAPPING FEE";
                    break;
            }
           
            return comma(round2Fixed(value));
        },{
            addClass: "numbers_only comma",
            select : true,
            callback: function(){                                        
                gettotal();
            }
        });
        
    });


    $('body').on('click','.amount_paid',function(e){
        if($(this).is(':checked')) {
            $('.editable_amt').editable('enable');


            var total_amount = $('#total_amount').val();
            var total = $(this).closest('tr').find('td:eq(4)').text();
            var due_date = $(this).closest('tr').find('.amount_paid').attr('data-duedate');
            var today = $('#trans_date').val();
            var trans_type = $(this).closest('tr').find('td:eq(1)').attr('data-transtype');
            var type = $(this).closest('tr').find('td:eq(1)').attr('data-type');
            var customer_id = $(this).closest('tr').find('.amount_paid').attr('data-customerid');
            var arrear = $('#arrear').val();

            total_amount = total_amount.replace(',','');
            total = total.replace(',','');

            total_amount = round2Fixed(parseFloat(total_amount) + parseFloat(total));

            if(trans_type == 'BILLING'){
                $('#total_amount').val(comma(round2Fixed(total_amount)));
                $('#total_amount_display').val(comma(round2Fixed(total_amount)));

                if(due_date != ''){ 
                    if(today < due_date){
                        if(!(arrear > 0)){
                            discount = round2Fixed(parseFloat(total) * (5/100));
                            total_amount = round2Fixed(parseFloat(total_amount));
                            total = round2Fixed(parseFloat(total) - parseFloat(discount));

                            $('#discount').val(comma(round2Fixed(discount)));

                            $('#total_amount').val(comma(round2Fixed(total_amount)));
                            $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                        }
                    }
                }
                $('#total_amount').attr('data-billtotal',total_amount);
                $.getJSON('<?php echo site_url("index.php/payment/get_discount")?>',{customer_id:customer_id},function(jsn){
                    if(jsn.length != null){
                        for(var a = 0; a < jsn.length; a++){
                            var total_amount = $('#total_amount').val();
                            var discount = $('#discount').val();
                            var disc = 0;
                            var total = $('#total_amount').attr('data-billtotal');

                            total_amount = total_amount.replace(',','');
                            discount = discount.replace(',','');

                            disc = round2Fixed(parseFloat(total) * (parseFloat(jsn[a]['discount_percentage'])/100));
                            discount = round2Fixed(parseFloat(discount) + parseFloat(disc));
                            total = round2Fixed(parseFloat(total) - parseFloat(disc));
                            total_amount = round2Fixed(parseFloat(total_amount));

                            $('#total_amount').attr('data-billtotal',total);
                            $('#discount').val(comma(round2Fixed(discount)));
                            $('#total_amount').val(comma(round2Fixed(total_amount)));
                            $('#total_amount_display').val(comma(round2Fixed(total_amount)));

                            var row = '<tr><td>'+comma(round2Fixed(total))+'</td><td>'+comma(round2Fixed(disc))+'</td><td>'+jsn[a]['discount_name']+'</td></tr>';
                            $('#discount_list').append(row);
                        }
                    }
                });
            }else if(type == 'STAGGARD' || trans_type == 'ACCOUNTS'){
                $('#total_amount').val(comma(round2Fixed(total_amount)));
                $('#total_amount_display').val(comma(round2Fixed(total_amount)));
            }else if(trans_type == 'PENALTY'){
                var t = $('#total_amount').val();
                total_amount = parseFloat(t) + parseFloat(total);

                $('#penalty').val(total);
                $('#penalty').attr('data-penalty',total);
                $('#total_amount').val(comma(round2Fixed(total_amount)));
                $('#total_amount_display').val(comma(round2Fixed(total_amount)));   
            }  
        }else{
            $('.editable_amt').editable('disable');

            var total_amount = $('#total_amount').val();
            var discount = $('#discount').val();
            var total = $(this).closest('tr').find('td:eq(4)').text();
            var due_date = $(this).closest('tr').find('.amount_paid').attr('data-duedate');
            var today = $('#trans_date').val();
            var trans_type = $(this).closest('tr').find('td:eq(1)').attr('data-transtype');
            var total_due = $(this).closest('tr').find('td:eq(4)').attr('data-totaldue');
            var type = $(this).closest('tr').find('td:eq(1)').attr('data-type');
            var arrear = $('#arrear').val();

            total_amount = total_amount.replace(',','');
            total = total.replace(',','');
            discount = discount.replace(',','');

            if(trans_type == 'BILLING'){
                total_amount = parseFloat(total_amount) - parseFloat(total);

                $('#discount').val(0)

                $('#total_amount').val(comma(round2Fixed(total_amount)));
                $('#total_amount_display').val(comma(round2Fixed(total_amount))); 

                $('#discount_list tr').each(function(i,val){
                    var tot = $(val).closest('tr').find('td:eq(0)').text();
                    var disc = $(val).closest('tr').find('td:eq(1)').text();
                    var total_amount = $('#total_amount').val();
                    var discount_amount = $('#discount').val();

                    total_amount = total_amount.replace(',','');
                    discount_amount = discount_amount.replace(',','');
                    tot = tot.replace(',','');
                    disc = disc.replace(',','');

                    total_amount = round2Fixed(parseFloat(total_amount) + parseFloat(disc));
                    discount = round2Fixed(parseFloat(discount) - parseFloat(disc));

                    $('#total_amount').val(comma(round2Fixed(total_amount)));
                    $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                    $('#discount').val(comma(round2Fixed(discount)));
                    
                });

                $('#discount_list').empty();
            }else if(type == 'STAGGARD' || trans_type == 'ACCOUNTS'){
                total_amount = parseFloat(total_amount) - parseFloat(total);

                $('#total_amount').val(comma(round2Fixed(total_amount)));
                $('#total_amount_display').val(comma(round2Fixed(total_amount)));

            }else if(trans_type == 'PENALTY'){
                // var bool = confirm('Remove Penalty?');
                // var ledger_id = $(this).closest('tr').find('td:eq(1)').attr('data-id');


                // if(bool){
                //     $.post('<?php echo site_url('index.php/payment/remove_penalty');?>',{id : ledger_id},function(response){
                //         if($.trim(response) > '0'){
                //             $(".tobepaid").closest('tr').get(0).remove();  
                //         }
                //     }).error(function(x,e){ 
                //         if(x.status==0){
                //             alert('You are offline!!\n Please Check Your Network.');
                //         }else if(x.status==404){
                //             alert('Requested URL not found.');
                //         }else if(x.status==500){
                //             alert('Internel Server Error.');
                //         }else if(e=='parsererror'){
                //             alert('Error.\nParsing JSON Request failed.');
                //         }else if(e=='timeout'){
                //             alert('Request Time out.');
                //         }else{
                //             alert('Unknow Error.\n'+x.responseText);
                //         }
                //     });
                // }else {return false;}
                total_amount = parseFloat(total_amount) - parseFloat(total);

                $('#total_amount').val(comma(round2Fixed(total_amount)));
                $('#total_amount_display').val(comma(round2Fixed(total_amount)));   

                $('#penalty').val(round2Fixed(0))
            } 
        }

        gettotal();
    });

    

    $('#total_amount_paid').on('keypress',function(e){
         var code = e.keyCode || e.which;

        if(code == '13'){
            var total_amount = $('#total_amount').val();
            var amount_paid = $('#total_amount_paid').val();
            var net_amount = $('#total_amount_display').val();

            total_amount = total_amount.replace(',','');
            amount_paid = amount_paid.replace(',','');
            net_amount = net_amount.replace(',','');

            if(parseFloat(amount_paid) < parseFloat(net_amount)){
                $('#discount').val('0.00');
                var discount = $('#discount').val();
                var penalty = $('#penalty').val();
                var w_tax = $('#w_tax').val(); 

                discount = discount.replace(',','');
                penalty = penalty.replace(',','');
                w_tax = w_tax.replace(',','');

                net_amount = parseFloat(total_amount) - parseFloat(discount) + parseFloat(penalty) - parseFloat(w_tax);

                $('#total_amount_display').val(comma(round2Fixed(net_amount)));

                var amt = 0;
                $('#bill_list tr').each(function(i,val){
                    var type = $(val).find('td:eq(5)').text();
                    var amount = remove_comma($(val).find('td:eq(4)').text());

                    if(type == 'CURRENT' || type == 'ARREAR' || type == 'PROMISSORY'){
                        amt = parseFloat(amount_paid) - parseFloat(penalty);
                        $(val).find('td:eq(6)').text(comma(round2Fixed(amt)));
                    }else if(type == 'PENALTY'){
                        $(val).find('td:eq(6)').text(comma(round2Fixed(amount)));

                        net_amount = parseFloat(net_amount) - parseFloat(penalty);
                        $('#total_amount_display').val(comma(round2Fixed(net_amount)));  
                    }
                    
                });
            }else if(parseFloat(amount_paid) >= parseFloat(net_amount)){
                var balance = parseFloat(amount_paid) - parseFloat(net_amount);
                $('#balance').val(comma(round2Fixed(balance)));
                $('#balance').attr('data-change',comma(round2Fixed(balance)));
                $('#change_display').val(comma(round2Fixed(balance)));
            }


            $('#total_amount_paid').attr('readonly','readonly');
            $('#save').removeAttr('style');
        }
    });

    $('#total_amount_paid').on('dblclick',function(){
        $('#total_amount_paid').removeAttr('readonly');

        /*$('#total_amount_paid').focus().select();*/
    });

    $('#penalty').on('keyup',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            $('#penalty').attr('disabled','disabled');
            var penalty = $(this).val();
            var amount = 0;
            var trans_date = $('#trans_date').val();
            var trans_type = '';
            var discount = remove_comma($('#discount').val());

            $('.amount_paid:checked').each(function(i,val){
                trans_type = $(val).closest('tr').find('td:eq(1)').attr('data-transtype');


                if(trans_type == 'PENALTY'){
                    $(val).closest('tr').find('td:eq(4)').text(penalty);
                }
                
                amount = parseFloat(amount) + parseFloat($(val).closest('tr').find('td:eq(4)').text());

            });

            if(trans_type != 'PENALTY'){
                var newrow = '<tr><td style="float:right;"><input type="checkbox" class="amount_paid" data-duedate="" checked="checked" /></td><td style="text-align:center;" data-id="" data-transid="" data-transtype="PENALTY" data-type=""></td><td style="text-align:center;">'+ trans_date +'</td><td>PENALTY DUE DATE('+ trans_date +')</td><td style="text-align:right;" data-totaldue="">'+comma(round2Fixed(penalty))+'</td><td style="text-align:center;">PENALTY</td><td>&nbsp;</td></tr>';
                $('#bill_list').append(newrow);

                amount = parseFloat(amount) + parseFloat(penalty) - parseFloat(discount);
            }

            $('#total_amount').val(comma(round2Fixed(amount)));
            $('#total_amount_display').val(comma(round2Fixed(amount)));
        }
    });

    $('#discount').on('keyup',function(e){
        var code = e.keyCode || e.which;

        var discount = $('#discount').attr('data-disctemp');

        if(code == '13'){
            $('#discount').attr('disabled','disabled');

            var total = $('#total_amount').val();
            var total_display = $('#total_amount_display').val();
            var disc = 0;

            total = remove_comma(total);
            total_display = remove_comma(total_display);

            if(discount == null){
                disc = $(this).val();
                total = parseFloat(total) - parseFloat(disc);
                total_display = parseFloat(total_display) - parseFloat(disc);
            }else{
                total = parseFloat(total) + parseFloat(discount);
                total_display = parseFloat(total_display) + parseFloat(discount); 
            }
            
            $('#total_amount').val(comma(round2Fixed(total)));
            $('#total_amount_display').val(comma(round2Fixed(total_display)));
        }
    });

    $('#advance').on('keyup',function(e){
        var code = e.keyCode || e.which;

        var chnge = $('#balance').attr('data-change');

        if(code == '13'){
            var advance = $('#advance').val();
            var change = $('#balance').val();

            advance = (isNaN(parseFloat(advance)))? 0:advance.replace(',','');
            change = change.replace(',','');

            var chng = parseFloat(change) - parseFloat(advance);
            $('#balance').val(comma(round2Fixed(chng)));
            $('#change_display').val(comma(round2Fixed(chng)));

            if(advance != 0){
                var chng = parseFloat(change) - parseFloat(advance);
                $('#balance').val(comma(round2Fixed(chng)));
                $('#change_display').val(comma(round2Fixed(chng)));
                $('#advance_payment').prop('checked', true);
            }else{
                var chng = parseFloat(change) + parseFloat(chnge);
                $('#balance').val(comma(round2Fixed(chng)));
                $('#change_display').val(comma(round2Fixed(chng)));
                $('#advance_payment').prop('checked', false);
            }

            $('#advance').attr('readonly','readonly');
        }
    });

    $('#advance').on('dblclick',function(){
        $('#advance').removeAttr('readonly');

        /*$('#total_amount_paid').focus().select();*/
    });

    $('#save').on('click',function(){
        var amount_paid = $('#total_amount_paid').val();
        var change = $('#change_display').val();
        var or_no = $('#or_no').val();

        //amount_paid = parseFloat(amount_paid) - parseFloat(change);

        if(or_no == ""){
            alert("OR No not selected! Please create one!");
            return false;
        }

        $.getJSON('<?php echo site_url('index.php/payment/check_orno');?>',{or_no:or_no},function(json){
            if(json == 'USED'){
                $('#or_no').removeAttr('disabled');
                alert('OR No is already used! Please select another!');
                return false;
            }else{
               if(parseFloat(amount_paid) == 0){
                    alert('Total Amount Paid is zero! Please input again then press ENTER!');
                    return false;
                }

                var bool = confirm('Are you sure to Proceed?');

                if(!bool){
                    return false;
                }

                var data = new Array();
                var data1 = new Array();

                var typ = "";
                var date = "";
                var amount = 0;
                var trans_date = $('#trans_date').val().split('-');
                var total_amount = 0;
                var curr_yr = 0;
                var prev_yr = 0;
                var others = 0;

                $('.amount_paid:checked').each(function(i,val){
                    var obj = {
                        reading_id : $(val).closest('tr').find('td:eq(1)').attr('data-transid'),
                        amount : $(val).closest('tr').find('td:eq(4)').text(),
                        disc : $(val).closest('tr').find('td:eq(4)').attr('data-totaldue'),
                        trans_type : $(val).closest('tr').find('td:eq(1)').attr('data-transtype'),
                        trans_date : $(val).closest('tr').find('td:eq(2)').text(),
                        trans_no : $(val).closest('tr').find('td:eq(1)').text(),
                        id : $(val).closest('tr').find('td:eq(1)').attr('data-id'),
                        type : $(val).closest('tr').find('td:eq(1)').attr('data-type'),
                        typ : $(val).closest('tr').find('td:eq(5)').text(),
                        particulars : $(val).closest('tr').find('td:eq(3)').text(),
                        staggard_type : $(val).closest('tr').find('td:eq(1)').attr('data-type'),
                        paid : $(val).closest('tr').find('td:eq(6)').text()
                    }
                    data.push(obj);

                    trans_type = $(val).closest('tr').find('td:eq(1)').attr('data-transtype');
                    typ = $(val).closest('tr').find('td:eq(5)').text();
                    staggard_type = $(val).closest('tr').find('td:eq(1)').attr('data-type');
                    duedate = $(val).closest('tr').find('.amount_paid').attr('data-duedate').split('-');
                    amount = $(val).closest('tr').find('td:eq(4)').text();
                    others = 0;

                    amount = amount.replace(',','');

                    if(typ == 'CURRENT'){
                        total_amount = amount;
                    }else if(typ == 'ARREAR'){
                        if(trans_date[0] == duedate[0]){
                            curr_yr = parseFloat(curr_yr) + parseFloat(amount);
                        }else{
                            prev_yr = prev_yr + amount;
                        }
                    }else if(typ == 'PROMISSORY'){
                        if(staggard_type == 'BILLING'){
                            if(trans_date[0] == duedate[0]){
                                curr_yr = curr_yr + amount;
                            }else{
                                prev_yr = prev_yr + amount;
                            }
                        }else if(staggard_type == 'APPLICATION'){
                            others = others + amount;
                        }
                    }else if(trans_type == 'ACCOUNTS'){
                        others = others + amount;
                    }
                });


                $('#discount_list tr').each(function(i,val){
                    var obj = {
                        total_amount : $(val).closest('tr').find('td:eq(0)').text(),
                        discount_amount : $(val).closest('tr').find('td:eq(1)').text(),
                        discount_name : $(val).closest('tr').find('td:eq(2)').text()
                    }
                    data1.push(obj);
                });

                var check = $('#advance_payment').is(':checked');
                var advance = 0;
                if(check){
                    advance = $('#advance').val();
                }

                if($('#advance').val() != ''){
                    advance = $('#advance').val();
                }

                $post = {
                    trans_date : $('#trans_date').val(),
                    customer_id : $('#application').attr('data-id'),
                    customer_name : $('#application').val(),
                    customer_addr : $('#address').val(),
                    zone_id : $('#application').attr('data-zone'),
                    total_amount : $('#total_amount_display').val(),
                    total_amount_paid : amount_paid,
                    data : JSON.stringify(data),
                    data1 : JSON.stringify(data1),
                    advance : advance,
                    advance_payment : $('#advance_payment').is(':checked'),
                    discount : $('#discount').val(),
                    or_no : $('#or_no').val(),
                    particulars : $('#particulars').val(),
                    ref_no : $('#reference_no').val(),
                    penalty : $('#penalty').val(),
                    curr_yr : curr_yr,
                    prev_yr : prev_yr,
                    total : total_amount,
                    others : others
                }
                /*if(data.length == 0){
                    alert('No Selected Transaction! Please select at least one transaction!');
                    return false;
                }else{*/
                    $.fancybox.showLoading();
                    $.post('<?php echo site_url('index.php/payment/save');?>',$post,function(response){
                        if($.trim(response) > '0'){
                            $.fancybox.hideLoading();
                            alert('Successfully Save');
                            $('#save').addClass('disabled');
                            $('#save').html('Successfully Saved');
                            window.location.reload(true);   
                        }
                        
                        window.open('<?php echo site_url('index.php/payment/print_payment');?>/'+response);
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
                /*}*/ 
            }
        });

        
    });

    $('.reset').on('click',function(){
        location.reload('true');
    });
    
    $('#w_tax').on('keypress',function(e){
         var code = e.keyCode || e.which;

         if(code == '13'){
            var total_amount = $('#total_amount').val();
            var w_tax = $('#w_tax').val();
            var t_amount = 0;


            total_amount = total_amount.replace(',','');
            w_tax = w_tax.replace(',','');

            t_amount = parseFloat(total_amount) - parseFloat(w_tax);

            $('#total_amount').val(comma(round2Fixed(t_amount)));
            $('#total_amount_display').val(comma(round2Fixed(t_amount)));

            $('#w_tax').attr('readonly','readonly');
         }
    });

    $('#w_tax').on('dblclick',function(){
        $('#w_tax').removeAttr('readonly');

        /*$('#total_amount_paid').focus().select();*/
    });


    $('#view_ledger').on('click',function(){
        var id = $(this).attr('data-id');
        
        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_list');?>',{applicant : id},function(response){
            $.fancybox(response,{
                width     : 1200,
                fitToView : false,
                autoSize  : false,
            })
        });
    });


    $('#bill_list tr').each()
});

document.onkeyup = function(e) {
    if (e.altKey && e.which == 82) {
        location.reload('true');
    }
};

function ref_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byznacctno");?>',{search: search },function(json){
        if(json != null){
            $('#view_ledger').attr('data-id',json['id']);

            if(json['is_disconnected'] == 'PERMANENT' || json['is_disconnected'] == 'TEMPORARY'){
                alert('Customer Disconnected.');
            }

            $('#account_no').val(json['account_no']);
            $('#reference_no').val(json['acct_no']);
            $('#meter_no').val(json['mtr_no']);
            $('#application').val(json['applicant']);
            $('#address').val(json['address']);
            $('#application').attr('data-id',json['id']);
            $('#application').attr('data-zone',json['zone_id']);
            $('#application').attr('data-book',json['book_id']);
            $('#application').attr('data-senior',json['is_senior_citizen']);
            $('#application').attr('data-pwd',json['is_pwd']);
            $('#particulars').val('COLLECTION OF WATER BILLS');

            if(json['is_senior_citizen'] == 'YES'){ $('#special_discount').val('SC');
            }else{ $('#special_discount').val(''); }

            if(json['is_pwd'] == 'YES'){ $('#special_discount').val('PWD');
            }else{ $('#special_discount').val(''); }

            var customer_id = json['id'];
            $('#total_amount_paid').val(0);
            $('#balance').val(0);
            $('#total_amount').val(0);
            $('#total_amount_display').val(0);
            $('#w_tax').val(0);

            var bill_total_amount = 0;

            get_billing_customer(customer_id);
        }else{
            alert('Customer Not Found.');
        }
    });
    $('#search').val("");
    $('#total_amount_paid').val('');
    $('#total_amount_paid').focus(); 
}

function account_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byaccountno");?>',{search: search },function(json){
        if(json != null){
            $('#view_ledger').attr('data-id',json['id']);

            $('#account_no').val(json['account_no']);
            $('#reference_no').val(json['acct_no']);
            $('#meter_no').val(json['mtr_no']);
            $('#application').val(json['applicant']);
            $('#address').val(json['address']);
            $('#application').attr('data-id',json['id']);
            $('#application').attr('data-zone',json['zone_id']);
            $('#application').attr('data-book',json['book_id']);
            $('#application').attr('data-senior',json['is_senior_citizen']);
            $('#application').attr('data-pwd',json['is_pwd']);
            $('#particulars').val('COLLECTION OF WATER BILLS');

            if(json['is_senior_citizen'] == 'YES'){
                $('#special_discount').val('SC');
            }else{
                $('#special_discount').val('');
            }

            if(json['is_pwd'] == 'YES'){ $('#special_discount').val('PWD');
            }else{ $('#special_discount').val(''); }

            var customer_id = json['id'];
            $('#total_amount_paid').val(0);
            $('#balance').val(0);
            $('#total_amount').val(0);
            $('#total_amount_display').val(0);
            $('#w_tax').val(0);
            $('#advance').val(0);

            var bill_total_amount = 0;

            get_billing_customer(customer_id);
        }else{
            alert('Customer Not Found.');
        }
    });  
    $('#search').val("");
    $('#total_amount_paid').val('');
    $('#total_amount_paid').focus();
}

function get_billing_customer(customer_id){
    $get = {
        customer_code : customer_id,
        date : $('#trans_date').val()
    }

    $.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',$get,function(json){
        var curr_yr = round2Fixed(json['curr_yr']);
        var prev_yr = round2Fixed(json['prev_yr']);
        $('#arrear').val(comma(round2Fixed(parseFloat(curr_yr) + parseFloat(prev_yr))));
        $('#promissory').val(comma(round2Fixed(json['promissory'])));
    });

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_arrears");?>',{customer_id:customer_id},function(json){
        $('#total_amount').val(comma(round2Fixed(json)));
        $('#total_amount_display').val(comma(round2Fixed(json)));
        $('#total_amount').attr('data-billtotal',json);
    });    

    /*$.getJSON('<?php echo site_url("index.php/payment/get_billing_customer")?>',{customer_id:customer_id},function(json){
        $('#bill_list').empty();
        for(var i = 0; i < json.length; i++){
            var trans_type = json[i]['trans_type'];
            var monthnow = $('#trans_date').val().split("-");
            var trans_date = json[i]['due_date'].split("-");
            var type = "";
            var arrear = $('#arrear').val();

            if(trans_type == 'BILLING'){
                type = json[i]['type'];
            }else{
                type = json[i]['trans_type'];
            }
            
            var newrow = '<tr><td style="float:right;" class="tobepaid"><input type="checkbox" class="amount_paid" data-duedate="'+json[i]['due_date']+'" checked="checked" data-customerid="'+customer_id+'" /></td><td style="text-align:center;" data-id="'+json[i]['id']+'" data-transid="'+json[i]['trans_id']+'" data-transtype="'+json[i]['trans_type']+'" data-type="'+type+'">'+json[i]['trans_no']+'</td><td style="text-align:center;">'+json[i]['trans_date']+'</td><td>'+json[i]['particulars']+'</td><td style="text-align:right;" data-totaldue="'+round2Fixed(json[i]['trans_balance'] * (5/100),2)+'" class="">'+comma(round2Fixed(json[i]['trans_balance']))+'</td><td style="text-align:center;">'+type+'</td><td>&nbsp;</td></tr>';
            $('#bill_list').append(newrow);
            //bill_total_amount = parseFloat(bill_total_amount) + parseFloat(json[i]['trans_balance']);

            //auto compute after default checking
            if($('.amount_paid').is(':checked')) {
                var total_amount = $('#total_amount').val();
                var total = json[i]['trans_balance'];
                var due_date = json[i]['due_date'];
                var today = $('#trans_date').val();
                var trans_type = json[i]['trans_type'];
                var type = json[i]['type'];

                $('#date_due').val(due_date);

                total_amount = remove_comma(total_amount);
                total = remove_comma(total);
                arrear = remove_comma(arrear);

                total_amount = round2Fixed(parseFloat(total_amount) + parseFloat(total));

                $('#total_amount').val(comma(round2Fixed(total_amount)));
                $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                $('#total_amount').attr('data-billtotal',total_amount);

                if(trans_type == 'BILLING'){
                    if(parseFloat(json[i]['count_billing_balance']) == 0){
                        if(arrear == 0){
                            if(due_date != ''){
                                if(today < due_date){
                                    discount = round2Fixed(parseFloat(total) * (5/100));
                                    total_amount = round2Fixed(parseFloat(total_amount) - parseFloat(discount));
                                    total = round2Fixed(parseFloat(total) - parseFloat(discount));

                                    console.log(discount);

                                    $('#discount').val(comma(round2Fixed(discount)));
                                    $('#discount').attr('data-disctemp',round2Fixed(discount));
                                    $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                                }
                            }
                        }
                        $.getJSON('<?php echo site_url("index.php/payment/get_discount")?>',{customer_id:customer_id},function(jsn){
                            if(jsn.length != null){
                                for(var a = 0; a < jsn.length; a++){
                                    var total_amount = $('#total_amount').val();
                                    var discount = $('#discount').val();
                                    var disc = 0;
                                    var total = $('#total_amount').attr('data-billtotal');


                                    total_amount = remove_comma(total_amount);
                                    discount = remove_comma(discount);

                                    disc = round2Fixed(parseFloat(total) * (parseFloat(jsn[a]['discount_percentage']/100)));
                                    discount = round2Fixed(parseFloat(discount) + parseFloat(disc));
                                    total = round2Fixed(parseFloat(total) - parseFloat(disc));
                                    total_amount = round2Fixed(parseFloat(total_amount) - parseFloat(disc));

                                    $('#discount').val(comma(round2Fixed(discount)));
                                    $('#total_amount_display').val(comma(round2Fixed(total_amount)));

                                    var row = '<tr><td>'+comma(round2Fixed(total))+'</td><td>'+comma(round2Fixed(disc))+'</td><td>'+jsn[a]['discount_name']+'</td></tr>';
                                    $('#discount_list').append(row);
                                }
                            }
                        });
                    }else{
                        $('#total_amount').val(comma(round2Fixed(total_amount)));
                        $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                    }
                }else if(type == 'STAGGARD' || trans_type == 'ACCOUNTS'){
                    $('#total_amount').val(comma(round2Fixed(total_amount)));
                }else if(trans_type == 'PENALTY'){
                    var penalty = json[i]['trans_balance'];
                    $('#penalty').val(penalty);
                    $('#penalty').attr('disabled','disabled');
                }    
            }else{
                var total_amount = $('#total_amount').val();
                var discount = $('#discount').val();
                var total = json[i]['trans_balance'];
                var due_date = json[i]['due_date'];
                var today = $('#trans_date').val();
                var trans_type = json[i]['trans_type'];
                var total_due = parseFloat(json[i]['trans_balance']) * (5/100);
                var type = json[i]['type'];

                total_amount = remove_comma(total_amount);
                total = remove_comma(total);
                discount = remove_comma(discount);
                arrear = remove_comma(arrear);

                if(trans_type == 'BILLING'){
                    if(parseFloat(arrear) == 0){
                        if(due_date != ''){
                            if(today < due_date){
                                discount = round2Fixed(parseFloat(total) * (5/100));
                                total_amount = round2Fixed(parseFloat(total_amount) - parseFloat(discount));
                                total = round2Fixed(parseFloat(total) - parseFloat(discount));

                                console.log(discount);

                                $('#discount').val(comma(round2Fixed(discount)));
                                $('#discount').attr('data-disctemp',round2Fixed(discount));
                                $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                            }
                        }
                    }
                    $('#discount_list tr').each(function(i,val){
                        var tot = $(val).closest('tr').find('td:eq(0)').text();
                        var disc = $(val).closest('tr').find('td:eq(1)').text();
                        var total_amount = $('#total_amount').val();
                        var discount_amount = $('#discount').val();

                        total_amount = remove_comma(total_amount);
                        discount_amount = remove_comma(discount_amount);
                        tot = remove_comma(tot);
                        disc = remove_comma(disc);

                        total_amount = round2Fixed(parseFloat(total_amount) + parseFloat(disc));
                        discount = round2Fixed(parseFloat(discount) - parseFloat(disc));

                        $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                        $('#discount').val(comma(round2Fixed(discount)));
                        
                    });
                    $('#discount_list').empty();
                }else if(type == 'STAGGARD' || trans_type == 'ACCOUNTS'){
                    total_amount = parseFloat(total_amount) - parseFloat(total);

                    $('#total_amount_display').val(comma(round2Fixed(total_amount)));
                }    
            }

        }
    });*/
}

var gettotal = function(){
    var total_amount  = "0";
    $('#bill_list tr').each(function(i,val){
        var checked = $(val).find('.amount_paid').is(':checked');
        if(checked){
            var amount  = remove_comma($(val).find('td:eq(4)').text());
            total_amount  = +total_amount + +amount;
        }
    });

    $('#total_amount').val(comma(round2Fixed(total_amount)));
    $('#total_amount').attr('data-billtotal',total_amount);

    var discount = $('#discount').val();
    var penalty = $('#penalty').val();
    var w_tax = $('#w_tax').val(); 

    discount = discount.replace(',','');
    penalty = penalty.replace(',','');
    w_tax = w_tax.replace(',','');

    net_amount = parseFloat(total_amount) - parseFloat(discount) + parseFloat(penalty) - parseFloat(w_tax);

    $('#total_amount_display').val(comma(round2Fixed(net_amount)));
}
</script>