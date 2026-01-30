<?php
require 'koneksi.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idProduct'])) {
    $productId = $_POST['idProduct'];
    $name = $_POST['product-name'];
    $description = $_POST['product-description'];
    $price = $_POST['product-price'];
    $stock = $_POST['stocks'];
    $imageUrl = $_POST['product-image-url'];
    $idKategori = $_POST['product-category'];

    try {
        $sql = "UPDATE product 
                SET productName = :name, description = :description, price = :price, stock = :stock, imageUrl = :imageUrl, idKategori = :idKategori
                WHERE idProduct = :idProduct AND id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':price' => $price,
            ':stock' => $stock,
            ':imageUrl' => $imageUrl,
            ':idProduct' => $productId,
            ':id' => $_SESSION['id'],
            ':idKategori' => $idKategori
        ]);

        $_SESSION['product_message'] = "Product updated successfully!";
    } catch (PDOException $e) {
        $_SESSION['product_error'] = "Error updating product: " . $e->getMessage();
    }

    header("Location: manage.php");
    exit();
}
?>