<?php

include('connection.php');

$id=$_GET['delete'];

$dell="delete from orders where id='$id'";
$sql=mysqli_query($con, $dell);


if ($sql) {

echo"<script>window.alert('Your record has been deleted')";
header("location:view_orders.php");	
	
}

else {

echo "not";	
	
}


?>