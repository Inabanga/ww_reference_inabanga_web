<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-6">
                            <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date From</div>
                                <input type="text" class="form-control date_from date-picker" value="<?php echo date('m'.'/01/'.'Y');?>">
                            </div>

                            <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Date To</div>
                                <input type="text" class="form-control date_to date-picker" value="<?php echo date('m/d/Y');?>">
                            </div> -->

                            <!-- <div class="form-group inline">
                                <div class="control-label" style="text-align:left;">Customer</div>
                                <select id="customer" style="width:350px;">
                                    <option value="0"> - Select - </option>
                                    <?php
                                        if(count($customer) > 0){
                                            foreach($customer as $row){
                                    ?>
                                    <option value="<?php echo $row['id'];?>"><?php echo $row['applicant'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div> -->
                            <!-- <div class="form-group inline">
                                <input type="text" id="ref_no" class="col-md-7 col-xs-12" value="" style="width:700px;">
                            </div>

                            <div class="form-group inline">
                                <input type="text" id="acct_no" class="col-md-7 col-xs-12" value="" style="width:700px;">
                            </div>

                            <div class="form-group inline">
                                <input type="text" id="acctname" class="col-md-7 col-xs-12" value="" style="width:700px;">
                            </div> -->

                            <div class="row form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12 text-right" for="">&nbsp;</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="checkbox" id="view_all" value="" />&nbsp;<strong>View All</strong>
                                </div>
                            </div>

                            <div class="row form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12 text-right" for="">Filter</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="filter" class="select2" style="width:350px;">
                                        <!-- <option value="reference_no">Reference No</option>
                                        <option value="account_no">Account No</option> -->
                                        <option value="account_name">Account Name</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12 text-right" for="">Search</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <input type="text" id="search" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                </div>
                            </div>

                            <div class="row form-group">
                                <label class="control-label col-md-3 col-sm-3 col-xs-12 text-right" for="">Duplicate</label>
                                <div class="col-md-6 col-sm-6 col-xs-12">
                                    <select id="duplicate" class="select2" style="width:350px;">
                                        <?php 
                                            if(!empty($duplicate)){
                                                foreach($duplicate as $row){
                                        ?>
                                        <option value="<?php echo $row['customer_id'];?>" data-date="<?php echo $row['trans_date'];?>"><?php echo $row['customer_name'].'('.$row['trans_date'].')';?></option>
                                        <?php
                                                }
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>


                            <!-- <div class="form-group inline" style="float:right;">
                                <a href="javascript:void(0)" class="next_customer">Next Customer >></a>
                            </div> -->
                        </div>
                        <div class="col-md-6"><br><br>
                            <div class="row form-group">
                                <!-- <button id="search" class="btn btn-round btn-success">Search</button> -->
                                <input type="hidden" id="customer_id" value="" />
                                <!-- <button id="print" class="btn btn-round btn-success" style="margin-top:-3em;">Print</button>
                                <button id="export" class="btn btn-round btn-primary" style="margin-top:-3em;">Export</button> -->
                            </div>

                            <div class="form-group">
                                <span id="acct_name" class="col-md-7 col-xs-12" style="width:700px;font-weight:bold;font-size:18px;"></span>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="data_content table-responsive">

                        <div id="ledger_table">
                            <table id="ledger_datatable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>&nbsp;</th>
                                        <th>Transaction No</th>
                                        <th>Transaction Date</th>
                                        <th>Particulars</th>
                                        <th>Reading Date</th>
                                        <th>Reading</th>
                                        <th>Usage</th>
                                        <th>Penalty Date</th>
                                        <th>Disconnection Date</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   
                                </tbody>
                            </table>
                        </div>

                    </div>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    //$('#customer').select2();
    $('#ledger_datatable').DataTable({keys:true});
    $('#filter').select2();
    $('#duplicate').select2();

   /* $('.date_from').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('.date_to').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });*/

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
        var customer_id = $(this).attr('data-id');
        var account_no = $(this).attr('data-accountno');
        var reference_no = $(this).attr('data-referenceno');
        var view_all = $(this).attr('data-viewall');

        $('#customer_id').val(customer_id);
        $('#customer_id').attr('data-accountno',account_no);
        $('#customer_id').attr('data-refno',reference_no);

        $post = {
            applicant : customer_id,
            view_all : $('#view_all').is(':checked')
        }

        $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_bypass_list');?>',$post,function(response){
            $('#ledger_table').html(response);
        });

        $.fancybox.close();
    });

    $('#duplicate').on('change',function(){
        var customer_id = $('#duplicate option:selected').val();
        var trans_date = $('#duplicate option:selected').attr('data-date');

        $post = {
            applicant : customer_id,
            view_all : $('#view_all').is(':checked'),
            trans_date : trans_date
        }

        $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_bypass_duplicate_list');?>',$post,function(response){
            $('#ledger_table').html(response);
        });

    });

    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to Print Ledger?');

        if(!bool){
            return false;
        }

        var customer_id = $('#customer_id').val();

        window.open('<?php echo site_url("index.php/prints/ledger_print");?>'+'?id='+customer_id,'_blank');
    });

    $('#export').on('click',function(){
        var bool = confirm('Are you sure you want to Export?');

        if(!bool){
            return false;
        }
        
        var customer_id = $('#customer_id').val();
        var account_no = $('#customer_id').attr('data-accountno');

        document.location.href = "<?php echo site_url('index.php/customer_ledger/run_export?id=');?>"+customer_id+'&account_no='+account_no;
    });

    /*$('#search').on('click',function(){
        $post = {
            applicant : $('#customer option:selected').val()
        }

        $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_list');?>',$post,function(response){
            $('.data_content').html(response);
        });
    });*/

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
                                disconnected : item.is_disconnected
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }

                  var $status = "";
                  if(object.disconnected != 'ACTIVE'){
                    $status = "<span class='label label-danger'>[INACTIVE]</span>";
                  }else {
                    $status = "<span class='label label-default'>[ACTIVE]</span>";
                  }

                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span> ' + $status + '</span>'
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
                    disconnected : object.disconnected
                };

                // $('#account_no').val(data.account_no);
                $('#customer_id').val(data.item_no);
                $('#customer_id').attr('data-accountno',data.account_no);
                $('#customer_id').attr('data-refno',data.account_no);
                $('#acct_name').html(data.item_desc);
                
               $post = {
                    applicant : data.item_no
                }

                $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_list');?>',$post,function(response){
                    $('#ledger_table').html(response);
                });

                //get_ledger();
                    
            }
    });
    
    $("#ref_no").on('select2-opening',function(event){     
        $("#ref_no").select2("val","");    
    });


    $("#acctname").select2({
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
                                disconnected : item.is_disconnected
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }

                  var $status = "";
                  if(object.disconnected != 'ACTIVE'){
                    $status = "<span class='label label-danger'>[INACTIVE]</span>";
                  }else {
                    $status = "<span class='label label-default'>[ACTIVE]</span>";
                  }

                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span> ' + $status + '</span>'
                     );       
                  return $item;
            },formatSelection:function(object,container){
                $("#acctname").select2("val","");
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
                    disconnected : object.disconnected
                };

                $('#account_no').val(data.account_no);
                $('#customer_id').val(data.item_no);
                $('#customer_id').attr('data-accountno',data.account_no);
                $('#acct_name').html(data.item_desc);
                
                $post = {
                    applicant : data.item_no
                }

                $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_list');?>',$post,function(response){
                    $('#ledger_table').html(response);
                });

                // get_ledger();
                    
            }
    });
    
    $("#acctname").on('select2-opening',function(event){     
        $("#acctname").select2("val","");    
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
                                disconnected : is_disconnected
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }

                  var $status = "";
                  if(object.disconnected != 'ACTIVE'){
                    $status = "<span class='label label-danger'>[INACTIVE]</span>";
                  }else {
                    $status = "<span class='label label-default'>[ACTIVE]</span>";
                  }

                  var $item = "";
                  $item = $(
                        '<span>'+ object.text +' <span class="label label-primary"> {METER NO:'+object.meter_no+'}</span>'+' <span class="label label-success"> ('+object.account_no+')</span>' +' <span class="label label-default"> ['+ object.status+']</span></span>'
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
                    disconnected : is_disconnected
                };

                $('#account_no').val(data.account_no);
                $('#customer_id').attr('data-accountno',data.account_no);
                $('#customer_id').val(data.item_no);
                $('#acct_name').html(data.item_desc);
                
                $post = {
                    applicant : data.item_no
                }

                $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_list');?>',$post,function(response){
                    $('#ledger_table').html(response);
                });

                // get_ledger();
                    
            }
    });
    
    $("#acct_no").on('select2-opening',function(event){     
        $("#acct_no").select2("val","");    
    });

    $('body').on('click','.promissory_details',function(){
        var bool = confirm('Are you sure you want to View Promissory Details?');

        if(!bool){
            return false;
        }

        $post = {
            trans_id : $(this).attr('data-transid'),
            customer_id : $(this).attr('data-customerid')
        }
        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/customer_ledger/get_promissory_details');?>',$post,function(response){
            $('#listtable').html(response);
        });
    });

    $('body').on('click','.delete',function(){
        var bool = confirm('Are you sure you want to Delete this Transaction?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/customer_ledger/delete_ledger_bypass');?>',$post,function(response){
            $.fancybox.hideLoading();
            if(response > '0'){
                alert('Delete Successfull! You can reload the Page now!');
            }
        });
    });

});

