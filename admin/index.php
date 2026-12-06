
<?php 

include('connection.php');

// Teaching note: use a prepared query and check password securely.
if (isset($_POST['login'])) {
 session_start(); $email=trim($_POST['email']??'');$pass=$_POST['password']??'';
 $stmt=mysqli_prepare($con,'SELECT * FROM admin WHERE email=? LIMIT 1');
 mysqli_stmt_bind_param($stmt,'s',$email);mysqli_stmt_execute($stmt);
 $row=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
 if($row && (password_verify($pass,$row['password']) || hash_equals($row['password'],$pass))){
  if(!password_get_info($row['password'])['algo']){$hash=password_hash($pass,PASSWORD_DEFAULT);$up=mysqli_prepare($con,'UPDATE admin SET password=? WHERE id=?');mysqli_stmt_bind_param($up,'si',$hash,$row['id']);mysqli_stmt_execute($up);}
  session_regenerate_id(true);$_SESSION['email']=$row['email'];$_SESSION['name']=$row['name'];header('Location: dashboard.php');exit;
 } echo '<div class="alert alert-danger">Invalid credentials</div>';
}
?>
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>



  <link href="assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
  <link href="assets/js/bootstrap.min.js" rel="stylesheet" type="text/javascript">
  <link href="assets/js/jquery.js" rel="stylesheet" type="text/javascript">
  

<style>

.top{
	margin-top: 40%;
}

.caja{
	border-radius: 5px;
}

	body {
		
		
		background-color: #47525d;
	}

</style>



<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Admin Login</title>
	<meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<div class="container">
	<div class="col-md-4 col-md-offset-4">
		<section>
			<div class="panel panel-default top caja">
			  <div class="panel-body">
			    <h3 class="text-center">Admin Login</h3>
			    
			    <form method="post">
			    	<div class="input-group input-group-lg">
					  <span class="input-group-addon" id="sizing-addon1"><i class="fa fa-user" aria-hidden="true"></i></span>
					  <input type="email" name="email" id="email" class="form-control" placeholder="Email" aria-describedby="sizing-addon1" required>
					</div>
					<br>
					<div class="input-group input-group-lg">
					  <span class="input-group-addon" id="sizing-addon1"><i class="fa fa-key" aria-hidden="true"></i></span>
					  <input type="password" name="password" id="password" class="form-control" placeholder="Password" aria-describedby="sizing-addon1" required>
					</div>
					<br>
					 <input type="submit" class="btn btn-primary btn-block" value="Submit" name="login">
					 <a href="../index.php" class="btn btn-danger btn-block">Cancel</a>

			    </form>
			  </div>
			</div>
		</section>
	</div>
	
</div>
</body>
</html>
	