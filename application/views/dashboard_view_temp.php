<?php echo $this->load->view('home_view');?>

  	<div class="row">

    	<div class="col-md-6 col-sm-6 col-xs-12">
      		<div class="x_panel">
        		<div class="x_content">
        			<div class="x_title">
                <h3>Income and Expenses</h3>
        			</div>
              
              <div class="row">
                  <div class="col-md-2">
                    <label>Project</label>
                  </div>

                  <div class="col-md-3">
                    <select name="" id="profit_center1" style="width:150px;height:25px;">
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

        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_content">
                    <div class="x_title">
                        <h3>Account Balances</h3>
                    </div>

                    <div class="row">
                        <div class="col-md-2">
                          <label>Project</label>
                        </div>

                        <div class="col-md-3">
                          <select name="" id="profit_center2" style="width:150px;height:25px;">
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
                          <input type="text" class="date_to2 date-picker" style="text-align:center;width:80%;" value="<?php echo date('m/d/Y');?>">  
                        </div>
                        
                        <div class="col-md-2">
                          <button type="button" id="filter2" class="btn btn-round btn-success">Search</button>
                        </div>
                    </div>

                    <div id="account_balances" style="width:100%;"></div>
                </div>
            </div>
        </div>

	</div>

    <div class="clearfix"></div>

    <div class="row">

        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_content">
                    <div class="x_title">
                        <h3>Overdue Invoices &amp; Bills</h3>
                    </div>
                    <div class="x_title">
                        <h5>Overdue Invoices</h5>
                    </div>

                    <div class="row">
                        <div class="col-md-2">
                          <label>Project</label>
                        </div>

                        <div class="col-md-3">
                          <select name="" id="profit_center3" style="width:150px;height:25px;">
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
                    </div>

                    <div id="overdue_invoices" style="width:100%;"></div>
                    <div class="x_title">
                        <h5>Overdue Bills</h5>
                    </div>
                    <div id="overdue_bills" style="width:100%;"></div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-sm-6 col-xs-12">
            <div class="x_panel">
                <div class="x_content">
                    <div class="x_title">
                        <h3>Payable &amp; Owing</h3>
                    </div>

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
                            <div id="bills" style="width:100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


<?php $this->load->view('footers/footer_view'); ?>

<script>
$(document).ready(function(){
  $('.date_to1').daterangepicker({
      singleDatePicker: true,
      calender_style: "picker_4"
  }, function(start, end, label) {
      console.log(start.toISOString(), end.toISOString(), label);
  });

  $('#due_date').daterangepicker({
      singleDatePicker: true,
      calender_style: "picker_4"
  }, function(start, end, label) {
      console.log(start.toISOString(), end.toISOString(), label);
  });

  $('#date').daterangepicker({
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
    account_balances()
  });
    


    var day_data1 = [{
        "Customer": "Customer A",
        "Invoices": 100000
      }, {
        "Customer": "Customer B",
        "Invoices": 200000
      }];
      Morris.Bar({
        element: 'overdue_invoices',
        data: day_data1,
        hideHover: 'always',
        xkey: 'Customer',
        barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
        ykeys: ['Invoices', 'sorned'],
        labels: ['Invoices', 'SORN'],
        xLabelAngle: 60
      });


    var day_data2 = [{
        "Vendor": "Vendor A",
        "Bills": 20000
      }, {
        "Vendor": "Vendor B",
        "Bills": 30000
      }];
      Morris.Bar({
        element: 'overdue_bills',
        data: day_data2,
        hideHover: 'always',
        xkey: 'Vendor',
        barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
        ykeys: ['Bills', 'sorned'],
        labels: ['Bills', 'SORN'],
        xLabelAngle: 60
      });


    var day_data3 = [{
        "Due": "Current Due",
        "Payable": 50000
      }, {
        "Due": "1-30 days",
        "Payable": 100000
      }, {
        "Due": "31-60 days",
        "Payable": 200000
      }, {
        "Due": "61-90 days",
        "Payable": 50000
      }, {
        "Due": ">90 days",
        "Payable": 60000
      }];
      Morris.Bar({
        element: 'payable',
        data: day_data3,
        hideHover: 'always',
        xkey: 'Due',
        barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
        ykeys: ['Payable', 'sorned'],
        labels: ['Payable', 'SORN'],
        xLabelAngle: 60
      });


    var day_data4 = [{
        "Due": "Current Due",
        "Owe": 20000
      }, {
        "Due": "1-30 days",
        "Owe": 10000
      }, {
        "Due": "31-60 days",
        "Owe": 20000
      }, {
        "Due": "61-90 days",
        "Owe": 5000
      }, {
        "Due": ">90 days",
        "Owe": 6000
      }];
      Morris.Bar({
        element: 'bills',
        data: day_data4,
        hideHover: 'always',
        xkey: 'Due',
        barColors: ['#26B99A', '#34495E', '#ACADAC', '#3498DB'],
        ykeys: ['Owe', 'sorned'],
        labels: ['Owe', 'SORN'],
        xLabelAngle: 60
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
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov","Dec"],
            datasets: [{
              label: 'Income',
              backgroundColor: "blue",
              data: $.parseJSON(response.income)
            }, {
              label: 'Expenses',
              backgroundColor: "red",
              data: $.parseJSON(response.expenses)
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
    });
}

</script>