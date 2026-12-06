<?php

include('header.php');

error_reporting(0);

if (isset ($_POST['submit']))
{
	
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];
$mobile = $_POST['number'];
$service = $_POST['service'];




$update = "insert into mechanic (name, email, password, mobile, service) values ('$name', '$email', '$password', '$mobile', '$service')";
$set = mysqli_query ($con, $update);

if ($set) {

echo "<script> window.alert ('Your Record has been saved ') </script>";	
}
	else {
	echo "<script> alert ('Error..!! please try gain ') </script>";
	
		
	}
	
}


?>
<div class="container">
<div class="row">
<div class="col-lg-12">



<form class="form-horizontal" method="post" enctype="multipart/form-data">
<fieldset>

<!-- Form Name -->
<center><legend><h1>Add Employee Record</h1></legend></center>

<!-- Text input-->

  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Name</label>  
  <div class="col-md-8">
  <input id="textinput" name="name" type="text" class="form-control input-md" required>
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Email</label>  
  <div class="col-md-8">
  <input id="textinput" name="email" type="email" class="form-control input-md" required>
    
  </div>
</div>


<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Password</label>  
  <div class="col-md-8">
  <input id="textinput" name="password" type="Password" class="form-control input-md" required>
    
  </div>
</div>


<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Mobile Number</label>  
  <div class="col-md-8">
  <input id="textinput" name="number" type="Number" class="form-control input-md" required>
  </div>
</div>


<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Service Experties</label>  
  <div class="col-md-8">
  <input id="textinput" name="service" type="text" class="form-control input-md" required>
    
  </div>
</div>





<div class="form-group">  
  <div class="col-md-4"></div>
  <div class="col-md-4">
<center> <input name="submit" type="submit" value="Submit" class=" input-md btn btn-success">
    </center>
  </div>
</div>

</fieldset>
</form>
</div>
</div>
</div>

<?php include('../footer.php');?>



