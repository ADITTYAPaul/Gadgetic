<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<link rel="stylesheet" href="css/phones.css">

<section class="products-page">
    <div class="container">
        <h1 class="page-title">Phones</h1>
        
        <div class="products-grid">
            
            <!-- Product 1 - You can easily edit these -->
            <div class="product-card">
                <img src="images/Iphone15pro.jpg" alt="iPhone 15 Pro">
                <h3>iPhone 15 Pro</h3>
                <p class="price">৳119,999</p>
                <p class="description">Latest iPhone with A17 Pro chip</p>
                <button class="btn-cart" onclick='addToCart("iPhone 15 Pro", "images/phones/iphone15.jpg", 119999)'>
                    Add to Cart
                </button>
         </div>
            
            <!-- Product 2 -->
            <div class="product-card">
                <img src="images/samsungS25.jpg" alt="Samsung Galaxy S24">
                <h3>Samsung Galaxy S24</h3>
                <p class="price">৳89,999</p>
                <p class="description">Flagship Android phone</p>
                <button class="btn-cart" onclick='addToCart("Samsung Galaxy S24", "images/phones/samsung-s24.jpg", 89999)'>
                    Add to Cart
                </button>
            </div>
            
            <!-- Product 3 -->
            <div class="product-card">
                <img src="images/Oneplus12.webp" alt="OnePlus 12">
                <h3>OnePlus 12</h3>
                <p class="price">৳64,999</p>
                <p class="description">Fast charging flagship</p>
                <button class="btn-cart" onclick='addToCart("OnePlus 12", "images/phones/oneplus12.jpg", 64999)'>
                    Add to Cart
                </button>
            </div>
            
            <!-- Add more products as needed - Just copy and paste this block -->
            <!--
            <div class="product-card">
                <img src="images/phones/your-phone.jpg" alt="Your Phone">
                <h3>Your Phone Name</h3>
                <p class="price">৳50,000</p>
                <p class="description">Your description here</p>
                <button class="btn-cart" onclick='addToCart("Your Phone Name", "images/phones/your-phone.jpg", 50000)'>
                    Add to Cart
                </button>
            </div>
            -->
            
        </div>
    </div>
</section>

<script src="js/script.js"></script>

<?php include 'includes/footer.php'; ?>