<?php
// Simulated admin session for GitHub demo
session_start();

// For demo, automatically set a fake admin
if (!isset($_SESSION['admin_id'])) {
    $_SESSION['admin_id'] = 1;
    $_SESSION['username'] = 'demo_admin';
}
?>
