<?php
require_once 'config/db.php';

echo "<h2>Database Test</h2>";

if($conn) {
    echo "✅ Database connected successfully!<br>";
    
    // Test 1: Check users table
    $result = mysqli_query($conn, "SELECT * FROM users");
    $count = mysqli_num_rows($result);
    echo "✅ Found $count users in database<br>";
    
    // Show users
    echo "<h3>Users in Database:</h3>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Type</th></tr>";
    while($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['full_name'] . "</td>";
        echo "<td>" . $row['email'] . "</td>";
        echo "<td>" . $row['user_type'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test 2: Try to insert a test user
    echo "<h3>Test: Try to sign up a new user</h3>";
    $test_email = "test" . rand(100,999) . "@test.com";
    $hashed_pass = password_hash("test123", PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (full_name, email, password, user_type) 
            VALUES ('Test User', '$test_email', '$hashed_pass', 'buyer')";
    
    if(mysqli_query($conn, $sql)) {
        echo "✅ Test user inserted successfully!<br>";
        echo "Test email: $test_email<br>";
        echo "Test password: test123";
    }
    
} else {
    echo "❌ Database connection failed!";
}
?>