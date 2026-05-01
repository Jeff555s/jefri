<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'config/database.php';
include 'includes/functions.php';

if (!isUserLoggedIn()) {
    header("Location: /toko_mas_FINAL_FIX/homepage.php");
    exit;
}

redirectByRole();
?>
