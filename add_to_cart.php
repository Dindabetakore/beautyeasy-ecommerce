<?php
require 'koneksi.php';
session_start();

if (isset($_POST['idProduct']) && isset($_POST['quantity'])) { 
    $idProduct = $_POST['idProduct'];
    $userId = $_SESSION['id'];
    $quantity = $_POST['quantity'];

    $sql = "SELECT quantity FROM cart WHERE idProduct = :idProduct AND id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':idProduct' => $idProduct, ':id' => $userId]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $new_quantity = $existing['quantity'] + $quantity; 
        $sql = "UPDATE cart SET quantity = :quantity WHERE idProduct = :idProduct AND id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':quantity' => $new_quantity, ':idProduct' => $idProduct, ':id' => $userId]);
    } else {
        $sql = "INSERT INTO cart (idProduct, id, quantity) VALUES (:idProduct, :id, :quantity)"; 
        $stmt = $conn->prepare($sql);
        $stmt->execute([':idProduct' => $idProduct, ':id' => $userId, ':quantity' => $quantity]);
    }
    $sql = "DELETE FROM wishlist WHERE idProduct = :idProduct AND id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':idProduct' => $idProduct, ':id' => $userId]);

    if (isset($_GET['redirect'])) {
        header("Location: cart.php?success=true");
        exit;
    }
    header("Location: product.php"); 
    exit;
} else {
    header("Location: product.php");
    exit;
}
?>