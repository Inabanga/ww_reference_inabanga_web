<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Type</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="type" class="select2" style="width:400px;">
                                            <option value=""> - Select Type - </option>
                                            <option value="BILLING">BILLING</option>
                                            <option value="APPLICATION_ONE">APPLICATION FEE PAYMENT (ONE TIME PAYMENT)</option>
                                            <option value="APPLICATION_STAG">APPLICATION FEE PAYMENT (STAGGARD PAYMENT)</option>
                                            <option value="INSPECTION">INSPECTION FEE PAYMENT</option>
                                            <option value="CASHIERING_WTAX">CASHIERING (WITHHOLDING TAX)</option>
                                            <option value="CASHIERING_PMATERIALS">CASHIERING (PAID MATERIALS)</option>
                                            <option value="COLLECTION">COLLECTION DEPOSITED</option>
                                            <option value="INSTALLATION">NEW INSTALLATION</option>
                                            <option value="MATERIAL">PAID MATERIAL</option>
                                            <option value="OFFICE_SUPPLIES">OFFICE SUPPLIES</option>
                                            <option value="CHANGE_METER">CHANGE METER</option>
                                            <option value="REPAIR_LEAK">REPAIR LEAK</option>
                                            <option value="REPAIR_MAINTENANCE">REPAIR MAINTENANCE LAND TRANSPORT</option>
                                            <option value="FOR_CHLORINATION">FOR CHLORINATION</option>
                                            <option value="TRANSFER_METER">TRANSFER OF METER</option>
                                            <option value="PROJECT">PROJECT</option>
                                            <option value="REBATES">REBATES</option>
                                            <option value="DUE_TO_NATIONAL">DUE TO NATIONAL</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group" style="margin-top:-40px;float:right;">
                                    <label class="col-md-3 col-sm-3 col-xs-12" style="text-align:right;">
                                        <button type="button" id="save" class="btn btn-round btn-success">Save</button>
                                        <button type="button" id="update" class="btn btn-round btn-success" style="display:none;">Update</button>
                                    </label>
                                </div>

                                <div class="panel panel-warning">   
                                    <div class="panel-heading">JOURNAL ENTRIES</div>                        
                                    <table class="table table-striped table-responsive">
                                        <thead>
                                            <tr>
                                                <th style="width:20px;"></th>
                                                <th style="width:100px;">CODE</th>
                                                <th style="width:400px;"> ACCOUNT TITLE</th>
                                                <th style="width:400px;"> SUBSIDIARY</th>
                                                <th style="display:none;"> DEBIT</th>
                                                <th style="display:none;"> CREDIT</th>
                                                <th style="display:none;">TYPE</th>
                                                <th style="width:10%;">DEFAULT</th>
                                            </tr>               
                                        </thead>
                                        <tbody class="bill_journal_contents">
                                            <tr>
                                                <td><span class="close padding-right pull-left remove">&times;</span></td>
                                                <td class="editable_code pointer"></td>
                                                <td class="editable_journal pointer" data-account_id="" data-ledger="" data-code=""></td>
                                                <td class="editable_subsidiary pointer" data-subsidiary_id=""></td>
                                                <td style="display:none;" class="editable_amount debit pointer">0.00</td>                                 
                                                <td style="display:none;" class="editable_amount credit pointer">0.00</td>
                                                <td style="display:none;"></td>
                                                <td class="default"></td>
                                            </tr>
                                        </tbody>                            
                                        <tfoot>
                                            <tr>
                                                <td></td>
                                                <td><a href="javascript:void(0)" class="add_row_journal">add row</a></td>
                                                <td></td>
                                                <td></td>
                                                <td style="display:none;"></td>
                                                <td style="display:none;"></td>
                                                <td style="display:none;"></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>                            
                                        <tfoot>
                                            <tr>
                                                <td class="border" colspan="4" style="display:none;">
                                                    <span class="pull-right">TOTAL AMOUNT</span>
                                                </td>
                                                <td class="border total_amount total_debit" style="font-weight:bold;font-size:15px;display:none;">0.00</td>
                                                <td class="border total_amount total_credit" style="font-weight:bold;font-size:15px;display:none;">0.00</td>
                                                <td style="display:none;"></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>   
                            </div>
                        </div>
                    </form>
	
                    <div class="ln_solid"></div>

                    <div id="table" style="overflow-x:auto;">
                        <table id="datatable" class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Account Name</th>
                                    <th>Subsidiary Name</th>
                                    <th>Default</th>
                                    <th>Type</th>
                                    <th>Status</th>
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


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    $('#datatable').DataTable({keys:true});
    var xhr = "";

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

    $('body').on('click','.remove',function(){
        $(this).closest('tr').get(0).remove();
    });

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
            $(this).closest('tr').find('td.default').text(t_account).attr('style','color:blue;');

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
                $(this).parent().children('.subsidiary_select option:first').val('0');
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

    $('.add_row_journal').on('click',function(){

        $div =  '<tr>' 
                +'<td><span class="close padding-right pull-left remove">&times;</span></td>'
                +'<td class="editable_code pointer"></td>'
                +'<td class="editable_journal pointer" data-account_id="" data-ledger="" data-code=""></td>'
                +'<td class="editable_subsidiary pointer" data-subsidiary_id=""></td>'
                +'<td class="editable_amount debit pointer" style="display:none;">0.00</td>'
                +'<td class="editable_amount credit pointer" style="display:none;">0.00</td>'
                +'<td style="display:none;"></td>'
                +'<td class="default"></td>'
                +'</tr>';               
        $('.bill_journal_contents').append($div);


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
                $(this).closest('tr').find('td.default').text(t_account).attr('style','color:blue;');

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
                    $(this).parent().children('.subsidiary_select option:first').val('0');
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
        //for editable end

    });

    //save transaction entries
    $('#save').on('click',function(){
        var journal_details = new Array();

        $('.bill_journal_contents tr').each(function(i,val){
            var obj = {
                account_code : $(val).find('td.editable_code').text(),
                account_id : $(val).find('td.editable_journal').attr('data-account_id'),
                account_title : $(val).find('td.editable_journal').text(),
                subsidiary_id : $(val).find('.subsidiary_select option:selected').val(),
                subsidiary : $(val).find('.subsidiary_select option:selected').text(),
                debit_amount : $(val).find('td.debit').text(),
                credit_amount : $(val).find('td.credit').text(),
                type : $(val).find('td:eq(6)').text(),
                def : $(val).find('td.editable_journal').attr('data-taccount')
            }
            journal_details.push(obj);
        });

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            type : $('#type option:selected').val(),
            journal_details : JSON.stringify(journal_details)
        }

        xhr = $.post('<?php echo site_url('index.php/transaction_entries/save');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Save');
                $('#save').addClass('disabled');
                $('#save').html('Successfully Saved');
                location.reload('true');             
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
    
    //display data
    $.post('<?php echo site_url('index.php/transaction_entries/get_all_data');?>',function(response){
        $('#table').html(response);
    });

    //delete transaction entries
    $('body').on('click','#delete',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            id : $(this).attr('data-id')
        }

        $.post('<?php echo site_url('index.php/transaction_entries/delete');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Delete');
                location.reload('true');             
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