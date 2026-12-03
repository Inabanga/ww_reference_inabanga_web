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
                          <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u>FOR INSPECTION</u></label>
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
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">NO MATERIALS</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="no_materials" class="form-control col-md-7 col-xs-12" style="width:100px;" value="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">NO R.O.W.</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="no_ROW" class="form-control col-md-7 col-xs-12" style="width:100px;" value="0">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">NO EXCAVATION PERMIT</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="no_excavationPermit" class="form-control col-md-7 col-xs-12" style="width:100px;" value="0">
                            </div>
                        </div>

                    </div>  

                     <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Date</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="inspection_date" class="form-control col-md-7 col-xs-12" style="width:300px;" value="<?php echo date('m/d/Y')?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Started</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="time" id="inspection_timeStarted" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Time Finished</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="time" id="inspection_timeFinished" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>

                    </div>  
                </div>  
                <div class='row'>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Remarks</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="textarea" id="remark" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Inspected By</label>
                            <div class="col-md-6 col-sm-6 col-xs-12">
                                <input type="text" id="inspected_by" class="form-control col-md-7 col-xs-12" style="width:300px;" value="">
                            </div>
                        </div>
                    </div>  
                    <div class="col-md-6"></div>
                </div> 
                
                <div class="row">
                    <div class ="col-md-6">
                        &nbsp;
                    </div>
                    <div class="col-md-6">
                        <input type="button" class="btn btn-primary pull-right" id="inspected" value="Inspect">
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

    $('#inspected').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }
        
        $post = {
            id : $('#appid').val(),
            status : "INSPECTED",
            no_mat : $('#no_materials').val(),
            no_row : $('#no_ROW').val(),
            no_expe : $('#no_excavationPermit').val(),
            insp_date : $('#inspection_date').val(),
            insp_tstart : $('#inspection_timeStarted').val(),
            insp_tfinish : $('#inspection_timeFinished').val(),
            remark : $('#remark').val(),
            insp_by : $('#inspected_by').val()
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/update_inspect');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Account is now inspected!');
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