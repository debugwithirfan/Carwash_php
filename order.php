<?php
// Legacy order.php was an outdated installment-purchase form using another database.
// Modern car-wash bookings use owner_ship.php with a service ID instead.
require 'connection.php';
if (isset($_GET['service']) && ctype_digit((string)$_GET['service'])) {
    header('Location: owner_ship.php?view=' . (int)$_GET['service']); exit;
}
header('Location: services.php'); exit;
?>