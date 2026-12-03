<?php echo $this->load->view('home_view');?>

<div class="row">

    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="x_panel">
            <div class="x_content">
                <div class="row">
                    <div class="col-md-4">
                    </div>

                    <div class="col-md-8" style="text-align:right;">
                        <div class="form-group inline">
                            <div class="control-label" style="text-align:left;">Year</div>
                            <input type="text" id="year" class="form-control date-picker" style="width:200px;"
                                value="<?php echo date('Y');?>">
                        </div>

                        <div class="form-group inline zone">
                            <div class="form-group inline">
                                <span id="generate" class="btn btn-round btn-primary">Generate</span>
                                <span id="filter" class="btn btn-round btn-primary">Search</span>
                                <span id="print" class="btn btn-round btn-primary">Print</span>
                                <span id="export" class="btn btn-round btn-success">Export</span>
                            </div>
                        </div>
                    </div>
                </div><br>


                <br><br>

                <div class="data_content table-responsive">
                    <table id="list_table" class="table table-content table-striped table-bordered">
                        <thead>
                            <tr>
                                <th rowspan="2" class="text-center">ZONE</th>
                                <th colspan="3" class="text-center">JANUARY</th>
                                <th colspan="3" class="text-center">FEBRUARY</th>
                                <th colspan="3" class="text-center">MARCH</th>
                                <th colspan="3" class="text-center">APRIL</th>
                                <th colspan="3" class="text-center">MAY</th>
                                <th colspan="3" class="text-center">JUNE</th>
                                <th colspan="3" class="text-center">JULY</th>
                                <th colspan="3" class="text-center">AUGUST</th>
                                <th colspan="3" class="text-center">SEPTEMBER</th>
                                <th colspan="3" class="text-center">OCTOBER</th>
                                <th colspan="3" class="text-center">NOVEMBER</th>
                                <th colspan="3" class="text-center">DECEMBER</th>
                                <th colspan="2" class="text-center">RUNNING TOTAL</th>
                            </tr>
                            <tr>
                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">CONSUMPTION</th>
                                <th class="text-center">BILLED</th>
                                <th class="text-center">COLLECTION</th>

                                <th class="text-center">TOTAL BILLED</th>
                                <th class="text-center">TOTAL COLLECTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <th class="text-right">TOTAL:</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                                <th>&nbsp;</th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


<?php $this->load->view('footers/footer_view'); ?>

<script type="text/javascript">
$(document).ready(function() {
    $('#year').on('click', function() {
        $('#year').select();
    });

    $('#year').on('keypress', function(e) {
        var code = e.keyCode || e.which;

        if (code == '13') {
            filter();
        }

    });

    $('#generate').on('click', function() {
        $post = {
            year: $('#year').val()
        };

        $.fancybox.showLoading();
        $.post('<?php echo site_url('index.php/billing/generate_summary_report');?>', $post, function(
            response) {
            $.fancybox.hideLoading();
            if ($.trim(response) == '1') {
                // alert('Report Generated!');
                filter();
            }
        });
    });

    $('#filter').on('click', function() {
        filter();
    });

    $('#print').on('click', function() {
        var bool = confirm('Are you sure you want to Print?');

        if (!bool) {
            return false;
        }

        var year = $('#year').val();

        window.open("<?php echo site_url('index.php/prints/summary_report_print')?>?year=" + year,
            "_blank");
    });

    $('#export').on('click', function() {
        var bool = confirm('Are you sure you want to Export?');

        if (!bool) {
            return false;
        }

        var year = $('#year').val();

        window.open("<?php echo site_url('index.php/billing/export_summary_report')?>?year=" + year,
            "_blank");
    });

});

function filter() {
    $.fancybox.showLoading();
    $.post('<?php echo site_url('index.php/billing/get_summary_report');?>', function(response) {
        $.fancybox.hideLoading();
        $('.data_content').html(response);
    });
}
</script>