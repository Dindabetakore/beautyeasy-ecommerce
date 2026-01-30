<?php
require 'koneksi.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST["name"];
    $gender = isset($_POST["gender"]) ? $_POST["gender"] : null;
    $email = $_POST["email"];

    $user_id = $_SESSION['id'];

    $sql = "UPDATE user SET email = :email, full_name = :name, gender = :gender WHERE id = :id";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':email' => $email,
            ':name' => $name,
            ':gender' => $gender,
            ':id' => $user_id
        ]);
        
        header('Location: Profile.php?update=success');
        $_SESSION['email'] = $email;
        $_SESSION['full_name'] = $name;
        $_SESSION['gender'] = $gender;
        exit();
    } catch (PDOException $e) {
        error_log("Error updating profile: " . $e->getMessage());
        header('Location: Profile.php?update=error');
        exit();
    }
}
?>