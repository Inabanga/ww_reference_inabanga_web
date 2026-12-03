<div role="tabpanel" data-example-id="togglable-tabs" style="padding-left: 0px;">
    <ul id="myTab" class="nav nav-tabs bar_tabs" role="tablist" style="padding-left: 0px;">
        <li role="presentation" class="active" style="margin-left: 0px;">
            <a href="#tab_pending" role="tab" id="pending-tab" data-toggle="tab" aria-expanded="false" style="color:orange;font-weight:bold;">PENDING</a>
        </li>
        <li role="presentation">
            <a href="#tab_inspected" role="tab" id="inspected-tab" data-toggle="tab" aria-expanded="false" style="color:gray;font-weight:bold;">INSPECTED</a>
        </li>
        <li role="presentation">
            <a href="#tab_approved" role="tab" id="approved-tab" data-toggle="tab" aria-expanded="false" style="color:blue;font-weight:bold;">APPROVED</a>
        </li>
        <li role="presentation">
            <a href="#tab_installed" role="tab" id="installed-tab" data-toggle="tab" aria-expanded="false" style="color:green;font-weight:bold;">INSTALLED</a>
        </li>
        <li role="presentation">
            <a href="#tab_rejected" role="tab" id="rejected-tab" data-toggle="tab" aria-expanded="false" style="color:black;font-weight:bold;">REJECTED</a>
        </li>
        <li role="presentation">
            <a href="#tab_expired" role="tab" id="expired-tab" data-toggle="tab" aria-expanded="false" style="color:red;font-weight:bold;">EXPIRED</a>
        </li>
        <li role="presentation">
            <a href="#tab_activated" role="tab" id="activated-tab" data-toggle="tab" aria-expanded="false" style="color:violet;font-weight:bold;">ACTIVATED</a>
        </li>
    </ul>

    <div id="myTabContent" class="tab-content">
        <div role="tabpanel" class="tab-pane fade active in" id="tab_pending" aria-labelledby="profile-tab">
            <table id="datatable" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                         <th class="text-center">Applicant Number </th>
                         <th class="text-center">Applicant Name </th>
                         <th class="text-center">Account No </th>
                         <th class="text-center">Reference No </th>
                         <th class="text-center">Address </th>
                         <th class="text-center">Contact No. </th>
                         <th class="text-center">Senior Citizen? </th>
                         <th class="text-center">PWD? </th>
                         <th class="text-center">Application Date </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list)){
                            foreach($list as $row){
                                if($row['status'] == 'PENDING'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['app_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td class="text-center"><?php echo $row['acct_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td class="text-center"><?php echo $row['is_senior_citizen'];?></td>
                        <td class="text-center"><?php echo $row['is_pwd'];?></td>
                        <td class="text-center"><?php if(!empty($row['application_date'])){ echo date('m/d/Y',strtotime($row['application_date'])); }?></td>
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_inspected" aria-labelledby="profile-tab">
            <table id="datatable1" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                         <th class="text-center">Applicant Number </th>
                         <th class="text-center">Applicant Name </th>
                         <th class="text-center">Account No </th>
                         <th class="text-center">Reference No </th>
                         <th class="text-center">Address </th>
                         <th class="text-center">Contact No. </th>
                         <th class="text-center">Senior Citizen? </th>
                         <th class="text-center">PWD? </th>
                         <th class="text-center">Inspection Date </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list_inspection)){
                            foreach($list_inspection as $row){
                                if($row['status'] == 'INSPECTED'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['app_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td class="text-center"><?php echo $row['acct_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td class="text-center"><?php echo $row['is_senior_citizen'];?></td>
                        <td class="text-center"><?php echo $row['is_pwd'];?></td>
                        <td class="text-center"><?php if(!empty($row['insp_date'])){ echo date('m/d/Y',strtotime($row['insp_date'])); }?></td>
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_approved" aria-labelledby="profile-tab">
            <table id="datatable2" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">Applicant Number </th>
                        <th class="text-center">Applicant Name </th>
                        <th class="text-center">Account No </th>
                        <th class="text-center">Reference No </th>
                        <th class="text-center">Address </th>
                        <th class="text-center">Contact No. </th>
                        <th class="text-center">Senior Citizen? </th>
                        <th class="text-center">PWD? </th>
                        <th class="text-center">Approved Date </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list_approved)){
                            foreach($list_approved as $row){
                                if($row['status'] == 'APPROVED'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['app_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td class="text-center"><?php echo $row['acct_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td class="text-center"><?php echo $row['is_senior_citizen'];?></td>
                        <td class="text-center"><?php echo $row['is_pwd'];?></td>
                        <td class="text-center"><?php if(!empty($row['approved_date'])){ echo date('m/d/Y',strtotime($row['approved_date'])); }?></td>
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_installed" aria-labelledby="profile-tab">
            <table id="datatable3" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">Applicant Number </th>
                        <th class="text-center">Applicant Name </th>
                        <th class="text-center">Account No </th>
                        <th class="text-center">Reference No </th>
                        <th class="text-center">Address </th>
                        <th class="text-center">Contact No. </th>
                        <th class="text-center">Senior Citizen? </th>
                        <th class="text-center">PWD? </th>
                        <th class="text-center">Approved Date </th>
                        <th class="text-center">Installation Date </th>
                        <th class="text-center">Activation Date </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list_installed)){
                            foreach($list_installed as $row){
                                if($row['status'] == 'INSTALLED'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['app_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td class="text-center"><?php echo $row['acct_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td class="text-center"><?php echo $row['is_senior_citizen'];?></td>
                        <td class="text-center"><?php echo $row['is_pwd'];?></td>
                        <td class="text-center"><?php if(!empty($row['approved_date'])){ echo date('m/d/Y',strtotime($row['approved_date'])); }?></td>
                        <td class="text-center"><?php if(!empty($row['inst_date'])){ echo date('m/d/Y',strtotime($row['inst_date'])); }?></td>
                        <td class="text-center"><?php if(!empty($row['activation_date'])){ echo date('m/d/Y',strtotime($row['activation_date'])); }?></td>
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_rejected" aria-labelledby="profile-tab">
            <table id="datatable4" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">Applicant Number </th>
                        <th class="text-center">Applicant Name </th>
                        <th class="text-center">Account No </th>
                        <th class="text-center">Reference No </th>
                        <th class="text-center">Address </th>
                        <th class="text-center">Contact No. </th>
                        <th class="text-center">Senior Citizen? </th>
                        <th class="text-center">PWD? </th>
                        <!-- <th class="text-center">Approved Date </th> -->
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list)){
                            foreach($list as $row){
                                if($row['status'] == 'REJECTED'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['app_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td class="text-center"><?php echo $row['acct_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td class="text-center"><?php echo $row['is_senior_citizen'];?></td>
                        <td class="text-center"><?php echo $row['is_pwd'];?></td>
                        <!-- <td class="text-center"><?php if(!empty($row['approved_date'])){ echo date('m/d/Y',strtotime($row['approved_date'])); }?></td> -->
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_expired" aria-labelledby="profile-tab">
            <table id="datatable5" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">Applicant Number </th>
                        <th class="text-center">Applicant Name </th>
                        <th class="text-center">Account No </th>
                        <th class="text-center">Reference No </th>
                        <th class="text-center">Address </th>
                        <th class="text-center">Contact No. </th>
                        <th class="text-center">Senior Citizen? </th>
                        <th class="text-center">PWD? </th>
                        <th class="text-center">Approved Date </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list_expired)){
                            foreach($list_expired as $row){
                                if($row['status'] == 'EXPIRED'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['app_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td class="text-center"><?php echo $row['acct_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td class="text-center"><?php echo $row['is_senior_citizen'];?></td>
                        <td class="text-center"><?php echo $row['is_pwd'];?></td>
                        <td class="text-center"><?php if(!empty($row['expiry_date'])){ echo date('m/d/Y',strtotime($row['expiry_date'])); }?></td>
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>

        <div role="tabpanel" class="tab-pane fade" id="tab_activated" aria-labelledby="profile-tab">
            <table id="datatable6" class="table table-striped" style="width:100%;">
                <thead>
                    <tr>
                        <th class="text-center">Applicant Number </th>
                        <th class="text-center">Applicant Name </th>
                        <th class="text-center">Account No </th>
                        <th class="text-center">Reference No </th>
                        <th class="text-center">Address </th>
                        <th class="text-center">Contact No. </th>
                        <th class="text-center">Senior Citizen? </th>
                        <th class="text-center">PWD? </th>
                        <th class="text-center">Activation Date </th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(!empty($list_activation)){
                            foreach($list_activation as $row){
                                if($row['status'] == 'ACTIVE'){
                    ?>
                    <tr>
                        <td class="text-center"><?php echo $row['app_no'];?></td>
                        <td><?php echo $row['applicant'];?></td>
                        <td class="text-center"><?php echo $row['account_no'];?></td>
                        <td class="text-center"><?php echo $row['acct_no'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['contact_no'];?></td>
                        <td class="text-center"><?php echo $row['is_senior_citizen'];?></td>
                        <td class="text-center"><?php echo $row['is_pwd'];?></td>
                        <td class="text-center"><?php if(!empty($row['activation_date'])){ echo date('m/d/Y',strtotime($row['activation_date'])); }?></td>
                    </tr>
                    <?php
                                }
                            }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function(){
    $('#datatable').DataTable({keys:true,"order":[[0,'desc']]});
    $('#datatable1').DataTable({keys:true,"order":[[0,'desc']]});
    $('#datatable2').DataTable({keys:true,"order":[[0,'desc']]});
    $('#datatable3').DataTable({keys:true,"order":[[0,'desc']]});
    $('#datatable4').DataTable({keys:true,"order":[[0,'desc']]});
    $('#datatable5').DataTable({keys:true,"order":[[0,'desc']]});
    $('#datatable6').DataTable({keys:true,"order":[[0,'desc']]});
});
</script>