<?php
// config/db.php - Database connection
$host = "localhost";
$username = "root";
$password = "Raj@2025";
$database = "hamro_tarkari";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("❌ Database connection failed. Check XAMPP/MariaDB is running.");
}

// For testing: uncomment next line to see if connected
// echo "<!-- ✅ Database connected -->";
?>