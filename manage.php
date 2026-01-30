<?php session_start();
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
    <title>Manage Product</title>
    <link rel="stylesheet" href="styles-manage.css">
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
            <a href="Profile.php" class="nav-link">Profile</a>
            <a href="#" class="nav-link active">Manage your products</a>
            <a href="manage_order.php" class="nav-link">Manage products ordered</a>
        </div>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Products info</th>
                    <th>Price</th>
                    <th>Stocks</th>
                    <th>Sold</th>
                    <th>Remove</th>
                    <th>Edit</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require 'koneksi.php';
                $stmt = $conn->prepare("SELECT * FROM product where id = :id");
                $stmt->execute([':id' => $_SESSION['id']]);

                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (isset($_SESSION['product_message'])) {
                    echo '<div class="product-message">' . $_SESSION['product_message'] . '</div>';
                    unset($_SESSION['product_message']);
                }
                if (isset($_SESSION['product_error'])) {
                    echo '<div class="product-error">' . $_SESSION['product_error'] . '</div>';
                    unset($_SESSION['product_error']);
                }

                if (count($results) > 0) {
                    foreach ($results as $row) {
                        echo "<tr>";
                        echo "<td><div class='product-info'>";
                        echo "<img style='width: 187px; height: 166px; object-fit: cover;' src='" . $row['imageUrl'] . "' alt='" . htmlspecialchars($row['productName'], ENT_QUOTES) . "' class='product-assets'>";
                        echo "<div class='product-details'><h3>" . $row['productName'] . "</h3></div></div></td>";
                        echo "<td>Rp" . number_format($row['price'], 0, ',', '.') . "</td>";
                        echo "<td>" . $row['stock'] . "</td>";
                        echo "<td>" .$row['sold'] . "</td>"; ?>
                        <td>
                            <form method='POST' action='remove_product.php'>
                                <input type='hidden' name='idProduct' value='<?= $row['idProduct'] ?>'>
                                <button type='submit' class='submit-btn-red'>Remove</button>
                            </form>
                        </td>
                        <?php
                        echo "<td>";
                        echo "<form method='POST' action='popup_edit.php'>";
                        echo "<input type='hidden' name='idProduct' value='" . $row['idProduct'] . "'>";
                        echo "<button type='submit' class='edit-btn'>Edit</button>"; 
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No products found</td></tr>";
                }
                $conn = null;
                ?>
            </tbody>
        </table>
        <a href="popup.php" class="add-product-button">Add New Product</a>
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