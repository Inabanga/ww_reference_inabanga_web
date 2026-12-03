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
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>FOR APPROVAL</u></label>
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
                    </div>  

                      
                </div>  
                <div class='row'>
                    <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>AMOUNT OF CHARGE DUE</u></label>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Application Fee Amount</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="application_amount" class="form-control col-md-7 col-xs-12" style="width:200px;" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Date Paid</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="date_paid" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php echo date('m/d/Y');?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">OR No.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="OR_no" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Approved Date</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="approved_date" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php echo date('m/d/Y');?>">
                            </div>
                        </div>
                    </div>  

                     <div class="col-md-6">
                        
                    </div>  
                </div>
                 
                <div class="row">
                    <div class ="col-md-6">
                        &nbsp;
                    </div>
                    <div class="col-md-6">
                        
                      
                        <input type="button" class="btn btn-primary pull-right" id="approve" value="Approve">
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

    $('#date_paid').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#approve').on('click',function(){
        var currentStatus = "APPROVED";
        var app_amount = $('#application_amount').val();
        var date_paid = $('#date_paid').val();
        var approved_date = $('#approved_date').val();
        
        if(parseFloat(app_amount) == 0){
            alert('Application Fee is zero! Please input again!');
            return false;
        }

        if(app_amount == ''){
            alert('Application Fee is empty! Please input again!');
            return false;
        }

        if(date_paid == ''){
            alert('Date Paid is empty! Please Select Date Paid!');
            return false;
        }

        if(approved_date == ''){
            alert('Approved Date is empty! Please Select Approved Date!');
            return false;
        }
      
    
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }
        
        $post = {
            id : $('#appid').val(),
            status : currentStatus,
            app_amount : $('#application_amount').val(),
            paid_date : $('#date_paid').val(),
            or_no : $('#OR_no').val(),
            approved_date : $('#approved_date').val()
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/update_approve');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Account is now approved!');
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