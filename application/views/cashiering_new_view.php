<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
                        <span style="font-weight:bold;color:red;"></span><span class="btn btn-xs btn-round btn-primary reset" style="float:right;">RESET</span>
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-6">
                               <!--  <div class="form-group">
                                    <input type="text" id="acct_no" class="col-md-7 col-xs-12" value="" style="width:500px;">
                                </div>

                                <div class="form-group">
                                    <input type="text" id="ref_no" class="col-md-7 col-xs-12" value="" style="width:500px;">
                                </div>

                                <div class="form-group">
                                    <input type="text" id="acct_name" class="col-md-7 col-xs-12" value="" style="width:500px;">
                                </div> -->

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Filter</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="filter" class="select2" style="width:350px;">
                                            <option value="account_no">Account No</option>
                                            <option value="reference_no">Reference No</option>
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

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">OR No</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                               <input type="text" id="or_no" style="width:100px;" class="form-control col-md-7 col-xs-12" value="<?php if(!empty($or_no)){ echo $or_no['or_no']; }?>" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Name</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text"  id="application" class="form-control col-md-7 col-xs-12" value="" style="width:250px;" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text"  id="address" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Expln</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="particulars" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" />
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Cash Flow</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <select id="cash_flow" style="width:350px;">
                                                    <option value="0">- Select -</option>
                                                    <?php
                                                        if(!empty($cash_flow)){
                                                            foreach($cash_flow as $row){
                                                    ?>
                                                    <option value="<?php echo $row['id'];?>"><?php echo $row['account_name']; ?></option>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <span id="save" class="btn btn-round btn-primary pointer">Save</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="">OR Date</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="trans_date" class="form-control col-md-7 col-xs-12" value="<?php echo date('m/d/Y');?>" style="width:100px;text-align:center;" >
                                            </div>
                                        </div>

                                        <!-- <div class="form-group">
                                            <label class="control-label col-md-4 col-sm-4 col-xs-12" for="">Total Amt</label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="total_amount" class="form-control col-md-7 col-xs-12" value="0.00" style="width:100px;text-align:right;" readonly="readonly">
                                            </div>
                                        </div> -->

                                        
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="row">
                                    <div class="col" style="float: left;">
                                        <p style="font-size: 30px;">Total amount     :</p>                                    
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="total_amount" class="form-control col-md-7 col-xs-12" style="width:300px; height: 50px; font-size: 30px;" value="0">
                                    </div>
                                </div><br>
                                <div class="row">
                                    <div class="col" style="float: left;">
                                        <p style="font-size: 30px;">Total Amount Paid :</p>                                    
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="hidden" id="date_due">
                                        <input type="text" id="amount_paid" class="form-control col-md-7 col-xs-12" style="width:300px; height: 50px; font-size: 30px;" value="">
                                    </div>
                                </div><hr>
                                <div class="row">
                                    <div class="col" style="float: left;">
                                        <p style="font-size: 30px;">Change    :</p>                                
                                    </div>
                                    <div class="col" style="float:right">
                                        <input type="text" id="change_display" class="form-control col-md-7 col-xs-12" style="width:300px; height: 50px; font-size: 30px;" value="0" readonly="readonly">
                                    </div>
                                </div><br>
                                <center>
                                    <div class="form-group" style="width:500px;">
                                        <select id="payment_account" style="width:400px;">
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
                                </center>

                                <div class="form-group">
                                    <div class="item_contents" style="display:none;">
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Item Name</label>
                                            <select id="item_name" style="width:300px;">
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

                                        <table class="table table-responsive table-striped table-bordered" style="display:none;">
                                            <thead>
                                                <tr>
                                                    <td style="text-align:center;">ITEM NAME</td>
                                                    <td style="text-align:center;">QTY</td>
                                                    <td style="text-align:center;">PRICE</td>
                                                    <td style="text-align:center;">AMOUNT</td>
                                                </tr>
                                            </thead>
                                            <tbody id="item_list">

                                            </tbody>
                                        </table>
                                    </div>

                                    <div style="height:500px;overflow-y:auto;">
                                        <table class="table table-responsive table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <td style="text-align:center;display:none;"></td>
                                                    <td style="text-align:center;display:none;">TRANS NO</td>
                                                    <td style="text-align:center;display:none;">TRANS DATE</td>
                                                    <td style="text-align:center;">PARTICULARS</td>
                                                    <td style="text-align:center;">AMOUNT</td>
                                                    <td style="text-align:center;display:none;">TYPE</td>
                                                </tr>
                                            </thead>
                                            <tbody id="bill_list">

                                            </tbody>
                                        </table>
                                    </div>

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
                            </div>
                        </div><br><br><br>

                        <div style="margin-top:-250px;position:absolute;">
                            <div style="height:auto;">
                                <table class="table table-striped table-responsive table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-center" style="width:10px;">&nbsp;</th>
                                            <th class="text-center" style="width:100px;">CODE</th>
                                            <th class="text-center" style="width:100px;">ACCOUNT</th>
                                            <th class="text-center" style="width:100px;">SUBSIDIARY</th>
                                            <th class="text-center" style="width:100px;">AMOUNT</th>
                                            <th class="text-center" style="width:100px;">CURRENT</th>
                                            <th class="text-center" style="width:100px;">ACY</th>
                                            <th class="text-center" style="width:100px;">APY</th>
                                            <th class="text-center" style="width:100px;">PENALTY</th>
                                            <th class="text-center" style="width:100px;">REBATES</th>
                                            <th class="text-center" style="width:100px;">DUE TO BIR</th>
                                            <th class="text-center" style="width:100px;">CUSTOMER'S DEPOSIT</th>
                                            <th class="text-center" style="width:100px;">SUNDRIES AMOUNT</th>
                                        </tr>
                                    </thead>
                                    <tbody class="cashiering_contents">
                                        <!-- <tr>
                                            <td><span class="close padding-right pull-left remove_cashiering">&times;</span></td>
                                            <td class="editable_journal pointer"></td>
                                            <td class="editable_amount pointer text-right">0.00</td>
                                            <td class="editable_current pointer text-right">0.00</td>
                                            <td class="editable_acy pointer text-right">0.00</td>
                                            <td class="editable_apy pointer text-right">0.00</td>
                                            <td class="editable_penalty pointer text-right">0.00</td>
                                            <td class="editable_rebates pointer text-right">0.00</td>
                                            <td class="editable_due pointer text-right">0.00</td>
                                            <td class="editable_deposit pointer text-right">0.00</td>
                                            <td class="editable_sundries pointer text-right">0.00</td>
                                        </tr> -->
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="13"><a href="javascript:void(0)" class="add_row_cashiering">add row</a><a href="javascript:void(0)" class="generate_cashiering" style="float:right;display:none;">generate</a></td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            <!-- <div class="panel panel-warning" style="width:100%;">   
                                <div class="panel-heading">JOURNAL ENTRIES</div>                        
                                <table class="table table-striped table-responsive">
                                    <thead>
                                        <tr>
                                            <th style="width:20px;"></th>
                                            <th style="width:100px;">CODE</th>
                                            <th style="width:400px"> ACCOUNT TITLE</th>
                                            <th style="width:400px"> SUBSIDIARY</th>
                                            <th> DEBIT</th>
                                            <th> CREDIT</th>
                                            <th style="display:none;">TYPE</th>
                                            <th style="width:10%;display:none;">DEFAULT</th>
                                        </tr>               
                                    </thead>
                                
                                    <tbody class="bill_journal_contents">
                                        
                                    </tbody>                            
                                    <tfoot>
                                        <tr>
                                            <td></td>
                                            <td><a href="javascript:void(0)" class="add_row_journal">add row</a></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td></td>
                                            <td style="display:none;"></td>
                                            <td style="display:none;"></td>
                                        </tr>
                                    </tfoot>                            
                                    <tfoot>
                                        <tr >
                                            <td class="border" colspan="4">
                                                <span class="pull-right">TOTAL AMOUNT</span>
                                            </td>
                                            <td class="border total_amount total_debit" style="font-weight:bold;font-size:15px">0.00</td>
                                            <td class="border total_amount total_credit" style="font-weight:bold;font-size:15px">0.00</td>
                                            <td style="display:none;"></td>
                                            <td style="display:none;"></td>
                                        </tr>
                                    </tfoot>
                                </table>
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

    var dept_code = '<?php echo $dept_code['dept_code'];?>';

    $.getJSON('<?php echo site_url("index.php/payment/get_orno");?>',function(json){
        $('#or_no').val(json['or_no']);
    });

    $.getJSON('<?php echo site_url("index.php/payment_transdate_setup/get_transdate");?>',function(json){
        var trans_date;

        if(json != null){
            if(dept_code == 0){
                trans_date = "<?php echo date('Y-m-d')?>";
                $('#trans_date').val(trans_date);    
            }else{
                trans_date = json['trans_date'];
                $('#trans_date').val(trans_date);
            }
        }else{
            trans_date = "<?php echo date('Y-m-d')?>";
            $('#trans_date').val(trans_date);
        }
    });
    
    var amount_for_advance;
    $('#payment_account').select2();
    $('#item_name').select2();
    $('#cash_flow').select2();

    $('#trans_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('.select2').select2();

    $.editable.addInputType('select2',{
        element : function(settings, original){
            var select = $('<select />').addClass('select2');
            $(this).append(select);                  
            return(select);
        },
        content : function(data, settings, original) {
            

            /* If it is string assume it is json. */
            if (String == data.constructor){
                eval ('var json = ' + data);
            } else {
            /* Otherwise assume it is a hash already. */
                var json = data;
            }
            for (var key in json) {
                if (!json.hasOwnProperty(key)) {
                    continue;
                }
                if ('selected' == key) {
                    continue;
                }

                if(json[key].hasOwnProperty('account_description')){
                  var option = $('<option />').val(json[key]['account_description']).append(json[key]['account_description']);
                  if(json[key].hasOwnProperty('attr'))
                  {
                    option.attr(json[key].attr);
                  }
                }else{
                  var option = $('<option />').val(key).append(json[key]);
                }                        
                $('select', this).append(option);                        
            }
            /* Loop option again to set selected. IE needed this... */ 
            $('select', this).children().each(function(){
                if ($(this).val() == json['selected'] || 
                    $(this).text() == $.trim(original.revert)) {
                        $(this).attr('selected', 'selected');
                }
            });

            /* Submit on change if no submit button defined. */
             $('select', this).select2({ width: "500px"});
                                        
            if (!settings.submit) {
                var form = this;
                $('select', this).change(function() {
                    form.submit();                            
                });
            }                    
        }
    });

    $('#amount_paid').on('keypress',function(e){
         var code = e.keyCode || e.which;

        if(code == '13'){
            var total_amount = $('#total_amount').val();
            var amount_paid = $('#amount_paid').val();

            total_amount = total_amount.replace(',','');
            amount_paid = amount_paid.replace(',','');

            var balance = parseFloat(amount_paid) - parseFloat(total_amount);
            $('#change_display').val(comma(round2Fixed(balance)));

            $('#amount_paid').attr('readonly','readonly');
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

            var bill_total_amount = 0;

            $get = {
                customer_code : customer_id,
                date : $('#trans_date').val()
            }

            /*$.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',$get,function(json){
                var curr_yr = round2Fixed(json['curr_yr']);
                var prev_yr = round2Fixed(json['prev_yr']);
                $('#arrear').val(comma(round2Fixed(parseFloat(curr_yr) + parseFloat(prev_yr))));
                $('#promissory').val(comma(round2Fixed(json['promissory'])));
            });*/  

            get_billing_customer(customer_id);
        }

        $.fancybox.close();
        $('#search').val("");
        $('#total_amount_paid').val('');
        $('#total_amount_paid').focus();
    });

    $("#acct_name").select2({
            placeholder: "Search Account Name",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/payment/get_acct_name');?>",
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
                                text : item.applicant,
                                slug : item.applicant,
                                id : item.id,
                                item_desc :  item.applicant,
                                item_no :  item.id,
                                status  :  item.status,
                                address : item.address,
                                account_no : item.account_no,
                                meter_no : item.mtr_no,
                                zone_id : item.zone_id,
                                book_id : item.book_id,
                                senior : item.is_senior_citizen,
                                pwd : item.is_pwd,
                                acct_no : item.acct_no
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span>' +' <span class="label label-default"> ['+ object.status+']</span><span class="label label-warning">'+object.acct_no+'</span></span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#acct_name").select2("val","");
                var data = {
                    item_desc : object.item_desc,
                    item_no : object.item_no,
                    status : object.status,
                    address : object.address,
                    account_no : object.account_no,
                    meter_no : object.meter_no,
                    zone_id : object.zone_id,
                    book_id : object.book_id,
                    senior : object.senior,
                    pwd : object.pwd,
                    acct_no : object.acct_no,
                };

                $('#account_no').val(data.account_no);
                $('#reference_no').val(data.acct_no);
                $('#meter_no').val(data.meter_no);
                $('#application').val(data.item_desc);
                $('#address').val(data.address);
                $('#application').attr('data-id',data.item_no);
                $('#application').attr('data-zone',data.zone_id);
                $('#application').attr('data-book',data.book_id);
                $('#application').attr('data-senior',data.senior);
                $('#application').attr('data-pwd',data.pwd);
                //$('#particulars').val('COLLECTION OF WATER BILLS');

                if(data.senior == 'YES'){
                    $('#special_discount').val('SC');
                }

                if(data.pwd == 'YES'){
                    $('#special_discount').val('PWD');
                }

                var customer_id = data.item_no;
                $('#total_amount_paid').val(0);
                $('#balance').val(0);
                $('#total_amount').val(0);

                var bill_total_amount = 0;

                // $.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',{customer_code: customer_id },function(json){
                //     $('#arrear').val(comma(round2Fixed(json['arrear'])));
                //     $('#promissory').val(comma(round2Fixed(json['promissory'])));
                // });  

                get_billing_customer(customer_id);

            }    
    });
    
    $("#acct_name").on('select2-opening',function(event){     
        $("#acct_name").select2("val","");    
    });

    $("#acct_no").select2({
            placeholder: "Search Account No",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/payment/get_acct_no');?>",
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
                                text : item.applicant,
                                slug : item.applicant,
                                id : item.id,
                                item_desc :  item.applicant,
                                item_no :  item.id,
                                status  :  item.status,
                                address : item.address,
                                account_no : item.account_no,
                                meter_no : item.mtr_no,
                                zone_id : item.zone_id,
                                book_id : item.book_id,
                                senior : item.is_senior_citizen,
                                pwd : item.is_pwd,
                                acct_no : item.acct_no
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span>' +' <span class="label label-default"> ['+ object.status+']</span><span class="label label-warning">'+object.acct_no+'</span></span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#acct_no").select2("val","");
                var data = {
                    item_desc : object.item_desc,
                    item_no : object.item_no,
                    status : object.status,
                    address : object.address,
                    account_no : object.account_no,
                    meter_no : object.meter_no,
                    zone_id : object.zone_id,
                    book_id : object.book_id,
                    senior : object.senior,
                    pwd : object.pwd,
                    acct_no : object.acct_no,
                };

                $('#account_no').val(data.account_no);
                $('#reference_no').val(data.acct_no);
                $('#meter_no').val(data.meter_no);
                $('#application').val(data.item_desc);
                $('#address').val(data.address);
                $('#application').attr('data-id',data.item_no);
                $('#application').attr('data-zone',data.zone_id);
                $('#application').attr('data-book',data.book_id);
                $('#application').attr('data-senior',data.senior);
                $('#application').attr('data-pwd',data.pwd);
                //$('#particulars').val('COLLECTION OF WATER BILLS');

                if(data.senior == 'YES'){
                    $('#special_discount').val('SC');
                }

                if(data.pwd == 'YES'){
                    $('#special_discount').val('PWD');
                }

                var customer_id = data.item_no;
                $('#total_amount_paid').val(0);
                $('#balance').val(0);
                $('#total_amount').val(0);

                var bill_total_amount = 0;

                /*$.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',{customer_code: customer_id },function(json){
                    $('#arrear').val(comma(round2Fixed(json['arrear'])));
                    $('#promissory').val(comma(round2Fixed(json['promissory'])));
                });*/  

                get_billing_customer(customer_id);

            }    
    });
    
    $("#acct_no").on('select2-opening',function(event){     
        $("#acct_no").select2("val","");    
    });

    $("#ref_no").select2({
            placeholder: "Search Reference No",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/payment/get_ref_no');?>",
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
                                text : item.applicant,
                                slug : item.applicant,
                                id : item.id,
                                item_desc :  item.applicant,
                                item_no :  item.id,
                                status  :  item.status,
                                address : item.address,
                                account_no : item.account_no,
                                meter_no : item.mtr_no,
                                zone_id : item.zone_id,
                                book_id : item.book_id,
                                senior : item.is_senior_citizen,
                                pwd : item.is_pwd,
                                acct_no : item.acct_no
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span>' +' <span class="label label-default"> ['+ object.status+']</span><span class="label label-warning">'+object.acct_no+'</span></span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#ref_no").select2("val","");
                var data = {
                    item_desc : object.item_desc,
                    item_no : object.item_no,
                    status : object.status,
                    address : object.address,
                    account_no : object.account_no,
                    meter_no : object.meter_no,
                    zone_id : object.zone_id,
                    book_id : object.book_id,
                    senior : object.senior,
                    pwd : object.pwd,
                    acct_no : object.acct_no,
                };

                $('#account_no').val(data.account_no);
                $('#reference_no').val(data.acct_no);
                $('#meter_no').val(data.meter_no);
                $('#application').val(data.item_desc);
                $('#address').val(data.address);
                $('#application').attr('data-id',data.item_no);
                $('#application').attr('data-zone',data.zone_id);
                $('#application').attr('data-book',data.book_id);
                $('#application').attr('data-senior',data.senior);
                $('#application').attr('data-pwd',data.pwd);
                //$('#particulars').val('COLLECTION OF WATER BILLS');

                if(data.senior == 'YES'){
                    $('#special_discount').val('SC');
                }

                if(data.pwd == 'YES'){
                    $('#special_discount').val('PWD');
                }

                var customer_id = data.item_no;
                $('#total_amount_paid').val(0);
                $('#balance').val(0);
                $('#total_amount').val(0);

                var bill_total_amount = 0;

                /*$.getJSON('<?php echo site_url("index.php/billing/get_customer_code");?>',{customer_code: customer_id },function(json){
                    $('#arrear').val(comma(round2Fixed(json['arrear'])));
                    $('#promissory').val(comma(round2Fixed(json['promissory'])));
                }); */ 

                get_billing_customer(customer_id);

            }    
    });
    
    $("#ref_no").on('select2-opening',function(event){     
        $("#ref_no").select2("val","");    
    });

    $('#search').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var search = $('#search').val();
            var filter = $('#filter option:selected').val();

            $.fancybox.showLoading();
            $.post('<?php echo site_url('index.php/payment/getsearch');?>',{search:search,filter:filter,mode:"CASHIERING"},function(response){
                $.fancybox(response,{
                    width     : 1200,
                    fitToView : false,
                    autoSize  : false,
                })
            });            
        }
    });

    $('.editable_amount').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_current').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_acy').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_apy').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_penalty').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_rebates').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_due').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_deposit').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_sundries').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
                       

        }
    });

    $('.add_row_cashiering').on('click',function(){

        $div =  '<tr>' 
                +'<td><span class="close padding-right pull-left remove_cashiering">&times;</span></td>'
                +'<td class="editable_code pointer" style="width:100px;"></td>'
                +'<td class="editable_journal pointer" style="width:100px;"></td>'
                +'<td class="editable_subsidiary pointer" style="width:100px;" data-subsidiary_id="">'
                +'<select class="subsidiary_select">'
                +'<option value=""></option>'
                +'</select>'
                +'</td>'
                +'<td class="editable_amount pointer text-right" style="width:100px;">0.00</td>'
                +'<td class="editable_current pointer text-right" style="width:100px;">0.00</td>'
                +'<td class="editable_acy pointer text-right" style="width:100px;">0.00</td>'
                +'<td class="editable_apy pointer text-right" style="width:100px;">0.00</td>'
                +'<td class="editable_penalty pointer text-right" style="width:100px;">0.00</td>'
                +'<td class="editable_rebates pointer text-right" style="width:100px;">0.00</td>'
                +'<td class="editable_due pointer text-right" style="width:100px;">0.00</td>'
                +'<td class="editable_deposit pointer text-right" style="width:100px;">0.00</td>'
                +'<td class="editable_sundries pointer text-right" style="width:100px;">0.00</td>'
                +'</tr>';               
        $('.cashiering_contents').append($div);

        journal_editable();
    });

    $('#add_item').on('click',function(){
        var item_name = $('#item_name').val();
        var qty = $('#qty').val();
        var price = $('#price').val();
        var amount = 0;
        var item_no = 0;

        par = particulars.search('MATERIALS');
        if(par < 0){
            particulars += "MATERIALS";
            $('#particulars').val(particulars);
            particulars += ' & ';
        }

        price = price.replace(',','');

        amount = parseFloat(qty) * parseFloat(price);

        var new_row = '<tr><td>'+item_name+'</td><td class="text-center">'+qty+'</td><td class="text-right">'+price+'</td><td class="text-right">'+amount+'</td></tr>';
        $('#item_list').append(new_row);

        var newrow1 = '<tr><td style="float:right;display:none;"><input type="checkbox" class="amount_paid" data-duedate="" checked="checked" /></td><td style="text-align:center;display:none;" data-id="'+item_no+'" data-transid="" data-transtype="ACCOUNTS" data-type="">&nbsp;</td><td style="text-align:center;display:none;">'+'<?php echo date('Y-m-d');?>'+'</td><td>'+item_name+'</td><td style="text-align:right;" data-totaldue="0.00">'+comma(round2Fixed(amount))+'</td><td style="text-align:center;display:none;">MATERIALS</td></tr>';
        $('#bill_list').append(newrow1);

        if($('.amount_paid').is(':checked')) {
            var total_amount = $('#total_amount').val();
            var due_date = '';
            var trans_type = 'ACCOUNTS';
            var type = "";

            total_amount = total_amount.replace(',','');

            total_amount = round2Fixed(parseFloat(total_amount) + parseFloat(amount));

            $('#total_amount').val(comma(round2Fixed(total_amount)));    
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
                
        }

        $('#item_name').val('');
        $('#qty').val('');
        $('#price').val('');
    });

    var particulars = $('#particulars').val();

    $('#payment_account').on('change',function(){
        var item_no = $('#payment_account option:selected').val();
        var item_desc = $('#payment_account option:selected').text();
        var amount = $('#payment_account option:selected').attr('data-amount');
        var t_amount = $('#total_amount').val();
        // var particulars = $('#particulars').val();

        t_amount = t_amount.replace(',','');

        /*$('#bill_list').empty();*/

        if(item_desc != 'MATERIALS'){
            $('.item_contents').attr('style','display:none;');

            var bool = confirm('Are you sure  to add this Item '+item_desc+' ?');

            if(!bool){
                return false;
            }

            var newrow = '<tr><td style="float:right;display:none;"><input type="checkbox" class="amount_paid" data-duedate="" checked="checked" /></td><td style="text-align:center;display:none;" data-id="'+item_no+'" data-transid="" data-transtype="ACCOUNTS" data-type="">&nbsp;</td><td style="text-align:center;display:none;">'+'<?php echo date('Y-m-d');?>'+'</td><td>'+item_desc+'</td><td style="text-align:right;" data-totaldue="0.00" class="editable_amt pointer">'+comma(round2Fixed(amount))+'</td><td style="text-align:center;display:none;">'+item_desc+'</td></tr>';
            $('#bill_list').append(newrow);

            $('.editable_amt').editable(function(value,setting){
                particulars += $(this).closest('tr').find('td:eq(5)').text();
                var amount = value;
                var type = "";

                switch(particulars){
                    case "INSPECTION FEE":
                            type = "INSPECTION";
                        break;
                    case "APPLICATION FEE (ONE TIME)":
                            type = "APPLICATION_ONE";
                        break;
                    case "WATER SALES - W/ TAX":
                            type = "CASHIERING_WTAX";
                        break;
                    case "APPLICATION FEE (STAGGARD)":
                            type = "APPLICATION_STAG";
                        break;
                    case "WATER SALES":
                            type = "BILLING";
                        break;
                    case "COLLECTION DEPOSITED":
                            type = "COLLECTION";
                        break;
                    case "REBATES":
                            type = "REBATES";
                        break;
                    case "DUE TO NATIONAL GOVERNMENT AGENCIES":
                            type = "DUE_TO_NATIONAL";
                        break
                    case "MATERIALS":
                            type = "CASHIERING_PMATERIALS";
                        break;
                }

                $('#particulars').val(particulars);
                particulars += ' & ';

                $.getJSON('<?php echo site_url('index.php/transaction_entries/get_transaction_entries')?>',{type:type},function(json){
                    for(var i = 0; i < json.length;i++){
                        $div =  '<tr>' 
                                +'<td><span class="close padding-right pull-left remove_cashiering">&times;</span></td>'
                                +'<td class="editable_code pointer" style="width:100px;">'+json[i]['account_code']+'</td>'
                                +'<td class="editable_journal pointer" style="width:100px;" data-mode="CASHIERING" data-account_id="'+json[i]['account_id']+'" data-ledger="" data-code="'+json[i]['account_code']+'" data-taccount="'+json[i]['default']+'">'+json[i]['account_name']+'</td>'
                                +'<td class="editable_subsidiary pointer" style="width:100px;" data-subsidiary_id="">'
                                +'<select class="subsidiary_select">'
                                +'<option value=""></option>'
                                +'</select>'
                                +'</td>'
                                +'<td class="editable_amount pointer text-right" style="width:100px;">'+comma(round2Fixed(amount))+'</td>'
                                +'<td class="editable_current pointer text-right" style="width:100px;">0.00</td>'
                                +'<td class="editable_acy pointer text-right" style="width:100px;">0.00</td>'
                                +'<td class="editable_apy pointer text-right" style="width:100px;">0.00</td>'
                                +'<td class="editable_penalty pointer text-right" style="width:100px;">0.00</td>'
                                +'<td class="editable_rebates pointer text-right" style="width:100px;">0.00</td>'
                                +'<td class="editable_due pointer text-right" style="width:100px;">0.00</td>'
                                +'<td class="editable_deposit pointer text-right" style="width:100px;">0.00</td>'
                                +'<td class="editable_sundries pointer text-right" style="width:100px;">0.00</td>'
                                +'</tr>';               
                        $('.cashiering_contents').append($div);
                    }

                    journal_editable();
                });

               
                return comma(round2Fixed(value));
            },{
                addClass: "numbers_only comma",
                select : true,
                callback: function(){                                        
                    gettotal();
                }
            });
        }else{
            $('.item_contents').removeAttr('style');
        }
    });

    $('.generate_cashiering').on('click',function(){
        var total_amount  = 0;
        var total_current = 0;
        var total_acy = 0;
        var total_apy = 0;
        var total_penalty = 0;
        var total_rebates = 0;
        var total_due = 0;
        var total_deposit = 0;
        var total_receivables = 0;
        $('.cashiering_contents tr').each(function(i,val){
            var amount  = remove_comma($(val).find('.editable_amount').text());
            total_amount  = +total_amount + +amount;

            var current = remove_comma($(val).find('.editable_current').text());
            total_current = +total_current + +current;

            var acy = remove_comma($(val).find('.editable_acy').text());
            total_acy = +total_acy + +acy;

            var apy = remove_comma($(val).find('.editable_apy').text());
            total_apy = +total_apy + +apy;

            var penalty = remove_comma($(val).find('.editable_penalty').text());
            total_penalty = +total_penalty + +penalty;

            var rebates = remove_comma($(val).find('.editable_rebates').text());
            total_rebates = +total_rebates + +rebates;

            var due = remove_comma($(val).find('.editable_due').text());
            total_due = +total_due + +due;

            var deposit = remove_comma($(val).find('.editable_deposit').text());
            total_deposit = +total_deposit + +deposit;

            total_receivables = +total_receivables + +current+ + +acy+ + +apy+ + +penalty;
        });

        $div1 =  '<tr>' 
                +'<td><span class="close padding-right pull-left remove">&times;</span></td>'
                +'<td class="editable_code pointer">10101010</td>'
                +'<td class="editable_journal pointer" data-account_id="1" data-ledger="" data-code="10101010" data-taccount="DEBIT">Cash-Collecting Officers</td>'
                +'<td class="editable_subsidiary pointer" data-subsidiary_id="">'
                +'<select class="subsidiary_select">'
                +'<option value=""></option>'
                +'</select>'
                +'</td>'
                +'<td class="editable_amount debit pointer">'+comma(total_amount)+'</td>'
                +'<td class="editable_amount credit pointer">0.00</td>'
                +'<td style="display:none;">CASHIERING</td>'
                +'<td class="default" style="display:none;">DEBIT</td>'
                +'</tr>';               
        $('.bill_journal_contents').append($div1);

        $div2 =  '<tr>' 
                +'<td><span class="close padding-right pull-left remove">&times;</span></td>'
                +'<td class="editable_code pointer">50505020</td>'
                +'<td class="editable_journal pointer" data-account_id="987" data-ledger="" data-code="50505020" data-taccount="DEBIT">Rebates</td>'
                +'<td class="editable_subsidiary pointer" data-subsidiary_id="">'
                +'<select class="subsidiary_select">'
                +'<option value=""></option>'
                +'</select>'
                +'</td>'
                +'<td class="editable_amount debit pointer">'+comma(total_rebates)+'</td>'
                +'<td class="editable_amount credit pointer">0.00</td>'
                +'<td style="display:none;">CASHIERING</td>'
                +'<td class="default" style="display:none;">DEBIT</td>'
                +'</tr>';               
        $('.bill_journal_contents').append($div2);

        $div3 =  '<tr>' 
                +'<td><span class="close padding-right pull-left remove">&times;</span></td>'
                +'<td class="editable_code pointer">20201010</td>'
                +'<td class="editable_journal pointer" data-account_id="590" data-ledger="" data-code="20201010" data-taccount="CREDIT">Due to BIR</td>'
                +'<td class="editable_subsidiary pointer" data-subsidiary_id="">'
                +'<select class="subsidiary_select">'
                +'<option value=""></option>'
                +'</select>'
                +'</td>'
                +'<td class="editable_amount debit pointer">'+comma(total_due)+'</td>'
                +'<td class="editable_amount credit pointer">0.00</td>'
                +'<td style="display:none;">CASHIERING</td>'
                +'<td class="default" style="display:none;">CREDIT</td>'
                +'</tr>';               
        $('.bill_journal_contents').append($div3);

        $div4 =  '<tr>' 
                +'<td><span class="close padding-right pull-left remove">&times;</span></td>'
                +'<td class="editable_code pointer">20401050</td>'
                +'<td class="editable_journal pointer" data-account_id="622" data-ledger="" data-code="20401050" data-taccount="CREDIT">Customers Deposits Payable </td>'
                +'<td class="editable_subsidiary pointer" data-subsidiary_id="">'
                +'<select class="subsidiary_select">'
                +'<option value=""></option>'
                +'</select>'
                +'</td>'
                +'<td class="editable_amount debit pointer">0.00</td>'
                +'<td class="editable_amount credit pointer">'+comma(total_deposit)+'</td>'
                +'<td style="display:none;">CASHIERING</td>'
                +'<td class="default" style="display:none;">CREDIT</td>'
                +'</tr>';               
        $('.bill_journal_contents').append($div4);

        $div5 =  '<tr>' 
                +'<td><span class="close padding-right pull-left remove">&times;</span></td>'
                +'<td class="editable_code pointer">10301010</td>'
                +'<td class="editable_journal pointer" data-account_id="62" data-ledger="" data-code="10301010" data-taccount="DEBIT">Accounts Receivable</td>'
                +'<td class="editable_subsidiary pointer" data-subsidiary_id="">'
                +'<select class="subsidiary_select">'
                +'<option value=""></option>'
                +'<option value="11" selected="selected">Trade</option>'
                +'</select>'
                +'</td>'
                +'<td class="editable_amount debit pointer">0.00</td>'
                +'<td class="editable_amount credit pointer">'+comma(total_receivables)+'</td>'
                +'<td style="display:none;">CASHIERING</td>'
                +'<td class="default" style="display:none;">DEBIT</td>'
                +'</tr>';               
        $('.bill_journal_contents').append($div5);

        get_total();
    });

    $('body').on('click','.remove',function(){
        var debit = $(this).closest('tr').find('.debit').text();
        var credit = $(this).closest('tr').find('.credit').text();
        var total_debit = $('.total_debit').text();
        var total_credit = $('.total_credit').text();

        $(this).closest('tr').get(0).remove();
        debit = debit.replace(',','');
        credit = credit.replace(',','');
        total_debit = total_debit.replace(',','');
        total_credit = total_credit.replace(',','');

        var totaldebit = 0;
        var totalcredit = 0;

        if(parseFloat(debit) > 0 && parseFloat(credit) == 0){
            totaldebit = parseFloat(total_debit) - parseFloat(debit);

            $('.total_debit').text(comma(round2Fixed(totaldebit)));
        }else if(parseFloat(credit) > 0 && parseFloat(debit) == 0){
            totalcredit = parseFloat(total_credit) - parseFloat(credit);

            $('.total_credit').text(comma(round2Fixed(totalcredit)));
        }

        if(parseFloat($('.total_debit').text()) != parseFloat($('.total_credit').text())){
            $('.total_debit').attr('style','font-weight:bold;font-size:15px;color:red;');
            $('.total_credit').attr('style','font-weight:bold;font-size:15px;color:red;');
        }

        if(parseFloat($('.total_debit').text()) == parseFloat($('.total_credit').text())){
            $('.total_debit').attr('style','font-weight:bold;font-size:15px;color:blue;');
            $('.total_credit').attr('style','font-weight:bold;font-size:15px;color:blue');
        }

    });

    $('.add_row_journal').on('click',function(){

        $div =  '<tr>' 
                +'<td><span class="close padding-right pull-left remove">&times;</span></td>'
                +'<td class="editable_code pointer"></td>'
                +'<td class="editable_journal pointer" data-account_id="" data-ledger="" data-code=""></td>'
                +'<td class="editable_subsidiary pointer" data-subsidiary_id=""></td>'
                +'<td class="editable_amount debit pointer">0.00</td>'
                +'<td class="editable_amount credit pointer">0.00</td>'
                +'<td style="display:none;">CASHIERING</td>'
                +'<td class="default" style="display:none;"></td>'
                +'</tr>';               
        $('.bill_journal_contents').append($div);


        //journal_editable();

    });

    $('body').on('.subsidiary_select','click',function(){
        var account_id = $(this).closest('tr').find('.editable_journal').attr('data-account_id');

        var select_subs = $(this).parent().find('.subsidiary_select');

        $.getJSON('<?php echo site_url('index.php/transaction_entries/get_subsidiary');?>',{id:account_id},function(json){
            
            $(this).parent().children('.subsidiary_select option:gt(0)').remove();
            $(this).parent().children('.subsidiary_select option:first').text('');
            if(json.length > 0){
                for(var i = 0; i < json.length; i++){
                    if(json[i]['account_id'] == account_id){
                        $('<option/>').attr('value',json[i]['id']).text(json[i]['description']).appendTo(select_subs);
                    }
                }
            }
        });
    });

    $('#save').on('click',function(){
        var or_no = $('#or_no').val();
        // var amount_paid = $('#amount_paid').val();

        if(or_no == ""){
            alert("OR No not selected! Please create one!");
            return false;
        }

        var cash_flow = $('#cash_flow option:selected').val();

        if(cash_flow == '0'){
            alert("Cash Flow is empty! Please select!");
            return false;
        }

        $.getJSON('<?php echo site_url('index.php/payment/check_orno');?>',{or_no:or_no},function(json){
            if(json == 'USED'){
                $('#or_no').removeAttr('disabled');
                alert('OR No is already used! Please select another!');
                return false;
            }
        });

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        var item_details = new Array();
        var cashiering_details = new Array();

        $('#bill_list tr').each(function(i,val){
            var obj = {
                payment_account_id : $(val).closest('tr').find('td:eq(1)').attr('data-id'),
                amount : $(val).closest('tr').find('td:eq(4)').text(),
                particulars : $(val).closest('tr').find('td:eq(3)').text()
            }
            item_details.push(obj);
        });

        

        $('.cashiering_contents tr').each(function(i,val){
            var obj = {
                account_code : $(val).closest('tr').find('td.editable_code').text(),
                account_id : $(val).closest('tr').find('td.editable_journal').attr('data-account_id'),
                account_title : $(val).closest('tr').find('td.editable_journal').text(),
                subsidiary_id : $(val).closest('tr').find('.subsidiary_select option:selected').val(),
                subsidiary : $(val).closest('tr').find('.subsidiary_select option:selected').text(),
                def : $(val).closest('tr').find('td.editable_journal').attr('data-taccount'),
                amount : $(val).closest('tr').find('td:eq(4)').text(),
                current : $(val).closest('tr').find('td:eq(5)').text(),
                acy : $(val).closest('tr').find('td:eq(6)').text(),
                apy : $(val).closest('tr').find('td:eq(7)').text(),
                penalty : $(val).closest('tr').find('td:eq(8)').text(),
                rebates : $(val).closest('tr').find('td:eq(9)').text(),
                due : $(val).closest('tr').find('td:eq(10)').text(),
                deposit : $(val).closest('tr').find('td:eq(11)').text(),
                sundries : $(val).closest('tr').find('td:eq(12)').text()
            }
            cashiering_details.push(obj);
        });

        $post = {
            trans_date : $('#trans_date').val(),
            customer_id : $('#application').attr('data-id'),
            customer_name : $('#application').val(),
            address : $('#address').val(),
            total_amount : $('#total_amount').val(),
            item_details : JSON.stringify(item_details),
            cashiering_details : JSON.stringify(cashiering_details),
            or_no : $('#or_no').val(),
            particulars : $('#particulars').val(),
            cash_flow : cash_flow
            // amount_paid : amount_paid
        }

        if(cashiering_details.length == 0){
            alert('Cashiering Empty! Please add at least one row!');
            return false;
        }else{
            $.fancybox.showLoading();
            $.post('<?php echo site_url('index.php/payment/save_cashiering');?>',$post,function(response){
                if($.trim(response) > '0'){
                    $.fancybox.hideLoading();
                    alert('Successfully Save');
                    $('#save').addClass('disabled');
                    $('#save').html('Successfully Saved');
                    window.location.reload(true);             
                }
                window.open('<?php echo site_url('index.php/payment/print_cashiering');?>/'+response);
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

    $('.reset').on('click',function(){
        location.reload('true');
    });
});

function journal_editable(){
    //for editable start
    $('.editable_journal').editable(function(value,settings,data){                  
            var id = $(data).find(':selected').attr('data-account_id');
            $(this).attr('data-account_id',id);

            var ledger = $(data).find(':selected').attr('data-ledger');
            $(this).attr('data-ledger',ledger);

            var code = $(data).find(':selected').attr('data-code');
            $(this).attr('data-code',code);

            $(this).closest('tr').find('td.editable_code').text(code);

            var t_account = $(data).find(':selected').attr('data-taccount');
            $(this).attr('data-taccount',t_account);
            $(this).closest('tr').find('td.default').text(t_account).attr('style','color:blue;display:none;');

            if(t_account == 'DEBIT'){
                $(this).closest('tr').find('td:eq(4)').attr('style','color:blue;');
                $(this).closest('tr').find('td:eq(5)').removeClass('pointer');
            }

            if(t_account == 'CREDIT'){
                $(this).closest('tr').find('td:eq(4)').removeClass('pointer');
                $(this).closest('tr').find('td:eq(5)').attr('style','color:blue;');
            }

            return value;

        },{
         loadurl  : '<?php echo site_url('index.php/transaction_entries/get_account_title'); ?>',                   
         placeholder : 'Select Account title',
         type        : "select2",
         submit      : 'ok',
         callback    : function(){
            var id = $(this).attr('data-account_id');

            $div = '<select class="subsidiary_select">'
                +'<option value=""></option>'
                +'</select>';
            $(this).parent().children('.editable_subsidiary').html($div);

            var select_subs = $(this).parent().find('.subsidiary_select');

            $.getJSON('<?php echo site_url('index.php/transaction_entries/get_subsidiary');?>',{id:id},function(json){
                
                $(this).parent().children('.subsidiary_select option:gt(0)').remove();
                $(this).parent().children('.subsidiary_select option:first').text('');
                if(json.length > 0){
                    for(var i = 0; i < json.length; i++){
                        if(json[i]['account_id'] == id){
                            $('<option/>').attr('value',json[i]['id']).text(json[i]['description']).appendTo(select_subs);
                        }
                    }
                }
            });
         }
    });

    var account_id = $(this).closest('tr').find('.editable_journal').attr('data-account_id');

    var select_subs = $(this).parent().find('.subsidiary_select');

    $.getJSON('<?php echo site_url('index.php/transaction_entries/get_subsidiary');?>',{id:account_id},function(json){
        
        $(this).parent().children('.subsidiary_select option:gt(0)').remove();
        $(this).parent().children('.subsidiary_select option:first').text('');
        if(json.length > 0){
            for(var i = 0; i < json.length; i++){
                if(json[i]['account_id'] == account_id){
                    $('<option/>').attr('value',json[i]['id']).text(json[i]['description']).appendTo(select_subs);
                }
            }
        }
    });

    /*$('.debit').editable(function(value,setting){
        var debit = value;

        debit = debit.replace(',','');

        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
            get_total();

            if(parseFloat($('.total_debit').text()) != parseFloat($('.total_credit').text())){
                $('.total_debit').attr('style','font-weight:bold;font-size:15px;color:red;');
                $('.total_credit').attr('style','font-weight:bold;font-size:15px;color:red;');
            }

            if(parseFloat($('.total_debit').text()) == parseFloat($('.total_credit').text())){
                $('.total_debit').attr('style','font-weight:bold;font-size:15px;color:blue;');
                $('.total_credit').attr('style','font-weight:bold;font-size:15px;color:blue');
            }

        }
    });

    $('.credit').editable(function(value,setting){
        var credit = value;

        credit = credit.replace(',','');

        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
            get_total();

            if(parseFloat($('.total_debit').text()) != parseFloat($('.total_credit').text())){
                $('.total_debit').attr('style','font-weight:bold;font-size:15px;color:red;');
                $('.total_credit').attr('style','font-weight:bold;font-size:15px;color:red;');
            }

            if(parseFloat($('.total_debit').text()) == parseFloat($('.total_credit').text())){
                $('.total_debit').attr('style','font-weight:bold;font-size:15px;color:blue;');
                $('.total_credit').attr('style','font-weight:bold;font-size:15px;color:blue');
            }                
        }
    });*/

    $('.editable_amount').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_current').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_acy').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_apy').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_penalty').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_rebates').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_due').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_deposit').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
           

        }
    });

    $('.editable_sundries').editable(function(value,setting){
        return comma(round2Fixed(value));
    },{
        addClass: "numbers_only comma",
        select : true,
        callback: function(){                                        
                       

        }
    });

    //for editable end

    //get_total();
}

