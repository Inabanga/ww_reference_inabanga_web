<?php 
	$this->load->view('headers/header_view');
?>

<body class="nav-md">
    <div class="container body">
        <div class="main_container">
            <div class="col-md-3 left_col">
                <div class="left_col scroll-view">

                    <div class="navbar nav_title" style="border: 0;">
                        <a href="<?php echo site_url('index.php/home');?>" class="site_title pointer"> <span>WATER
                                DISTRICT</span></a>
                    </div>

                    <div class="clearfix"></div>

                    <!-- menu prile quick info -->
                    <div class="profile">
                        <div class="profile_pic">
                            <img src="<?php echo site_url('images/users.png');?>" alt="..."
                                class="img-circle profile_img" style="width:76px;height:54px;">
                        </div>
                        <div class="profile_info">
                            <span>Welcome,</span>
                            <h2><?php echo $fullname;?></h2>
                        </div>
                    </div>
                    <!-- /menu prile quick info -->

                    <br />

                    <!-- sidebar menu -->
                    <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">

                        <div class="menu_section">
                            <h3>General</h3>
                            <ul class="nav side-menu">
                                <li><a><i class="fa fa-gears"></i> General Settings <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/classification_setup');?>">Classification
                                                Setup</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/project_setup');?>">Zone Group
                                                Setup</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/meter_brand_setup');?>">Meter
                                                Brand Setup</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/water_rate_setup');?>">Water
                                                Rate Setup</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/connection_fee_setup');?>">Connection
                                                Fee Setup</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/penalty_setup');?>">Penalty
                                                Setup</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/discount_setup');?>">Discount
                                                Setup</a></li>
                                    </ul>
                                </li>

                                <li><a><i class="fa fa-wrench"></i> Admin Settings <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/change_name');?>">Change
                                                Name/Address</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/change_zone');?>">Change
                                                Zone/Book</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/change_rate');?>">Change
                                                Rate/Classification</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/change_meter');?>">Change
                                                Meter No/Meter Brand</a></li>
                                    </ul>
                                </li>

                                <li><a><i class="fa fa-university"></i> Water Application <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/application_installation_setup');?>">Application
                                                Form</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/applicants_list');?>">Application
                                                Process</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/applicant_list');?>">Consumer
                                                List</a></li>

                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/for_disconnection_list');?>">Disconnection
                                                Notice</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/penalty_list');?>">Meter
                                                Penalty List</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/disconnected_list');?>">Meter
                                                Disconnected List</a></li>
                                    </ul>
                                </li>


                                <li><a><i class="fa fa-tint"></i> Water Reading <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/initial_reading');?>">Initial
                                                Reading</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/sequence_setup');?>">Consumer
                                                Sequence</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/schedule_setup');?>">Reading
                                                Schedule</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/proplist');?>">Generate
                                                Billing Statement</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/downloaded_list');?>">Syncronized
                                                Billing Statement</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/billing_list');?>">Downloaded
                                                Meter Reading</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/unread_billing_list');?>">Unread
                                                Meters
                                            </a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/adjustment_list');?>">Adjustment
                                                List</a></li>
                                    </ul>
                                </li>


                                <li><a><i class="fa fa-rss"></i>Upload Payment<span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer" href="<?php echo site_url('index.php/etrack');?>">Upload
                                                Payment</a></li>
                                    </ul>
                                </li>

                                <!-- <li><a><i class="fa fa-rss"></i>Payment & Collection<span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer" href="<?php echo site_url('index.php/home/create_payment');?>">Payment</a></li>
                                        <li><a class="pointer" href="<?php echo site_url('index.php/home/payment_list');?>">Transaction List</a></li>
                                    </ul>
                                </li> -->


                                <li><a><i class="fa fa-money"></i> Billing & Collection <span
                                            class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/meter_reading_form');?>">Meter
                                                Reading Report</a></li>

                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/billing_prooflist');?>">Billing
                                                Proof List</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/monthly_billing');?>">Monthly
                                                Billing Summary</a></li>

                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/collection_report');?>">Meter
                                                Collection Report</a></li>

                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/monthly_transaction_summary');?>">Monthly
                                                Payment Summary</a></li>
                                    </ul>
                                </li>

                                

                                <li><a><i class="fa fa-tasks"></i>
                                        Account Receivables<span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/aging_account_receivable_details');?>">AR
                                                Aging List</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/aging_account_receivable_summary');?>">AR
                                                Summary Report</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/delinquincy_report');?>">Delinquency
                                                List</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/delinquent_report');?>">Delinquency
                                                Report</a></li>

                                    </ul>
                                </li>

                                <li><a><i class="fa fa-tasks"></i>
                                        Other Reports<span class="fa fa-chevron-down"></span></a>
                                    <ul class="nav child_menu" style="display: none">
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/consumption_report');?>">Meter
                                                Consumption Report</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/summary_report');?>">Annual
                                                Summary Report</a></li>

                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/monthly_billing_adjustment_summary');?>">Monthly
                                                Adjustment Summary</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/service_connections');?>">Service
                                                Connection Report</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/consumption_pattern');?>">Consumption
                                                Pattern Report</a></li>
                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/ending_balance_report');?>">Ending
                                                Balance Report</a></li>

                                        <li><a class="pointer"
                                                href="<?php echo site_url('index.php/home/ledger');?>">Consumer
                                                Ledger</a></li>
                                    </ul>
                                </li>




                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/dashboard');?>"><i class="fa fa-bar-chart"></i> Dashboard</a></li>
		                		<li><a class="pointer" href="<?php echo site_url('index.php/home/application_form');?>"><i class="fa fa-file-text"></i>Application Form</a></li>
								 -->







                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/brgy_setup');?>">Barangay Setup</a></li> -->

                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/book_setup');?>">Book Setup</a></li> -->






                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/staggard_setup');?>">Staggard Setup</a></li>
		                  				<li><a class="pointer" href="<?php echo site_url('index.php/home/payment_account_setup');?>">Payment Account Setup</a></li> -->

                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/orno_setup');?>">OR No Setup</a></li> -->
                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/paymentsched_setup');?>">Payment Trans Date Setup</a></li> -->

                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/transaction_entries_form');?>">Transaction Entries Form Setup</a></li> -->







                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/create_cashiering');?>"><i class="fa fa-file-text-o"></i>Cashiering</a></li> -->
                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/create_payment');?>"><i class="fa fa-money"></i>Payment</a></li> -->
                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/payment_list');?>"><i class="fa fa-rouble"></i>Transaction List</a></li> -->

                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/promissory_list');?>"><i class="fa fa-suitcase"></i>Promissory List</a></li> -->












                                <!-- <li><a><i class="fa fa-tasks"></i> Collection Reports <span class="fa fa-chevron-down"></span></a>
		                  			<ul class="nav child_menu" style="display: none">
		                				<li><a class="pointer" href="<?php echo site_url('index.php/home/daily_collectors_report');?>">Daily Collector's Report</a></li>
		                				<li><a class="pointer" href="<?php echo site_url('index.php/home/daily_collection');?>">Daily Cash Collection</a></li>
		                				<li><a class="pointer" href="<?php echo site_url('index.php/home/monthly_collection');?>">Monthly Collection Summary</a></li> -->
                                <!-- <li><a class="pointer" href="<?php echo site_url('index.php/home/mlhuillier_collection');?>">MLhuillier Collection Summary</a></li>
		                				<li><a class="pointer" href="<?php echo site_url('index.php/home/bayad_center_collection');?>">CIS Bayad Center Collection Summary</a></li> -->
                                <!-- </ul>
		                  		</li> -->


                            </ul>
                        </div>
                    </div>
                    <!-- /sidebar menu -->


                </div>
            </div>

            <!-- top navigation -->
            <div class="top_nav">
                <div class="nav_menu">
                    <nav class="" role="navigation">
                        <div class="nav toggle">
                            <a id="menu_toggle" class="pointer"><i class="fa fa-bars"></i></a>
                        </div>

                        <ul class="nav navbar-nav navbar-right">
                            <li class="">
                                <a href="javascript:;" class="user-profile dropdown-toggle pointer"
                                    data-toggle="dropdown" aria-expanded="false">
                                    <img src="<?php echo site_url('images/users.png');?>"
                                        alt=""><?php echo $fullname; ?>
                                    <span class=" fa fa-angle-down"></span>
                                </a>
                                <ul class="dropdown-menu dropdown-usermenu animated fadeInDown pull-right">
                                    <li><a class="pointer"
                                            href="<?php echo site_url('index.php/home/restriction');?>">User
                                            Restriction</a></li>
                                    <li><a class="pointer"
                                            href="<?php echo site_url('index.php/home/user_setup');?>">User Account
                                            Setup</a></li>
                                    <li><a class="pointer"
                                            href="<?php echo site_url('index.php/home/signatoryprint_setup');?>">Print
                                            Signatory Setup</a></li>
                                    <li><a class="pointer"
                                            href="<?php echo site_url('index.php/home/change_password');?>">Change
                                            Password</a></li>
                                    <li><a class="pointer" href="<?php echo site_url('index.php/home/logout');?>">Log
                                            Out</a></li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
            <!-- /top navigation -->

            <!-- page content -->
            <div class="right_col page_content" role="main" style="background:#FFFFFF;">
                <div class="">
                    <div class="page-title">
                        <div class="title_left">
                            <h3><?php echo $title;?></h3>
                        </div>

                        <div class="title_right">
                            <div class="col-md-5 col-sm-5 col-xs-12 form-group pull-right top_search">
                                <div class="input-group">

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="clearfix"></div>

                    <?php if($title == 'Home'){ ?>
                    <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div style="height:1000px;">

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>




            <script type="text/javascript">
            $(document).ready(function() {
                $('#receive_payment_list').on('click', function() {
                    window.location.href = "";
                });

                $('#income_report').on('click', function() {
                    window.location.href = "";
                });

                $('#item_setup').on('click', function() {
                    window.location.href = "";
                });

                $('#po').on('click', function() {
                    window.location.href = "";
                });

                $('#restriction_setup').on('click', function() {
                    window.location.href = "";
                });

                $('#po_list').on('click', function() {
                    window.location.href = "";
                });

                $('#employee_setup').on('click', function() {
                    window.location.href = "";
                });

                $('#user_setup').on('click', function() {
                    window.location.href = "";
                });

                $('.changepassword').on('click', function() {
                    window.location.href = "";
                });

                $('#subsidiary_setup').on('click', function() {
                    window.location.href = "";
                });

                $('#subsidiary_ledger').on('click', function() {
                    window.location.href = "";
                });

                $('#journal_list_view').on('click', function() {
                    window.location.href = "";
                });
            });
            </script>