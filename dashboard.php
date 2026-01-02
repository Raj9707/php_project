<?php
session_start();
require_once 'config/db.php'; // Add this line

// Check if user is logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Get user data from database
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM users WHERE id = '$user_id'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Hamro Tarkari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .dashboard-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .card-icon {
            font-size: 2rem;
            color: #28a745;
            margin-bottom: 10px;
        }
        .sidebar {
            background: white;
            min-height: 100vh;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 sidebar">
                <!-- User Info -->
                <div class="text-center mb-4">
                    <div class="card-icon">👤</div>
                    <h5><?php echo $user['full_name']; ?></h5>
                    <p class="text-muted">
                        <?php echo $user['user_type'] == 'buyer' ? 'Buyer Account' : 'Seller Account'; ?>
                    </p>
                </div>
                
                <!-- Navigation -->
                <div class="nav flex-column">
                    <a href="dashboard.php" class="btn btn-success mb-2">📊 Dashboard</a>
                    <a href="products.php" class="btn btn-outline-success mb-2">🛒 Shop Now</a>
                    <a href="cart.php" class="btn btn-outline-success mb-2">📋 My Cart</a>
                    <a href="index.php" class="btn btn-outline-success mb-2">🏠 Home</a>
                    <a href="logout.php" class="btn btn-danger mt-4">🚪 Logout</a>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 p-4">
                <!-- Welcome Message -->
                <div class="dashboard-card bg-success text-white d-flex flex-column flex-md-row align-items-md-center justify-content-md-between">
                    <div>
                        <h2 class="mb-1">Welcome back, <?php echo $user['full_name']; ?>! 👋</h2>
                        <p class="mb-0">Email: <?php echo $user['email']; ?></p>
                    </div>
                    <div class="mt-3 mt-md-0">
                        <a href="logout.php" class="btn btn-danger">Logout</a>
                    </div>
                </div>
                
                <!-- Quick Stats -->
                <div class="row">
                    <div class="col-md-3">
                        <div class="dashboard-card text-center">
                            <div class="card-icon">👤</div>
                            <h3><?php echo $user['user_type'] == 'buyer' ? 'Buyer' : 'Seller'; ?></h3>
                            <p>Account Type</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card text-center">
                            <div class="card-icon">📧</div>
                            <h6><?php echo $user['email']; ?></h6>
                            <p>Email</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card text-center">
                            <div class="card-icon">📅</div>
                            <h6><?php echo date('d M Y', strtotime($user['created_at'])); ?></h6>
                            <p>Joined Date</p>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="dashboard-card text-center">
                            <div class="card-icon">⭐</div>
                            <h3>Active</h3>
                            <p>Status</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="dashboard-card">
                    <h4>Quick Actions</h4>
                    <div class="row">
                        <?php if($user['user_type'] == 'buyer'): ?>
                        <div class="col-md-4 mb-3">
                            <a href="products.php" class="btn btn-success w-100 py-3">
                                🛒 Shop Vegetables
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="cart.php" class="btn btn-outline-success w-100 py-3">
                                📋 View Cart
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="#" class="btn btn-success w-100 py-3">
                                📦 My Orders
                            </a>
                        </div>
                        <?php else: ?>
                        <div class="col-md-4 mb-3">
                            <a href="#" class="btn btn-warning w-100 py-3">
                                ➕ Add Products
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="#" class="btn btn-outline-warning w-100 py-3">
                                📊 View Sales
                            </a>
                        </div>
                        <div class="col-md-4 mb-3">
                            <a href="#" class="btn btn-warning w-100 py-3">
                                📦 My Products
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>