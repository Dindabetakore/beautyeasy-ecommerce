<?php
session_start();
if(!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}
require 'koneksi.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage ordered products</title>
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
            <a href="manage.php" class="nav-link">Manage your products</a> 
            <a href="#" class="nav-link active">Manage products ordered</a>
        </div>
        <table class="products-table">
            <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer Name</th>
                <th>Product Name</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Status</th>
                <th>Order Date</th>
            </tr>
            </thead>
            <tbody>
                <?php
                // Query to get order data from order_items table using PDO
                $sql = "SELECT o.idOrder AS order_id, u.full_name AS customer_name, p.productName AS product_name, oi.quantity, oi.price, o.status, o.orderDate
                        FROM order_items oi
                        JOIN orders o ON oi.idOrder = o.idOrder
                        JOIN product p ON oi.idProduct = p.idProduct and p.id = :id
                        JOIN user u ON o.id = u.id";

                // Execute query using PDO
                try {
                    $stmt = $conn->prepare($sql);
                    $stmt->execute([':id' => $_SESSION['id']]);

                    if ($stmt->rowCount() > 0) {
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>";
                            echo "<td>" . $row['order_id'] . "</td>";
                            echo "<td>" . $row['customer_name'] . "</td>";
                            echo "<td>" . $row['product_name'] . "</td>";
                            echo "<td>" . $row['quantity'] . "</td>";
                            echo "<td>Rp" . number_format($row['price'], 0, ',', '.') . "</td>";
                            echo "<td>";
                            echo "<form method='POST' action='update_order_status.php'>";
                            echo "<input type='hidden' name='order_id' value='" . $row['order_id'] . "'>";
                            echo "<select name='status' class='status-dropdown'>";
                            $statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
                            foreach ($statuses as $status) {
                                $selected = $row['status'] == $status ? 'selected' : '';
                                echo "<option value='$status' $selected>$status</option>";
                            }
                            echo "</select>";
                            echo "<button type='submit' class='status-update-btn'>Update</button>";
                            echo "</form>";
                            echo "</td>";
                            echo "<td>" . $row['orderDate'] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center;'>No orders found</td></tr>";
                    }
                } catch (PDOException $e) {
                    echo "<tr><td colspan='7' style='text-align: center; color: red;'>Query failed: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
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
    <style>
        .status-dropdown {
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .status-update-btn {
            margin-left: 10px;
            padding: 5px 10px;
            border: none;
            background-color: #4CAF50;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        .status-update-btn:hover {
            background-color: #45a049;
        }
    </style>
</body>
</html>