<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
            </div>
            <div class="x_content">
                <section class="content invoice">
                <!-- title row -->
                  	<div class="row">
                        <div class="col-xs-12 invoice-header">
                          	<h1>
                                <i class="fa fa-globe"></i> Water Rate Details
                                <small class="pull-right">
                            </h1>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- info row -->
                    <div class="row invoice-info">
                        <div class="col-sm-4 invoice-col">
                          	Classification:
                          	<address>
                                <strong><?php echo $list_main['classification'];?></strong>
                            </address>
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                          <!-- To
                          <address>
                                          <strong>John Doe</strong>
                                          <br>795 Freedom Ave, Suite 600
                                          <br>New York, CA 94107
                                          <br>Phone: 1 (804) 123-9876
                                          <br>Email: jon@ironadmin.com
                                      </address> -->
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-4 invoice-col">
                          <b>Sizes: <?php echo $list_main['sizes'];?></b>
                          <br>
                          <b>Minimum Charge:</b> <?php echo number_format(round($list_main['minimum_charge'],2),2);?>
                          <br>
                          <b>11-20:</b> <?php echo number_format(round($list_main['commodity_charge1120'],2),2);?>
                          <br>
                          <b>21-30:</b> <?php echo number_format(round($list_main['commodity_charge2130'],2),2);?>
                          <br>
                          <b>31-40:</b> <?php echo number_format(round($list_main['commodity_charge3140'],2),2);?>
                          <br>
                          <b>41-Up:</b> <?php echo number_format(round($list_main['commodity_charge41up'],2),2);?>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->

                    <div class="ln-solid"></div>

                    <!-- Table row -->
                    <div class="row">
                        <div class="col-xs-12 table">
                          	<table class="table table-striped table-responsive">
                            	<thead>
                              		<tr>
                                		<th style="text-align:left;">CONSUMED</th>
                                		<th style="text-align:left;">COMPUTED</th>
                              		</tr>
                            	</thead>
                            	<tbody>
                              		<?php
                              			if(count($list_detail) > 0){
                              				foreach($list_detail as $row){
                              		?>
                              		<tr>
                              			<td style="text-align:left;"><?php echo $row['consumed'];?></td>
                              			<td style="text-align:left;"><?php echo $row['computed'];?></td>
                              		</tr>
                              		<?php
                              				}
                              			}
                              		?>
                            	</tbody>
                          	</table>
                        </div>
                        <!-- /.col -->
                    </div>
                    <!-- /.row -->
                </section>
            </div>
        </div>
    </div>
</div>