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
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>FOR INSTALLATION</u></label>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">APPLICANT</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php echo $list_main['applicant']; ?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">ADDRESS</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" class="form-control col-md-7 col-xs-12" style="width:400px;" value="<?php echo $list_main['address']; ?>" disabled="disabled">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">C/O</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="care_of" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>
                    </div>  

                     <div class="col-md-6">
                        &nbsp;
                    </div>  
                </div>  
                
                <div class="row">
                    <div class="col-md-6">
                          <div class="form-group">
                            <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Classification</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select id="rate" class="select2" style="width:400px;">
                                    <option value="">Select</option>
                                    <?php
                                        if(count($rate) > 0 && count($classification) > 0){
                                            foreach ($rate as $row) {
                                                foreach ($classification as $row1) {
                                                    if($row1['id'] == $row['classification_id']){
                                    ?>
                                                        <option value="<?php echo $row['id'];?>" data-sizescode="<?php echo $row['sizes_code'];?>" data-classcode="<?php echo $row1['classification_code']?>"><?php echo $row['class_name'];?></option>
                                    <?php
                                                    }
                                                }
                                            }
                                        }
                                    ?>

                                    <!-- <?php
                                        if(count($rate) > 0){
                                            foreach($rate as $row){
                                    ?>
                                    <option value="<?php echo $row['id'];?>" data-sizescode="<?php echo $row['sizes_code'];?>" data-classid="<?php echo $row['classification_id']?>"><?php echo $row['class_name'];?></option>
                                    <?php
                                            }
                                        }
                                    ?> -->
                                </select>
                            </div>
                        </div> 
                    </div> 
                </div>
                <div class="row">
                    <div class="col-md-6">    
                         <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">MTR No.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                             <input type="text" id="mtr_no" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">MTR Brand</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select id="mtr_brand" class="select2" style="width:300px;">
                                    <option value="">Select</option>
                                    <?php
                                        if(count($meter_brand) > 0){
                                            foreach($meter_brand as $row){
                                    ?>
                                    <option value="<?php echo $row['id'];?>" data-code="<?php echo $row['brand_code'];?>"><?php echo $row['brand_name'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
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
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Nearest Water Meter No</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="near_waterNo" class="col-md-7 col-xs-12" value="" style="width:700px;">
                                <input type="hidden" id="application" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled" /><br><br><br>
                                <span id='display_nwno'></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">    
                         <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Init Rdg.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                             <input type="text" id="init_rdg" class="form-control col-md-7 col-xs-12" style="width:300px;" value="0">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">    
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Date Installed</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                             <input type="text" id="date_installed" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php echo date('m/d/Y');?>">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6"></div> 
                </div>
                <div class="row">
                    <div class="col-md-6">    
                         <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Started</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                             <input type="time" id="inst_tstart" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>
                    </div>
                     <div class="col-md-6"> 
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Finished</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                             <input type="time" id="inst_tfinish" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                  <div class ="col-md-1"></div>
                  <div class="col-md-11">
                       <div class="form-group">
                            <label class="control-label col-md-2 col-sm-3 col-xs-6" for=""><u>INSTALLED BY</u></label>
                        </div>
                       
                        <div class="form-group" style="width:500px;">
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="plum" class="form-control col-md-7 col-xs-12" style="width:100%;" placeholder="Enter plumber">
                            </div>
                        </div>
                        <div id="table" style="overflow-x:auto;">
                            <table class="table table-striped table-bordered" style="width:500px;" >
                                <thead>
                                    <tr>
                                        <th style="text-align:center;width:10px;">&nbsp;</th>
                                        <th style="text-align:center;">PLUMBER NAME</th>
                                    </tr>               
                                </thead>
                                <tbody class="plumbtable">
                                </tbody>
                            </table>
                        </div>

                       
                    </div>
                </div>
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Zone</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <select id="zone" class="select2" style="width:400px;">
                                    <option value="">Select</option>
                                    <?php
                                        $book = "";
                                        if(count($zone) > 0){
                                            foreach($zone as $row){
                                    ?>
                                    <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name']?>" data-book="<?php echo $row['book'];?>"><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></option>
                                    <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </div>
                        </div> 
                    </div> 
                         <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-6 col-xs-12" for="">Book</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="book" class="form-control col-md-7 col-xs-12" style="width:100%;" value="" disabled="true">
                            </div>
                        </div> 
                    </div> 
                </div>
                <div class="row">
                    <div class ="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Conformed </label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                             <input type="text" id="conformed" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            &nbsp;
                        </div>
                      
                        <input type="button" class="btn btn-primary pull-right" id="activate1" value="Installed">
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

    $('#plum').on('keypress',function(e){
        var code = e.keyCode || e.which;

        if(code == '13'){
            var remove = '<span id="item_close" class="fa fa-close"></span>';
            var plum_name = $('#plum').val();

            var new_row = '<tr><td style="text-align:center;width:10px;" class="pointer">'+remove+'</td><td>'+plum_name+'</td>';
            $('.plumbtable').append(new_row);

            $('#plum').focus();
            $('#plum').val('');
        }
    });

    $("#near_waterNo").select2({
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
                $("#near_waterNo").select2("val","");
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
                $('#display_nwno').text(data.item_desc+'(METER NO:'+data.meter_no+') (ACCOUNT NO:'+data.account_no + ')');
                $('#application').attr('data-id',data.item_no);
                $('#application').attr('data-accountno',data.account_no);
                $('#application').attr('data-zone',data.zone_id);
                $('#application').attr('data-book',data.book_id);
                $('#application').attr('data-senior',data.senior);
                $('#application').attr('data-pwd',data.pwd);
                $('#application').attr('data-rate',data.rate_id);
            }    
    });
    
    $("#near_waterNo").on('select2-opening',function(event){     
        $("#near_waterNo").select2("val","");    
    });

    $('#zone').on('change',function(){
        var book_id = $('#zone option:selected').attr('data-book');

        $('#book').val(book_id);
    });

    $('#activate1').on('click',function(){
        var currentStatus = "INSTALLED";
        var rate_id = $('#rate option:selected').val();
        var init_rdg = $('#init_rdg').val();
        var zone_id = $('#zone option:selected').val();
        var book_id = $('#book').val();



        if(rate_id == ''){
            alert('Classification is empty! Please Select Classification!');
            return false;
        }

        // if(init_rdg == ''){
        //     alert('Init Rdg is empty! Please input again!');
        //     return false;
        // }

        // if(parseFloat(init_rdg) == 0){
        //     alert('Init Rdg is zero! Please input again!');
        //     return false;
        // }

        if(zone_id == ''){
            alert('Zone is empty! Please Select Zone!');
            return false;
        }

        if(book_id == ''){
            alert('Book is empty! Please Select Book!');
            return false;
        }

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }
        var data = new Array();

        $('.plumbtable tr').each(function(i,val){
            var obj = {
                desc : $(val).find('td:eq(1)').text()
            }
            data.push(obj);
        });
        $post = {
            id : $('#appid').val(),
            data : JSON.stringify(data),
            status : currentStatus,
            class_id : $('#rate option:selected').val(),
            class : $('#rate option:selected').text(),
            mtr_no : $('#mtr_no').val(),
            mtr_brand : $('#mtr_brand option:selected').attr('data-code'),
            init_rdg : $('#init_rdg').val(),
            nearest_wmno : $('#application').val(),
            inst_date :  $('#date_installed').val(),
            inst_tstart :  $('#inst_tstart').val(),
            inst_tfinish :  $('#inst_tfinish').val(),
            zone_id : $('#zone option:selected').val(),
            book_id: $('#book').val(),
            conformed : $('#conformed').val(),
            zone : $('#zone option:selected').attr('data-zone'),
            sizes_code : $('#rate option:selected').attr('data-sizescode'),
            class_code : $('#rate option:selected').attr('data-classcode'),
            // book : $('#book option:selected').text(),
            care_of : $('#care_of').val()
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/update');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Account is now approved! Wait for 15 days for activation!');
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