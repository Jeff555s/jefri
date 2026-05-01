<?php
// Direct Password Update - Jangan pake hash yang rumit
include 'config/database.php';

echo "<h1>🔧 Direct Password Fix</h1>";

// Password biasa
$password = 'admin123';

// Generate hash baru sekarang juga
$hashed = password_hash($password, PASSWORD_BCRYPT);

echo "<p>Generating hash...</p>";
echo "<p><strong>Hash:</strong> " . htmlspecialchars($hashed) . "</p>";

// Step 1: Delete semua user yang ada
$db->query("DELETE FROM users");
echo "<p>✅ Cleared old users</p>";

// Step 2: Insert dengan hash baru (Simple & Direct)
$hash_safe = $db->real_escape_string($hashed);

$sql = "INSERT INTO users (username, email, password, role, full_name, phone, status) VALUES
('owner', 'owner@tokomasuda.com', '$hash_safe', 'owner', 'Owner Toko Mas Uda', '+62 812-3456-789', 'active'),
('admin', 'admin@tokomasuda.com', '$hash_safe', 'admin', 'Admin Toko Mas Uda', '+62 812-3456-790', 'active'),
('customer', 'customer@tokomasuda.com', '$hash_safe', 'customer', 'Pelanggan Toko Mas Uda', '+62 812-3456-791', 'active')";

if ($db->query($sql)) {
    echo "<p style='color: green;'>✅ Users inserted successfully!</p>";
} else {
    echo "<p style='color: red;'>❌ Error: " . $db->error . "</p>";
    exit;
}

// Step 3: Verify
$result = $db->query("SELECT id, username, role FROM users");
echo "<p>✅ Users in database:</p>";
while($row = $result->fetch_assoc()) {
    echo "<p> - " . $row['username'] . " (" . $row['role'] . ")</p>";
}

// Step 4: Test password verify
echo "<h2>🔐 Password Verification Test:</h2>";
$check = $db->query("SELECT * FROM users WHERE username='owner'");
if ($check && $check->num_rows > 0) {
    $user = $check->fetch_assoc();
    $verified = password_verify('admin123', $user['password']);
    echo "<p>Password 'admin123' verified: <strong style='color: " . ($verified ? 'green' : 'red') . ";'>" . ($verified ? '✅ TRUE - LOGIN AKAN BEKERJA!' : '❌ FALSE - ADA ERROR') . "</strong></p>";
}

$db->close();

echo "<hr>";
echo "<h2>✅ Sekarang bisa login dengan:</h2>";
echo "<ul>";
echo "<li><strong>Owner:</strong> owner / admin123</li>";
echo "<li><strong>Admin:</strong> admin / admin123</li>";
echo "<li><strong>Customer:</strong> customer / admin123</li>";
echo "</ul>";
echo "<p><a href='/toko_mas_FINAL_FIX/login.php' style='padding: 10px 20px; background: #e74c3c; color: white; text-decoration: none; border-radius: 5px; display: inline-block;'>→ Go to Login</a></p>";
?>
