<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['order_id'], $_POST['idProduct'], $_POST['rating'], $_POST['reviewText'])) {
        $order_id = $_POST['order_id'];
        $idProduct = $_POST['idProduct'];
        $rating = $_POST['rating'];
        $reviewText = $_POST['reviewText'];
        try {
            $sql = "INSERT INTO reviews (idOrderItem, idProduct, id, rating, reviewText) VALUES (:idOrderItem, :idProduct, :id, :rating, :reviewText)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':idOrderItem' => $order_id, ':idProduct' => $idProduct, ':id' => $_SESSION['id'], ':rating' => $rating, ':reviewText' => $reviewText]);

            $_SESSION['review_message'] = "Review submitted successfully.";
        } catch (PDOException $e) {
            error_log("Error inserting review: " . $e->getMessage());
            $_SESSION['review_error'] = "Failed to submit review.";
        }
    } else {
        $_SESSION['review_error'] = "All fields are required.";
    }
}

header('Location: order_history.php');
exit;
?>