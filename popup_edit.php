<?php
session_start();
require 'koneksi.php';

if(!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_POST['idProduct'])) {
    header("Location: manage.php"); 
    exit;
}

$productId = $_POST['idProduct'];

try {
    $sql = "SELECT * FROM product JOIN kategori USING(idKategori) WHERE idProduct = :idProduct AND id = :id"; 
    $stmt = $conn->prepare($sql);
    $stmt->execute([':idProduct' => $productId, ':id' => $_SESSION['id']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        header("Location: manage.php"); 
        exit;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link rel="stylesheet" href="styles-popup.css">
    <link rel="stylesheet" href="styles-manage.css">
    <link rel="icon" href="assets/web.png" type="image/x-icon">
</head>
<body>

<header>
        <img src="assets/logo-black.png" alt="logo" class="logo">
        <nav style="margin-right: 500px;">
            <ul>
                <li class="active"><a href="index.php">Home</a></li>
                <li><a href="product.php">Products</a></li>
                <li><a href="#">About</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
        <nav>
            <ul>
                <li><a href="cart.php"><img src="assets/cart.png" alt=""></a></li>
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
                    <?= $_SESSION['full_name']; ?>
                    <span class="verified-badge">✓</span>
                </h1>
                <div class="profile-rating">
                    <span class="star">★★★★★</span>
                    <span>5/5</span>
                </div>
            </div>
        </div>
        <div class="navigation">
            <a href="Profile.php" class="nav-link">Profile</a>
            <a href="ManageProduct.php" class="nav-link active">Manage your products</a>
        </div>
        <table class="products-table">
            <thead>
                <tr>
                    <th>Products info</th>
                    <th>Price</th>
                    <th>Stocks</th>
                    <th>Sold</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require 'koneksi.php';
                $sql = "SELECT p.*, k.namaKategori 
                        FROM product p 
                        JOIN kategori k USING(idKategori)
                        WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([':id' => $_SESSION['id']]);
                $sqlCategory = "SELECT idKategori, namaKategori FROM kategori";
                $stmtCategory = $conn->prepare($sqlCategory);
                $stmtCategory->execute();
                $categories = $stmtCategory->fetchAll(PDO::FETCH_ASSOC);

                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($results) > 0) {
                    foreach ($results as $row) {
                        echo "<tr>";
                        echo "<td><div class='product-info'>";
                        echo "<img style='width: 187px; height: 166px; object-fit: cover;' src='" . $row['imageUrl'] . "' alt='" . htmlspecialchars($row['productName'], ENT_QUOTES) . "' class='product-assets'>";
                        echo "<div class='product-details'><h3>" . $row['productName'] . "</h3></div></div></td>";
                        echo "<td>Rp" . number_format($row['price'], 0, ',', '.') . "</td>";
                        echo "<td>" . $row['stock'] . "</td>";
                        echo "<td>" .$row['sold'] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No products found</td></tr>";
                }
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

    <div class="popup-container">
        <div class="popup">
          <form action="edit_product.php" method="POST">
            <h2>Edit Product</h2>
            <input type="hidden" name="idProduct" value="<?= $product['idProduct']; ?>">
            <div class="form-group">
              <label for="product-name">Product Name:</label>
              <input type="text" name='product-name' id="product-name" value="<?= $product['productName']; ?>">
            </div>
            <div class="form-group">
              <label for="product-description">Product Description:</label>
              <textarea name="product-description" id="product-description"><?= $product['description']; ?></textarea>
            </div>
            <div class="form-group">
              <label for="product-image-url">Product Image URL:</label>
              <input type="url" name="product-image-url" id="product-image-url" value="<?= $product['imageUrl']; ?>">
            </div>
            <div class="form-group">
              <label for="product-price">Price:</label>
              <input type="text" name="product-price" id="product-price" value="<?= $product['price']; ?>">
            </div>
            <div class="form-group">
              <label for="product-stock">Stocks:</label>
              <input type="text" name="stocks" id="product-stock" value="<?= $product['stock']; ?>">
            </div>
            <div class="form-group">
                    <label for="product-category">Category:</label>
                    <select name="product-category" id="product-category">
                        <option value="<?= $product['idKategori'] ?>" selected><?= $product['namaKategori']; ?></option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['idKategori'] ?>"><?= htmlspecialchars($category['namaKategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <button type="submit" class="submit-btn">Save Changes</button>
            <a href="manage.php" class="cancel">Cancel</a>
          </form>
        </div>
    </div>
</body>
</html>