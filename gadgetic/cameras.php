<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<link rel="stylesheet" href="css/cameras.css">

<section class="products-page">
    <div class="container">
        <h1 class="page-title">Cameras</h1>
        
        <div class="products-grid">
            
            <!-- Product 1 -->
            <div class="product-card">
                <img src="images/cameras/Canon EOS R6.jpg" alt="Canon EOS R6">
                <h3>Canon EOS R6</h3>
                <p class="price">৳245,000</p>
                <p class="description">Professional mirrorless camera</p>
                <button class="btn-cart" onclick='addToCart("Canon EOS R6", "images/cameras/canon-r6.jpg", 245000)'>
                    Add to Cart
                </button>
            </div>
            
            <!-- Product 2 -->
            <div class="product-card">
                <img src="images/cameras/Sony A7 IV.jpg" alt="Sony A7 IV">
                <h3>Sony A7 IV</h3>
                <p class="price">৳269,990</p>
                <p class="description">Full frame hybrid camera</p>
                <button class="btn-cart" onclick='addToCart("Sony A7 IV", "images/cameras/sony-a7.jpg", 269990)'>
                    Add to Cart
                </button>
            </div>
            
            <!-- Product 3 -->
            <div class="product-card">
                <img src="images/cameras/Nikon Z6 II.jpg" alt="Nikon Z6 II">
                <h3>Nikon Z6 II</h3>
                <p class="price">৳189,999</p>
                <p class="description">Versatile full-frame camera</p>
                <button class="btn-cart" onclick='addToCart("Nikon Z6 II", "images/cameras/nikon-z6.jpg", 189999)'>
                    Add to Cart
                </button>
            </div>
            
        </div>
    </div>
</section>

<script src="js/script.js"></script>

<?php include 'includes/footer.php'; ?>