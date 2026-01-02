<?php
session_start();
// Database connection will be added later
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hamro Tarkari - Fresh Organic Vegetables</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Simple navigation bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success fixed-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <img src="https://tarkari.com.np/static/images/logo.png" alt="Hamro Tarkari logo" class="brand-logo">
                <span>Hamro Tarkari</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="products.php">Products</a>
                    </li>
                    <li class="nav-item">
                         <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="bi bi-cart"></i> Cart
                            <span class="badge bg-danger cart-count">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-light ms-2" href="signup.php">Sign Up</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-light ms-2" href="logout.php">Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-md-7">
                    <div class="headline">
                        <h1 class="display-4 fw-bold">Fresh Organic Vegetables</h1>
                        <p class="lead">Direct from Nepali farmers to your home. 100% organic, 100% fresh.</p>
                        <a href="products.php" class="btn btn-success btn-lg px-4">
                            <i class="bi bi-shop"></i> Shop Now
                        </a>
                        <p class="mt-3 small">Delivered same day in Kathmandu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center mb-5">Our Popular Vegetables</h2>
            
            <div class="row" id="product-grid">
                <!-- Products will be loaded here by JavaScript -->
            </div>
            
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-outline-success">View All Products</a>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">How it Works</h2>
            <div class="row text-center">
                <div class="col-md-4 mb-4 how-step">
                    <i class="bi bi-seedling text-success" style="font-size: 3rem;"></i>
                    <h5 class="mt-2">Grown by Farmers</h5>
                    <p class="text-muted">Local partners harvest fresh every morning.</p>
                </div>
                <div class="col-md-4 mb-4 how-step">
                    <i class="bi bi-bag-check text-success" style="font-size: 3rem;"></i>
                    <h5 class="mt-2">You Order Online</h5>
                    <p class="text-muted">Pick what you want, add to cart, and checkout.</p>
                </div>
                <div class="col-md-4 mb-4 how-step">
                    <i class="bi bi-house-door text-success" style="font-size: 3rem;"></i>
                    <h5 class="mt-2">Delivered Same Day</h5>
                    <p class="text-muted">Our team brings it to your doorstep safely.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features -->
    <section class="py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <i class="bi bi-truck text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="mt-3">Free Delivery</h4>
                    <p>Free delivery in Kathmandu valley for orders above Rs. 500</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <i class="bi bi-shield-check text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="mt-3">100% Organic</h4>
                    <p>Certified organic vegetables from trusted farmers</p>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="feature-icon">
                        <i class="bi bi-arrow-repeat text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4 class="mt-3">Fresh Daily</h4>
                    <p>Harvested and delivered on the same day</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>Hamro Tarkari</h5>
                    <p>Bringing fresh organic vegetables from Nepali farms to your table.</p>
                </div>
                <div class="col-md-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white-50">Home</a></li>
                        <li><a href="products.php" class="text-white-50">Products</a></li>
                        <li><a href="cart.php" class="text-white-50">Cart</a></li>
                        <li><a href="login.php" class="text-white-50">Login</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Contact Us</h5>
                    <p><i class="bi bi-telephone"></i> 01-1234567</p>
                    <p><i class="bi bi-envelope"></i> info@hamrotarkari.com</p>
                </div>
            </div>
            <hr class="bg-white">
            <p class="text-center mb-0">&copy; 2024 Hamro Tarkari. All rights reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/home.js"></script>
</body>
</html>