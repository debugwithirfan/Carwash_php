<?php

include('connection.php');
include('header.php');

if (!isset($_SESSION['email'])) {
    echo "<script>window.location='login.php';</script>";
    exit();
}

// Get user data
$email = $_SESSION['email'];
$qry = mysqli_query($con, "SELECT * FROM users WHERE email='$email'");
$user = mysqli_fetch_assoc($qry);
?>

<div class="container" style="margin-top: 80px;">
  <div class="row">
    <div class="col-md-8 col-md-offset-2">

      <div class="panel panel-default">
        <div class="panel-heading bg-primary text-white text-center">
          <h3 class="panel-title"><i class="fa fa-user"></i> My Profile</h3>
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-md-4 text-center">
              <img src="images/user-avatar.jpg" class="img-thumbnail" style="width: 100px; height: 100px;" alt="User Avatar">
              <br><br>
              <a href="change_password.php" class="btn btn-warning btn-sm"><i class="fa fa-lock"></i> Change Password</a>
            </div>
            <div class="col-md-8">
              <table class="table table-bordered">
                <tr>
                  <th>Name</th>
                  <td><?php echo htmlspecialchars($user['name']); ?></td>
                </tr>
                <tr>
                  <th>Email</th>
                  <td><?php echo htmlspecialchars($user['email']); ?></td>
                </tr>
                <tr>
                  <th>Mobile</th>
                  <td><?php echo htmlspecialchars($user['mobile']); ?></td>
                </tr>
                <tr>
                  <th>Address</th>
                  <td><?php echo htmlspecialchars($user['address']); ?></td>
                </tr>
                <tr>
                  <th>City</th>
                  <td><?php echo htmlspecialchars($user['city']); ?></td>
                </tr>
              </table>
              <a href="edit_profile.php" class="btn btn-info"><i class="fa fa-pencil"></i> Edit Profile</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include('footer.php'); ?>
