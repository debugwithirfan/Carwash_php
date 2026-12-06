<?php
session_start();
include('connection.php');

if (isset($_GET['approve'])) {
    $order_id = $_GET['approve'];

    // 1. Get service_name from order
    $order_query = "SELECT service_name FROM orders WHERE id = '$order_id'";
    $order_result = mysqli_query($con, $order_query);

    if ($order_result && mysqli_num_rows($order_result) > 0) {
        $order = mysqli_fetch_assoc($order_result);
        $service_name = $order['service_name'];

        // 2. Get current stock from items table
        $item_query = "SELECT stock FROM items WHERE title = '" . mysqli_real_escape_string($con, $service_name) . "'";
        $item_result = mysqli_query($con, $item_query);

        if ($item_result && mysqli_num_rows($item_result) > 0) {
            $item = mysqli_fetch_assoc($item_result);
            $current_stock = $item['stock'];

            if ($current_stock > 0) {
                $new_stock = $current_stock - 1;

                // 3. Update the stock in items table
                $update_stock = "UPDATE items SET stock = '$new_stock' WHERE title = '" . mysqli_real_escape_string($con, $service_name) . "'";
                $run_stock_update = mysqli_query($con, $update_stock);

                if ($run_stock_update) {
                    // 4. Update order status to Confirm
                    $update_order = "UPDATE orders SET status='Confirm' WHERE id = '$order_id'";
                    $run_order_update = mysqli_query($con, $update_order);

                    if ($run_order_update) {
                        echo "<script>alert('Order approved and stock updated');</script>";
                        echo "<script>window.open('assign_orders.php', '_self');</script>";
                    } else {
                        echo "<script>alert('Stock updated but order status failed');</script>";
                    }
                } else {
                    echo "<script>alert('Failed to update stock');</script>";
                }
            } else {
                echo "<script>alert('Stock already zero, cannot approve order');</script>";
            }
        } else {
            echo "<script>alert('Service not found in items table');</script>";
        }
    } else {
        echo "<script>alert('Order not found');</script>";
    }
}
?>
