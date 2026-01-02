<?php
session_start();
// Database connection will be added later
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - Hamro Tarkari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Simple Header -->
    <nav class="navbar navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="index.php">📦 My Orders</a>
            <a href="dashboard.php" class="btn btn-light btn-sm">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- Page Title -->
        <h3>My Recent Orders</h3>
        <p>Here are your recent vegetable orders:</p>

        <!-- Simple Orders List -->
        <div class="list-group mt-3">
            <!-- Order 1 -->
            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5>Order #1001</h5>
                    <span class="badge bg-success">Delivered</span>
                </div>
                <p class="mb-1">Tomato (2kg), Potato (3kg), Spinach (1kg)</p>
                <small>Total: Rs. 270 • Date: 15 Dec 2024</small>
            </div>

            <!-- Order 2 -->
            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5>Order #1002</h5>
                    <span class="badge bg-warning">Processing</span>
                </div>
                <p class="mb-1">Carrot (2kg), Onion (1kg)</p>
                <small>Total: Rs. 155 • Date: 12 Dec 2024</small>
            </div>

            <!-- Order 3 -->
            <div class="list-group-item">
                <div class="d-flex w-100 justify-content-between">
                    <h5>Order #1003</h5>
                    <span class="badge bg-secondary">Pending</span>
                </div>
                <p class="mb-1">Cauliflower (1kg), Broccoli (1kg)</p>
                <small>Total: Rs. 125 • Date: 10 Dec 2024</small>
            </div>
        </div>

        <!-- No Orders Message -->
        <div class="alert alert-info mt-4">
            <h5>No more orders</h5>
            <p>You have 3 total orders. Place more orders to see them here.</p>
        </div>

        <!-- Action Buttons -->
        <div class="mt-4">
            <a href="products.php" class="btn btn-success">🛒 Order More Vegetables</a>
            <a href="dashboard.php" class="btn btn-outline-success">👤 Back to Dashboard</a>
        </div>
    </div>

    <!-- Simple JavaScript -->
    <script>
        // Show number of orders
        document.addEventListener('DOMContentLoaded', function() {
            const orders = document.querySelectorAll('.list-group-item');
            console.log(`You have ${orders.length} orders`);
        });
    </script>
</body>
</html>