
<?php
session_start();
	include('connection.php');
	if(isset($_GET['approve']))
	{
		$user_id = $_GET['approve'];
		
		
	
	
	$update_user = "update owner_request set status='Confirm' where id = '$user_id'";
	$run_user = mysqli_query($con, $update_user);
	
	if($run_user)
	{
		echo "<script> window.alert('order approved')</script>";
		header("location:ownership.php");
		
	}
	else
	{
		echo "<script> window.alert(' not approved')</script>";
		
		echo "Error: " . $run_user . "<br>" . mysqli_error($link);
	}
	
}
?>