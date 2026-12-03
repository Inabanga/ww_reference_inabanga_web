<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
                <!-- <form method="post" action="<?php echo base_url(); ?>index.php/application_installation_setup/update_picture/<?php echo $id; ?>" id="frm-customer" class="form-horizontal form-label-left" enctype="multipart/form-data"> -->
                <form method="post" id="frm-customer" class="form-horizontal form-label-left" enctype="multipart/form-data">
                <div class='row'>
                    <div class="form-group">
                        <input type="hidden" id="appid" value="<?php echo $id;?>" />
                        <input type="hidden" id="applicant" name="applicant" value="<?php echo $list_main['applicant'];?>" />
                        <label class="control-label" for=""><u style="font-size:20px; text-align: center">UPLOAD CUSTOMER PICTURE</u></label>
                    </div>
                </div><hr>
                <div class='row'>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Account No</label>
                            <span>: <?php echo (empty($list_main['account_no']))? '0':$list_main['account_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Reference No</label>
                            <span>: <?php echo (empty($list_main['acct_no']))? '0':$list_main['acct_no'];?></span>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Name</label>
                            <span>: <?php echo $list_main['applicant'];?></span>
                        </div>
                    </div> 
                    <div class="col-md-6">
                        <div class="form-group">
                            <h2 style="margin: 30px 0 0 0px;">File Upload&nbsp;</h2>
                                        
                            <div class="col-md-12 col-sm-6 col-xs-12">
                                <input class="form-control" type="file" name="customer_picture_upload" id="applicant_picture" style="margin: 5px 0px;" />
                                <input class="btn btn-primary" type="submit" value="Upload" id="upload" style="margin: 5px 0px;" />
                            </div>
                        </div>
                    </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
    $('#upload').on('click',function(){
        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            'app_id' : $('#appid').val(),
            'applicant_picture' : $('#applicant_picture').val()
        }

        $.post('<?php echo site_url('index.php/application_installation_setup/update_picture');?>',$post,function(response){
            if($.trim(response) == '1'){
                alert('Picture Uploaded!');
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