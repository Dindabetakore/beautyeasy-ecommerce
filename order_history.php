<?php
session_start();
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order History</title>
    <link rel="stylesheet" href="styles-cart.css">
    <link rel="icon" href="assets/web.png" type="image/x-icon">
</head>
<body>
    <header>
        <img src="assets/logo-black.png" alt="logo" class="logo">
        <nav style="margin-left: -565px">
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
    <div class="shopping-cart">
        <p style="margin-bottom: 30px;">Order History</p>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Order Date</th>
                    <th>Products info</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Review</th>
                </tr>
            </thead>
            <tbody>
            <?php
            require 'koneksi.php';

            $sql = "SELECT o.idOrder, o.orderDate, o.totalAmount, o.status
                    FROM orders o
                    WHERE o.id = :id
                    ORDER BY o.orderDate DESC";
            $stmt = $conn->prepare($sql);
            $stmt->execute([':id' => $_SESSION['id']]);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($orders) > 0) {
                foreach ($orders as $order) {
                    // Ambil detail produk dari order_items
                    $sqlItems = "SELECT oi.idProduct, oi.idOrderItem, oi.quantity, oi.price, p.productName, p.imageUrl
                                 FROM order_items oi
                                 JOIN product p ON oi.idProduct = p.idProduct
                                 WHERE oi.idOrder = :idOrder";
                    $stmtItems = $conn->prepare($sqlItems);
                    $stmtItems->execute([':idOrder' => $order['idOrder']]);
                    $items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

                    if (count($items) > 0) {
                        foreach ($items as $item) {
                            echo "<tr>";
                            echo "<td>#" . $order['idOrder'] . "</td>";
                            echo "<td>" . date("d M Y, H:i", strtotime($order['orderDate'])) . "</td>";
                            echo "<td><div class='product-info'>";
                            echo "<img style='width: 187px; height: 166px; object-fit: cover;' src='" . $item['imageUrl'] . "' alt='" . htmlspecialchars($item['productName'], ENT_QUOTES) . "' class='product-assets'>";
                            echo "<div class='product-details'><h3>" . $item['productName'] . "</h3></div></div></td>";
                            echo "<td>" . $item['quantity'] . "</td>";
                            echo "<td>Rp" . number_format($order['totalAmount'], 0, ',', '.') . "</td>";
                            echo "<td>" . $order['status'] . "</td>";
                            echo "<td>";

                            // Check if the order item has been reviewed
                            $sqlReviewCheck = "SELECT COUNT(*) as reviewCount FROM reviews WHERE idOrderItem = :idOrderItem";
                            $stmtReviewCheck = $conn->prepare($sqlReviewCheck);
                            $stmtReviewCheck->execute([':idOrderItem' => $item['idOrderItem']]);
                            $reviewCount = $stmtReviewCheck->fetch(PDO::FETCH_ASSOC)['reviewCount'];

                            if ($order['status'] == 'Delivered') {
                                if ($reviewCount > 0) {
                                    echo "<span class='reviewed'>Reviewed</span>";
                                } else {
                                    echo "<button class='review-btn' onclick='openReviewPopup(" . $item['idOrderItem'] . ", " . $item['idProduct'] . ")'>Review</button>";
                                }
                            } else {
                                echo "<span class='not-delivered'>Not Delivered</span>";
                            }

                            echo "</td>";
                            echo "</tr>";
                        }
                    }
                }
            } else {
                echo "<tr><td colspan='7'>No orders found</td></tr>";
            }
            $conn = null;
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
    <div id="review-popup" class="popup">
        <div class="popup-content">
            <span class="close" onclick="closeReviewPopup()">&times;</span>
            <h2>Write a Review</h2>
            <form id="review-form" method="POST" action="submit_review.php">
                <input type="hidden" name="order_id" id="order_id">
                <input type="hidden" name="idProduct" id="idProduct">
                <label for="rating">Rating:</label>
                <select name="rating" id="rating" required>
                    <option value="1">1</option>
                    <option value="2">2</option>
                    <option value="3">3</option>
                    <option value="4">4</option>
                    <option value="5" selected>5</option>
                </select>
                <label for="reviewText">Review:</label>
                <textarea name="reviewText" id="reviewText" rows="4" required></textarea>
                <button type="submit" class="submit-review-btn">Submit</button>
            </form>
        </div>
    </div>
    <style>
        .review-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            color: white;
            font-size: 14px;
            background-color: #24a0ed;
        }
        .reviewed {
            color: green;
            font-weight: bold;
        }
        .not-delivered {
            color: red;
            font-weight: bold;
        }
        .popup {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.6);
        }
        .popup-content {
            background-color: #fefefe;
            margin: 10% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            animation: fadeIn 0.3s;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: black;
            text-decoration: none;
            cursor: pointer;
        }
        .submit-review-btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        .submit-review-btn:hover {
            background-color: #45a049;
        }
        label {
            display: block;
            margin-top: 10px;
            font-size: 14px;
        }
        select, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
    </style>
    <script>
        function openReviewPopup(orderId, productId) {
            document.getElementById('order_id').value = orderId;
            document.getElementById('idProduct').value = productId;
            document.getElementById('review-popup').style.display = 'block';
        }

        function closeReviewPopup() {
            document.getElementById('review-popup').style.display = 'none';
        }
    </script>
</body>
</html>