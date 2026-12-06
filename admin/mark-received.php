<?php
include 'connection.php';

    $file_id = $_GET['id'];

    $sql = "UPDATE users SET user_status = 'Received' WHERE id =".$file_id;
    $query =  mysqli_query($con, $sql);
			
	if($query)
	{
		echo "<script>alert('File Record Successfully Updated.'); window.location.replace(\"view_users.php\");</script>";
	} 
    else {
        echo "<script>alert('File Record Failed to Update.'); window.location.replace(\"view_users.php\");</script>";
    }
?>