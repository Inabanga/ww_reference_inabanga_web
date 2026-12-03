<table id="list_table" class="table table-content table-striped table-bordered">
    <thead>
        <tr>
            <th class="text-center">ZONE</th>
            <th class="text-center">ACTIVE CLIENT</th>
            <th class="text-center">DELINQUENT</th>
            <th class="text-center">DISCONNECTED</th>
            <th class="text-center">FOR DISCONNECTION</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr>
            <td><?php echo $row['project_name'].$row['book'].' - '.$row['project_location'];?></td>
            <td class="text-center"><?php echo $row['active_client'];?></td>
            <td class="text-center"><?php if(!empty($row['delinquent'])){ echo $row['delinquent']; }else{ echo '0';}?></td>
            <td class="text-center"><?php echo $row['disconnected'];?></td>
            <td class="text-center"><?php echo $row['for_disconnection'];?></td>
        </tr>
        <?php
                }
            }
        ?>
    </tbody>                            
</table>

<script>
/*$(document).ready(function(){
    $('#list_table').DataTable();
});*/
</script>