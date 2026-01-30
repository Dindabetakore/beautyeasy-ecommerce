<?php
require __DIR__ . '/vendor/autoload.php';
session_start();

$client = new Google\Client();
$client->setClientId('803284660670-9bbd31duop1vos1ee9ndo4380cs5618d.apps.googleusercontent.com');
$client->setClientSecret('SENSOR_JANGAN_DIUPLOAD');
$client->setRedirectUri('http://localhost/uts-ppw/login.php');
$client->addScope("email");
$client->addScope("profile");

session_destroy();

if (isset($_SESSION['access_token'])) {
    $client->setAccessToken($_SESSION['access_token']);
    try {
        $client->revokeToken();
    } catch (Exception $e) {
        error_log("Token revocation error: " . $e->getMessage());
    }
}

header('Location: login.php');
exit;
?>