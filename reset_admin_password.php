<?php
// Password Reset Helper - Generate correct BCrypt hash for admin123
include 'config/database.php';

// Password: admin123
// Generate fresh BCrypt hash
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

echo "<h2>Password Hash Generator</h2>";
echo "<p><strong>Password:</strong> admin123</p>";
echo "<p><strong>Hashed:</strong> " . htmlspecialchars($hashed_password) . "</p>";

// Update all default users with correct password hash
$sql = "UPDATE users SET password = '$hashed_password' WHERE username IN ('owner', 'admin', 'customer')";

if ($db->query($sql)) {
    echo "<p style='color: green;'><strong>✅ Success!</strong> All passwords updated.</p>";
    echo "<p>You can now login with:</p>";
    echo "<ul>";
    echo "<li><strong>Owner:</strong> owner / admin123</li>";
    echo "<li><strong>Admin:</strong> admin / admin123</li>";
    echo "<li><strong>Customer:</strong> customer / admin123</li>";
    echo "</ul>";
    echo "<p><a href='/toko_mas_FINAL_FIX/login.php'>Go to Login →</a></p>";
} else {
    echo "<p style='color: red;'><strong>❌ Error:</strong> " . $db->error . "</p>";
}

$db->close();
?>
