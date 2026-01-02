<?php
session_start();
require_once 'config/db.php'; // Add this line

$message = '';

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $user_type = $_POST['user_type'];
    
    // Validate
    if(empty($full_name) || empty($email) || empty($password)) {
        $message = "All fields are required!";
    } else {
        // Check if email exists
        $check_sql = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $check_sql);
        
        if(mysqli_num_rows($result) > 0) {
            $message = "Email already registered!";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert into database
            $sql = "INSERT INTO users (full_name, email, password, user_type) 
                    VALUES ('$full_name', '$email', '$hashed_password', '$user_type')";
            
            if(mysqli_query($conn, $sql)) {
                $message = "✅ Registration successful! Please login.";
            } else {
                $message = "Error: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Hamro Tarkari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 50px;
        }
        .signup-box {
            max-width: 500px;
            margin: 0 auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Logo -->
        <div class="text-center mb-4">
            <h1 class="text-success">🍅 Hamro Tarkari</h1>
            <p>Create your account</p>
        </div>
        
        <!-- Signup Form -->
        <div class="signup-box">
            <?php if($message): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <!-- Full Name -->
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" required>
                </div>
                
                <!-- Email -->
                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                
                <!-- Password -->
                <div class="mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <!-- User Type -->
                <div class="mb-3">
                    <label>I want to:</label>
                    <select name="user_type" class="form-select" required>
                        <option value="buyer">Buy Vegetables</option>
                        <option value="seller">Sell Vegetables</option>
                    </select>
                </div>
                
                <!-- Terms -->
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="terms" required>
                    <label class="form-check-label" for="terms">
                        I agree to terms & conditions
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" name="signup" class="btn btn-success w-100 btn-lg">
                    Create Account
                </button>
            </form>
            
            <!-- Login Link -->
            <div class="text-center mt-3">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>
</body>
</html>