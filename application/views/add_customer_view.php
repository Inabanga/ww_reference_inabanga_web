<?php echo $this->load->view('home_view');?>

  	<div class="row">
        <h1 style="font-weight:bold;font-size:14px;color:red;">Note: Please press Enter Key after inputing the Current Reading!</h1>
    	<div class="col-md-12 col-sm-12 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content" style="height:1000px;">
        			<div class="x_title">
        			</div>

                    <form id="form1" class="form-horizontal form-label-left" style="height:auto;">
                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Business Type</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="business_type" class="form-control col-md-7 col-xs-12" style="width:300px;" required>
                                            <option value="PERSON" selected="selected">PERSON</option>
                                            <option value="BUSINESS">BUSINESS</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Customer Name</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="customer_name" class="form-control col-md-7 col-xs-12" value="" placeholder="LASTNAME, FIRSTNAME" style="width:350px;"/>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Address</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="house_no" class="form-control col-md-7 col-xs-12" style="width:125px;" value="" placeholder="House No.">
                                        <input type="text" id="street_name" class="form-control col-md-7 col-xs-12" style="width:225px;" value="" placeholder="Street Name">
                                        <input type="text" id="sitio" class="form-control col-md-7 col-xs-12" style="width:350px;" value="" placeholder="Subdivision / Village / Sitio">
                                        <select id="brgy" class="form-control col-md-7 col-xs-12" style="width:350px;" required="required">
                                            <option value="0"> - Barangay - </option>
                                                <?php
                                                    if(count($brgy) > 0){
                                                        foreach($brgy as $row){
                                                ?>
                                                    <option value="<?php echo $row['brgy_code'];?>"><?php echo $row['brgy_name']; ?></option>
                                                    <!--other db-->
                                                    <!-- <option value="<?php //echo $row['SysPK_Brgy'];?>"><?php //echo $row['brgy_name']; ?></option> -->
                                                <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                        <input type="text" id="town" class="form-control col-md-7 col-xs-12" style="width:175px;" value="Inabanga" placeholder="Town" required="required">
                                        <input type="text" id="province" class="form-control col-md-7 col-xs-12" style="width:175px;" value="Bohol" placeholder="Province" required="required">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Rate</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="rate" class="select2" style="width:350px;">
                                            <option value="" data-classcode="" data-sizescode="">Select</option>
                                            <?php
                                                if(count($rate) > 0){
                                                    foreach($rate as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-classcode="<?php echo $row['classification_code'];?>" data-sizescode="<?php echo $row['sizes_code'];?>"><?php echo $row['class_name'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter Brand</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="mtr_brand" class="select2" style="width:350px;">
                                            <option value="">Select</option>
                                            <?php
                                                if(count($brand) > 0){
                                                    foreach($brand as $row){
                                            ?>
                                            <option value="<?php echo $row['id'];?>" data-brandcode="<?php echo $row['brand_code'];?>"><?php echo $row['brand_name'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Meter No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="mtr_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Zone</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <select id="zone" class="select2" style="width:350px;">
                                            <option value="" data-zone="">Select</option>
                                            <?php
                                                if(count($zone) > 0){
                                                    foreach($zone as $row){
                                            ?>
                                            <option value="<?php echo $row['project_id'];?>" data-zone="<?php echo $row['project_name'];?>" data-book="<?php echo $row['book'];?>"><?php echo $row['project_name'].$row['book']." - ".$row['project_location'];?></option>
                                            <?php
                                                    }
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Book</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="book" class="form-control col-md-7 col-xs-12" value="" style="width:350px;" disabled="disabled">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Contact No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="contact_no" class="form-control col-md-7 col-xs-12" value="" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Installation Date</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="inst_date" class="form-control col-md-7 col-xs-12" style="width:350px;" value="<?php echo date('m/d/Y');?>">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="radio" id="is_senior_citizen" name="is_sc_pwd" class="" value="" />&nbsp;Is Senior Citizen?
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Senior Citizen Expiry</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="senior_citizen_expiry" class="form-control col-md-7 col-xs-12" style="width:350px;" value="" readonly="readonly" />
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="radio" id="is_pwd" name="is_sc_pwd" class="" value="" />&nbsp;Is PWD?
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">Sequence No.</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <input type="text" id="sequence_no" class="form-control col-md-7 col-xs-12" value="0" style="width:350px;">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="">&nbsp;</label>
                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                        <span id="save" class="btn btn-round btn-primary pointer">Save</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </form>
      			</div>
    		</div>
  		</div>
	</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
    var rate_id;
    var rate;
    $('#rate').select2();
    $('#mtr_brand').select2();
    $('#zone').select2();

    $('#zone').on('change',function(){
        var book = $('#zone option:selected').attr('data-book');
        $('#book').val(book);
    });

    $('#senior_citizen_expiry,#inst_date').daterangepicker({
        singleDatePicker: true,
        calender_style: "picker_4"
    }, function(start, end, label) {
        console.log(start.toISOString(), end.toISOString(), label);
    });

    $('#is_senior_citizen').on('click',function(){
        var is_senior_citizen = $('#is_senior_citizen').is(':checked');

        if(is_senior_citizen == true){
            $('#senior_citizen_expiry').removeAttr('readonly');
        }else{
            $('#senior_citizen_expiry').attr('readonly','readonly');
        }
    });

    $('#is_pwd').on('click',function(){
        var is_pwd = $('#is_pwd').is(':checked');

        if(is_pwd == true){
            $('#senior_citizen_expiry').attr('readonly','readonly');
        }else{
            $("#senior_citizen").removeAttr('readonly');
        }
    });

    $('#save').on('click',function(){
        var house_no = $('#house_no').val() + ' ';
        var street_name = $('#street_name').val() + ' ';
        var sitio = $('#sitio').val().trim();
        var brgy = $('#brgy option:selected').val();
        var town = $('#town').val().trim();
        var province = $('#province').val().trim();
        
        var address = house_no + street_name + $('#sitio').val() + ' ' + $('#brgy option:selected').text() + ' ' + $('#town').val() + ' ' + $('#province').val();

        /*if(brgy == 0){
            alert('Please select barangay.');
            return false;
        }*/

        /*if(sitio.length == 0){
            alert('Please complete the fields in address!');
            return false;
        }*/

        if(town.length == 0){
            alert('Please complete the fields in address');
            return false;
        }

        if(province.length == 0){
            alert('Please complete the fields in address');
            return false;
        }

        if($('#rate option:selected').attr('data-classcode') == ''){
            alert("Please select Rate!");
            return false;
        }

        if($('#zone option:selected').attr('data-zone') == ''){
            alert("Please select Zone!");
            return false;
        }

        var bool = confirm('Are you sure to Proceed?');

        if(!bool){
            return false;
        }

        $post = {
            business_type : $('#business_type').val(),
            customer_name : $('#customer_name').val(),
            house_no : $('#house_no').val(),
            street_name : $('#street_name').val(),
            sitio : $('#sitio').val(),
            brgy : $('#brgy option:selected').val(),
            town : $('#town').val(),
            province : $('#province').val(),
            addr : address,
            rate_id : $('#rate option:selected').attr('data-classcode'),
            rate :  $('#rate option:selected').attr('data-sizescode'),
            mtr_brand : $('#mtr_brand option:selected').attr('data-brandcode'),
            mtr_no : $('#mtr_no').val(),
            zone_id : $('#zone option:selected').attr('data-zone'),
            book_id: $('#zone option:selected').attr('data-book'),
            contact_no : $('#contact_no').val(),
            inst_date : $('#inst_date').val(),
            is_senior_citizen : $('#is_senior_citizen').is(':checked'),
            senior_citizen_expiry : $('#senior_citizen_expiry').val(),
            is_pwd : $('#is_pwd').is(':checked'),
            sequence_no : $('#sequence_no').val()
        }

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/application_installation_setup/add_customer');?>',$post,function(response){
            if($.trim(response) == '1'){
                $.fancybox.hideLoading();
                alert('Successfully Save');
                window.location.href = "<?php echo site_url('index.php/home/applicant_list');?>";             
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