<?php
require 'koneksi.php';
session_start();

if (!isset($_SESSION['id'])) {
    $_SESSION['wishlist_message'] = "You must be logged in to add items to your wishlist.";
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit;
}

if (isset($_POST['idProduct'])) {
    $idProduct = $_POST['idProduct'];
    $userId = $_SESSION['id'];

    // Cek apakah produk sudah ada di wishlist
    $sql = "SELECT idWishlist FROM wishlist WHERE idProduct = :idProduct AND id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':idProduct' => $idProduct, ':id' => $userId]);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($existing) {
        $_SESSION['wishlist_message'] = "Product is already in your wishlist!";
        header("Location: wishlist.php"); 
        exit;
    } else {
        $sql = "INSERT INTO wishlist (idProduct, id) VALUES (:idProduct, :id)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':idProduct' => $idProduct, ':id' => $userId]);
        header("Location: wishlist.php?success=True"); 
        exit;
    }
} else {
    header("Location: product.php"); // Atau halaman lain yang sesuai
    exit;
}
?>