<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

// Only allow logged-in admins
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// Handle both GET and POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' || $_SERVER['REQUEST_METHOD'] === 'GET') {
    $car_id = isset($_POST['car_id']) ? intval($_POST['car_id']) : intval($_GET['car_id']);
    $status = $_POST['status'] ?? $_GET['status'];

    $valid_statuses = ['available', 'new', 'discounted', 'sold'];
    if (!in_array($status, $valid_statuses)) {
        die("Invalid status");
    }

    $stmt = $conn->prepare("UPDATE cars SET status=? WHERE car_id=?");
    $stmt->bind_param("si", $status, $car_id);
    $stmt->execute();
    $stmt->close();
}

// Redirect back
header("Location: manage_cars.php");
exit;
