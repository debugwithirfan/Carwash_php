<?php include('header.php'); ?>

<div class="container" style="margin-top: 50px;">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 class="text-primary"><i class="fa fa-cogs"></i> Service Details</h2>
      <hr style="max-width: 200px; border-top: 2px solid #3498db;">
    </div>
  </div>

  <?php 
    $id = $_GET['view'];
    $qry = "SELECT * FROM items WHERE id = '$id'";
    $run = mysqli_query($con, $qry);

    if ($row = mysqli_fetch_assoc($run)) {
      $title  = $row['title'];
      $price  = $row['price'];
      $image  = $row['image'];

      // Get average rating
      $rate_q = mysqli_query($con, "SELECT AVG(r.rating) AS avg_rating FROM ratings r JOIN orders o ON o.id=r.order_id WHERE o.service_name = '" . mysqli_real_escape_string($con, $title) . "'");
      $rate_row = mysqli_fetch_assoc($rate_q);
      $avg_rating = round($rate_row['avg_rating']);
  ?>

  <div class="row">
    <div class="col-md-6">
      <img src="admin/upload/<?php echo htmlspecialchars($image); ?>" alt="<?php echo $title; ?>" class="img-responsive img-thumbnail" style="border-radius: 10px;">
    </div>

    <div class="col-md-6">
      <h3 class="text-success"><?php echo $title; ?></h3>
      <p><strong>Price:</strong> <span class="text-danger">PKR <?php echo number_format($price); ?></span></p>

      <?php if ($avg_rating > 0): ?>
        <p><strong>Average Rating:</strong> 
          <?php 
            for ($i = 1; $i <= 5; $i++) {
              echo ($i <= $avg_rating) ? "<i class='fa fa-star text-warning'></i>" : "<i class='fa fa-star-o text-muted'></i>";
            }
            echo " <span class='text-muted'>($avg_rating / 5)</span>";
          ?>
        </p>
      <?php else: ?>
        <p><em>No ratings yet.</em></p>
      <?php endif; ?>

      <?php if (isset($_SESSION['name'])): ?>
        <a href="owner_ship.php?view=<?php echo $id; ?>" class="btn btn-info btn-lg"><i class="fa fa-car"></i> Book Now</a>
      <?php else: ?>
        <p class="text-muted">Please <a href="login.php">login</a> to book this service.</p>
      <?php endif; ?>
    </div>
  </div>

  <?php } else { ?>
    <div class="alert alert-danger text-center">Service not found!</div>
  <?php } ?>

</div>

<br><br>

<?php include('footer.php'); ?>
