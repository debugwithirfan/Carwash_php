<?php

include('header.php');

$edit = $_GET['id'];


$xyz = "select * from users where id ='$edit'";

$sql = mysqli_query ($con, $xyz);

while ($rows= mysqli_fetch_array($sql) ) {
	
$id = $rows['id'];
$name = $rows['name'];
$email = $rows['email'];
$number = $rows['mobile'];
$city = $rows['city'];	
	
}




if (isset ($_POST['update']))
{
	
$name = $_POST['name'];
$email = $_POST['email'];
$mobile = $_POST['mobile'];
$city = $_POST['city'];


$update = "update users set name ='$name', email = '$email', mobile = '$mobile', city = '$city' where id = '$edit'  ";

$set = mysqli_query ($con, $update);

if ($set) {

echo "<script> alert ('Your Record has been updated ') </script>";	
echo "<script> window.open('view_users.php','_self')</script>";
}
	else {
	echo "<script> alert ('Error..!! please try gain ') </script>";
	
		
	}
	
}






?>
<div class="container">
<div class="row">
<div class="col-lg-12">



<form class="form-horizontal" method="post">
<fieldset>

<!-- Form Name -->
<center><legend><h1>Update User Record</h1></legend></center>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">User ID</label>  
  <div class="col-md-8">
  <input id="textinput" name="id" type="text" class="form-control input-md" required="" value="<?php echo $id; ?>">
    
  </div>
  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Full Name</label>  
  <div class="col-md-8">
  <input id="textinput" name="name" type="text" class="form-control input-md" required="" value="<?php echo $name; ?>">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Email</label>  
  <div class="col-md-8">
  <input id="textinput" name="email" type="text" class="form-control input-md" required="" value="<?php echo $email; ?>">
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Mobile Number</label>  
  <div class="col-md-8">
  <input id="textinput" name="mobile" type="text" class="form-control input-md" value="<?php echo $number; ?>">
    
  </div>
</div>



<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">City</label>  
  <div class="col-md-8">
  <input id="textinput" name="city" type="text" class="form-control input-md" value="<?php echo $city; ?>">
    
  </div>
</div>


<div class="form-group">  
  <div class="col-md-4"></div>
  <div class="col-md-4">
<center> <input name="update" type="submit" value="Submit" class=" input-md btn btn-success">
    </center>
  </div>
</div>

</fieldset>
</form>
</div>
</div>
</div>



