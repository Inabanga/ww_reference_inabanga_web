<?php $this->load->view('headers/header_view'); ?>

<body>
	<div id="panel_login" class="panel panel-primary">
		<div id="sub_panel_login">
			<h1 id="h1_login">Login</h1>
			<?php echo validation_errors(); ?>
			<form id="form_login" class="form-horizontal" method="post"  action="verifylogin">
				<div class="form-group">
					<label for="username" class="col-sm-2 control-label">Username</label>
					<div class="col-sm-10">
						<input type="text" id="username" name="username" placeholder="username" />
					</div>
				</div>
				<div class="form-group">
					<label for="password" class="col-sm-2 control-label">Password</label>
					<div class="col-sm-10">
						<input type="password" id="password" name="password" placeholder="password" />
					</div>
				</div>
				<div class="form-group">
					<div class="col-sm-offset-2 col-sm-10">
						<button type="submit" class="btn btn-primary">Login</button>
						<button type="reset" class="btn btn-primary">Reset</button>
					</div>
				</div>
			</form>
		</div>
	</div>
</body>

<?php $this->load->view('footers/footer_view'); ?>