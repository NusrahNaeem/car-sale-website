<?php
require_once 'includes/db.php';

$shipment_id = intval($_GET['shipment_id'] ?? 0);
if ($shipment_id <= 0) {
    echo json_encode(['status' => 'error']);
    exit;
}

$stmt = $conn->prepare("SELECT shipment_cost FROM shipment_costs WHERE shipment_id = ?");
$stmt->bind_param("i", $shipment_id);
$stmt->execute();
$result = $stmt->get_result()->fetch_assoc();

echo json_encode(['status' => 'success', 'cost' => $result['shipment_cost']]);
