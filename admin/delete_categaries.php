<?php

include('connection.php');

$id=$_GET['delete_categories'];

$dell="delete from categories where id='$id'";
$sql=mysqli_query($con, $dell);


if ($sql) {

echo"<script>alert('Your record has been deleted')";
header("location:view_categaries.php");	
	
}

else {

echo "not";	
	
}


?>