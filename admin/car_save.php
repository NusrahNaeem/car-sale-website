<?php
require_once 'includes/admin_functions.php';
require_once 'includes/admin_header.php'; // includes db + _auth too

if (!admin_verify_csrf($_POST['csrf'] ?? '')) {
    die('Invalid CSRF token');
}

$id = $_POST['id'] ?? null;
$maker_id = (int)($_POST['maker_id'] ?? 0);
$model_id = $_POST['model_id'] ?: null;
$type_id = $_POST['type_id'] ?: null;
$year = $_POST['year'] ?: null;
$price = $_POST['price'] ?: null;
$engine_cc = $_POST['engine_cc'] ?: null;
$transmission_id = $_POST['transmission'] ?: null;
$fuel_type_id = $_POST['fuel_type'] ?: null;
$color_id = $_POST['color'] ?: null;
$country_id = $_POST['country'] ?: null;
$steering = $_POST['steering'] ?: null;
$seats = $_POST['seats'] ?: null;
$mileage = $_POST['mileage'] ?: null;
$quantity = $_POST['quantity'] ?: 1;
$description = $_POST['description'] ?? '';
$status = $_POST['status'] ?? 'active';
$created_by = $_SESSION['admin_id'] ?? null; // ensure logged in

if ($id) {
    // update
    $stmt = $conn->prepare("UPDATE cars SET maker_id=?, model_id=?, type_id=?, year=?, price=?, engine_cc=?, transmission_id=?, fuel_type_id=?, color_id=?, country_id=?, steering=?, seats=?, mileage=?, quantity=?, description=?, status=?, updated_at=NOW() WHERE car_id=?");
    $stmt->bind_param("iiiidiiiiisiiisii", $maker_id, $model_id, $type_id, $year, $price, $engine_cc, $transmission_id, $fuel_type_id, $color_id, $country_id, $steering, $seats, $mileage, $quantity, $description, $status, $id);
    $stmt->execute();
} else {
    // insert
    $stmt = $conn->prepare("INSERT INTO cars (maker_id, model_id, type_id, year, price, engine_cc, transmission_id, fuel_type_id, color_id, country_id, steering, seats, mileage, quantity, description, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiidiiiiisiiisi", $maker_id, $model_id, $type_id, $year, $price, $engine_cc, $transmission_id, $fuel_type_id, $color_id, $country_id, $steering, $seats, $mileage, $quantity, $description, $status, $created_by);
    $stmt->execute();
    $id = $conn->insert_id;
}

// handle uploaded images (multiple)
if (!empty($_FILES['images']) && isset($_FILES['images']['tmp_name'])) {
    $uploadDir = __DIR__ . '/../uploads/cars/';
    foreach($_FILES['images']['tmp_name'] as $idx => $tmp) {
        if (!$tmp) continue;
        $name = basename($_FILES['images']['name'][$idx]);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['jpg','jpeg','png','gif'])) continue;
        $newName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
        if (move_uploaded_file($tmp, $uploadDir.$newName)) {
            // insert into car_images
            $isPrimary = ($idx == 0) ? 1 : 0;
            $stmt2 = $conn->prepare("INSERT INTO car_images (car_id, filename, is_primary) VALUES (?, ?, ?)");
            $stmt2->bind_param("isi", $id, $newName, $isPrimary);
            $stmt2->execute();
        }
    }
}

header("Location: cars.php?msg=Saved");
exit;
