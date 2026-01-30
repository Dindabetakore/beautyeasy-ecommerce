<?php
require 'koneksi.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['product-name'];
    $description = $_POST['product-description'];
    $price = $_POST['product-price'];
    $stock = $_POST['stocks'];
    $user_id = $_SESSION['id'];
    $imageUrl = $_POST['product-image-url']; 
    $idKategori = $_POST['product-category'];

    $sql = "INSERT INTO product (productName, description, price, stock, sold, imageUrl, id, idKategori) 
            VALUES (:name, :description, :price, :stock, 0, :imageUrl, :id, :idKategori)";
    $stmt = $conn->prepare($sql);

    $params = [
        ':name' => $name,
        ':description' => $description,
        ':price' => $price,
        ':stock' => $stock,
        ':imageUrl' => $imageUrl,
        ':id' => $user_id,
        ':idKategori' => $idKategori
    ];

    if ($stmt->execute($params)) {
        header("Location: manage.php");
        exit();
    } else {
        echo "Error: " . $stmt->errorInfo()[2];
        error_log("Error adding product: " . $stmt->errorInfo()[2]);
    }
}
?>