<?php
session_start();
require_once 'config/db.php'; // Add this line

// Redirect if already logged in
if(isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    // Check user in database
    $sql = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Verify password
        if(password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_type'] = $user['user_type'];
            
            // Redirect to dashboard
            header('Location: dashboard.php');
            exit;
        } else {
            $error = "❌ Incorrect password!";
        }
    } else {
        $error = "❌ Email not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hamro Tarkari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- Simple Header -->
    <nav class="navbar navbar-light bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand text-success" href="index.php">
                🍅 Hamro Tarkari
            </a>
        </div>
    </nav>

    <!-- Login Form -->
    <div class="container">
        <div class="auth-card">
            <div class="card">
                <div class="card-header bg-success text-white text-center">
                    <h3 class="mb-0">Welcome Back!</h3>
                    <p class="mb-0">Login to your account</p>
                </div>
                
                <div class="card-body p-4">
                    <?php if($error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        
                        <button type="submit" name="login" class="btn btn-success w-100 btn-lg">Login</button>
                    </form>
                    
                    <div class="text-center mt-4">
                        <p class="mb-2">
                            <a href="#" class="text-success">Forgot password?</a>
                        </p>
                        <p class="mb-0">
                            Don't have an account? 
                            <a href="signup.php" class="text-success fw-bold">Sign up</a>
                        </p>
                    </div>
                    
                    <!-- Demo Login Info -->
                    <div class="mt-4 pt-3 border-top">
                        <p class="text-center text-muted">Test Accounts:</p>
                        <div class="text-center">
                            <small class="text-muted">
                                buyer@test.com / password123<br>
                                seller@test.com / password123
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>