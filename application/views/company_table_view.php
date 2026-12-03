<table id="datatable" class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Company Name</th>
            <th>Nature of Business</th>
            <th>Address</th>
            <th>Contact</th>
            <th>Email</th>
            <th>TIN</th>
            <th>PhilHealth</th>
            <th>SSS</th>
            <th>HDMF</th>
            <th>Admin Signatory</th>
            <th>HR Signatory</th>
            <th>Statutory Schedule</th>
            <th>Grace Period</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(count($companys) > 0){
                foreach($companys as $row){
        ?>
        <tr>
            <td><?php echo $row['company_name']; ?></td>
            <td><?php echo $row['nature_of_business']; ?></td>
            <td><?php echo $row['address']; ?></td>
            <td><?php echo $row['contact']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['tin']; ?></td>
            <td><?php echo $row['philhealth']; ?></td>
            <td><?php echo $row['sss_no']; ?></td>
            <td><?php echo $row['hdmf']; ?></td>
            <td><?php echo $row['admin_signatory_auth_person']; ?></td>
            <td><?php echo $row['hr_signatory_auth_person']; ?></td>
            <td><?php echo $row['statutory_schedule']; ?></td>
            <td><?php echo $row['grace_period']; ?></td>
            <td><?php echo $row['status'];?></td>
            <td style="text-align:center;">
                <?php
                    if($row['status'] != 'CANCELLED'){
                ?>
                <a class="edit-link pointer" title="Edit" data-id="<?php echo $row['id'];?>" data-name="<?php echo $row['company_name'];?>" data-nature="<?php echo $row['nature_of_business'];?>" data-address="<?php echo $row['address'];?>" data-contact="<?php echo $row['contact'];?>" data-email="<?php echo $row['email'];?>" data-tin="<?php echo $row['tin'];?>" data-philhealth="<?php echo $row['philhealth'];?>" data-sss="<?php echo $row['sss_no'];?>" data-hdmf="<?php echo $row['hdmf'];?>" data-admin="<?php echo $row['admin_signatory_auth_person'];?>" data-hr="<?php echo $row['hr_signatory_auth_person'];?>" data-statutory="<?php echo $row['statutory_schedule'];?>" data-grace="<?php echo $row['grace_period'];?>"><i class="fa fa-pencil"></i></a>
                &nbsp;&nbsp;&nbsp;
                <a class="close-link pointer" title="Delete" data-id="<?php echo $row['id'];?>"><i class="fa fa-close"></i></a>
                <?php
                    }
                ?>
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
    $('#datatable').DataTable({keys:true});
});
</script>