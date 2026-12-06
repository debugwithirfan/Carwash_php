<?php

include('connection.php');

$id=$_GET['delete'];

$dell="delete from owner_request where id='$id'";
$sql=mysqli_query($con, $dell);


if ($sql) {

echo"<script>window.alert('Your record has been deleted')";
header("location:ownership.php");	
	
}

else {

echo "not";	
	
}


?>