<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'], $_GET['car_id'])) die("Invalid request");

$image_id = intval($_GET['id']);
$car_id = intval($_GET['car_id']);

// Get filename
$res = $conn->query("SELECT filename FROM car_images WHERE image_id = $image_id");
if ($res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $file = __DIR__ . '/../uploads/cars/' . $row['filename'];
    if (file_exists($file)) unlink($file); // delete file
}

// Delete from DB
$conn->query("DELETE FROM car_images WHERE image_id = $image_id");

header("Location: edit_car.php?id=$car_id");
exit;

