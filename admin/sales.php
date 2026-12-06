<?php include('header.php'); ?>

<div class="container" style="margin-top: 30px;">
    <h2 class="text-center" style="margin-bottom: 30px;">📦 Inventory & Sales Report (Date-wise)</h2>

    <form method="GET" class="row" style="margin-bottom: 20px;">
        <div class="col-md-4">
            <label>From Date:</label>
            <input type="date" name="from" class="form-control" required 
                value="<?php echo isset($_GET['from']) ? $_GET['from'] : ''; ?>">
        </div>
        <div class="col-md-4">
            <label>To Date:</label>
            <input type="date" name="to" class="form-control" required 
                value="<?php echo isset($_GET['to']) ? $_GET['to'] : ''; ?>">
        </div>
        <div class="col-md-4" style="margin-top: 25px;">
            <button type="submit" class="btn btn-primary">View Report</button>
        </div>
    </form>

    <?php
    if (isset($_GET['from']) && isset($_GET['to'])) {
        $from = $_GET['from'];
        $to = $_GET['to'];

        // Query to fetch sales data
        $sql = "
            SELECT 
                service_name, 
                DATE(order_date) as sale_date, 
                COUNT(id) as total_orders, 
                SUM(payment) as total_amount
            FROM orders
            WHERE DATE(order_date) BETWEEN '$from' AND '$to' AND status = 'Confirm'
            GROUP BY service_name, DATE(order_date)
            ORDER BY order_date DESC
        ";

        $result = mysqli_query($con, $sql);

        if (mysqli_num_rows($result) > 0) {
            echo "<table class='table table-bordered text-center'>
                    <thead style='background:#f1f1f1'>
                        <tr>
                            <th>Date</th>
                            <th>Service Name</th>
                            <th>Total Orders</th>
                            <th>Total Revenue</th>
                            <th>Current Stock</th>
                        </tr>
                    </thead>
                    <tbody>";
            while ($row = mysqli_fetch_assoc($result)) {
                $service_name = $row['service_name'];

                // Get current stock from items table
                $stock_query = mysqli_query($con, "SELECT stock FROM items WHERE title = '".mysqli_real_escape_string($con, $service_name)."'");
                $stock_row = mysqli_fetch_assoc($stock_query);
                $stock = isset($stock_row['stock']) ? $stock_row['stock'] : 'N/A';

                echo "<tr>
                        <td>" . date('d M Y', strtotime($row['sale_date'])) . "</td>
                        <td>" . $service_name . "</td>
                        <td>" . $row['total_orders'] . "</td>
                        <td>Rs. " . number_format($row['total_amount']) . "</td>
                        <td>" . $stock . "</td>
                      </tr>";
            }
            echo "</tbody></table>";
        } else {
            echo "<div class='alert alert-warning'>No sales data found for the selected range.</div>";
        }
    }
    ?>
</div>


