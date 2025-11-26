<?php
/**
 * Common Functions Example File
 * -----------------------------
 * Copy this file to "functions.php" for your project.
 * This file contains helper functions used across the system.
 */

 // Escape function to prevent XSS attacks
function e($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

// Admin authentication check example
// Modify according to your own login system
function checkAdminAuth() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit;
    }
}

// Add additional shared functions below as needed...
?>
