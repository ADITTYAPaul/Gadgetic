<?php
require_once 'includes/db.php';
include 'includes/header.php';
?>

<link rel="stylesheet" href="css/index.css">

<!-- Hero Slider -->
<section class="hero-slider">
    <div class="slider-container">
        <div class="slide active">
            <img src="images/slider/slide1.png" alt="Slider 1">
            <div class="slide-content">
                <!-- <h1>Welcome to Gadgetic</h1>
                <p>Your Trusted Tech Store</p> -->
            </div>
        </div>
        <div class="slide">
            <img src="images/slider/MobileSlide.png" alt="Slider 2">
            <div class="slide-content">
                <h1>Latest Gadgets</h1>
                <p>Best Prices Guaranteed</p>
            </div>
        </div>
        <div class="slide">
            <img src="images/slider/watchSlide.png" alt="Slider 3">
            <div class="slide-content">
                <h1>Shop Now</h1>
                <p>Free Delivery Available</p>
            </div>
        </div>
    </div>
    
    <!-- Previous Button -->
    <button class="slider-btn prev" onclick="changeSlide(-1); stopAutoPlay();">❮</button>
    
    <!-- Next Button -->
    <button class="slider-btn next" onclick="changeSlide(1); stopAutoPlay();">❯</button>
    
    <!-- Dots Navigation -->
    <div class="slider-dots">
        <span class="dot active" onclick="goToSlide(0); stopAutoPlay();"></span>
        <span class="dot" onclick="goToSlide(1); stopAutoPlay();"></span>
        <span class="dot" onclick="goToSlide(2); stopAutoPlay();"></span>
    </div>
</section>

<!-- Shop by  Categories -->
<section class="categories">
    <div class="container">
        <h2 class="section-title">Shop By Category</h2>
        <div class="category-grid">
            
            <div class="category-card">
                <img src="images/phones.jpg" alt="Phones">
                <div class="category-overlay">
                    <h3>Phones</h3>
                    <a href="phones.php" class="category-btn">View Products</a>
                </div>
            </div>
            
            <div class="category-card">
                <img src="images/cameras.jpg" alt="Cameras">
                <div class="category-overlay">
                    <h3>Cameras</h3>
                    <a href="cameras.php" class="category-btn">View Products</a>
                </div>
            </div>
            
            <div class="category-card">
                <img src="images/watches.jpg" alt="Watches">
                <div class="category-overlay">
                    <h3>Watches</h3>
                    <a href="watches.php" class="category-btn">View Products</a>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- About Section -->
<section class="about">
    <div class="container">
        <h2>Why Choose Gadgetic?</h2>
        <div class="features">
            <div class="feature">
                <i class="fas fa-truck"></i>
                <h3>Free Delivery</h3>
                <p>On orders over ৳5000</p>
            </div>
            <div class="feature">
                <i class="fas fa-shield-alt"></i>
                <h3>Secure Payment</h3>
                <p>100% secure transactions</p>
            </div>
            <div class="feature">
                <i class="fas fa-headset"></i>
                <h3>24/7 Support</h3>
                <p>Always here to help</p>
            </div>
        </div>
    </div>
</section>

<!-- IMPORTANT: Load slider.js file -->
<script src="js/slider.js"></script>

<?php include 'includes/footer.php'; ?>