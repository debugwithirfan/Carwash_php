<?php include('header.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Services | AutoCare Pro</title>

  <!-- Bootstrap and Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

  <!-- Custom Styling -->
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    .service-section {
      padding: 50px 0;
      background-color: #f9f9f9;
    }

    .service-box {
      background: #fff;
      border-radius: 10px;
      padding: 30px 20px;
      margin-bottom: 30px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      transition: 0.3s;
      height: 100%;
    }

    .service-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    .service-icon {
      font-size: 48px;
      color: #3498db;
      margin-bottom: 20px;
    }

    .service-title {
      font-size: 20px;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .btn-view {
      background-color: #3498db;
      color: #fff;
      border-radius: 20px;
      margin-top: 15px;
    }

    .btn-view:hover {
      background-color: #217dbb;
      color: #fff;
    }
  </style>
</head>

<body>

<!-- Services Section -->
<div class="service-section">
  <div class="container">
    <div class="text-center">
      <h2 class="text-primary"><i class="fa fa-cogs"></i> Our Car Wash Services</h2>
      <p class="text-muted">Explore the services we provide for your vehicle</p>
      <hr style="max-width: 200px; border-top: 2px solid #3498db;">
    </div>

    <div class="row">
      <?php
      include('connection.php');
      $query = "SELECT * FROM items ORDER BY id DESC";
      $result = mysqli_query($con, $query);
      while($row = mysqli_fetch_assoc($result)):
      ?>
      <div class="col-md-4">
        <div class="service-box text-center">
          <img src="admin/upload/<?php echo $row['image']; ?>" class="img-responsive img-thumbnail" style="height:200px; width:100%; object-fit:cover; border-radius:10px;">
          <div class="service-title"><?php echo $row['title']; ?></div>
          <p>Price: <strong>PKR <?php echo $row['price']; ?></strong></p>
          <a href="single_details.php?view=<?php echo $row['id']; ?>" class="btn btn-view">View Details</a>
        </div>
      </div>
      <?php endwhile; ?>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
</body>
</html>
