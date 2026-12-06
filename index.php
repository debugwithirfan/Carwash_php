<?php include ('header.php'); ?>

<!-- Featured Services HD Banner -->
<div class="banner-section" style="background-color: #f9f9f9; padding: 40px 0;">
  <div class="container-fluid">
    <div class="row">
      <div class="col-lg-12 text-center">
        <h2 class="text-primary" style=" font-weight: 600;">Welcome to Car Wash Portal</h2>
        <hr>
        <div style="max-width: 100%; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
          <img src="images/banner.jpg">

        </div>
        
      </div>
    </div>
  </div>
</div>


<!-- Why Choose Us -->
<div class="container">
  <div class="row text-center">
    <h2 class="text-primary">Why Choose Us</h2>
    <br>
    <div class="col-md-4">
      <i class="fa fa-wrench fa-3x text-primary"></i>
      <h4>Professional Staff</h4>
      <p>Experienced team providing expert-level car wash and maintenance.</p>
    </div>
    <div class="col-md-4">
      <i class="fa fa-home fa-3x text-success"></i>
      <h4>Service at Doorstep</h4>
      <p>Get your car serviced at home—no more long waits.</p>
    </div>
    <div class="col-md-4">
      <i class="fa fa-money fa-3x text-warning"></i>
      <h4>Affordable Rates</h4>
      <p>Quality service packages at budget-friendly prices.</p>
    </div>
  </div>
</div>

<br>

<!-- How It Works -->
<div class="container">
  <div class="row">
    <div class="col-lg-12">
      <h2 class="text-center text-primary">How It Works</h2>
      <ul class="list-group list-unstyled">
        <li class="list-group-item"><strong>1.</strong> Register / Login on the platform</li>
        <li class="list-group-item"><strong>2.</strong> Browse available car services</li>
        <li class="list-group-item"><strong>3.</strong> Book your desired service</li>
        <li class="list-group-item"><strong>4.</strong> Our team reaches your location</li>
        <li class="list-group-item"><strong>5.</strong> Rate the service after completion</li>
      </ul>
    </div>
  </div>
</div>

<br>

<!-- Recommended Services -->
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 class="text-primary">All Recommended Services</h2>
    </div>
  </div>

  <br>

  <div class="row">
    <?php
    $xyz = "SELECT * FROM items order by id ASC limit 8";
    $sql = mysqli_query($con, $xyz);
    while ($rows = mysqli_fetch_array($sql)) {
      $id = $rows['id'];
      $name = $rows['title'];
      $img = $rows['image'];
    ?>
    <div class="col-sm-6 col-md-3">
      <div class="thumbnail">
        <img src="admin/upload/<?php echo $img; ?>" alt="<?php echo $name; ?>" class="img-responsive" style="height: 180px; object-fit: cover;">
        <div class="caption text-center">
          <h4><?php echo $name; ?></h4>
          <a href="single_details.php?view=<?php echo $id; ?>" class="btn btn-info btn-sm">View Details</a>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
</div>

<br>

<!-- Testimonials -->
<div class="container">
  <div class="row">
    <div class="col-lg-12 text-center">
      <h2 class="text-primary">What Our Customers Say</h2>
    </div>

    <div class="col-md-4">
      <div class="panel panel-default">
        <div class="panel-body">
          <blockquote>
            <p>"Fantastic service. The car looks like new again!"</p>
            <footer>Ahsan <cite title="Lahore">Lahore</cite></footer>
          </blockquote>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="panel panel-default">
        <div class="panel-body">
          <blockquote>
            <p>"Booking was quick and service was even faster!"</p>
            <footer>Maria <cite title="Karachi">Karachi</cite></footer>
          </blockquote>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="panel panel-default">
        <div class="panel-body">
          <blockquote>
            <p>"Highly recommended. Saved me time and money!"</p>
            <footer>Usman <cite title="Islamabad">Islamabad</cite></footer>
          </blockquote>
        </div>
      </div>
    </div>
  </div>
</div>

<br><br>

<?php include('footer.php'); ?>
