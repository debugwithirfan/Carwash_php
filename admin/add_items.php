<?php

include('header.php');

error_reporting(0);

if (isset ($_POST['submit']))
{
	
$name = $_POST['name'];
$price = $_POST['desc'];
$img = $_POST['img'];

$image =$_FILES['img']['name'];
	$image_tmp = $_FILES['img']['tmp_name'];
move_uploaded_file($image_tmp, "upload/$image");



$update = "insert into items (title, price, image) values ('$name', '$price', '$image')";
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
<center><legend><h1>Add New Service</h1></legend></center>

<!-- Text input-->

  
  
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Title</label>  
  <div class="col-md-8">
  <input id="textinput" name="name" type="text" class="form-control input-md" required>
    
  </div>
</div>

<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Price</label>  
  <div class="col-md-8">
  <input id="textinput" name="desc" type="text" class="form-control input-md" required>
    
  </div>
</div>




<!-- Text input-->
<div class="form-group">
  <label class="col-md-4 control-label" for="textinput">Item Image</label>  
  <div class="col-md-8">
  <input id="textinput" name="img" type="file" class="form-control input-md">
    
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



