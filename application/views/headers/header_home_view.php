<nav class="navbar navbar-fixed-top" style="background-color:gray;">
	<div class="container-fluid">
	    <div class="navbar-header">
		    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
		        <span class="sr-only">Toggle navigation</span>
		        <span class="icon-bar"></span>
		        <span class="icon-bar"></span>
		        <span class="icon-bar"></span>
		    </button>
	      	<a class="navbar-brand" href="<?php echo site_url('index.php/home');?>"><!-- <img src="<?php echo site_url('images/merlion-logo.png'); ?>" style="width:40px;height:40px;margin-top:-10px;" class="img-circle" /> -->&nbsp;<font style="color:white;font-weight:bold;margin-top:-15px;"><?php echo $this->config->item('company_name');?></font></a>
	    </div>		
	    <div id="navbar" class="navbar-collapse collapse">
		    <ul class="nav navbar-nav navbar-right navbarhomeheader" style="font-size:12px;font-weight:bold;">
		    	<li style="margin-top:16px;">
		        	<font style="color:#FFFFFF;font-weight:bold;"><span class="fa fa-user"></span>&nbsp;<?php echo $this->session->userdata('fullname'); ?></font>
		        </li>
		        <li class="logout" style="margin-top:0px;"><a class="pointer" href="<?php echo site_url('index.php/home/logout');?>"><span class="fa fa-lock"></span>&nbsp;Log out</a></li>
		    </ul>
	    </div>
	</div>
</nav>