<?php
require 'koneksi.php';
session_start();

if (isset($_POST['idProduct'])) {
    $productId = $_POST['idProduct'];

    try {
        $conn->beginTransaction();
        $delete_cart_sql = "DELETE FROM cart WHERE idProduct = :idProduct";
        $delete_cart_stmt = $conn->prepare($delete_cart_sql);
        $delete_cart_stmt->execute([':idProduct' => $productId]);

        $sql = "DELETE FROM product WHERE idProduct = :idProduct AND id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':idProduct' => $productId, ':id' => $_SESSION['id']]);

        $conn->commit(); 
        $_SESSION['product_message'] = "Product removed successfully!";
    } catch (PDOException $e) {
        $conn->rollBack();
        $_SESSION['product_error'] = "Error removing product: " . $e->getMessage();
    }
}

header("Location: manage.php");
exit;
?>