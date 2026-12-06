<?php

include('connection.php');
include('header.php');

if (!isset($_SESSION['email'])) {
    echo "<script>window.location='login.php';</script>";
    exit();
}

$email = $_SESSION['email'];
$qry = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($qry);

if (isset($_POST['update'])) {
    $name    = $_POST['name'];
    $mobile  = $_POST['mobile'];
    $address = $_POST['address'];
    $city    = $_POST['city'];

    $update = mysqli_query($con, "UPDATE users SET 
        name='$name', mobile='$mobile', address='$address', city='$city' 
        WHERE email='$email'");

    if ($update) {
        $_SESSION['name'] = $name;
        echo "<script>alert('Profile updated successfully.'); window.location='profile.php';</script>";
    } else {
        echo "<script>alert('Something went wrong!');</script>";
    }
}
?>

<div class="container" style="margin-top: 80px;">
  <div class="row">
    <div class="col-md-8 col-md-offset-2">
      <div class="panel panel-default">
        <div class="panel-heading bg-primary text-white text-center">
          <h3 class="panel-title"><i class="fa fa-pencil"></i> Edit Profile</h3>
        </div>
        <div class="panel-body">
          <form method="post">
            <div class="form-group">
              <label>Name</label>
              <input type="text" name="name" value="<?php echo $user['name']; ?>" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Mobile</label>
              <input type="text" name="mobile" value="<?php echo $user['mobile']; ?>" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Address</label>
              <textarea name="address" class="form-control" required><?php echo $user['address']; ?></textarea>
            </div>
            <div class="form-group">
              <label>City</label>
              <input type="text" name="city" value="<?php echo $user['city']; ?>" class="form-control" required>
            </div>
            <button type="submit" name="update" class="btn btn-success"><i class="fa fa-save"></i> Update Profile</button>
            <a href="profile.php" class="btn btn-default">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
