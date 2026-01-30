<?php
require 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['profile_picture_url'])) {
    $user_id = $_SESSION['id'];
    $imageUrl = $_POST['profile_picture_url'];

    try {
        $sql = "UPDATE user SET pfpUrl = :imageUrl WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':imageUrl' => $imageUrl,
            ':id' => $user_id
        ]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['pfpUrl'] = $imageUrl;
            header('Location: Profile.php?upload=success');
        } else {
            header('Location: Profile.php?upload=error');
        }
        exit();
    } catch (PDOException $e) {
        error_log("Error uploading profile picture: " . $e->getMessage());
        header('Location: Profile.php?upload=error');
        exit();
    }
} else {
    header('Location: Profile.php');
    exit();
}
?>