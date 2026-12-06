<?php
session_start();
include('connection.php');

$id=$_GET['delete_item'];

$dell="delete from mechanic where id='$id'";
$sql=mysqli_query($con, $dell);


if ($sql) {

echo"<script>alert('Your record has been deleted')";
header("location:view_profile.php");	
	
}

else {

echo "not";	
	
}


?>