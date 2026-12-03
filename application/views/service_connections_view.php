<?php echo $this->load->view('home_view');?>

<div class="row">

    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_content">
                <div class="row">
                    <div class="col-md-12">
                        <!-- <div class="form-group inline">
                                <button id="print" class="btn btn-round btn-success">Print</button>
                            </div> -->

                        <div style="clear:both">&nbsp;</div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-sitemap"></i></div>
                                <div class="count total_services">0</div>
                                <h3>Total Services</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-eye"></i></div>
                                <div class="count total_active">0</div>
                                <h3>Total Active</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-dashboard"></i></div>
                                <div class="count total_metered">0</div>
                                <h3>Total Metered</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                                <div class="count total_billed">0</div>
                                <h3>Total Billed</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-times-circle"></i></div>
                                <div class="count total_unbilled">0</div>
                                <h3>Total Unbilled</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-users"></i></div>
                                <div class="count total_population">0</div>
                                <h3>Population Served</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-circle"></i></div>
                                <div class="count total_new">0</div>
                                <h3>Changes New</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-circle-o"></i></div>
                                <div class="count total_reopened">0</div>
                                <h3>Changes Reopened</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-chain-broken"></i></div>
                                <div class="count total_disconnected">0</div>
                                <h3>Changes Disconnected</h3>
                            </div>
                        </div>

                        <div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="tile-stats">
                                <div class="icon"><i class="fa fa-bar-chart"></i></div>
                                <div class="count total_arrears">0</div>
                                <h3>Customers in Arrears</h3>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function() {
    $.getJSON("<?php echo site_url('index.php/home/get_service_connections');?>", function(json) {

        $('.total_services').html(json[0]['total_services']);
        $('.total_active').html(json[0]['total_active']);
        $('.total_metered').html(json[0]['total_metered']);
        $('.total_billed').html(json[0]['total_billed']);
        $('.total_unbilled').html(json[0]['total_unbilled']);
        $('.total_population').html(json[0]['total_population_served']);
        $('.total_new').html(json[0]['total_new']);
        $('.total_reopened').html(json[0]['total_reopened']);
        $('.total_disconnected').html(json[0]['total_disconnected']);
        $('.total_arrears').html(json[0]['total_arrears']);
    });
});
</script>