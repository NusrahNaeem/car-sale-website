<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

if (!isset($_GET['car_id'])) {
    die("Car ID missing");
}

$car_id = intval($_GET['car_id']);

// 1. Delete images from uploads folder and DB
$res = $conn->prepare("SELECT filename FROM car_images WHERE car_id=?");
$res->bind_param("i", $car_id);
$res->execute();
$result = $res->get_result();

while ($row = $result->fetch_assoc()) {
    $file = __DIR__ . '/../uploads/cars/' . $row['filename'];
    if (file_exists($file)) {
        @unlink($file); // delete the image file
    }
}

// Delete image records
$stmt = $conn->prepare("DELETE FROM car_images WHERE car_id=?");
$stmt->bind_param("i", $car_id);
$stmt->execute();

// 2. Delete features (if you have car_features table)
if ($conn->query("SHOW TABLES LIKE 'car_features'")->num_rows > 0) {
    $stmt = $conn->prepare("DELETE FROM car_features WHERE car_id=?");
    $stmt->bind_param("i", $car_id);
    $stmt->execute();
}

// 3. Finally delete the car itself
$stmt = $conn->prepare("DELETE FROM cars WHERE car_id=?");
$stmt->bind_param("i", $car_id);
$stmt->execute();

// Redirect back
header("Location: manage_cars.php?msg=deleted");
exit;
