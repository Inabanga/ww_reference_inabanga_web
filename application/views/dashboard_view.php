<?php echo $this->load->view('home_view');?>

<div class="row top_tiles">
	<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  	<div class="tile-stats">	
	    	<div class="count income"></div>
	    	<h3>Total Sales</h3>
	  	</div>	  	
	</div>

	<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  	<div class="tile-stats">	
	    	<div class="count expense"></div>
	    	<h3>Total Expenses</h3>
	  	</div>
	</div>

	<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  	<div class="tile-stats">	
	    	<div class="count payable"></div>
	    	<h3>Total Accounts Payable</h3>
	  	</div>	
	</div>

	<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  	<div class="tile-stats">	
	    	<div class="count receivable"></div>
	    	<h3>Total Accounts Receivable</h3>
	  	</div>	
	</div>
</div>

<div class="row top_tiles">
	<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  	<div class="tile-stats">	
	    	<div class="count total_overdue_inv"></div>
	    	<h3>Total Overdue Invoice</h3>
	  	</div>	
	</div>

	<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  	<div class="tile-stats">	
	    	<div class="count total_overdue_blls"></div>
	    	<h3>Total Overdue Bills</h3>
	  	</div>	
	</div>

	<div class="animated flipInY col-lg-3 col-md-3 col-sm-6 col-xs-12">
	  	<div class="tile-stats">	
	    	<div class="count total_net_income"></div>
	    	<h3>Total Income</h3>
	  	</div>	
	</div>
</div>

<div class="row">
	<div class="col-md-8">
		<div class="x_panel">
			<div class="x_content">
				<div class="x_title">
		    		<h3>Income and Expenses</h3>
				</div>
		  
			  	<div class="row">
			      	<div class="col-md-2" style="text-align:right;">
			        	<label>Project</label>
			      	</div>

			      	<div class="col-md-3">
			        	<select name="" id="profit_center1" style="width:100%;height:25px;">
			            	<option value="all">All</option>
			            	<?php foreach($projects as $row): ?>
			                	<option value="<?php echo $row['project_id']; ?>"><?php echo $row['project_full']; ?></option>
			            	<?php endforeach; ?>
			        	</select>
			      	</div>

			      	<div class="col-md-2" style="text-align:right;">
			        	<label>As of</label>
			      	</div>

			      	<div class="col-md-3">
			        	<input type="text" class="date_to1 date-picker" style="text-align:center;width:80%;" value="<?php echo date('m/d/Y');?>">  
			      	</div>
			      
			      	<div class="col-md-2">
			        	<button type="button" id="filter1" class="btn btn-round btn-success">Search</button>
			      	</div>
			  	</div>

		  		<canvas id="income_expenses"></canvas>
			</div>
		</div>
	</div>

	<div class="col-md-4">
		<div class="x_panel">
			<div class="x_content" style="height:500px;overflow-y:auto;">
				<div class="x_title">
		    		<h3>Overdue Invoices &amp; Bills</h3>
				</div>

				<div class="x_title">
		            <h4>Overdue Invoices</h4>
		        </div>

		        <div class="x_content overdue_invoices">
                  	
                </div>

                <div style="clear:both;height:20px;"></div>

		        <div class="x_title">
		            <h4>Overdue Bills</h4>
		        </div>

		        <div class="x_content overdue_bills">
                  	
                </div>
			</div>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-md-4 col-sm-4 col-xs-6">
		<div class="x_panel">
            <div class="x_content">
                <div class="x_title">
                    <h3>Account Balances</h3>
                </div>

                <div class="row" style="text-align:right;">
                    <div class="col-md-2">
                      <label>Project</label>
                    </div>

                    <div class="col-md-6">
                      <select name="" id="profit_center2" style="width:100%;height:25px;">
                          <option value="all">All</option>
                          <?php foreach($projects as $row): ?>
                              <option value="<?php echo $row['project_id']; ?>"><?php echo $row['project_full']; ?></option>
                          <?php endforeach; ?>
                      </select>
                    </div>
                </div>

                <div style="height:20px;"></div>

                <div class="row">
                	<div class="col-md-2" style="text-align:right;">
                      <label>As of</label>
                    </div>

                    <div class="col-md-4">
                      <input type="text" class="date_to2 date-picker" style="text-align:center;width:100%;" value="<?php echo date('m/d/Y');?>">  
                    </div>
                    
                    <div class="col-md-2">
                      <button type="button" id="filter2" class="btn btn-round btn-success">Search</button>
                    </div>
                </div>

                <div id="account_balances" style="width:100%;"></div>
            </div>
        </div>
	</div>

	<div class="col-md-8 col-sm-8 col-xs-12">
		<div class="x_panel">
            <div class="x_content">
                <div class="x_title">
                    <h3>Payable &amp; Owing</h3>
                </div>

                <!-- <div class="row">
			      	<div class="col-md-2" style="text-align:right;">
			        	<label>Project</label>
			      	</div>

			      	<div class="col-md-3">
			        	<select name="" id="profit_center3" style="width:100%;height:25px;">
			            	<option value="all">All</option>
			            	<?php foreach($projects as $row): ?>
			                	<option value="<?php echo $row['project_id']; ?>"><?php echo $row['project_full']; ?></option>
			            	<?php endforeach; ?>
			        	</select>
			      	</div>

			      	<div class="col-md-2" style="text-align:right;">
			        	<label>As of</label>
			      	</div>

			      	<div class="col-md-3">
			        	<input type="text" class="date_to3 date-picker" style="text-align:center;width:80%;" value="<?php echo date('m/d/Y');?>">  
			      	</div>
			      
			      	<div class="col-md-2">
			        	<button type="button" id="filter3" class="btn btn-round btn-success">Search</button>
			      	</div>
			  	</div> -->

                <div class="row">
                    <div class="col-md-6">
                        <div class="x_title">
                            <h5>Invoice Payable to you</h5>
                        </div>
                        <div id="payable" style="width:100%;"></div>
                    </div>

                    <div class="col-md-6">
                        <div class="x_title">
                            <h5>Bills you owe</h5>
                        </div>
                        <div id="billss" style="width:100%;"></div>
                    </div>
                </div>
            </div>
        </div>
	</div>
