<?php include('header.php'); ?>
<?php
// Check if user is logged in
if (!isset($_SESSION['email'])) {
    echo "<script>alert('Please login first'); window.location='login.php';</script>";
    exit;
}

// Handle rating submission
if (isset($_POST['rate'])) {
    $order_id = $_POST['order_id'];
    $rating = $_POST['rating'];
    $email = $_SESSION['email'];

    $check = mysqli_query($con, "SELECT * FROM ratings WHERE order_id='$order_id' AND email='$email'");
    if (mysqli_num_rows($check) > 0) {
        mysqli_query($con, "UPDATE ratings SET rating='$rating' WHERE order_id='$order_id' AND email='$email'");
    } else {
        mysqli_query($con, "INSERT INTO ratings (order_id, email, rating) VALUES ('$order_id', '$email', '$rating')");
    }

    echo "<script>alert('Thank you for rating!'); window.location='order_details.php';</script>";
}
?>

<style>
    th, td { text-align: center; }
    table { width: 100%; }
    .rating-stars { color: gold; font-size: 16px; }
    select.form-control option { color: black; }
</style>

<div class="container mt-4">
    <div class="row">
        <div class="col-lg-12">
            <br>
            <br>
            <h2 class="text-center text-primary">Your Orders Summary</h2>
            <br>
            <table class="table table-bordered table-hover table-striped">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>Order ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>City</th>
                        <th>Service</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Rate Us</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $qry = "SELECT * FROM orders WHERE email = '" . $_SESSION['email'] . "' ORDER BY id DESC";
                $run = mysqli_query($con, $qry);
                while ($row = mysqli_fetch_array($run)) {
                    $id     = $row['id'];
                    $name   = $row['name'];
                    $email  = $row['email'];
                    $mobile = $row['mobile'];
                    $city   = $row['city'];
                    $item   = $row['service_name'];
                    $bill   = $row['payment'];
                    $date   = $row['order_date'];
                    $status = $row['status'];

                    // Get rating
                    $rating_result = mysqli_query($con, "SELECT rating FROM ratings WHERE order_id='$id' AND email='$email'");
                    $rating_value = mysqli_num_rows($rating_result) ? mysqli_fetch_assoc($rating_result)['rating'] : '';
                ?>
                    <tr>
                        <td><?= $id; ?></td>
                        <td><?= $name; ?></td>
                        <td><?= $email; ?></td>
                        <td><?= $mobile; ?></td>
                        <td><?= $city; ?></td>
                        <td><?= $item; ?></td>
                        <td>PKR <?= $bill; ?></td>
                        <td><?= $date; ?></td>
                        <td><span class="badge bg-info text-dark"><?= $status; ?></span></td>
                        <td>
                            <?php if ($status == 'Confirm') { ?>
                                <form method="post" class="form-inline d-flex justify-content-center">
                                    <input type="hidden" name="order_id" value="<?= $id; ?>">
                                    <select name="rating" class="form-control" required>
                                        <option value="">Rate</option>
                                        <?php for ($i = 1; $i <= 5; $i++) { ?>
                                            <option value="<?= $i; ?>" <?= ($rating_value == $i) ? 'selected' : '' ?>>
                                                <?= str_repeat('★', $i); ?>
                                            </option>
                                        <?php } ?>
                                        <br>
                                    </select>
                                    <br>
                                    <button type="submit" name="rate" class="btn btn-success btn-sm ms-2">Save</button>
                                </form>
                            <?php } else {
                                echo "<span class='text-muted'>Pending</span>";
                            } ?>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
