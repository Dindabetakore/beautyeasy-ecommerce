<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['idWishlist'])) {
    $idWishlist = $_POST['idWishlist'];

    try {
        $sql = "DELETE FROM wishlist WHERE idWishlist = :idWishlist";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':idWishlist', $idWishlist);
        $stmt->execute();

        $_SESSION['wishlist_message'] = "Product removed from wishlist successfully!";
        header("Location: wishlist.php"); 
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header("Location: wishlist.php");
    exit;
}
?>