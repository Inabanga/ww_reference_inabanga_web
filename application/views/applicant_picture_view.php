<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
                <div class='row'>
                    <div class="form-group">
                        <input type="hidden" id="appid" value="<?php echo $id;?>" />
                        <label class="control-label col-md-3 col-sm-3 col-xs-12" for=""><u style="font-size:20px;">TAKE APPLICANT PICTURE</u></label>
                    </div>
                </div>  
                <div class='row'>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Applicant</label>
                            <span><?php echo $list_main['applicant'];?></span>
                        </div>
                        <div>&nbsp;</div>
                        <div class="form-group">
                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                            <span><?php echo $list_main['address'];?></span>
                        </div>
                    </div>  
                    <div class="col-md-6">
                        <div class="form-group">
                            <h2 style="margin: 10px 0 0 10px;">Applicant Picture&nbsp;<input type="button" id="btn-detect-webcam" value="Detect Webcam" /></h2>
                            <div class="col-md-12 col-sm-6 col-xs-12">
                                <table style="width: 100%;">
                                    <tr>
                                        <td>
                                            <div id="camera-container" style="display: none;">
                                                <input type="hidden" id="applicant_picture" name="applicant_picture" />
                                                <div id="my_camera"></div>
                                                <input type="button" value="Take a Snapshot" id="btn-applicant-pic" />
                                            </div>
                                        </td>
                                        <td style="width: 350px;">
                                            <div id="camera_results"></div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class ="col-md-6">
                        &nbsp;
                    </div>
                    <div class="col-md-6">
                        <button type="button" class="btn btn-primary pull-right" id="update">Update</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function(){
    $('#btn-detect-webcam').on('click', function() { 
        Webcam.set({
            width: 320,
            height: 240,
            image_format: 'jpeg',
            jpeg_quality: 90
        });
        
        Webcam.attach('#my_camera');
        $('#camera-container').css('display', 'block');
    });

    $('#btn-applicant-pic').on('click', function() { 
        // take snapshot and get image data
        Webcam.snap( function(data_uri){
            var raw_image_data = data_uri.replace(/^data\:image\/\w+\;base64\,/, '');
            document.getElementById('applicant_picture').value = raw_image_data;
            
            document.getElementById('camera_results').innerHTML = 
                '<img src="'+data_uri+'"/>' + '<h2>Here is your large image:</h2>';
        });
    });

    $('#update').on('click',function(){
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