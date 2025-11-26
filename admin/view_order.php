<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

$order_id = intval($_GET['id']);
$order = $conn->query("
    SELECT o.*, m.name as maker_name, mo.name as model_name, c.year 
    FROM orders o 
    LEFT JOIN cars c ON o.car_id = c.car_id 
    LEFT JOIN makers m ON c.maker_id = m.maker_id 
    LEFT JOIN models mo ON c.model_id = mo.model_id 
    WHERE o.order_id = $order_id
")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order #<?= $order_id ?> - Admin</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-container">
    <div class="admin-sidebar">
        <!-- Your sidebar code -->
    </div>
    <div class="admin-main">
        <div class="admin-header">
            <h1>Order #<?= $order_id ?></h1>
            <a href="orders.php" class="btn btn-secondary">← Back to Orders</a>
        </div>

        <div class="admin-card">
            <div class="row">
                <div class="col-md-6">
                    <h4>Customer Information</h4>
                    <p><strong>Name:</strong> <?= htmlspecialchars($order['customer_name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($order['customer_email']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($order['customer_phone']) ?></p>
                    <p><strong>Address:</strong> <?= htmlspecialchars($order['customer_address']) ?></p>
                    <p><strong>City:</strong> <?= htmlspecialchars($order['customer_city']) ?></p>
                    <p><strong>Country:</strong> <?= htmlspecialchars($order['customer_country']) ?></p>
                </div>
                <div class="col-md-6">
                    <h4>Delivery Information</h4>
                    <p><strong>Delivery Country:</strong> <?= htmlspecialchars($order['delivery_country']) ?></p>
                    <p><strong>Port:</strong> <?= htmlspecialchars($order['delivery_port']) ?></p>
                    <p><strong>Shipping Method:</strong> <?= htmlspecialchars($order['shipping_method']) ?></p>
                    <p><strong>Shipping Cost:</strong> $<?= number_format($order['shipping_cost'], 2) ?></p>
                    
                </div>
            </div>
            
            <div class="mt-4">
                <h4>Vehicle Information</h4>
                <p><strong>Vehicle:</strong> <?= htmlspecialchars($order['maker_name'] . ' ' . $order['model_name']) ?></p>
                <p><strong>Year:</strong> <?= $order['year'] ?></p>
                <p><strong>Car Price:</strong> $<?= number_format($order['car_price'], 2) ?></p>
                <p><strong>Total Amount:</strong> $<?= number_format($order['total_amount'], 2) ?></p>
            </div>
            
            <?php if (!empty($order['special_requirements'])): ?>
            <div class="mt-4">
                <h4>Special Requirements</h4>
                <p><?= htmlspecialchars($order['special_requirements']) ?></p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>