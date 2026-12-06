<?php
// BOOKING LESSON: GET displays a form; POST inserts a booking into MySQL.
// Session identifies the customer. Prepared statements prevent SQL injection.
require 'connection.php';
session_start();
if (empty($_SESSION['email'])) { header('Location: login.php'); exit; }
$id = filter_input(INPUT_GET, 'view', FILTER_VALIDATE_INT);
if (!$id) { header('Location: services.php'); exit; }
$stmt=mysqli_prepare($con,'SELECT id,title,price FROM items WHERE id=?');
mysqli_stmt_bind_param($stmt,'i',$id); mysqli_stmt_execute($stmt);
$service=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$service) { http_response_code(404); die('Service not found'); }
$message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $mobile=trim($_POST['mobile']??''); $address=trim($_POST['city']??'');
    $method=$_POST['payment_method']??'';
    if (!$mobile || !$address || !in_array($method,['Cash on Delivery','Pay on Arrival'],true)) {
        $message='Please enter your details and choose a valid payment method.';
    } else {
        $name=$_SESSION['name']; $email=$_SESSION['email'];
        $sql='INSERT INTO orders(name,email,mobile,city,service_name,payment,status,payment_method) VALUES(?,?,?,?,?,?,?,?)';
        $insert=mysqli_prepare($con,$sql); $status='Proceed'; $price=$service['price']; $title=$service['title'];
        mysqli_stmt_bind_param($insert,'ssssssss',$name,$email,$mobile,$address,$title,$price,$status,$method);
        if (mysqli_stmt_execute($insert)) { header('Location: order_details.php'); exit; }
        $message='Booking failed. Check database configuration.';
    }
}
include 'header.php';
?>
<div class="container" style="max-width:720px;margin-top:35px;margin-bottom:60px">
<div class="panel panel-default"><div class="panel-heading"><h2>Book Your Car Service</h2></div><div class="panel-body">
<?php if($message): ?><div class="alert alert-warning"><?=htmlspecialchars($message)?></div><?php endif; ?>
<h3><?=htmlspecialchars($service['title'])?></h3><p><strong>Price: PKR <?=htmlspecialchars($service['price'])?></strong></p>
<form method="post"><div class="form-group"><label>Customer</label><input class="form-control" value="<?=htmlspecialchars($_SESSION['name'])?>" readonly></div>
<div class="form-group"><label>Mobile</label><input class="form-control" name="mobile" required></div>
<div class="form-group"><label>Service address</label><input class="form-control" name="city" required></div>
<div class="form-group"><label>Payment method</label><select class="form-control" name="payment_method" required><option value="">Select</option><option>Cash on Delivery</option><option>Pay on Arrival</option></select></div>
<button class="btn btn-primary" type="submit">Confirm Booking</button></form>
<p class="text-muted" style="margin-top:20px">Teaching note: card payments require a real payment gateway and are not enabled in this classroom version.</p>
</div></div></div><?php include 'footer.php'; ?>