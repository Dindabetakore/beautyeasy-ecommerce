<?php
require 'koneksi.php';
session_start();

if (isset($_POST['idCart'])) {
    $cartId = $_POST['idCart'];

    $sql = "DELETE FROM cart WHERE idCart = :idCart";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':idCart' => $cartId]);

    $_SESSION['cart_message'] = "Product removed from cart!";
}

header("Location: cart.php");
exit;
?>