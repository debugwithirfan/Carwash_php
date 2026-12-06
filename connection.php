<?php
// DATABASE CONNECTION: Start Apache and MySQL in XAMPP before visiting the site.
// Change credentials only if your local MySQL setup uses a password.
$con = mysqli_connect('localhost', 'root', '', 'vmw');
if (!$con) { error_log(mysqli_connect_error()); die('Database connection failed. Check XAMPP/MySQL.'); }
mysqli_set_charset($con, 'utf8mb4');
?>