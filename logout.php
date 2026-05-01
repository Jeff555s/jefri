<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'config/database.php';
include 'includes/functions.php';

logoutUser();
header("Location: /toko_mas_FINAL_FIX/login.php?logout=1");
exit;
?>
