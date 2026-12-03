<table id="applicanttable" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Account Number </th>
            <th class="text-center">Reference No </th>
            <th class="text-center">Customer Name </th>
            <th class="text-center">Meter No </th>
            <th class="text-center">Water Rate </th>
            <th class="text-center">Activation Date </th>
            <th class="text-center">Excepted Penalty?</th>
            <th class="text-center">Senior Citizen?</th>
            <th class="text-center">Non-Revenue?</th>
            <th class="text-center">Discounted Usage</th>
            <th class="text-center">Status</th>
            <th class="text-center">Disconnection Status</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['account_no'];?></td>
            <td class="text-center"><?php echo $row['acct_no'];?></td>
            <td><?php echo $row['applicant'];?></td>
            <td class="text-center"><?php echo $row['mtr_no'];?></td>
            <td><?php echo $row['class_name'];?></td>
            <td class="text-center"><?php echo date('m/d/Y',strtotime($row['activation_date']));?></td>
            <td class="text-center">
                <?php $check = ($row['penalty_exception'] == 'YES')? 'checked="true"':false; ?>
                <input type="checkbox" id="except_penalty" data-id="<?php echo $row['id'];?>" <?php echo $check;?>/>
            </td>
            <td class="text-center">
                <?php $check1 = ($row['senior_citizen'] == 'YES')? 'checked="true"':false; ?>
                <input type="checkbox" id="is_senior_citizen" data-id="<?php echo $row['id'];?>" <?php echo $check1;?>/>
            </td>
            <td class="text-center">
                <?php $check2 = ($row['non_revenue'] == 'YES')? 'checked="true"':false; ?>
                <input type="checkbox" id="non_revenue" data-id="<?php echo $row['id'];?>" <?php echo $check2;?>/>
            </td>
            <td class="text-center"><?php echo $row['discount_usage'];?></td>
            <td class="text-center">
                <?php
                    if($row['status'] == 'INSPECTED'){
                ?>
                <span class="btn btn-default btn-xs btn-round">INSPECTED</span>
                <?php
                    }elseif($row['status'] == 'APPROVED'){
                ?>
                <span class="btn btn-info btn-xs btn-round">APPROVED</span>
                <?php
                    }elseif($row['status'] == 'INSTALLED'){
                ?>
                <span class="btn btn-primary btn-xs btn-round">INSTALLED</span>
                <?php
                    }elseif($row['status'] == 'ACTIVE'){
                ?>
                <span class="btn btn-success btn-xs btn-round">ACTIVE</span>
                <?php
                    }elseif($row['status'] == 'EXPIRED'){
                ?>
                <span class="btn btn-danger btn-xs btn-round">EXPIRED</span>
                <?php
                    }elseif($row['status'] == 'REJECTED'){
                ?>
                <span class="btn btn-dark btn-xs btn-round">REJECTED</span>
                <?php
                    }elseif($row['status'] == 'DISCONNECTED'){
                ?>
                <span class="btn btn-secondary btn-xs btn-round">DISCONNECTED</span>
                <?php
                    }elseif($row['status'] == 'INACTIVE'){
                ?>
                <span class="btn btn-light btn-xs btn-round">INACTIVE</span>
                <?php
                    }
                ?>
            </td>
            <td class="text-center">
                <?php
                    if($row['status'] == 'ACTIVE'){
                ?>
                <span class="btn btn-success btn-xs btn-round">ACTIVE</span>
                <?php
                    }elseif($row['status'] == 'TEMPORARY'){
                ?>
                <span class="btn btn-default btn-xs btn-round">TEMPORARY</span>
                <?php
                    }elseif($row['is_disconnected'] == 'PERMANENT'){
                ?>
                <span class="btn btn-danger btn-xs btn-round">PERMANENT</span>
                <?php
                    }
                ?>
            </td>
            <td class="text-center">
                <span id="details" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['applicant'];?>" class="btn btn-xs btn-default" title="Details"><i class="fa fa-list"></i></span>
                <span id="upload_picture" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['applicant'];?>" class="btn btn-xs btn-default" title="Upload Picture"><i class="fa fa-upload"></i></span>
                <!-- <span id="modify" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Edit Customer"><i class="fa fa-pencil"></i></span> -->
                <?php if($this->session->userdata('type_user') == '1' || $this->session->userdata('type_user') == '2'){ ?>
                <span id="update" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Edit Customer Name/Address"><i class="fa fa-pencil"></i></span>
                <?php } ?>
                <?php if($row['status'] == 'INSTALLED'){ ?>
                <span id="manual_activation" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['applicant'];?>" class="btn btn-xs btn-default" title="Manual Activation"><i class="fa fa-toggle-on"></i></span>
                <?php } ?>
                <!-- <span id="reconnect" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Reconnect"><i class="fa fa-retweet"></i></span> -->
                <span id="add" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Add Discounted Usage"><i class="fa fa-plus"></i></span>
                <span id="delete" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Delete Customer"><i class="fa fa-trash"></i></span>
                <span id="meter_reading" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Meter Reading"><i class="fa fa-tachometer"></i></span>
                <?php if($this->session->userdata('id') == '1' || $this->session->userdata('id') == '2'){ ?>
                <span id="manual_payment" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Manual Payment"><i class="fa fa-money"></i></span>
                <?php } ?>
                <?php if($this->session->userdata('type_user') == '1'){ ?>
                <span id="hard_delete" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Hard Delete"><i class="fa fa-close"></i></span>
                <span id="manual_disconnection" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Manual Disconnection"><i class="fa fa-ban"></i></span>
                <span id="reopen" data-id="<?php echo $row['id'];?>" class="btn btn-xs btn-default" title="Reopen"><i class="fa fa-unlock"></i></span>
                <?php } ?>
            </td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>

<script>
$(document).ready(function(){
    $('#applicanttable').DataTable({keys:true});

});
</script>