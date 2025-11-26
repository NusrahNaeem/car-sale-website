<?php
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

$car_id = intval($_POST['car_id']);
$features = $_POST['features'] ?? [];

// Remove all previous features
$conn->query("DELETE FROM car_features WHERE car_id = $car_id");

// Insert selected features
if(!empty($features)){
    $values = [];
    foreach($features as $fid){
        $fid = intval($fid);
        $values[] = "($car_id, $fid)";
    }
    $conn->query("INSERT INTO car_features (car_id, feature_id) VALUES " . implode(',', $values));
}

header("Location: manage_features.php?car_id=$car_id&success=1");
exit;
