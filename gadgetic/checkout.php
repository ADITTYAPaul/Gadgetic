<?php
require_once 'includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit();
}

$userId = $_SESSION['user_id'];

// Get user details
$userQuery = "SELECT * FROM users WHERE id = $userId";
$userResult = mysqli_query($conn, $userQuery);
$user = mysqli_fetch_assoc($userResult);

$success = '';
$error = '';

// Handle order placement
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    
    if (empty($name) || empty($phone) || empty($address)) {
        $error = 'Please fill in all fields';
    } else {
        // Insert each cart item as separate order
        $allSuccess = true;
        
        foreach ($_SESSION['cart'] as $item) {
            $productName = mysqli_real_escape_string($conn, $item['name']);
            $productImage = mysqli_real_escape_string($conn, $item['image']);
            $productPrice = $item['price'];
            $quantity = $item['quantity'];
            $totalAmount = $productPrice * $quantity;
            
            $orderQuery = "INSERT INTO orders (user_id, user_name, user_phone, user_address, 
                          product_name, product_image, product_price, quantity, total_amount) 
                          VALUES ($userId, '$name', '$phone', '$address', 
                          '$productName', '$productImage', $productPrice, $quantity, $totalAmount)";
            
            if (!mysqli_query($conn, $orderQuery)) {
                $allSuccess = false;
                break;
            }
        }
        
        if ($allSuccess) {
            $success = 'Order placed successfully!';
            $_SESSION['cart'] = []; // Clear cart
        } else {
            $error = 'Failed to place order. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<link rel="stylesheet" href="css/checkout.css">

<section class="checkout-page">
    <div class="container">
        <h1 class="page-title">Checkout</h1>
        
        <?php if ($error): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo $success; ?>
                <br><br>
                <a href="index.php" class="btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            
            <div class="checkout-content">
                
                <!-- Delivery Form -->
                <div class="checkout-form">
                    <h2>Delivery Information</h2>
                    
                    <form method="POST" action="checkout.php">
                        
                        <div class="form-group">
                            <label>Full Name *</label>
                            <input type="text" name="name" required 
                                   value="<?php echo htmlspecialchars($user['name']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Phone Number *</label>
                            <input type="tel" name="phone" required 
                                   value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Delivery Address *</label>
                            <textarea name="address" rows="4" required><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn-place-order">
                            <i class="fas fa-check"></i> Place Order
                        </button>
                        
                    </form>
                </div>
                
                <!-- Order Summary -->
                <div class="order-summary">
                    <h2>Order Summary</h2>
                    
                    <?php 
                    $totalAmount = 0;
                    foreach ($_SESSION['cart'] as $item): 
                        $totalAmount += $item['price'] * $item['quantity'];
                    ?>
                        <div class="summary-item">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                            <div>
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <p>Quantity: <?php echo $item['quantity']; ?></p>
                                <p class="item-price">৳<?php echo number_format($item['price'] * $item['quantity'], 0); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div class="divider"></div>
                    
                    <div class="summary-row total">
                        <span>Total:</span>
                        <span>৳<?php echo number_format($totalAmount, 0); ?></span>
                    </div>
                </div>
                
            </div>
            
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>