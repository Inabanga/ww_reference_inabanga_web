<?php $this->load->view('headers/header_view'); ?>

<body style="background:#F7F7F7;">
    <div class="">
        <div id="wrapper">
            <div id="login" class="animate form">
                <!-- <div>
                    <a href="<?php //echo site_url('index.php/auto_compute');?>" target="_blank" style="font-size:10px;">Generate Penalty</a>
                </div> -->
                <section class="login_content">
                    <?php echo validation_errors(); ?>
                    <?php $attr =  array('role' => 'form');?>
                    <?php echo form_open('index.php/verifylogin',$attr); ?>
                        <h1>Login Form</h1>
                        <div>
                            <input type="text" id="username" name="username" class="form-control" placeholder="Username" required="required" style="text-align:center;" />
                        </div>
                        <div>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Password" required="required" style="text-align:center;" />
                        </div>
                        <div>
                          <button type="submit" class="btn btn-info btn-round"><span class="fa fa-lock"></span>&nbsp;Log in</button>
                        </div>
                        <?php if ( trim($message) != '' ) { ?>
                            <div style="font-weight:bold;color:red;"><?php echo $message; ?></div>
                        <?php } ?>
                    </form>
              <!-- form -->
                </section>
            <!-- content -->
            </div>
        </div>
    </div>
</body>

