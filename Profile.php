<?php
session_start();
if(!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="styles-profile.css">
    <link rel="icon" href="assets/web.png" type="image/x-icon">
    <style>
        .profile-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .profile-info {
            flex-grow: 1;
        }
        .order-history-button {
            margin-left: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<header>
        <img src="assets/logo-black.png" alt="logo" class="logo">
        <nav style="margin-left: -565px;">
            <ul>
                <li class="active"><a href="index.php">Home</a></li>
                <li><a href="product.php">Products</a></li>
            </ul>
        </nav>
        <nav>
            <ul>
                <li><a href="cart.php"><img src="assets/cart.png" alt=""></a></li>
                <li><a href="wishlist.php"><img src="assets/love.png" alt=""></a></li>
                <li><a href="Profile.php">
                    <?php
                        $profileImagePath = 'assets/user.png';

                        if (isset($_SESSION['pfpUrl']) && $_SESSION['pfpUrl']) {
                            echo '<img src="' . $_SESSION['pfpUrl'] . '" alt="Profile Picture">';
                        } else {
                            echo '<img src="' . $profileImagePath . '" alt="Profile Picture">';
                        }
                    ?>
                </a></li>
                <li><a href="logout.php"><img src="assets/logout.png" alt=""></a></li>
            </ul>
        </nav>
    </header>

    <div class="profile-container">
        <div class="profile-header">
            <?php
                $profileImagePath = 'assets/user.png';

                if (isset($_SESSION['pfpUrl']) && $_SESSION['pfpUrl']) {
                    echo '<img src="' . $_SESSION['pfpUrl'] . '" alt="Profile Picture" class="profile-picture-large">';
                } else {
                    echo '<img src="' . $profileImagePath . '" alt="Profile Picture" class="profile-picture-large">';
                }
            ?>
            <div class="profile-info">
                <h1>
                    <?php echo $_SESSION['full_name']; ?>
                </h1>
                <div class="profile-rating">
                    <span class="star">★★★★★</span>
                    <span>5/5</span>
                </div>
            </div>
            <a href="order_history.php" class="order-history-button">Order History</a>
        </div>

    <div class="navigation">
        <a href="Profile.php" class="nav-link active">Profile</a>
        <a href="manage.php" class="nav-link">Manage your products</a>
        <a href="manage_order.php" class="nav-link">Manage products ordered</a>
    </div>

    <div class="profile-content-wrapper">
        <div class="profile-content">
            <div class="profile-photo-section">
                <?php
                $profileImagePath = 'assets/user.png';

                if (isset($_SESSION['pfpUrl']) && $_SESSION['pfpUrl']) {
                    echo '<img src="' . $_SESSION['pfpUrl'] . '" alt="Profile Picture" class="profile-picture-large">';
                } else {
                    echo '<img src="' . $profileImagePath . '" alt="Profile Picture" class="profile-picture-large">';
                }
                ?>
                <form action="upload_pfp.php" method="post">
                    <div class="flex-profile">
                        <input style="margin-bottom: -16px" type="url" name="profile_picture_url" placeholder="Enter profile picture URL" required><br><br>
                        <button type="submit" class="save-button" style="background-color: #24a0ed; margin-top: -8px">Upload</button>
                    </div>
                </form>
            </div>

            <div class="edit-profile-section">
                <h2>Edit Profile</h2>
                <form action="save_profile.php" method="post">
                    <div class="profile-detail">
                        <span class="label">Name:</span>
                        <input type="text" name="name" value="<?php echo $_SESSION['full_name']; ?>">
                    </div>
                    <div class="profile-detail">
                        <span class="label">Gender:</span>
                        <select name="gender">
                            <option value="" <?php if ($_SESSION['gender'] == null || !isset($_SESSION['gender'])) echo "selected"; ?>>Select Gender</option> 
                            <option value="Female" <?php if ($_SESSION['gender'] == "Female") echo "selected"; ?>>Female</option>
                            <option value="Male" <?php if ($_SESSION['gender'] == "Male") echo "selected"; ?>>Male</option>
                            <option value="Other" <?php if ($_SESSION['gender'] == "Other") echo "selected"; ?>>Other</option>
                        </select>
                    </div>
                    <div class="profile-detail">
                        <span class="label">Email:</span>
                        <input type="email" name="email" value="<?php echo $_SESSION['email']; ?>">
                    </div>
                    <button type="submit" class="save-button">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
    

<footer class="footer">
        <div class="footer-logo">
            <img src="assets/logo.png" class="logo" alt="Beauteasy Logo">
        </div>
        <div class="footer-section">
            <h3>Home</h3>
            <ul>
                <li><a href="#">Recommendation</a></li>
                <li><a href="#">Trip Categories</a></li>
                <li><a href="#">Testimonial</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>Products</h3>
            <ul>
                <li><a href="#">Face</a></li>
                <li><a href="#">Eyes</a></li>
                <li><a href="#">Lips</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>Brands</h3>
            <ul>
                <li><a href="#">Best Sellers</a></li>
                <li><a href="#">Top Locals</a></li>
                <li><a href="#">International</a></li>
            </ul>
        </div>
        <div class="footer-section">
            <h3>About Us</h3>
            <ul>
                <li><a href="#">Career</a></li>
                <li><a href="#">Contact</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Privacy & Policy</a></li>
                <li><a href="#">Terms & Conditions</a></li>
            </ul>
        </div>
        <div class="footer-social">
            <a href="#"><img src="assets/instagram.png" alt="Instagram"></a>
            <a href="#"><img src="assets/facebook.png" alt="Facebook"></a>
            <a href="#"><img src="assets/tiktok.png" alt="TikTok"></a>
            <a href="#"><img src="assets/youtube.png" alt="YouTube"></a>
        </div>
    </footer>
</body>
</html>