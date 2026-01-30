<?php
require 'koneksi.php';
session_start();

if(!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

if (!isset($_GET['idProduct'])) {
    header("Location: product.php");
    exit;
}

$idProduct = $_GET['idProduct'];

try {
    $sql = "SELECT p.*, u.full_name, u.pfpUrl FROM product p JOIN user u ON p.id = u.id WHERE p.idProduct = :idProduct";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':idProduct' => $idProduct]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        header("Location: product.php");
        exit;
    }

    // Fetch reviews and ratings
    $sqlReviews = "SELECT r.*, u.full_name, u.pfpUrl FROM reviews r JOIN user u ON r.id = u.id WHERE r.idProduct = :idProduct ORDER BY r.reviewDate DESC";
    $stmtReviews = $conn->prepare($sqlReviews);
    $stmtReviews->execute([':idProduct' => $idProduct]);
    $reviews = $stmtReviews->fetchAll(PDO::FETCH_ASSOC);

    // Calculate average rating
    $sqlAvgRating = "SELECT AVG(rating) as avgRating FROM reviews WHERE idProduct = :idProduct";
    $stmtAvgRating = $conn->prepare($sqlAvgRating);
    $stmtAvgRating->execute([':idProduct' => $idProduct]);
    $avgRating = $stmtAvgRating->fetch(PDO::FETCH_ASSOC)['avgRating'];
    $avgRating = $avgRating ? $avgRating : 0;

    // Fetch rating breakdown
    $sqlRatingBreakdown = "
        SELECT rating, COUNT(*) as count 
        FROM reviews 
        WHERE idProduct = :idProduct 
        GROUP BY rating 
        ORDER BY rating DESC";
    $stmtRatingBreakdown = $conn->prepare($sqlRatingBreakdown);
    $stmtRatingBreakdown->execute([':idProduct' => $idProduct]);
    $ratingBreakdown = $stmtRatingBreakdown->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" /> 
    <link rel="stylesheet" href="styles-details.css"> 
    <title>Beauteasy</title>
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

    <main>
        <article class="detail-product">
            <div class="product-gallery">
                <img src="<?= $product['imageUrl'] ?>" alt="<?= $product['productName'] ?>" class="main-image">
            </div>

            <div class="product-info">
                <div class="store-info">
                    <div class="store-image"> 
                        <?php
                        if (isset($product['pfpUrl']) && $product['pfpUrl']) {
                            echo '<img src="' . $product['pfpUrl'] . '" alt="Seller Profile Picture" class="seller-image">';
                        } else {
                            echo '<img src="assets/user.png" alt="Default Seller Image" class="seller-image">';
                        }
                        ?>
                    </div>
                    <div class="store-details">
                        <h2 style="position: relative; left: -8px;">
                            <?= $product['full_name']; ?>
                        </h2>
                    </div>
                </div>

                <div class="product-details">
                    <h2><?= $product['productName']; ?></h2>
                    <p>Desc: <?= $product['description']; ?></p>
                    <p>Sold: <?= $product['sold'] ?></p>
                    <p class="price">Rp<?= number_format($product['price'], 0, ',', '.') ?></p>
                    <form action="add_to_cart.php?redirect=true" method="POST">
                        <input type="hidden" name="idProduct" value="<?= $product['idProduct'] ?>">
                        <div class="quantity-control">
                            <input type="number" name="quantity" value="1" min="1" class="quantity-input">
                        </div>
                        <button type="submit" class="add-to-cart">Add to Cart</button>
                    </form>
                    <form action="add_to_wishlist.php" method="POST" style="margin-top: -10px;">
                        <input type="hidden" name="idProduct" value="<?= $product['idProduct'] ?>">
                        <button type="submit" class="add-to-cart">Add to Wishlist</button>
                    </form>
                </div>
            </div>
        </article>

        <section class="rating-review">
            <div class="rating-overview">
                <div class="average-rating">
                    <h2><?= number_format($avgRating, 1) ?> <span>/ 5.0</span></h2>
                    <div class="stars"><?= str_repeat('★', floor($avgRating)) . str_repeat('☆', 5 - round($avgRating)) ?></div>
                </div>
                <div class="rating-breakdown">
                    <?php 
                    $totalReviews = array_sum(array_column($ratingBreakdown, 'count'));
                    for ($i = 5; $i >= 1; $i--): 
                        $count = 0;
                        foreach ($ratingBreakdown as $rating) {
                            if ($rating['rating'] == $i) {
                                $count = $rating['count'];
                                break;
                            }
                        }
                        $percentage = $totalReviews ? ($count / $totalReviews) * 100 : 0;
                    ?>
                    <div class="bar">
                        <span><?= $i ?></span>
                        <div class="progress"><div class="fill" style="width: <?= $percentage ?>%;"></div></div>
                        <span><?= $count ?></span>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="reviews">
                <div class="sort">
                    <h3 class="comments-title">Comments</h3>
                </div>
            
                <?php foreach ($reviews as $review): ?>
                <div class="review">
                    <div class="review-header">
                        <img src="<?= $review['pfpUrl'] ?>" alt="User Profile" class="profile-picture">
                        <div class="user-info">
                            <p class="username"><?= $review['full_name'] ?></p>
                            <p class="date"><?= date('F j, Y', strtotime($review['reviewDate'])) ?></p>
                            <div class="stars"><?= str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']) ?></div>
                        </div>
                    </div>
                    <div class="review-content">
                        <p><?= $review['reviewText'] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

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
