<?php include_once "header.php"; 

?>


<div id="wrapper">
    <div id="page-wrapper" class="gray-bg dashbard-1">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-top-1">
                        <h3>📊 Financial Reports & Analytics</h3>
                        <hr>

                        <?php
                        // Total Sales
                        $total_sales_q = mysqli_query($con, "SELECT SUM(payment) AS total_sales FROM orders WHERE status = 'Confirm'");
                        $total_sales = mysqli_fetch_assoc($total_sales_q)['total_sales'];

                        // Total Paid
                        $total_paid_q = mysqli_query($con, "SELECT SUM(payment) AS total_paid FROM orders WHERE status = 'Confirm'");
                        $total_paid = mysqli_fetch_assoc($total_paid_q)['total_paid'];

                        // Outstanding = if any credit logic is added, calculate here
                        $outstanding = 0; // adjust if applicable

                        // Monthly Sales
                        $monthly_sales = mysqli_query($con, "
                            SELECT DATE_FORMAT(order_date, '%M %Y') AS month, 
                                   COUNT(id) AS total_orders,
                                   SUM(payment) AS total_amount
                            FROM orders 
                            WHERE status = 'Confirm'
                            GROUP BY YEAR(order_date), MONTH(order_date)
                            ORDER BY order_date DESC
                        ");
                        ?>

                        <div class="row mt-3 mb-4">
                            <div class="col-md-4">
                                <div class="panel panel-success">
                                    <div class="panel-heading">Total Sales</div>
                                    <div class="panel-body"><strong>Rs. <?= number_format($total_sales) ?></strong></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">Total Paid</div>
                                    <div class="panel-body"><strong>Rs. <?= number_format($total_paid) ?></strong></div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="panel panel-danger">
                                    <div class="panel-heading">Outstanding</div>
                                    <div class="panel-body"><strong>Rs. <?= number_format($outstanding) ?></strong></div>
                                </div>
                            </div>
                        </div>

                        <h4>📅 Monthly Revenue Summary</h4>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Month</th>
                                    <th>Total Orders</th>
                                    <th>Total Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($monthly_sales)) { ?>
                                    <tr>
                                        <td><?= $row['month'] ?></td>
                                        <td><?= $row['total_orders'] ?></td>
                                        <td>Rs. <?= number_format($row['total_amount']) ?></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>

                        <!-- Future Add-ons: Chart.js for visual analytics -->

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

