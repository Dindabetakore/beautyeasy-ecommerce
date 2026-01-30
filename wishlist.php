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
    <title>Wishlist</title>
    <link rel="stylesheet" href="styles-cart.css">
    <link rel="icon" href="assets/web.png" type="image/x-icon">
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
                <li><a href="#"><img src="assets/love.png" alt=""></a></li>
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
        <p style="margin-bottom: 30px;">Wishlist</p>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Products info</th>
                    <th>Price</th>
                    <th></th>
                    <th></th>
                    <th>Remove</th>
                    <th>Add to Cart</th>
                </tr>
            </thead>
            <tbody>
            <?php
                require 'koneksi.php';
                if(isset($_GET['success'])) {
                    echo '<div class="success-message">Product added successfully!</div>';
                }
                if (isset($_SESSION['wishlist_message'])) { 
                    echo '<div class="success-message">' . $_SESSION['wishlist_message'] . '</div>';
                    unset($_SESSION['wishlist_message']);
                }

                $sql = "SELECT  
                            w.idWishlist,
                            p.idProduct,
                            p.productName,
                            p.price,
                            p.imageUrl
                        FROM    
                            wishlist w
                        JOIN   
                            product p ON w.idProduct = p.idProduct
                        WHERE   
                            w.id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([':id' => $_SESSION['id']]);
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($results) > 0) {
                    foreach ($results as $row) {
                        echo "<tr>";
                        echo "<td><div class='product-info'>";
                        echo "<img style='width: 187px; height: 166px; object-fit: cover;' src='" . $row['imageUrl'] . "' alt='" . htmlspecialchars($row['productName'], ENT_QUOTES) . "' class='product-assets'>";
                        echo "<div class='product-details'><h3>" . $row['productName'] . "</h3></div></div></td>";
                        echo "<td>Rp" . number_format($row['price'], 0, ',', '.') . "</td>";
                        echo "<td></td>"; // Kosongkan kolom Qty
                        echo "<td></td>"; // Kosongkan kolom Total
                        ?>
                        <td>
                            <form method='POST' action='remove_from_wishlist.php'>
                                <input type='hidden' name='idWishlist' value='<?= $row['idWishlist'] ?>'>
                                <button type='submit' class='submit-btn-red'>Remove</button>
                            </form>
                        </td>
                        <td>
                            <form action="add_to_cart.php?redirect=True" method="POST">
                                <input type="hidden" name ="idProduct" value="<?= $row['idProduct'] ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="submit-btn-green">Add to Cart</button>
                            </form>
                        </td>
                        <?php
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6'>No products found in your wishlist</td></tr>"; // Ubah colspan menjadi 5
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
</body>
</html>