<?php 
require 'koneksi.php'; 
session_start();  

if (!isset($_SESSION['id'])) { 
    header('Location: login.php'); 
    exit; 
}

$searchKeyword = isset($_GET['search']) ? $_GET['search'] : ''; 
$searchCondition = ''; 
if (!empty($searchKeyword)) { 
    $searchCondition = " AND (productName LIKE :keyword OR price LIKE :keyword)"; 
}

$categoryId = isset($_GET['category']) ? $_GET['category'] : ''; 
$categoryCondition = ''; 
if (!empty($categoryId)) { 
    $categoryCondition = " AND idKategori = :categoryId"; 
}

$sqlCategory = "SELECT idKategori, namaKategori FROM kategori";
$stmtCategory = $conn->prepare($sqlCategory);
$stmtCategory->execute();
$categories = $stmtCategory->fetchAll(PDO::FETCH_ASSOC);

$sql = "SELECT idProduct, productName, price, imageUrl, sold 
        FROM product 
        WHERE id != :id" . $searchCondition . $categoryCondition . " 
        ORDER BY sold DESC";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':id', $_SESSION['id']); 

if (!empty($searchCondition)) { 
    $keywordParam = "%" . $searchKeyword . "%"; 
    $stmt->bindValue(':keyword', $keywordParam); 
}
if (!empty($categoryCondition)) { 
    $stmt->bindValue(':categoryId', $categoryId); 
}

$stmt->execute(); 
$products = $stmt->fetchAll(PDO::FETCH_ASSOC); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="styles-product.css">
    <link rel="icon" href="assets/web.png" type="image/x-icon">
    <style>
        .search-container {
            display: flex;
            align-items: center;
            margin-left: 20px;
        }
        .search-container input[type=text] {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
        }
        .search-container button {
            padding: 8px 12px;
            background-color: #FF9AB7;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-left: 5px;
            transition: background-color 0.3s ease;
        }
        .search-container button:hover {
            background-color: #FF6B95;
        }
        .category-filter {
            display: flex;
            margin: 20px 0;
        }
        .filter-btn {
            text-decoration: none;
            background-color: #FF9AB7;
            color: white;
            padding: 10px 15px;
            border-radius: 60px;
            margin: 0 5px;
            font-size: 16px;
            transition: background-color 0.3s ease;
        }
        .filter-btn:hover {
            background-color: #FF6B95;
        }
        .filter-btn.active {
            background-color: #FF6B95;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <img src="assets/logo-black.png" alt="logo" class="logo">
        <nav style="margin-right: 10px; margin-left: -120px">
            <ul>
                <li class="active"><a href="index.php">Home</a></li>
                <li><a href="product.php">Products</a></li>
            </ul>
        </nav>
        <div class="search-container">
            <form action="product.php" method="GET">
                <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($searchKeyword) ?>">
                <input type="hidden" name="category" value="<?= htmlspecialchars($categoryId) ?>">
                <button type="submit">Search</button>
            </form>
        </div>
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

    <div class="recommended-product">
        <p style="margin-bottom: 30px;">Products</p>
        <div class="category-filter">
            <a href="product.php" class="filter-btn <?= empty($categoryId) ? 'active' : '' ?>">All Products</a>
            <?php foreach ($categories as $category): ?>
            <a href="product.php?category=<?= $category['idKategori'] ?><?= !empty($searchKeyword) ? '&search=' . urlencode($searchKeyword) : '' ?>" 
            class="filter-btn <?= $categoryId == $category['idKategori'] ? 'active' : '' ?>">
                <?= htmlspecialchars($category['namaKategori']) ?>
            </a>
            <?php endforeach; ?>
        </div>
        <div class="catalogue">
        <?php if (empty($products)): ?>
            <p>No products found.</p>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
            <div class="product">
                <a href="details.php?idProduct=<?= $product['idProduct'] ?>">
                    <img class="product-image" src="<?= $product['imageUrl'] ?>" width="292" height="382" alt="<?= $product['productName'] ?>">
                </a>
                <p style="font-weight: 500;"><?= $product['productName'] ?></p>
                <p style="font-weight: 500; font-size: 16px">Sold: <?= $product['sold'] ?></p>
                <p style="margin-top: 10px; margin-bottom: 10px;">Rp <?= number_format($product['price'], 0, ',', '.') ?></p>
                <a href="details.php?idProduct=<?= $product['idProduct'] ?>"><button class="details-btn">View Details</button></a>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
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