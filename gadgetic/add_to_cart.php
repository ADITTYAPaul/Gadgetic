<?php
session_start();

// Set JSON header
header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login first'
    ]);
    exit();
}

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get product data from POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productName = isset($_POST['product_name']) ? trim($_POST['product_name']) : '';
    $productImage = isset($_POST['product_image']) ? trim($_POST['product_image']) : '';
    $productPrice = isset($_POST['product_price']) ? floatval($_POST['product_price']) : 0;
    
    // Validate data
    if (empty($productName) || empty($productImage) || $productPrice <= 0) {
        echo json_encode([
            'success' => false,
            'message' => 'Invalid product data'
        ]);
        exit();
    }
    
    // Check if product already in cart
    $productFound = false;
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['name'] === $productName) {
            // Increase quantity
            $_SESSION['cart'][$key]['quantity']++;
            $productFound = true;
            break;
        }
    }
    
    // If not found, add new product
    if (!$productFound) {
        $_SESSION['cart'][] = [
            'name' => $productName,
            'image' => $productImage,
            'price' => $productPrice,
            'quantity' => 1
        ];
    }
    
    // Return success with cart count
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart!',
        'cartCount' => count($_SESSION['cart'])
    ]);
    exit();
}

// If not POST request
echo json_encode([
    'success' => false,
    'message' => 'Invalid request method'
]);
exit();