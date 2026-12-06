
<?php
session_start();
	include('connection.php');
	if(isset($_GET['reject']))
	{
		$user_id = $_GET['reject'];
		
		
	
	
	$update_user = "update owner_request set status='Rejected' where id = '$user_id'";
	$run_user = mysqli_query($con, $update_user);
	
	if($run_user)
	{
		echo "<script> window.alert('order rejected')</script>";
		echo "<script> window.open('ownership.php', '_self')</script>";
		
		
	}
	else
	{
		echo "<script> window.alert(' not approved')</script>";
		
		echo "Error: " . $run_user . "<br>" . mysqli_error($link);
	}
	
}
?>