</div>

<!-- <div class="x_panel">
    <div class="x_content">
        <div class="x_title">
            <h3>Overdue Invoices &amp; Bills</h3>
        </div>
        <div class="x_title">
            <h5>Overdue Invoices</h5>
        </div>

        <div class="row">
            <div class="col-md-2" style="text-align:right;">
              <label>Project</label>
            </div>

            <div class="col-md-3">
              <select name="" id="profit_center4" style="width:100%;height:25px;">
                  <option value="all">All</option>
                  <?php foreach($projects as $row): ?>
                      <option value="<?php echo $row['project_id']; ?>"><?php echo $row['project_full']; ?></option>
                  <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-2" style="text-align:right;">
              <label>As of</label>
            </div>

            <div class="col-md-3">
              <input type="text" class="date_to4 date-picker" style="text-align:center;width:80%;" value="<?php echo date('m/d/Y');?>">  
            </div>
            
            <div class="col-md-2">
              <button type="button" id="filter4" class="btn btn-round btn-success">Search</button>
            </div>
        </div> 

        <div id="overdue_invoices" style="width:100%;"></div>
        <div class="x_title">
            <h5>Overdue Bills</h5>
        </div>

        <div id="overdue_bills" style="width:100%;"></div>
    </div>
</div>-->


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
	$('.date_to1').daterangepicker({
      	singleDatePicker: true,
      	calender_style: "picker_4"
  	}, function(start, end, label) {
      	console.log(start.toISOString(), end.toISOString(), label);
  	});

  	$('.date_to2').daterangepicker({
      	singleDatePicker: true,
      	calender_style: "picker_4"
  	}, function(start, end, label) {
      	console.log(start.toISOString(), end.toISOString(), label);
  	});

  	$('.date_to3').daterangepicker({
      	singleDatePicker: true,
      	calender_style: "picker_4"
  	}, function(start, end, label) {
      	console.log(start.toISOString(), end.toISOString(), label);
  	});

  	income_expense();
  
	$('#filter1').on('click',function(){
	    income_expense();    
	});

	account_balances();

	$('#filter2').on('click',function(){
	    account_balances();
	});

	$.post('<?php echo site_url('index.php/dashboard/payable');?>',function(data){
		var response = $.parseJSON(data);
		var day_data3 = response;
	    Morris.Bar({
	        element: 'payable',
	        data: day_data3,
	        hideHover: 'auto',
	        xkey: 'Due',
	        barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
	        ykeys: ['Payable'],
	        labels: ['Payable'],
	        xLabelAngle: 60
	    });
	});

	$.post('<?php echo site_url('index.php/dashboard/payable_total');?>',function(data){
		var response = $.parseJSON(data);

	    $('.total_overdue_inv').text(comma(round2Fixed(response[0].Payable)));
	});

	$.post('<?php echo site_url('index.php/dashboard/owing');?>',function(data){
		var response = $.parseJSON(data);
		var day_data4 = response;
	    Morris.Bar({
	        element: 'billss',
	        data: day_data4,
	        hideHover: 'auto',
	        xkey: 'Due',
	        barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
	        ykeys: ['Owe'],
	        labels: ['Owe'],
	        xLabelAngle: 60
	    });
	});

	$.post('<?php echo site_url('index.php/dashboard/owing_total');?>',function(data){
		var response = $.parseJSON(data);

	    $('.total_overdue_blls').text(comma(round2Fixed(response[0].Owe)));
	});


	$.post('<?php echo site_url('index.php/dashboard/overdue_invoices');?>',function(data){
		$('.overdue_invoices').html(data);

		/*var day_data1 = response;
	    Morris.Bar({
	        element: 'overdue_invoices',
	        data: day_data1,
	        hideHover: 'auto',
	        xkey: 'Customer',
	        barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
	        ykeys: ['Invoices'],
	        labels: ['Invoices'],
	        xLabelAngle: 60
	    });*/
	});
	
	$.post('<?php echo site_url('index.php/dashboard/overdue_payables');?>',function(data){
		$('.overdue_bills').html(data);
		/*var day_data2 = response;
	    Morris.Bar({
	        element: 'overdue_bills',
	        data: day_data2,
	        hideHover: 'auto',
	        xkey: 'Vendor',
	        barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
	        ykeys: ['Bills'],
	        labels: ['Bills'],
	        xLabelAngle: 60
	    });*/
	});

    


});