function ref_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byznacctno");?>',{search: search },function(json){
        if(json != null){
            $('#customer_id').val(json['id']);
            $('#customer_id').attr('data-accountno',json['account_no']);
            $('#customer_id').attr('data-refno',json['acct_no']);

            $post = {
                applicant : json['id'],
                view_all : $('#view_all').is(':checked')
            }

            $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_list');?>',$post,function(response){
                $('#ledger_table').html(response);
            });
        }else{
            alert('Customer Not Found.');
        }
    });
    $('#search').val("");
}

function account_no(){
    var search = $('#search').val();

    $.getJSON('<?php echo site_url("index.php/payment/get_customer_byaccountno");?>',{search: search },function(json){
        if(json != null){
            $('#customer_id').val(json['id']);
            $('#customer_id').attr('data-accountno',json['account_no']);
            $('#customer_id').attr('data-refno',json['acct_no']);

            $post = {
                applicant : json['id'],
                view_all : $('#view_all').is(':checked')
            }

            $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_list');?>',$post,function(response){
                $('#ledger_table').html(response);
            });
        }else{
            alert('Customer Not Found.');
        }
    });
    $('#search').val("");
}

function get_ledger(){
    var get_ledger = $('#ledger_datatable').DataTable({
        processing:true,
        serverSide: true,
        keys:true,
        "order":[[0,'asc'],[1,'asc']],
        "bPaginate": false,
        "ajax": {
            "url": "<?php echo base_url('index.php/customer_ledger/get_ledger'); ?>",
            "type": "POST",
            "data":function(data) {
                data.customer_id = $('#customer_id').val();
            },
        },
        
    });

    get_ledger.draw();
}

</script>