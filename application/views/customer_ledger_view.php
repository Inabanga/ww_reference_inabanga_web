<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
                    <div class="row">
                        <div class="col-md-12">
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

                            <div class="form-group inline">
                                <!-- <button id="search" class="btn btn-round btn-success">Search</button> -->
                                <input type="hidden" id="customer_id" value="" />
                                <button id="print" class="btn btn-round btn-success">Print</button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="data_content table-responsive">

                        <div id="customer_ledger_table" style="overflow-x:auto;">
                            <table id="customer_ledger_datatable" class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Transaction No</th>
                                        <th>Reading Date</th>
                                        <th>Transaction Date</th>
                                        <th>Particulars</th>
                                        <th>Reading</th>
                                        <th>Usage</th>
                                        <th>Debit</th>
                                        <th>Credit</th>
                                        <th>Balance</th>
                                        <th>User</th>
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
    $('#customer_ledger_datatable').DataTable({keys:true});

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



    $('#print').on('click',function(){
        var bool = confirm('Are you sure you want to Print Customer Ledger?');

        if(!bool){
            return false;
        }

        var customer_id = $('#customer_id').val();

        window.open('<?php echo site_url("index.php/prints/customer_ledger_print");?>'+'?id='+customer_id,'_blank');
    });

    /*$('#search').on('click',function(){
        $post = {
            applicant : $('#customer option:selected').val()
        }

        $.post('<?php echo site_url('index.php/customer_ledger/get_customer_ledger_list');?>',$post,function(response){
            $('.data_content').html(response);
        });
    });*/

    $('#acct_no').focus().select();

    $("#acct_no").select2({
            placeholder: "Search Account No",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/billing/get_acct_no');?>",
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
                                pwd : item.is_pwd
                            }
                        })
                    };
                }
            },formatResult:function(object){
                  if (!object.id) { return object.text; }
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
                    pwd : object.pwd
                };

                $('#account_no').val(data.account_no);
                $('#customer_id').val(data.item_no);
                
                $post = {
                    applicant : data.item_no
                }

                $.post('<?php echo site_url('index.php/customer_ledger/get_ledger_list');?>',$post,function(response){
                    $('.data_content').html(response);
                });
                    
            }
    });
    
    $("#acct_no").on('select2-opening',function(event){     
        $("#acct_no").select2("val","");    
    });

});
</script>