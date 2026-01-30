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
    <title>Cart</title>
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
                <li><a href="#"><img src="assets/cart.png" alt=""></a></li>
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
        <p style="margin-bottom: 30px;">Shopping Cart</p>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Products info</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
            <?php
                require 'koneksi.php';
                if(isset($_GET['success'])) {
                    echo '<div class="success-message">Product added successfully!</div>';
                }
                if (isset($_SESSION['cart_message'])) {
                    echo '<div class="cart-message">' . $_SESSION['cart_message'] . '</div>';
                    unset($_SESSION['cart_message']);
                }

                $sql = "SELECT  
                            c.idCart,
                            c.quantity,
                            p.productName,
                            p.price,
                            p.imageUrl
                        FROM    
                            cart c
                        JOIN   
                            product p ON c.idProduct = p.idProduct
                        WHERE   
                            c.id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([':id' => $_SESSION['id']]);
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $subtotal = 0;

                if (count($results) > 0) {
                    foreach ($results as $row) {
                        $total = $row['price'] * $row['quantity'];
                        $subtotal += $total;
                        echo "<tr>";
                        echo "<td><div class='product-info'>";
                        echo "<img style='width: 187px; height: 166px; object-fit: cover;' src='" . $row['imageUrl'] . "' alt='" . htmlspecialchars($row['productName'], ENT_QUOTES) . "' class='product-assets'>";
                        echo "<div class='product-details'><h3>" . $row['productName'] . "</h3></div></div></td>";
                        echo "<td>Rp" . number_format($row['price'], 0, ',', '.') . "</td>";
                        echo "<td>" . $row['quantity'] . "</td>";
                        echo "<td>Rp" . number_format($total, 0, ',', '.') . "</td>"; ?>
                        <td>
                            <form method='POST' action='remove_from_cart.php'>
                                <input type='hidden' name='idCart' value='<?= $row['idCart'] ?>'>
                                <button type='submit' class='submit-btn-red'>Remove</button>
                            </form>
                        </td>
                        <?php
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>No products found</td></tr>";
                }
                $conn = null;
                ?>
            </tbody>
        </table>
        <?php if (isset($subtotal) && $subtotal > 0): ?>
        <div style="text-align: right; margin-top: 20px;">
            <strong style="font-size: 24px;">Subtotal: Rp<?php echo number_format($subtotal, 0, ',', '.'); ?></strong>
        </div>
        <div style="text-align: right; margin-top: 10px;">
            <form method="POST" action="checkout_display.php">
                <button type="submit" class="btn-checkout">Checkout</button>
            </form>
        </div>
        <?php endif; ?>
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