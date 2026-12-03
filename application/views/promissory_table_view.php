<table id="list_table" class="table table-content table-striped table-bordered table-hover">
    <thead>
        <tr>
            <th class="text-center">Trans No.</th>
            <th class="text-center">Trans Date</th>
            <th class="text-center">Particulars</th>
            <th class="text-center">Trans Balance</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if(!empty($list)){
                foreach($list as $row){
        ?>
        <tr class="pointer promissory" data-id="<?php echo $row['id'];?>" data-transdate="<?php echo $row['trans_date'];?>">
            <td class="text-center"><?php echo $row['trans_no'];?></td>
            <td class="text-center"><?php echo $row['trans_date'];?></td>
            <td class="text-center"><?php echo $row['particulars'];?></td>
            <td class="text-center"><?php echo $row['trans_balance'];?></td>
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

    /*$('body').on('click','.promissory',function(){
        var term_id = $(this).attr('data-id');


        $.getJSON('<?php echo site_url('index.php/payment/get_term');?>',{term_id:term_id},function(json){
            if(json.length > 0){
                for(var i = 0; i < json.length; i++){
                    $div =  '<tr>' 
                            +'<td style="float:right;"><input type="checkbox" class="amount_paid" checked="checked" /></td>'
                            +'<td style="text-align:center;" data-id="'+json[i]['id']+'" data-transid="'+json[i]['trans_id']+'" data-transtype="'+json[i]['trans_type']+'" data-type="'+json[i]['type']+'">'+json[i]['trans_no']+'</td>'
                            +'<td style="text-align:center;">'+json[i]['trans_date']+'</td><td>'+json[i]['particulars']+'</td>'
                            +'<td style="text-align:right;" data-totaldue="'+round2Fixed(json[i]['trans_balance'] * (5/100),2)+'">'+comma(round2Fixed(json[i]['trans_balance']))+'</td>'
                            +'<td style="text-align:center;">'+json[i]['type']+'</td>'
                            +'</tr>';               
                    $('#bill_list').append($div);
                }
            }
        });

        $.fancybox.close();
    });*/
});
</script>