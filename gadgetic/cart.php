<?php
require_once 'includes/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle remove from cart
if (isset($_GET['remove'])) {
    $removeIndex = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$removeIndex])) {
        unset($_SESSION['cart'][$removeIndex]);
        $_SESSION['cart'] = array_values($_SESSION['cart']); // Re-index array
    }
    header('Location: cart.php');
    exit();
}

// Handle quantity update
if (isset($_POST['update_quantity'])) {
    $index = intval($_POST['index']);
    $quantity = intval($_POST['quantity']);
    
    if ($quantity > 0 && isset($_SESSION['cart'][$index])) {
        $_SESSION['cart'][$index]['quantity'] = $quantity;
    }
    header('Location: cart.php');
    exit();
}

// Calculate total
$totalAmount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }
}

include 'includes/header.php';
?>

<link rel="stylesheet" href="css/cart.css">

<section class="cart-page">
    <div class="container">
        <h1 class="page-title"><i class="fas fa-shopping-cart"></i> Shopping Cart</h1>
        
        <?php if (empty($_SESSION['cart'])): ?>
            <!-- Empty Cart -->
            <div class="empty-cart">
                <i class="fas fa-shopping-cart"></i>
                <h2>Your cart is empty</h2>
                <p>Add some products to get started!</p>
                <a href="index.php" class="btn-primary">Continue Shopping</a>
            </div>
        <?php else: ?>
            <!-- Cart Items -->
            <div class="cart-content">
                
                <div class="cart-items">
                    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                        <div class="cart-item">
                            <img src="<?php echo htmlspecialchars($item['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>">
                            
                            <div class="item-details">
                                <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                <p class="item-price">৳<?php echo number_format($item['price'], 0); ?></p>
                            </div>
                            
                            <div class="item-quantity">
                                <form method="POST" action="cart.php" id="form-<?php echo $index; ?>">
                                    <input type="hidden" name="index" value="<?php echo $index; ?>">
                                    <div class="qty-controls">
                                        <button type="button" class="qty-btn" onclick="decreaseQty(<?php echo $index; ?>)">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" name="quantity" id="qty-<?php echo $index; ?>" 
                                               value="<?php echo $item['quantity']; ?>" 
                                               min="1" class="qty-input" readonly>
                                        <button type="button" class="qty-btn" onclick="increaseQty(<?php echo $index; ?>)">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    <button type="submit" name="update_quantity" class="btn-update">
                                        <i class="fas fa-sync-alt"></i> Update
                                    </button>
                                </form>
                            </div>
                            
                            <div class="item-total">
                                <p id="total-<?php echo $index; ?>">৳<?php echo number_format($item['price'] * $item['quantity'], 0); ?></p>
                                <small><?php echo $item['quantity']; ?> item(s)</small>
                            </div>
                            
                            <a href="cart.php?remove=<?php echo $index; ?>" 
                               class="btn-remove"
                               onclick="return confirm('Remove this item from cart?')">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Cart Summary -->
                <div class="cart-summary">
                    <h3>Order Summary</h3>
                    
                    <div class="summary-row">
                        <span>Total Items:</span>
                        <span id="total-items"><?php echo array_sum(array_column($_SESSION['cart'], 'quantity')); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span id="subtotal">৳<?php echo number_format($totalAmount, 0); ?></span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Delivery:</span>
                        <span class="free-delivery">FREE</span>
                    </div>
                    
                    <div class="divider"></div>
                    
                    <div class="summary-row total">
                        <span>Grand Total:</span>
                        <span id="grand-total">৳<?php echo number_format($totalAmount, 0); ?></span>
                    </div>
                    
                    <a href="checkout.php" class="btn-checkout">
                        <i class="fas fa-credit-card"></i> Proceed to Checkout
                    </a>
                    <a href="index.php" class="btn-continue">
                        <i class="fas fa-arrow-left"></i> Continue Shopping
                    </a>
                </div>
                
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Store product prices in JavaScript
const productPrices = {
    <?php foreach ($_SESSION['cart'] as $index => $item): ?>
        <?php echo $index; ?>: <?php echo $item['price']; ?>,
    <?php endforeach; ?>
};

// Decrease quantity
function decreaseQty(index) {
    const qtyInput = document.getElementById('qty-' + index);
    let currentQty = parseInt(qtyInput.value);
    
    if (currentQty > 1) {
        qtyInput.value = currentQty - 1;
        updateItemTotal(index);
    }
}

// Increase quantity
function increaseQty(index) {
    const qtyInput = document.getElementById('qty-' + index);
    let currentQty = parseInt(qtyInput.value);
    
    qtyInput.value = currentQty + 1;
    updateItemTotal(index);
}

// Update item total (live update)
function updateItemTotal(index) {
    const qtyInput = document.getElementById('qty-' + index);
    const quantity = parseInt(qtyInput.value);
    const price = productPrices[index];
    const total = price * quantity;
    
    // Update item total display
    const totalElement = document.getElementById('total-' + index);
    const itemElement = totalElement.nextElementSibling;
    
    totalElement.textContent = '৳' + total.toLocaleString('en-BD');
    itemElement.textContent = quantity + ' item(s)';
    
    // Update grand total
    updateGrandTotal();
}

// Update grand total
function updateGrandTotal() {
    let grandTotal = 0;
    let totalItems = 0;
    
    Object.keys(productPrices).forEach(index => {
        const qtyInput = document.getElementById('qty-' + index);
        if (qtyInput) {
            const quantity = parseInt(qtyInput.value);
            const price = productPrices[index];
            grandTotal += price * quantity;
            totalItems += quantity;
        }
    });
    
    // Update summary
    document.getElementById('total-items').textContent = totalItems;
    document.getElementById('subtotal').textContent = '৳' + grandTotal.toLocaleString('en-BD');
    document.getElementById('grand-total').textContent = '৳' + grandTotal.toLocaleString('en-BD');
}
</script>

<?php include 'includes/footer.php'; ?>