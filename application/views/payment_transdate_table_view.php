<table id="list_table" class="table table-striped">
    <thead>
        <tr>
            <th class="text-center">Trans Date</th>
            <th class="text-center">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($list)) {
            foreach ($list as $row) { ?>
        <tr>
            <td class="text-center"><?php echo $row['trans_date']; ?></td>
            <td class="text-center">
                <span class="btn btn-default btn-xs" id="edit" data-id="<?php echo $row[
                    'id'
                ]; ?>"><i class="fa fa-edit"></i></span>
                <span class="btn btn-default btn-xs" id="delete" data-id="<?php echo $row[
                    'id'
                ]; ?>"><i class="fa fa-trash"></i></span>
            </td>
        </tr>
        <?php }
        } ?>
    </tbody>
</table>
<script type="text/javascript">
$(document).ready(function(){
    $('#list_table').DataTable();
});
</script>