<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<link rel="stylesheet" href="css/watches.css">

<section class="products-page">
    <div class="container">
        <h1 class="page-title">Smart Watches</h1>
        
        <div class="products-grid">
            
            <!-- Product 1 -->
            <div class="product-card">
                <img src="images/watches/Apple Watch Series 9.jpg" alt="Apple Watch Series 9">
                <h3>Apple Watch Series 9</h3>
                <p class="price">৳45,900</p>
                <p class="description">Advanced health tracking</p>
                <button class="btn-cart" onclick='addToCart("Apple Watch Series 9", "images/watches/apple-watch.jpg", 45900)'>
                    Add to Cart
                </button>
            </div>
            
            <!-- Product 2 -->
            <div class="product-card">
                <img src="images/watches/Samsung Galaxy Watch 6.jpg" alt="Samsung Galaxy Watch 6">
                <h3>Samsung Galaxy Watch 6</h3>
                <p class="price">৳32,999</p>
                <p class="description">Smart watch with long battery</p>
                <button class="btn-cart" onclick='addToCart("Samsung Galaxy Watch 6", "images/watches/galaxy-watch.jpg", 32999)'>
                    Add to Cart
                </button>
            </div>
            
            <!-- Product 3 -->
            <div class="product-card">
                <img src="images/watches/Garmin Fenix 7.jpg" alt="Garmin Fenix 7">
                <h3>Garmin Fenix 7</h3>
                <p class="price">৳79,990</p>
                <p class="description">Premium multisport GPS watch</p>
                <button class="btn-cart" onclick='addToCart("Garmin Fenix 7", "images/watches/garmin-fenix.jpg", 79990)'>
                    Add to Cart
                </button>
            </div>
            
        </div>
    </div>
</section>

<script src="js/script.js"></script>

<?php include 'includes/footer.php'; ?>