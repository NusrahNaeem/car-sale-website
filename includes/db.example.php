<?php
/**
 * Database Connection Example File
 * --------------------------------
 * Copy this file to "db.php" and add your actual database credentials.
 
 */

require_once __DIR__ . '/../config/config.php';

// Example MySQLi connection (no real credentials included)
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

