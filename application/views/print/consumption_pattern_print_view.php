<!doctype html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<link rel="stylesheet" href="<?php echo site_url('bootstrap/css/bootstrap.css');?>">
	<link rel="stylesheet" href="<?php echo site_url('css/print.css');?>">

	<script type="text/javascript" src="<?php echo site_url('bootstrap/js/jquery.js'); ?>"></script>
</head>
<title>Print - Consumption Pattern</title>
<body>

	<div class="container" style="width:1500px;">
		<div class="wrapper">
			<div class="print_head" style="top: 0px;width:100%;" align="center">
				<!-- <div><img src="<?php echo base_url('images/carcar-water-district2.png');?>" style="width:100px;height:100px;"></div> -->
				<div class="p_content">
					<div class="p_header" style=" font-size: 15px;"><?php echo $header['title']; ?></div>
					<div class="p_header" style=" font-size: 15px;">INABANGA BOHOL</div>
					<div class="p_header" style=" font-size: 15px;"><?php echo $title;?></div>
					<div class="p_header" style=" font-size: 15px;"><?php echo date('F d, Y'); ?></div>
				</div>
				<!-- <div class="p_content" style="float:right;">
					<table style="width:100%;margin-top:2em;">
						<tbody>
							<tr>
								<th class="col-2">&nbsp;</th>
								<th colspan="2" class="border text-center"><?php echo $title;?></th>
							</tr>
						</tbody>
					</table>
				</div> -->
			</div> 
			<div class="table_content">	
				<table style="width:100%;margin-top:5em;" class="item-table">
					<thead class="tb_padding">
						<tr class="border_top">
							<th class="text-center border_bottom" style="width:20%;">Classification</th>
							<td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">Total</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">0-10</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">11-20</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">21-30</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">31-40</th>
                            <td style="width:1%"></td>
                            <th class="text-center border_bottom" style="width:10%;">41-up</th>
						</tr>
					</thead>
					<tbody>
						<?php
					        $total_connections = 0;
					        $total_connections010 = 0;
					        $total_connections1120 = 0;
					        $total_connections2130 = 0;
					        $total_connections3140 = 0;
					        $total_connections41up = 0;

					        $total_consumption = 0;
					        $total_consumption010 = 0;
					        $total_consumption1120 = 0;
					        $total_consumption2130 = 0;
					        $total_consumption3140 = 0;
					        $total_consumption41up = 0;

					        $total_billing = 0;
					        $total_billing010 = 0;
					        $total_billing1120 = 0;
					        $total_billing2130 = 0;
					        $total_billing3140 = 0;
					        $total_billing41up = 0;

					        $total_avgconsumption = 0;
					        $total_avgconsumption010 = 0;
					        $total_avgconsumption1120 = 0;
					        $total_avgconsumption2130 = 0;
					        $total_avgconsumption3140 = 0;
					        $total_avgconsumption41up = 0;
					        if(!empty($content)){
					            foreach($content as $key=>$row){
					    ?>
					    <tr>
					        <td colspan="13"><strong><?php echo strtoupper($row['classification_name']);?></strong></td>
					    </tr>
					    <?php
					                if(!empty($content)){
					                    foreach($content as $rw){
					                        if($row['id'] == $rw['id']){
					                            $total_connections += $row['connections'];
					                            $total_connections010 += $row['connections0-10'];
					                            $total_connections1120 += $row['connections11-20'];
					                            $total_connections2130 += $row['connections21-30'];
					                            $total_connections3140 += $row['connections31-40'];
					                            $total_connections41up += $row['connections41-up'];

					                            $total_consumption += $row['consumption'];
					                            $total_consumption010 += $row['consumption0-10'];
					                            $total_consumption1120 += $row['consumption11-20'];
					                            $total_consumption2130 += $row['consumption21-30'];
					                            $total_consumption3140 += $row['consumption31-40'];
					                            $total_consumption41up += $row['consumption41-up'];

					                            $total_billing += $row['billing'];
					                            $total_billing010 += $row['billing0-10'];
					                            $total_billing1120 += $row['billing11-20'];
					                            $total_billing2130 += $row['billing21-30'];
					                            $total_billing3140 += $row['billing31-40'];
					                            $total_billing41up += $row['billing41-up'];

					                            $total_avgconsumption += $row['average_consumption'];
					                            $total_avgconsumption010 += $row['average_consumption0-10'];
					                            $total_avgconsumption1120 += $row['average_consumption11-20'];
					                            $total_avgconsumption2130 += $row['average_consumption21-30'];
					                            $total_avgconsumption3140 += $row['average_consumption31-40'];
					                            $total_avgconsumption41up += $row['average_consumption41-up'];
					    ?>
					    <tr>
					        <td style="width:20%;">No. of Connections</td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['connections'],0);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['connections0-10'],0);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['connections11-20'],0);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['connections21-30'],0);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['connections31-40'],0);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['connections41-up'],0);?></td>
					    </tr>
					    <tr>
					        <td style="width:20%;">Total Consumption (cu.m.)</td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['consumption'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['consumption0-10'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['consumption11-20'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['consumption21-30'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['consumption31-40'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['consumption41-up'],2);?></td>
					    </tr>
					    <tr>
					        <td style="width:20%;">Total Billings (P)</td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['billing'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['billing0-10'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['billing11-20'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['billing21-30'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['billing31-40'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['billing41-up'],2);?></td>
					    </tr>
					    <tr>
					        <td style="width:20%;">Average Consumption (cu.m.)</td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['average_consumption'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['average_consumption0-10'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['average_consumption11-20'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['average_consumption21-30'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['average_consumption31-40'],2);?></td>
					        <td style="width:1%"></td>
					        <td class="text-right"><?php echo number_format($row['average_consumption41-up'],2);?></td>
					    </tr>
					    <tr>
					        <td>&nbsp;</td>
					        <td style="width:1%"></td>
					        <td>&nbsp;</td>
					        <td style="width:1%"></td>
					        <td>&nbsp;</td>
					        <td style="width:1%"></td>
					        <td>&nbsp;</td>
					        <td style="width:1%"></td>
					        <td>&nbsp;</td>
					        <td style="width:1%"></td>
					        <td>&nbsp;</td>
					        <td style="width:1%"></td>
					        <td>&nbsp;</td>
					    </tr>
					    <?php
					                        }
					                    }
					                }
					            }
					        }
					    ?>
					</tbody>
					<tfoot>
						<tr class="dash">
							<td colspan="13"><strong>TOTAL</strong></td>
						</tr>
						<tr>
				            <td style="width:20%;font-weight:bold;">No. of Connections</td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_connections,0);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_connections010,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_connections1120,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_connections2130,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_connections3140,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_connections41up,2);?></td>
				        </tr>
				        <tr>
				            <td style="width:20%;font-weight:bold;">Total Consumption (cu.m.)</td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_consumption,0);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_consumption010,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_consumption1120,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_consumption2130,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_consumption3140,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_consumption41up,2);?></td>
				        </tr>
				        <tr>
				            <td style="width:20%;font-weight:bold;">Total Billings (P)</td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_billing,0);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_billing010,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_billing1120,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_billing2130,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_billing3140,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_billing41up,2);?></td>
				        </tr>
				        <tr class="border_bottom">
				            <td style="width:20%;font-weight:bold;">Total Average Consumption (cu.m.)</td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_avgconsumption,0);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_avgconsumption010,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_avgconsumption1120,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_avgconsumption2130,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_avgconsumption3140,2);?></td>
				            <td style="width:1%"></td>
				            <td class="text-right" style="font-weight:bold;"><?php echo number_format($total_avgconsumption41up,2);?></td>
				        </tr>
					</tfoot>
				</table><br>

				<table style="width: 100%;">
					<tr>
						<td style="font-size: 15px; width: 30%;">Prepared by: </td>
						<td style="width: 30%;">&nbsp;</td>
						<td style="font-size: 15px; width: 30%;">Noted by: </td>
					</tr>
					<tr>
						<td class="text-center" style="font-size: 15px; font-weight: bold; width: 30%; padding-top: 50px;"><u><?php echo (!empty($prepared_by))? '_____'.$prepared_by['user_fullname'].'_____': '_________________________';?></u></td>
						<td style="width: 30%;">&nbsp;</td>
						<td class="text-center" style="font-size: 15px; font-weight: bold; width: 30%; padding-top: 50px;"><u><?php echo (!empty($noted_by))? '__________'.$noted_by['user_fullname'].'__________': '________________________________________';?></u></td>
					</tr>
					<tr>
						<td class="text-center" style="font-size: 15px; width: 30%;">Util./Cust. Svc. Asst.. C</td>
						<td style="width: 30%;">&nbsp;</td>
						<td class="text-center" style="font-size: 15px;width: 30%;">Division Manager C - Commercial Division</td>
					</tr>
					<tr>
						<td style="width: 30%;">&nbsp;</td>
						<td class="text-center" style="font-size: 15px; font-weight: bold; width: 30%; padding-top: 50px;"><u>______________________________</u></td>
						<td style="width: 30%;">&nbsp;</td>
					</tr>
					<tr>
						<td style="width: 30%;">&nbsp;</td>
						<td class="text-center" style="font-size: 15px; width: 30%;">IWWS Supervisor</td>
						<td style="width: 30%;">&nbsp;</td>
					</tr>
				</table>
			</div>
		</div>
	</div>

</body>
<script>
	$(document).ready(function(){
		window.print();
		window.close();
	});
</script>
</html>