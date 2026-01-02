<?php
require_once 'config/db.php';

echo "<h2>Testing Database Connection</h2>";

if($conn) {
    echo "✅ Database connected!<br>";
    
    // Check users table
    $result = mysqli_query($conn, "SELECT * FROM users");
    $count = mysqli_num_rows($result);
    
    echo "Users in database: $count<br>";
    
    if($count > 0) {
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
    }
} else {
    echo "❌ Connection failed";
}
?>