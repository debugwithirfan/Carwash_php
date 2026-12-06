<?php

include('connection.php');
include('header.php');

if (!isset($_SESSION['email'])) {
    echo "<script>window.location='login.php';</script>";
    exit();
}

$email = $_SESSION['email'];

// Prepared statements and hashes protect account credentials.
if (isset($_POST['change'])) {
 $old=$_POST['old_password']??''; $new=$_POST['new_password']??''; $confirm=$_POST['confirm_password']??'';
 $stmt=mysqli_prepare($con,'SELECT password FROM users WHERE email=?');mysqli_stmt_bind_param($stmt,'s',$email);mysqli_stmt_execute($stmt);
 $u=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
 if(!$u || !(password_verify($old,$u['password']) || hash_equals($u['password'],$old))) {$msg='Old password incorrect.';}
 elseif(strlen($new)<8 || $new!==$confirm){$msg='New passwords must match and be at least 8 characters.';}
 else{$hash=password_hash($new,PASSWORD_DEFAULT);$up=mysqli_prepare($con,'UPDATE users SET password=? WHERE email=?');mysqli_stmt_bind_param($up,'ss',$hash,$email);mysqli_stmt_execute($up);$msg='Password changed successfully.';}
 echo '<div class="container alert alert-info">'.htmlspecialchars($msg).'</div>';
}
?>

<div class="container" style="margin-top: 80px;">
  <div class="row">
    <div class="col-md-6 col-md-offset-3">
      <div class="panel panel-default">
        <div class="panel-heading text-center bg-primary text-white">
          <h3 class="panel-title"><i class="fa fa-lock"></i> Change Password</h3>
        </div>
        <div class="panel-body">
          <form method="post">
            <div class="form-group">
              <label>Old Password</label>
              <input type="password" name="old_password" class="form-control" required>
            </div>
            <div class="form-group">
              <label>New Password</label>
              <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Confirm Password</label>
              <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" name="change" class="btn btn-warning"><i class="fa fa-key"></i> Change Password</button>
            <a href="profile.php" class="btn btn-default">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
