<?php
session_start();
// During development: enable error reporting in php.ini; do not hide errors silently.
// error_reporting(0);
include('connection.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>AutoCare Pro | CS619 - VU</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap & Font Awesome -->
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding-top: 115px;
   
      background: #f8f9fa;
    }

    .announcement-bar {
      position: fixed;
      top: 0;
      width: 100%;
      background: linear-gradient(to right, #2c3e50, #3498db);
      color: #fff;
      padding: 10px 0;
      font-size: 14px;
      z-index: 1050;
    }

    .announcement-text {
      display: inline-block;
      white-space: nowrap;
      animation: scroll-left 20s linear infinite;
    }

    @keyframes scroll-left {
      0% { transform: translateX(100%); }
      100% { transform: translateX(-100%); }
    }

    .main-header {
      position: fixed;
      top: 38px;
      width: 100%;
      background: #fff;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      z-index: 1040;
    }

    .navbar {
      margin-bottom: 0;
      border: none;
      border-radius: 0;
    }

    .navbar-brand {
      display: flex;
      align-items: center;
      font-weight: 700;
      font-size: 24px;
      color: #2c3e50 !important;
    }

    .navbar-brand span {
      color: #3498db;
    }

    .logo-img {
      height: 40px;
      margin-right: 10px;
    }

    .navbar-nav > li > a {
      font-weight: 500;
      color: #2c3e50 !important;
      transition: all 0.3s ease;
    }

    .navbar-nav > li > a:hover {
      color: #3498db !important;
    }

    .navbar-nav > .active > a {
      color: #3498db !important;
      background-color: transparent !important;
    }

    .dropdown-menu {
      border-radius: 6px;
      padding: 8px 0;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    .dropdown-menu > li > a {
      padding: 10px 20px;
    }

    .dropdown-menu > li > a:hover {
      background-color: #f1f1f1;
      color: #3498db;
    }

    .user-avatar {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      margin-right: 8px;
      object-fit: cover;
    }

    .cta-button {
      background: #3498db;
      color: white !important;
      padding: 6px 18px;
      border-radius: 20px;
      margin-left: 10px;
      font-weight: 600;
      border: 2px solid #3498db;
      transition: 0.3s;
    }

    .cta-button:hover {
      background: transparent;
      color: #3498db !important;
      text-decoration: none;
    }

    /* Classroom note: media queries make pages fit smaller mobile screens. */
    .container { max-width: 1180px; }
    .thumbnail,.panel,.service-box { border-radius: 12px; box-shadow: 0 5px 18px rgba(23,63,91,.08); }
    .btn { border-radius: 8px; }
    img { max-width: 100%; height: auto; }
    @media (max-width: 768px) {
      .announcement-bar {
        font-size: 12px;
        text-align: center;
      }

      .navbar-brand {
        font-size: 18px;
      }

      .cta-button {
        margin: 10px 0;
        display: block;
        width: 100%;
        text-align: center;
      }
    }
  </style>
</head>

<body>

<!-- Announcement Bar -->
<div class="announcement-bar">
  <div class="container text-center">
    <div class="announcement-text">
      🎉 20% Off First Service! Use code: <strong>AUTOCARE20</strong> 🎉
    </div>
  </div>
</div>

<!-- Main Header -->
<div class="main-header">
  <nav class="navbar navbar-info">
    <div class="container">

      <!-- Logo & Toggle -->
      <div class="navbar-header">
        <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navMenu">
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
          <span class="icon-bar"></span>
        </button>
        <a class="navbar-brand" href="index.php">
          <img src="images/car-wash-logo.png" class="logo-img" alt="Logo">
       
        </a>
      </div>

      <!-- Menu -->
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="nav navbar-nav navbar-right">
          <li class="active"><a href="index.php">Home</a></li>
          <li><a href="services.php">Services</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="contact.php">Contact</a></li>

          <?php if (isset($_SESSION['email'])): ?>
            <li class="dropdown">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <img src="images/user-avatar.jpg" alt="User" class="user-avatar">
                <?php echo htmlspecialchars($_SESSION['name']); ?> <span class="caret"></span>
              </a>
              <ul class="dropdown-menu">
                <li><a href="profile.php"><i class="fa fa-user-circle"></i> My Profile</a></li>
                <li><a href="order_details.php"><i class="fa fa-list"></i> My Orders</a></li>
                <li class="divider"></li>
                <li><a href="logout.php"><i class="fa fa-sign-out"></i> Logout</a></li>
              </ul>
            </li>
          <?php else: ?>
            <li><a href="admin/index.php">Admin Login</a></li>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php" class="cta-button">Register</a></li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
</div>

<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
