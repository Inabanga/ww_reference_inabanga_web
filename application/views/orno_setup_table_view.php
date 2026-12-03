<table id="orno_datatable" class="table table-striped">
    <thead>
        <tr>
            <th>OR No</th>
            <th>User</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td class="text-center"><?php echo $row['or_no'];?></td>
            <td><?php echo $row['user'];?></td>
            <td class="text-center"><?php echo $row['status'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function(){
    $('#orno_datatable').DataTable({keys:true});
});
</script>