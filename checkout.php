<?php
require 'koneksi.php';
session_start();

$user_id = $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // $alamat = $_POST['alamat'];
    // $no_hp = $_POST['No.HP'];
    // $provinsi = $_POST['provinsi'];
    // $kota = $_POST['kota'];
    // $nama_paket = $_POST['nama_paket'];
    // $payment_method = $_POST['payment_method'];
    // $subtotal = $_POST['subtotal'];
    // $shippingCost = $_POST['shippingCost'];
    $totalPayment = $_POST['totalPayment'];

    try {
        $conn->beginTransaction();

        // Ambil item dari keranjang
        $sql = "SELECT c.idProduct, c.quantity, p.price, p.stock 
                FROM cart c 
                JOIN product p ON c.idProduct = p.idProduct 
                WHERE c.id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $user_id]);
        $cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($cartItems) === 0) {
            $_SESSION['checkout_message'] = "Your cart is empty.";
            header("Location: cart.php");
            exit;
        }

        // Validate stock before proceeding
        foreach ($cartItems as $item) {
            if ($item['quantity'] > $item['stock']) {
                $_SESSION['checkout_error'] = "Insufficient stock for product ID: " . $item['idProduct'];
                $conn->rollBack();
                header("Location: cart.php");
                exit;
            }
        }

        // 1. Masukkan data ke tabel orders
        $insertOrderSql = "INSERT INTO orders (id, totalAmount, status) 
                           VALUES (:id, :totalAmount, 'Pending')";
        $insertOrderStmt = $conn->prepare($insertOrderSql);
        $insertOrderStmt->execute([
            ':id' => $user_id,
            ':totalAmount' => $totalPayment,
        ]);

        // Ambil ID order yang baru saja di-insert
        $orderId = $conn->lastInsertId();

        // 2. Masukkan data ke tabel order_items
        foreach ($cartItems as $item) {
            $idProduct = $item['idProduct'];
            $quantity = $item['quantity'];
            $unitPrice = $item['price'];

            $insertOrderItemSql = "INSERT INTO order_items (idOrder, idProduct, quantity, price) 
                                   VALUES (:idOrder, :idProduct, :quantity, :price)";
            $insertOrderItemStmt = $conn->prepare($insertOrderItemSql);
            $insertOrderItemStmt->execute([
                ':idOrder' => $orderId,
                ':idProduct' => $idProduct,
                ':quantity' => $quantity,
                ':price' => $unitPrice
            ]);

            // 3. Update stok dan jumlah terjual di tabel product
            $updateProductSql = "UPDATE product SET stock = stock - :quantity, sold = sold + :quantity 
                                 WHERE idProduct = :idProduct";
            $updateProductStmt = $conn->prepare($updateProductSql);
            $updateProductStmt->execute([
                ':quantity' => $quantity,
                ':idProduct' => $idProduct
            ]);
        }

        $deleteCartSql = "DELETE FROM cart WHERE id = :id";
        $deleteCartStmt = $conn->prepare($deleteCartSql);
        $deleteCartStmt->execute([':id' => $user_id]);

        $conn->commit();
        $_SESSION['checkout_message'] = "Checkout successful!";
        header("Location: order_history.php");
        exit;

    } catch (PDOException $e) {
        // $conn->rollBack();
        // $_SESSION['checkout_error'] = "Error during checkout: " . $e->getMessage();
        // header("Location: cart.php");
        // exit;
    }
}
?>