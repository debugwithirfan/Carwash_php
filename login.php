<?php
// AUTHENTICATION: verify the password, then store only identity details in session.
require 'connection.php'; session_start(); $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $email=trim($_POST['email']??''); $pass=$_POST['password']??'';
 $stmt=mysqli_prepare($con,'SELECT id,name,email,password FROM users WHERE email=? LIMIT 1');
 mysqli_stmt_bind_param($stmt,'s',$email); mysqli_stmt_execute($stmt);
 $u=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
 $ok=$u && (password_verify($pass,$u['password']) || hash_equals($u['password'],$pass));
 if($ok){
   if(!password_get_info($u['password'])['algo']){
     $hash=password_hash($pass,PASSWORD_DEFAULT);
     $up=mysqli_prepare($con,'UPDATE users SET password=? WHERE id=?');
     mysqli_stmt_bind_param($up,'si',$hash,$u['id']);mysqli_stmt_execute($up);
   }
   session_regenerate_id(true);$_SESSION['email']=$u['email'];$_SESSION['name']=$u['name'];
   header('Location: index.php');exit;
 } $error='Invalid email or password.';
}
?>
<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>CarWash Login</title><link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"></head><body style="background:#f2f7fb"><main class="container" style="max-width:510px;margin-top:80px"><div class="panel panel-default"><div class="panel-body" style="padding:35px"><h2>Welcome back</h2><?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post"><div class="form-group"><label>Email</label><input class="form-control" type="email" name="email" required></div><div class="form-group"><label>Password</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-primary btn-block">Login</button></form><p style="margin-top:20px"><a href="register.php">Create account</a> · <a href="index.php">Home</a></p></div></div></main></body></html>