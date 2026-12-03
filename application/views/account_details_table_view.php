<table id="list_table" class="table table-content table-striped table-bordered table-hover">
    <thead>
        <tr>
            <th class="text-center">Account No.</th>
            <th class="text-center">Customer Name</th>
            <th class="text-center">Ref. No.</th>
            <th class="text-center">Address</th>
            <th class="text-center">Meter No</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr class="pointer customer" data-viewall="" data-mode="<?php echo $mode;?>" data-id="<?php echo $row['id'];?>" data-referenceno="<?php echo $row['acct_no'];?>" data-customer="<?php echo $row['applicant'];?>" data-accountno="<?php echo $row['account_no'];?>" data-meterno="<?php echo $row['mtr_no'];?>" data-address="<?php echo $row['address'];?>" data-zone="<?php echo $row['zone_id'];?>" data-book="<?php echo $row['book_id'];?>" data-senior="<?php echo $row['is_senior_citizen'];?>" data-pwd="<?php echo $row['is_pwd'];?>">
            <td class="text-center"><?php echo $row['account_no'];?></td>
            <td><?php echo $row['applicant'];?></td>
            <td class="text-center"><?php echo $row['acct_no'];?></td>
            <td class="text-center"><?php echo $row['address'];?></td>
            <td class="text-center"><?php echo $row['mtr_no'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>

<script>
$(document).ready(function(){
    $('#list_table').DataTable({keys:true,"bPaginate": false});

    $("#list_table td:first").focus();
});
</script>