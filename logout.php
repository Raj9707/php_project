<?php
session_start();

// Destroy all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;
?>

<!-- Optional: Keep the HTML for countdown -->
<!DOCTYPE html>
<html>
<head>
    <title>Logout - Hamro Tarkari</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container text-center mt-5">
        <h2 class="text-success">✅ Logged Out Successfully!</h2>
        <p>Redirecting to login page...</p>
        <div class="mt-3">
            <a href="login.php" class="btn btn-success">Go to Login</a>
            <a href="index.php" class="btn btn-outline-success">Homepage</a>
        </div>
    </div>
    
    <script>
        // Auto redirect after 2 seconds
        setTimeout(function() {
            window.location.href = "login.php";
        }, 2000);
    </script>
</body>
</html>