var get_total = function(){

        var total_debit  = 0;
        var total_credit = 0;
        $('.bill_journal_contents tr').each(function(i,val){
                var debit  = remove_comma($(val).find('.debit').text());
                var credit = remove_comma($(val).find('.credit').text());
                total_debit  = +total_debit + +debit;
                total_credit = +total_credit + +credit;
        });

        $('.total_debit').html(comma(round2Fixed(total_debit)));
        $('.total_credit').html(comma(round2Fixed(total_credit)));

    }

var gettotal = function(){
    var total_amount  = 0;
    $('#bill_list tr').each(function(i,val){
        var amount  = remove_comma($(val).find('.editable_amt').text());
        total_amount  = +total_amount + +amount;
    });

    $('#total_amount').val(comma(round2Fixed(total_amount)));
}

function get_billing_customer(customer_id){
    //get billing customer
    $.getJSON('<?php echo site_url("index.php/payment/get_billing_customer")?>',{customer_id:customer_id},function(json){
        $('#bill_list').empty();
        for(var i = 0; i < json.length; i++){
            var trans_type = json[i]['trans_type'];
            var monthnow = "<?php echo date('m');?>";
            var trans_date = json[i]['trans_date'].split("-");
            var type = "";

            //alert(monthnow);

            if(trans_type == 'BILLING'){
                type = json[i]['type'];
            }else{
                type = json[i]['trans_type'];
            }
            
            var newrow = '<tr><td style="float:right;"><input type="checkbox" class="amount_paid" data-duedate="'+json[i]['due_date']+'" checked="checked" /></td><td style="text-align:center;" data-id="'+json[i]['id']+'" data-transid="'+json[i]['trans_id']+'" data-transtype="'+json[i]['trans_type']+'" data-type="'+json[i]['type']+'">'+json[i]['trans_no']+'</td><td style="text-align:center;">'+json[i]['trans_date']+'</td><td>'+json[i]['particulars']+'</td><td style="text-align:right;" data-totaldue="'+round2Fixed(json[i]['trans_balance'] * (5/100),2)+'">'+comma(round2Fixed(json[i]['trans_balance']))+'</td><td style="text-align:center;">'+type+'</td></tr>';
            $('#bill_list').append(newrow);
            //bill_total_amount = parseFloat(bill_total_amount) + parseFloat(json[i]['trans_balance']);

            //auto compute after default checking
            if($('.amount_paid').is(':checked')) {
                var total_amount = $('#total_amount').val();
                var total = json[i]['trans_balance'];
                var due_date = json[i]['due_date'];
                var today = '<?php echo date("Y-m-d");?>';
                var trans_type = json[i]['trans_type'];
                var type = json[i]['type'];

                total_amount = total_amount.replace(',','');
                total = total.replace(',','');

                total_amount = round2Fixed(parseFloat(total_amount) + parseFloat(total));

                $('#total_amount').val(comma(round2Fixed(total_amount)));
                $('#total_amount').attr('data-billtotal',total_amount);

                if(trans_type == 'BILLING'){
                    if(parseFloat(json[i]['count_billing_balance']) == 0){
                        if(due_date != ''){ 
                            if(today <= due_date){
                                discount = round2Fixed(parseFloat(total) * (5/100));
                                total_amount = round2Fixed(parseFloat(total_amount) - parseFloat(discount));
                                total = round2Fixed(parseFloat(total) - parseFloat(discount));

                                $('#discount').val(comma(round2Fixed(discount)));
                                $('#total_amount').val(comma(round2Fixed(total_amount)));
                            }
                        }
                        $('#total_amount').attr('data-billtotal',total);
                        $.getJSON('<?php echo site_url("index.php/payment/get_discount")?>',{customer_id:customer_id},function(jsn){
                            for(var a = 0; a < jsn.length; a++){
                                var total_amount = $('#total_amount').val();
                                var discount = $('#discount').val();
                                var disc = 0;
                                var total = $('#total_amount').attr('data-billtotal');

                                total_amount = total_amount.replace(',','');
                                discount = discount.replace(',','');

                                disc = round2Fixed(parseFloat(total) * (parseFloat(jsn[a]['discount_percentage']/100)));
                                discount = round2Fixed(parseFloat(discount) + parseFloat(disc));
                                total = round2Fixed(parseFloat(total) - parseFloat(disc));
                                total_amount = round2Fixed(parseFloat(total_amount) - parseFloat(disc));

                                $('#total_amount').attr('data-billtotal',total);
                                $('#discount').val(comma(round2Fixed(discount)));
                                $('#total_amount').val(comma(round2Fixed(total_amount)));

                                var row = '<tr><td>'+comma(round2Fixed(total))+'</td><td>'+comma(round2Fixed(disc))+'</td><td>'+jsn[a]['discount_name']+'</td></tr>';
                                $('#discount_list').append(row);
                            }
                        });
                    }else{
                        $('#total_amount').val(comma(round2Fixed(total_amount)));
                    }
                }else if(type == 'STAGGARD' || trans_type == 'ACCOUNTS'){
                    $('#total_amount').val(comma(round2Fixed(total_amount)));
                }    
            }else{
                var total_amount = $('#total_amount').val();
                var discount = $('#discount').val();
                var total = json[i]['trans_balance'];
                var due_date = json[i]['due_date'];
                var today = '<?php echo date("Y-m-d");?>';
                var trans_type = json[i]['trans_type'];
                var total_due = parseFloat(json[i]['trans_balance']) * (5/100);
                var type = json[i]['type'];

                total_amount = total_amount.replace(',','');
                total = total.replace(',','');
                discount = discount.replace(',','');

                if(trans_type == 'BILLING'){
                    if(due_date != ''){
                        if(today <= due_date){
                            var t = parseFloat(total) - parseFloat(total_due)
                            total_amount = parseFloat(total_amount) - parseFloat(t);
                            discount = parseFloat(discount) - parseFloat(total_due);

                            $('#discount').val(comma(round2Fixed(discount)));

                            $('#total_amount').val(comma(round2Fixed(total_amount)));
                        }
                    }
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
                        $('#discount').val(comma(round2Fixed(discount)));
                        
                    });
                    $('#discount_list').empty();
                }else if(type == 'STAGGARD' || trans_type == 'ACCOUNTS'){
                    total_amount = parseFloat(total_amount) - parseFloat(total);

                    $('#total_amount').val(comma(round2Fixed(total_amount)));
                }    
            }

        }
        //$('#total_amount').val(bill_total_amount);
    });
}
</script>