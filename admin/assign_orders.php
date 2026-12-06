<?php include('header.php'); ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-lg-12">
            <h2 class="text-primary mb-4">User Orders</h2>

            <div class="table-responsive">
                <table class="table table-bordered text-center table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>#Order ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>City</th>
                            <th>Service Name</th>
                            <th>Total Bill</th>
                            <th>Payment Method</th>
                            <th>Account No</th>
                            <th>Order Date</th>
                            <th colspan="2">Action</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $qry = "SELECT * FROM orders ORDER BY order_date DESC";
                        $run = mysqli_query($con, $qry);
                        $i = 1;
                        while ($row = mysqli_fetch_array($run)) {
                            $id      = $row['id'];
                            $name    = $row['name'];
                            $email   = $row['email'];
                            $mobile  = $row['mobile'];
                            $city    = $row['city'];
                            $item    = $row['service_name'];
                            $bill    = $row['payment'];
                            $method  = $row['payment_method'];
                            $account = $row['account_no'];
                            $date    = $row['order_date'];
                            $status  = $row['status'];
                        ?>
                            <tr>
                                <td><?= $id; ?></td>
                                <td><?= $name; ?></td>
                                <td><?= $email; ?></td>
                                <td><?= $mobile; ?></td>
                                <td><?= $city; ?></td>
                                <td><?= $item; ?></td>
                                <td><strong>PKR <?= $bill; ?></strong></td>
                                <td><?= $method; ?></td>
                                <td><?= ($method !== 'Cash on Delivery') ? $account : '<span class="text-muted">N/A</span>'; ?></td>
                                <td><?= $date; ?></td>
                                <td>
                                    <a href="approve.php?approve=<?= $id ?>" class="btn btn-success btn-sm">Approve</a>
                                </td>
                                <td>
                                    <a href="reject.php?reject=<?= $id ?>" class="btn btn-danger btn-sm">Reject</a>
                                </td>
                                <td>
                                    <span class="badge bg-primary p-2"><?= $status; ?></span>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<?php include('../footer.php'); ?>
