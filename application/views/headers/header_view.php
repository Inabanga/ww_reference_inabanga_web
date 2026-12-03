<!DOCTYPE html>
<html lang="en">

<head>
    <title><?php echo $title; ?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <link href="<?php echo site_url('css/bootstrap.min.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('fonts/css/font-awesome.min.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('css/animate.min.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('css/custom.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('css/icheck/flat/green.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('css/floatexamples.css');?>" rel="stylesheet" type="text/css" />
    <!-- select2 -->
    <!-- <link href="<?php echo site_url('css/select/select2.min.css');?>" rel="stylesheet"> -->
    <link href="<?php echo site_url('select2/select2.css');?>" rel="stylesheet">
    <!-- switchery -->
    <link rel="stylesheet" href="<?php echo site_url('css/switchery/switchery.min.css');?>" />
    <link href="<?php echo site_url('js/datatables/jquery.dataTables.min.css');?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo site_url('js/datatables/buttons.bootstrap.min.css');?>" rel="stylesheet" type="text/css" />
    <link href="<?php echo site_url('js/datatables/fixedHeader.bootstrap.min.css');?>" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo site_url('js/datatables/responsive.bootstrap.min.css');?>" rel="stylesheet"
        type="text/css" />
    <link href="<?php echo site_url('js/datatables/scroller.bootstrap.min.css');?>" rel="stylesheet" type="text/css" />


    <link rel="stylesheet" href="<?php echo site_url('chosen/docsupport/prism.css');?>">
    <link rel="stylesheet" href="<?php echo site_url('chosen/chosen.css');?>">
    <link href="<?php echo site_url('fancybox/jquery.fancybox-1.3.4.css');?>" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo site_url('impromptu/jquery-impromptu.css');?>">
    <link href="<?php echo site_url('less/style.css');?>" rel="stylesheet">
    <link href="<?php echo site_url('datepicker/css/datepicker.css');?>" rel="stylesheet" type="text/css" />
    <!-- <link rel="stylesheet" href="<?php echo site_url('countdownTimer/jquery.countdownTimer.css');?>"> -->


    <script src="<?php echo site_url('js/jquery.min.js');?>"></script>
    <script src="<?php echo site_url('js/nprogress.js');?>"></script>
    <script src="<?php echo site_url('js/bootstrap.min.js');?>"></script>

    <!-- gauge js -->
    <script type="text/javascript" src="<?php echo site_url('js/gauge/gauge.min.js');?>"></script>
    <!-- bootstrap progress js -->
    <script src="<?php echo site_url('js/progressbar/bootstrap-progressbar.min.js');?>"></script>
    <script src="<?php echo site_url('js/nicescroll/jquery.nicescroll.min.js');?>"></script>
    <!-- icheck -->
    <script src="<?php echo site_url('js/icheck/icheck.min.js');?>"></script>
    <!-- switchery -->
    <script src="<?php echo site_url('js/switchery/switchery.min.js');?>"></script>
    <!-- daterangepicker -->
    <script type="text/javascript" src="<?php echo site_url('js/moment/moment.min.js');?>"></script>
    <script type="text/javascript" src="<?php echo site_url('js/datepicker/daterangepicker.js');?>"></script>
    <!-- chart js -->
    <script src="<?php echo site_url('js/chartjs/chart.min.js');?>"></script>

    <script src="<?php echo site_url('js/custom.js');?>"></script>

    <!-- moris js -->
    <script src="<?php echo site_url('js/moris/raphael-min.js');?>"></script>
    <script src="<?php echo site_url('js/moris/morris.min.js');?>"></script>

    <!-- select2 -->
    <!-- <script src="<?php echo site_url('js/select/select2.full.js');?>"></script>-->
    <script type="text/javascript" src="<?php echo site_url('select2/select2.min.js');?>"></script>


    <script src="<?php echo site_url('js/datatables/jquery.dataTables.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/dataTables.bootstrap.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/dataTables.buttons.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/buttons.bootstrap.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/jszip.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/pdfmake.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/vfs_fonts.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/buttons.html5.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/buttons.print.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/dataTables.fixedHeader.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/dataTables.keyTable.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/dataTables.responsive.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/responsive.bootstrap.min.js');?>"></script>
    <script src="<?php echo site_url('js/datatables/dataTables.scroller.min.js');?>"></script>
    <!-- dropzone -->
    <script src="<?php echo site_url('js/dropzone/dropzone.js');?>"></script>
    <!-- pace -->
    <script src="<?php echo site_url('js/pace/pace.min.js');?>"></script>

    <script src="<?php echo site_url('js/skycons/skycons.min.js');?>"></script>
    <script type="text/javascript" src="<?php echo site_url('js/wizard/jquery.smartWizard.js');?>"></script>



    <!--<script src="<?php echo site_url('typeahead/dist/typeahead.bundle.min.js');?>"></script>					
		<script type="text/javascript" src="<?php echo site_url('chosen/chosen.jquery.js');?>"></script>
		<script type="text/javascript" src="<?php echo site_url('chosen/docsupport/prism.js');?>"></script>
		<script type="text/javascript" src="<?php echo site_url('sieve/jquery.sieve.min.js');?>"></script>
		<script type="text/javascript" src="<?php echo site_url('sieve/nells.js');?>"></script>-->
    <!--<script src="<?php echo site_url('impromptu/jquery-impromptu.js'); ?>"></script>-->
    <script type="text/javascript" src="<?php echo site_url('fancybox/jquery.fancybox-1.3.4.pack.js');?>"></script>
    <script src="<?php echo site_url('bootstrap/js/masonry.pkgd.js');?>"></script>
    <script src="<?php echo site_url('js/jquery.jeditable.js');?>"></script>
    <script src="<?php echo site_url('js/jquery.jeditable.datepicker.js');?>"></script>
    <script src="<?php echo site_url('bootstrap/js/custom_made.js');?>"></script>
    <script src="<?php echo site_url('datepicker/js/bootstrap-datepicker.js');?>"></script>
    <script type="text/javascript" src="<?php echo site_url('webcam/webcam.min.js'); ?>"></script>
    <script src="<?php echo site_url('js/drag-arrange.js');?>"></script>
</head>