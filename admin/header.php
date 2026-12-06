<?php

session_start();

include('connection.php');


?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Panel</title>

<!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

<style>
	
	.top {
		
    background-color: #47525d;
    color: #fff;
    font-weight: bold;
    font-size: 20px;
    font-family: cursive;
		
	}

	.form-control { 
		
		
		margin-bottom: 10px;
		    width: 50%;
		
}
	
	
	
	.navbar-right {
    float: right!important;
    margin-right: 0px !important;
	}
	
	.col-lg-12 {
		
		    border: 1px solid;
    padding: 30px;
	}
	
	
	</style>

</head>

<body>

<div class="container">
	<div class="row">
		<div class="col-lg-12">
		
		
<div class="top">
<marquee><h4>Admin Panel Car Wash CS619 Final Project Virtual University of Pakistan</h4></marquee>
	</div>
<nav class="navbar navbar-inverse">
   
    <ul class="nav navbar-nav">
      <li class="active"><a href="dashboard.php">Home</a></li>
     
     <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Manage Car Services</a>
     
     <ul class="dropdown-menu forAnimate" role="menu">
     	<li><a href="add_items.php">Add Car Services</a></li>
            <li><a href="view_items.php">View Car Services</a></li>
          
     </ul>
     
     </li>


     <li class="dropdown"><a href="#" class="dropdown-toggle" data-toggle="dropdown">Manage Employees</a>
     
     <ul class="dropdown-menu forAnimate" role="menu">
     	<li><a href="add_profile.php">Add Employee</a></li>
            <li><a href="view_profile.php">View Employee Profile</a></li>
            
     </ul>
     
     </li>
	 
     
   <li class="dropdown"><a href="view_users.php" class="dropdown-toggle">Manage Users</a></li>
   
  

          <li><a href="assign_orders.php">Manage Car Wash Orders </a></li>

          <li><a href="reports.php">Financial Report </a></li>

          <li><a href="sales.php">Sales & Inventory Report </a></li>
          
    </ul>
    <ul class="nav navbar-nav navbar-right">
     
     
     
   
    <?php
    if(isset($_SESSION['email']))
    {?>
    
    <li class="active"><a href="logout.php"><span class="glyphicon glyphicon-log-out"></span>Logout</a></li>
    
    <?php }
    else {?>
  <li class="active"><a href="index.php"><span class="glyphicon glyphicon-log-in"></span>login</a></li>
    <?php }?>

		  
		  </ul>
  </div>
</nav>
</div>
	</div>
</div>


</body>
</html>