<?php 
session_start(); 
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit;
}

require 'koneksi.php';

$user_id = $_SESSION['id'];
$subtotal = 0;

$sql = "SELECT c.quantity, p.productName, p.price, p.imageUrl 
        FROM cart c 
        JOIN product p ON c.idProduct = p.idProduct 
        WHERE c.id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $user_id]);
$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($cartItems) === 0) {
    $_SESSION['checkout_message'] = "Your cart is empty.";
    header("Location: cart.php");
    exit;
}

foreach ($cartItems as $item) {
    $subtotal += $item['quantity'] * $item['price'];
}

$shippingCost = 0;
$totalPayment = $subtotal + $shippingCost;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="styles-cart.css">
    <link rel="icon" href="assets/web.png" type="image/x-icon">
    <style>
        body {
            outline: 1px solid red;
        }
        main {
            padding-top: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 78vh;
        }
        
        .card.border {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0px 5px 8px #808080;
            max-width: 720px;
            width: 800px;
            outline: 1px ;
        }
        .form-control {
            margin-bottom: 10px;
            padding: 10px;
            font-size: 14px;
            width: 100%;
        }
        .form-group.row {
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        .col-form-label {
            text-align: left;
            flex: 0 0 30%;
            font-weight: bold;
        }
        .col-sm-8, .col-sm-9 {
            flex: 1;
        }
        button {
            background-color:#f5b2b2;
            color: white;
            border: none;
            padding: 10px 15px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 4px;
            display: block;
            margin: 0 auto;
        }
        button:hover {
            box-shadow: 0px 5px 8px #808080;
        }
        .checkout-container {
            display: flex;
            flex-direction: column;
        }
        
        .total-payment{
            font-weight: bold;
            font-size: 24px;
            text-align: right;
        }
        .btn-checkout{
            font-size: 24px;
            background-color: #f5b2b2;
            font-weight: 600;
            
        }
        .btn-checkout:hover{
            box-shadow: 0px 5px 8px #808080;
        }
        .btn-checkout-placeholder{
            padding-top: 16px;
            text-align: right;
        }
        .review-section {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0px 5px 8px #808080;
            padding: 30px;
            width: 720px;
            display: flex;
            flex-direction: column;
        }
        .review-section h2 {
            font-size: 30px;
            margin-bottom: 20px;
            text-align: center;
        }
        .review-summary {
            width: 100%;
            border-collapse: collapse;
        }
        .review-summary .item td {
            padding: 15px;
            vertical-align: middle;
        }
        .review-summary .item img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        .review-summary .label {
            font-size: 18px; /* Increased font size */
            font-weight: 600;
            color: #333;
        }
        .review-summary .quantity {
            font-size: 18px; /* Increased font size */
            color: #333;
        }
        .review-summary .price {
            font-size: 18px; /* Increased font size */
            text-align: right;
            color: #333;
        }
        .review-summary .total {
            font-size: 20px;
            font-weight: bold;
            text-align: justify;
            color: #000;
        }
        .review-summary .total-price {
            font-size: 20px;
            text-align: right;
            font-weight: bold;
            color:  #000;
        }
        .discount {
            display: flex;
            margin-top: 20px;
            gap: 10px;
        }
        .discount input {
            flex: 1;
            padding: 10px;
            border: 1.5px solid #ddd;
            border-radius: 4px;
        }
        .discount button {
            padding: 10px 20px;
            background-color:  #f5b2b2;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .checkout-button {
            width: 100%;
            padding: 10px;
            margin-top: 20px;
            background-color:  #f5b2b2;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        .secure {
            margin-top: 20px;
            font-size: 12px;
            color: #888;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .secure img {
            width: 20px;
            height: 20px;
        }
    </style>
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
                <li><a href="#"><img src="assets/cart.png" alt=""></a></li>
                <li><a href="Profile.php">
                    <?php
                    $profileImagePath = 'assets/user.png';
                    echo '<img src="' . ($_SESSION['pfpUrl'] ?? $profileImagePath) . '" alt="Profile Picture">';
                    ?>
                </a></li>
                <li><a href="logout.php"><img src="assets/logout.png" alt=""></a></li>
            </ul>
        </nav>
    </header>
    
    <main>
        <div class="checkout-container">
            <div class="card border">
                <h2>Review your order</h2>
                <table class="review-summary" style="margin-bottom: 8%;">
                    <?php foreach ($cartItems as $item): ?>
                    <tr class="item">
                        <td><img src="<?= $item['imageUrl'] ?>" alt="<?= htmlspecialchars($item['productName'], ENT_QUOTES) ?>"></td>
                        <td class="label"><?= htmlspecialchars($item['productName'], ENT_QUOTES) ?></td>
                        <td class="quantity"><?= $item['quantity'] ?>x</td>
                        <td class="price">Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
                    </tr>
                    <?php endforeach; ?>
                </table>

                <div class="card-body">
                    <form method="post" action="checkout.php">
                        <div class="form-group row">
                            <label class="col-form-label">Address:</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="alamat" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label">Phone Number:</label>
                            <div class="col-sm-8">
                                <input type="text" class="form-control" name="No.HP" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label">Province:</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="provinsi" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label">City:</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" name="kota" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-form-label">Delivery Options:</label>
                            <div class="col-sm-9">
                                <select name="nama_paket" class="form-control" required>
                                    <option value="">Select delivery</option>
                                    <option value="Standard">Standard</option>
                                    <option value="Express">Express</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-form-label">Payment Method:</label>
                            <div class="col-sm-9">
                                <select name="payment_method" class="form-control" required>
                                    <option value="">Select a payment method</option>
                                    <option value="Transfer_Bank">Bank Transfer</option>
                                    <option value="E-Wallet">E-Wallet</option>
                                    <option value="COD">Cash On Delivery</option>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" name="subtotal" value="<?= $subtotal ?>">
                        <input type="hidden" name="shippingCost" value="<?= $shippingCost ?>">
                        <input type="hidden" name="totalPayment" value="<?= $totalPayment ?>">
                        <table class="review-summary">
                            <tr class="item">
                                <td colspan="3" class="total">Total:</td>
                                <td class="total-price">Rp<?= number_format($totalPayment, 0, ',', '.') ?></td>
                            </tr>
                        </table>
                        <button type="submit" class="checkout-button">Pay Now</button>
                    </form>
                </div>
            </div>
        </div>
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