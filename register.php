<?php
// REGISTRATION: password_hash stores a one-way hash, never the original password.
require 'connection.php';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));
 $pass=$_POST['pass']??'';$mobile=trim($_POST['phone']??'');$city=trim($_POST['city']??'');
 if(!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<8){$error='Enter a name, valid email and password with at least 8 characters.';}
 else{
  $check=mysqli_prepare($con,'SELECT id FROM users WHERE email=?');mysqli_stmt_bind_param($check,'s',$email);mysqli_stmt_execute($check);
  if(mysqli_fetch_assoc(mysqli_stmt_get_result($check))){$error='Email already registered.';}
  else{$hash=password_hash($pass,PASSWORD_DEFAULT);
   $stmt=mysqli_prepare($con,'INSERT INTO users(name,email,password,mobile,city) VALUES(?,?,?,?,?)');
   mysqli_stmt_bind_param($stmt,'sssss',$name,$email,$hash,$mobile,$city);
   if(mysqli_stmt_execute($stmt)){header('Location: login.php');exit;} $error='Could not register.';
  }
 }
}
?>
<!doctype html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Register</title><link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"></head><body style="background:#f2f7fb"><main class="container" style="max-width:540px;margin-top:45px"><div class="panel panel-default"><div class="panel-body" style="padding:35px"><h2>Create an account</h2><?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post"><?php foreach(['name'=>'Full Name','email'=>'Email','pass'=>'Password (8+ characters)','phone'=>'Mobile','city'=>'City'] as $k=>$label):?><div class="form-group"><label><?=htmlspecialchars($label)?></label><input class="form-control" name="<?=$k?>" type="<?=$k==='pass'?'password':($k==='email'?'email':'text')?>" <?=$k==='pass'?'minlength="8"':''?> required></div><?php endforeach;?><button class="btn btn-primary btn-block">Register</button></form><p style="margin-top:20px"><a href="login.php">Login</a> · <a href="index.php">Home</a></p></div></div></main></body></html>