<?php
require 'koneksi.php';
require __DIR__ . '/vendor/autoload.php';
session_start();

$client = new Google\Client();
$client->setClientId('803284660670-9bbd31duop1vos1ee9ndo4380cs5618d.apps.googleusercontent.com');
$client->setClientSecret('SENSOR_JANGAN_DIUPLOAD');
$client->setRedirectUri('http://localhost/uts-ppw/login.php');
$client->addScope("email");
$client->addScope("profile");

$httpClient = new \GuzzleHttp\Client([
    'verify' => false, // Menonaktifkan verifikasi SSL (Tidak Direkomendasikan untuk Produksi)
]);
$client->setHttpClient($httpClient);

$auth_url = $client->createAuthUrl();

$error_message = "";
$captcha_code = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, 6);

if (isset($_GET['register']) && $_GET['register'] === 'true') {
    $success_message = "Registered successfully! Please log in.";
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_email = $_POST['email'];
    $login_password = $_POST['password'];
    $captcha_input = $_POST['captcha'];

    if (strtolower($captcha_input) != strtolower($_SESSION['captcha'])) {
        $error_message = 'Invalid captcha.';
    } else {
        $stmt = $conn->prepare('SELECT * FROM user WHERE email = :email');
        $stmt->execute(['email' => $login_email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($login_password, $user['password'])) {
            $_SESSION['email'] = $login_email;
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['id'] = $user['id'];
            $_SESSION['gender'] = $user['gender'];
            $_SESSION['pfpUrl'] = $user['pfpUrl'];
            header('Location: index.php');
            exit;
        } else {
            $error_message = 'Invalid email or password.';
        }
    }
}

if (isset($_GET['code'])) {
    $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
    if (isset($token['access_token'])) {
        $client->setAccessToken($token['access_token']);
        $oauth = new Google\Service\Oauth2($client);
        $userinfo = $oauth->userinfo->get();

        $google_email = $userinfo->email;
        $google_name = $userinfo->name;

        $stmt = $conn->prepare('SELECT * FROM user WHERE email = :email');
        $stmt->execute(['email' => $google_email]);
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existingUser) {
            $_SESSION['email'] = $google_email;
            $_SESSION['full_name'] = $existingUser['full_name'];
            $_SESSION['id'] = $existingUser['id'];
            $_SESSION['pfpUrl'] = $existingUser['pfpUrl'];
            $_SESSION['gender'] = $user['gender'];
            header('Location: index.php');
            exit;
        } else {
            try {
                $stmt = $conn->prepare('INSERT INTO user (email, full_name, password) VALUES (:email, :full_name, :password)');
                $stmt->execute([
                    'email' => $google_email,
                    'full_name' => $google_name,
                    'password' => null
                ]);
                
                $_SESSION['id'] = $conn->lastInsertId();
                $_SESSION['email'] = $google_email;
                $_SESSION['full_name'] = $google_name;
                $_SESSION['gender'] = null;
                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                $error_message = "Error registering user: " . $e->getMessage();
            }
        }
    } else {
        $error_message = "Failed to get access token from Google.";
    }
}

$_SESSION['captcha'] = $captcha_code;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="styles-logreg.css">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@400;600&display=swap" rel="stylesheet">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Beauteasy</title>
    <link rel="icon" href="assets/web.png" type="image/x-icon">
</head>
<body>
    <div class="Rectangle">
        <div class="Form-section">
            <div class="CreateAccount-text">Login your Account</div>
            <div class="Form-section2">
                <a href="<?php echo $auth_url; ?>" class="SignUpWithGoogle-box">
                    <img class="Google" src="assets/google.png" alt="Login with Google">
                    <div class="SignUpWithGoogle">Login with Google</div>
                </a>
                <div class="Or">-OR-</div>

                <?php if (!empty($error_message)): ?>
                    <p style="color: red;"><?php echo $error_message; ?></p>
                <?php endif; ?>

                <?php if (!empty($success_message)): ?>
                    <p style="color: green;"><?php echo $success_message; ?></p>
                <?php endif; ?>

                <form class="Form-section3" action="login.php" method="post">
                    <div class="Form-section4-1">
                        <div class="Frame5">
                            <input type="email" name="email" placeholder="Email" required>
                        </div>
                        <div class="Frame5">
                            <input type="password" name="password" placeholder="Password" required>
                        </div>
                    </div>
                    <div class="captcha-container">
                        <span class="captcha-text" inert><?php echo strtolower($_SESSION['captcha']); ?></span>
                    </div>
                    <div class="Frame5">
                        <input type="text" name="captcha" placeholder="Enter CAPTCHA" required>
                    </div>
                    <div class="Form-section5">
                        <button type="submit" class="Button-CreateAccount">
                            <div class="CreateAccount">Login</div>
                        </button>
                        <div class="AlreadyHaveAccountLogIn">
                            <span>Don't have an account? </span><a href="register.php"><span class="login">Register</span></a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="Logo">
        <img class="Gambar-logo" src="assets/Beauteasy.png"> 
    </div>
    <div class="Welcome">Welcome to Beauteasy!</div>
    <div class="Slogan">Let’s Dive into Effortless Beauty</div>
    <img class="Pic" src="assets/iconLogin.png" />
</body>
</html>