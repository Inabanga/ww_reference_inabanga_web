<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
             <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
               <div class='row'>
                   <div class="form-group">
                        <input type="hidden" id="appid" value="<?php echo $id;?>" />
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>CUSTOMER EDIT</u></label>
                   </div>
                      <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account Number</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['account_no']; ?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference Number</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="reference_no" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['acct_no']; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php echo $list_main['applicant']; ?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php echo $list_main['address']; ?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact No.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="contact_no" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['contact_no']; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                            <div class="col-md-8 col-sm-8 col-xs-12">
                                <input type="radio" id="search_account_no" name="search" class="" value="account_no" />&nbsp;Search Account No?
                                <input type="radio" id="search_account_name" name="search" class="" value="account_name" />&nbsp;Search Account Name?
                                <input type="radio" id="search_meter_no" name="search" class="" value="meter_no" />&nbsp;Search Meter No?
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Near</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="near" class="col-md-7 col-xs-12" value="" style="width:400px;">
                                <input type="hidden" id="application" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" /><br><br>
                                <span id="display"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Nearest Water Meter No.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="nearest_wmno" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['nearest_wmno'];?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter Brand</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['meter_brand'];?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter No.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['mtr_no'];?>" disabled="disabled">
                            </div>
                        </div>

                        

                        <!-- <div class="form-group">
                            <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Classification</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select id="rate" class="select2" style="width:400px;">
                                    <option value="0">Select</option>
                                    <?php
                                        if(count($rate) > 0){
                                            foreach($rate as $row){
                                    ?>
                                    <option value="<?php echo $row['id'];?>" data-rateid="<?php echo $row['classification_code'];?>" data-rate="<?php echo $row['sizes_code'];?>" <?php if($list_main['rate_id'] == $row['classification_code'] && $list_main['rate'] == $row['sizes_code']){ ?>selected="selected"<?php } ?>><?php echo $row['class_name'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div> -->

                        <!-- <div class="form-group">
                            <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Zone</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select id="zone1" class="select2" style="width:400px;">
                                    <option value="0">Select</option>
                                    <?php
                                        if(count($zone) > 0){
                                            foreach($zone as $row){
                                    ?>
                                        <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" data-book="<?php echo $row['book'];?>" <?php if($list_main['zone_id'] == $row['project_name'] && $list_main['book_id'] == $row['book']){ ?>selected="selected"<?php } ?>><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div> -->  
                        
                    </div>  

                    <div class="col-md-6">

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Classification</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['class_name'].' '.$list_main['size']; ?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Zone and Book</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['zone_id'].' '.$list_main['book_id']; ?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Care Of</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="care_of" class="form-control col-md-7 col-xs-12" style="width:200px;" value="<?php echo $list_main['care_of']; ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">System ID</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="system_id" class="form-control col-md-7 col-xs-12" style="width:100px;" value="<?php echo $list_main['system_id'];?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Flow Meter</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="flow_meter" class="form-control col-md-7 col-xs-12" style="width:100px;" value="<?php echo $list_main['flow_meter'];?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Tap Stand</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="tap_stand" class="form-control col-md-7 col-xs-12" style="width:100px;" value="<?php echo $list_main['tap_stand'];?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">X</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="x" class="form-control col-md-7 col-xs-12" style="width:100px;" value="<?php echo $list_main['x'];?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Y</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="y" class="form-control col-md-7 col-xs-12" style="width:100px;" value="<?php echo $list_main['y'];?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Elevation</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="elevation" class="form-control col-md-7 col-xs-12" style="width:100px;" value="<?php echo $list_main['elevation'];?>">
                            </div>
                        </div>

                    </div>  
                </div>

                <div class="row">
                    <div class ="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>DISCOUNTS</u></label>
                                </div>

                                <div class="form-group" style="width:500px;">
                                    <div class="col-md-12 col-sm-12 col-xs-12">
                                        <select id="discounts" class="form-control col-md-7 col-xs-12" style="width:80%;">
                                            <option value="0"> - Select - </option>
                                            <?php
                                                if(count($discount) > 0){
                                                    foreach($discount as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-percentage="<?php echo $row['discount_percentage'];?>"><?php echo $row['discount_name']; ?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div id="table" style="overflow-x:auto;">
                                    <table class="table table-striped table-bordered table-responsive" style="width:700px;" >
                                        <thead>
                                            <tr>
                                                <th style="text-align:center;width:10px;">&nbsp;</th>
                                                <th style="text-align:center;">Discount Name</th>
                                                <th style="text-align:center;">Discount Percentage</th>
                                            </tr>               
                                        </thead>
                                        <tbody class="discounttable">
                                            <?php
                                                if(!empty($discount_details)){
                                                    foreach($discount_details as $row){
                                            ?>
                                            <tr>
                                                <td class="pointer text-center"><span id="item_close" data-discountid="<?php echo $row['discount_id'];?>"  class="fa fa-close"></span></td>
                                                <td><?php echo $row['discount_name'];?></td>
                                                <td class="text-center"><?php echo $row['discount_percentage'].'%';?></td>
                                            </tr>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div> 
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <input type="button" class="btn btn-primary pull-right" id="update" value="Update">
                    </div>
                </div>
              </form>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
    $('.select2').select2();

    $('#discounts').on('change',function(){
        var bool = confirm('Are you sure to Add This Discount?');

        if(!bool){
            return false;
        }

        var discount_id = $('#discounts option:selected').val();
        var remove = '<span id="item_close" data-discountid="'+discount_id+'"  class="fa fa-close"></span>';
        var discount_name = $('#discounts option:selected').text();
        var discount_percentage = $('#discounts option:selected').attr('data-percentage');

        var new_row = '<tr><td style="text-align:center;width:10px;" class="pointer">'+remove+'</td><td>'+discount_name+'</td><td style="text-align:center;">'+discount_percentage+'%</td>';
        $('.discounttable').append(new_row);

        $('#discounts').focus();
        $('#discounts').val('0').attr('selected','selected');
    });

    $('body').on('click','#item_close',function(){
        $(this).closest('tr').get(0).remove();
    });

    $('body').on('change','#zone1',function(){
        var book = $('#zone1 option:selected').attr('data-book');

        $('#book').val(book);
    });

    $("#near").select2({
            placeholder: "Search Account",
            allowClear: true,   
            minimumInputLength: 2,                                      
            ajax: {
                url: "<?php echo site_url('index.php/application_installation_setup/get_accounts');?>",
                dataType: 'json',
                type: "GET",
                quietMillis: 50,
                data: function (term) {
                    return {
                        q : term,
                        search : $("input[name='search']:checked").val()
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
                                acct_no : item.acct_no,
                                rate_id : item.rate_id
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
                $("#near").select2("val","");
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
                    rate_id : object.rate_id
                };

                $('#application').val(data.item_desc+'(METER NO:'+data.meter_no+') (ACCOUNT NO:'+data.account_no + ')');
                $('#display').text(data.item_desc+'(METER NO:'+data.meter_no+') (ACCOUNT NO:'+data.account_no + ')');
                $('#application').attr('data-id',data.item_no);
                $('#application').attr('data-accountno',data.account_no);
                $('#application').attr('data-zone',data.zone_id);
                $('#application').attr('data-book',data.book_id);
                $('#application').attr('data-senior',data.senior);
                $('#application').attr('data-pwd',data.pwd);
                $('#application').attr('data-rate',data.rate_id);

                $('#nearest_wmno').val(data.meter_no);
            }    
    });
    
    $("#near").on('select2-opening',function(event){     
        $("#near").select2("val","");    
    });
   
    $('#update').on('click',function(){
        var tcode_id = $('#appid').val();
        var code_id = "";
        var rate_id = $('#rate option:selected').val();
        var zone_id = $('#zone1 option:selected').attr('data-zone');
        var book_id = $('#zone1 option:selected').attr('data-book');

        if(rate_id == ''){
            alert('Classification is empty! Please Select Classification!');
            return false;
        }

        if(zone_id == ''){
            alert('Zone is empty! Please Select Zone!');
            return false;
        }

        if(book_id == ''){
            alert('Book is empty! Please Select Book!');
            return false;
        }

        if(tcode_id.length <= 1){
            code_id = "00" + tcode_id;
        }
        else if(tcode_id.length = 2){
            code_id = "0" + tcode_id;
        }
        else{
            code_id = tcode_id;
        }

        var data2 = new Array();

        $('.discounttable tr').each(function(i,val){
            var obj = {
                discount_id : $(val).find('#item_close').attr('data-discountid'),
                discount_name : $(val).find('td:eq(1)').text(),
                discount_percentage : $(val).find('td:eq(2)').text()
            }
            data2.push(obj);
        });

        // var acct_no_gen = $('#zone1 option:selected').attr('data-zone')+ "-" +  $('#zone1 option:selected').attr('data-book')+ "-" + code_id;
        // var bool = confirm('Are you sure to Proceed?');

        // if(!bool){
        //     return false;
        // }
        
        $post = {
            data2 : JSON.stringify(data2),
            id : $('#appid').val(),
            acct_no : $('#reference_no').val(),
            contact_no : $('#contact_no').val(),
            near : $('#application').val(),
            nearest_wmno : $('#nearest_wmno').val(),
            care_of : $('#care_of').val(),
            system_id : $('#system_id').val(),
            flow_meter : $('#flow_meter').val(),
            tap_stand : $('#tap_stand').val(),
            x : $('#x').val(),
            y : $('#y').val(),
            elevation : $('#elevation').val()

            // class_id : $('#rate option:selected').attr('data-rateid'),
            // class : $('#rate option:selected').attr('data-rate'),
            // mtr_no : $('#mtr_no').val(),
            // mtr_brand : $('#mtr_brand option:selected').attr('data-brandcode'),
            // nearest_wmno : $('#near_waterNo').val(),
            // zone_id : $('#zone1 option:selected').attr('data-zone'),
            // book_id: $('#zone1 option:selected').attr('data-book'),
            // zone : $('#zone1 option:selected').attr('data-zone'),
            // book : $('#zone1 option:selected').attr('data-book'),
            // remark : $('#remark').val(),
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/customer_edit');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Successfully Updated!');
                location.reload('true');   
                $.fancybox.close();       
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