function income_expense(){
	$post = {
	      	dateto : $('.date_to1').val(),
	      	location : $('#profit_center1 option:selected').val(),
	    }

    $.post('<?php echo site_url('index.php/dashboard/process_chart');?>',$post,function(data){
        var response = $.parseJSON(data);

        var ctx = document.getElementById("income_expenses");
        var income_expenses = new Chart(ctx, {
          	type: 'bar',
          	data: {
            	labels: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November","December"],
            	datasets: [{
              		label: 'Sales',
              		backgroundColor: "blue",
              		data: $.parseJSON(response.income)
            	}, {
              		label: 'Expenses',
              		backgroundColor: "red",
              		data: $.parseJSON(response.expenses)
            	},{
              		label: 'Income',
              		backgroundColor: "green",
              		data: $.parseJSON(response.net_income)
              	}]
          	},

          	options: {
            	scales: {
              		yAxes: [{
                		ticks: {
                  			beginAtZero: true,
                  			callback: function(value, index, values) {
                            	if(parseInt(value) >= 1000){
                              		return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            	} else {
                              		return value;
                            	}
                          	}
                		}
              		}]
            	}
          	}
        });
		
		var income = $.parseJSON(response.income);
		var expense = $.parseJSON(response.expenses);
		var net_income = $.parseJSON(response.net_income);

		for(var i = 0; i < income.length; i++){
			if(income[i] != 0){
				$('.income').text(comma(round2Fixed(income[i])));
			}	
		}

		for(var i = 0; i < expense.length; i++){
			if(income[i] != 0){
				$('.expense').text(comma(round2Fixed(expense[i])));
			}
		}

		for(var i = 0; i < net_income.length; i++){
			if(net_income[i] != 0){
				$('.total_net_income').text(comma(round2Fixed(net_income[i])));
			}
		}
		

    });
}

function account_balances(){
  	$post = {
      	dateto : $('.date_to2').val(),
      	location : $('#profit_center2 option:selected').val()
    }

    $.post('<?php echo site_url('index.php/dashboard/account_balances');?>',$post,function(data){
      	var response = $.parseJSON(data);
      	var day_data = response;
      	Morris.Bar({
        	element: 'account_balances',
        	data: day_data,
        	hideHover: 'auto',
        	xkey: 'Account',
        	barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
        	ykeys: ['Balance'],
        	labels: ['Balance'],
        	xLabelAngle: 60
      	});

      	$('.receivable').text(comma(round2Fixed(response[0].Balance)));
      	$('.payable').text(comma(round2Fixed(response[1].Balance)));
    });
}
</script>