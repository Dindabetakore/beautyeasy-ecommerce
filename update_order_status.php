<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];

    $sql = "UPDATE orders SET status = :status WHERE idOrder = :order_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':status' => $status, ':order_id' => $order_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION['order_message'] = "Order status updated successfully.";
    } else {
        $_SESSION['order_error'] = "Failed to update order status.";
    }
}

header('Location: manage_order.php');
exit;
?>