<?php echo $this->load->view('home_view'); ?>

<div class="form-group">
    <?php if ( !is_null($this->session->flashdata('upload_payment_msg')) ) { ?>
    <div style="font-weight: bold; font-style: italic; color: green;">
        <?php echo $this->session->flashdata('upload_payment_msg'); ?>
    </div>
    <?php } ?>
    <?php if ( !is_null($this->session->flashdata('upload_payment_err_msg')) ) { ?>
    <div style="font-weight: bold; font-style: italic; color: #ff0000;">
        <?php echo $this->session->flashdata('upload_payment_err_msg'); ?>
    </div>
    <?php } ?>
</div>

<form id="frm-upload-deduction-xls" action="<?php echo base_url(); ?>index.php/etrack/do_upload_payment" method="post"
    class="form-horizontal form-label-left" enctype="multipart/form-data">
    <table class="table">
        <tbody>
            <tr>
                <td style="width: 100px;"><strong>File: </strong></td>
                <td>
                    <input type="file" name="payment" />
                </td>
            </tr>
        </tbody>
    </table>
    <div>
        <button type="submit" id="save" class="btn btn-round btn-success"> Upload </button>&nbsp;
    </div>
</form>