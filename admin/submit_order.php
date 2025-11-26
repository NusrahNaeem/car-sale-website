<?php
require_once __DIR__ . '/../includes/db.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Prevent direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Access denied");
}

try {
    // Validate required fields
    $required = [
        'car_id', 'customer_name', 'customer_email', 'customer_phone', 
        'customer_address', 'customer_city', 'customer_country', 
        'delivery_country', 'port_id'
    ];

    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // --- Get and sanitize form data ---
    $car_id = intval($_POST['car_id']);
    $car_price = floatval($_POST['car_price']);
    $customer_name = $conn->real_escape_string($_POST['customer_name']);
    $customer_email = $conn->real_escape_string($_POST['customer_email']);
    $customer_phone = $conn->real_escape_string($_POST['customer_phone']);
    $customer_address = $conn->real_escape_string($_POST['customer_address']);
    $customer_city = $conn->real_escape_string($_POST['customer_city']);
    $customer_country = $conn->real_escape_string($_POST['customer_country']);
    $delivery_country = $conn->real_escape_string($_POST['delivery_country']);
    $port_id = intval($_POST['port_id']);
    $special_requirements = $conn->real_escape_string($_POST['special_requirements'] ?? '');
    $ip_address = $_SERVER['REMOTE_ADDR'];

    // --- Fetch port details from shipment_costs table ---
    $portQuery = $conn->query("SELECT port_name, shipment_cost FROM shipment_costs WHERE shipment_id = $port_id LIMIT 1");
    if ($portQuery->num_rows === 0) {
        throw new Exception("Invalid port selected.");
    }

    $portData = $portQuery->fetch_assoc();
    $delivery_port = $conn->real_escape_string($portData['port_name']);
    $shipping_cost = floatval($portData['shipment_cost']);

    // --- Other details ---
    $shipping_method = "Standard";
    $estimated_days = 30;
    $total_amount = $car_price + $shipping_cost;

    // --- Insert order ---
    $stmt = $conn->prepare("INSERT INTO orders (
        car_id, customer_name, customer_email, customer_phone, 
        customer_address, customer_city, customer_country, 
        delivery_country, delivery_port, shipping_method, 
        shipping_cost, estimated_days, car_price, total_amount, 
        special_requirements, ip_address
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param(
        "isssssssssidiiss",
        $car_id, $customer_name, $customer_email, $customer_phone,
        $customer_address, $customer_city, $customer_country,
        $delivery_country, $delivery_port, $shipping_method,
        $shipping_cost, $estimated_days, $car_price, $total_amount,
        $special_requirements, $ip_address
    );

    // Execute the statement
    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;
        $stmt->close();

        // Create admin notification
        $notification_title = "New Order #{$order_id}";
        $notification_message = "New order from {$customer_name} for {$delivery_country}";

        $notif_stmt = $conn->prepare("INSERT INTO admin_notifications (type, title, message, reference_id) VALUES ('new_order', ?, ?, ?)");
        if ($notif_stmt) {
            $notif_stmt->bind_param("ssi", $notification_title, $notification_message, $order_id);
            $notif_stmt->execute();
            $notif_stmt->close();
        }

        // Redirect to success page
        header("Location: ../success.php?type=order&order_id=" . $order_id);
        exit;

    } else {
        throw new Exception("Execute failed: " . $stmt->error);
    }

} catch (Exception $e) {
    echo "<script>alert('Error: " . $e->getMessage() . "'); window.history.back();</script>";
}
?>
