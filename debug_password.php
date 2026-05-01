<?php
// Debug Password Hash - Generate & Test

echo "<h1>🔐 Password Hash Debug</h1>";

$password = 'admin123';

// Generate fresh hash
$fresh_hash = password_hash($password, PASSWORD_BCRYPT);

echo "<h2>Generated Hash untuk password 'admin123':</h2>";
echo "<p><code style='background: #f0f0f0; padding: 10px; display: block; word-wrap: break-word;'>";
echo htmlspecialchars($fresh_hash);
echo "</code></p>";

// Test verification
$test_password = 'admin123';
$is_valid = password_verify($test_password, $fresh_hash);

echo "<h2>Test Verification:</h2>";
echo "<p>Password 'admin123' verified: <strong style='color: " . ($is_valid ? 'green' : 'red') . ";'>" . ($is_valid ? '✅ TRUE' : '❌ FALSE') . "</strong></p>";

// Test dengan hash yang saya berikan sebelumnya
$old_hash = '$2y$10$UvRVQwIf0UHDQ96mlMr5lOAlfMOvyQpSyI0JL1xX1xF5ypDqC8/s6';
$test_old = password_verify($test_password, $old_hash);

echo "<h2>Test dengan Hash yang saya berikan:</h2>";
echo "<p><code style='background: #f0f0f0; padding: 10px; display: block; word-wrap: break-word;'>";
echo htmlspecialchars($old_hash);
echo "</code></p>";
echo "<p>Verified: <strong style='color: " . ($test_old ? 'green' : 'red') . ";'>" . ($test_old ? '✅ TRUE' : '❌ FALSE') . "</strong></p>";

// SQL Update Statement dengan fresh hash
echo "<h2>SQL untuk Update Database:</h2>";
echo "<p>Copy & paste ke PHPMyAdmin SQL:</p>";
$sql = "UPDATE users SET password = '" . $fresh_hash . "' WHERE username IN ('owner', 'admin', 'customer');";
echo "<textarea style='width: 100%; height: 100px; font-family: monospace;'>";
echo htmlspecialchars($sql);
echo "</textarea>";

echo "<hr>";
echo "<p><strong>⚠️ PENTING:</strong> Gunakan hash yang FRESH DI ATAS, bukan yang lama!</p>";
echo "<p><a href='/toko_mas_FINAL_FIX/login.php' style='color: blue; text-decoration: underline;'>Ke Login Page →</a></p>";
?>
