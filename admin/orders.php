<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

// Handle delete actions
if (isset($_POST['delete_selected'])) {
    // Delete multiple orders
    if (!empty($_POST['selected_orders'])) {
        $placeholders = str_repeat('?,', count($_POST['selected_orders']) - 1) . '?';
        $stmt = $conn->prepare("DELETE FROM orders WHERE order_id IN ($placeholders)");
        
        // Bind parameters
        $types = str_repeat('i', count($_POST['selected_orders']));
        $stmt->bind_param($types, ...$_POST['selected_orders']);
        
        if ($stmt->execute()) {
            $deleted_count = $stmt->affected_rows;
            header("Location: orders.php?msg=multi_deleted&count=$deleted_count");
            exit;
        } else {
            header("Location: orders.php?msg=error");
            exit;
        }
    }
} elseif (isset($_GET['delete_id'])) {
    // Delete single order
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM orders WHERE order_id = ?");
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        header("Location: orders.php?msg=deleted");
        exit;
    } else {
        header("Location: orders.php?msg=error");
        exit;
    }
}

// Fetch orders
$orders = $conn->query("
    SELECT o.*, m.name as maker_name, mo.name as model_name, c.year 
    FROM orders o 
    LEFT JOIN cars c ON o.car_id = c.car_id 
    LEFT JOIN makers m ON c.maker_id = m.maker_id 
    LEFT JOIN models mo ON c.model_id = mo.model_id 
    ORDER BY o.created_at DESC
");

// Count new orders
$newOrdersCount = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status = 'pending'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Orders - Admin</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<style>
:root {
    --primary: #2c3e50;
    --secondary: #3498db;
    --accent: #e74c3c;
    --success: #27ae60;
    --light-bg: #f8f9fa;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background-color: var(--light-bg);
    margin: 0;
    padding: 0;
}

.admin-container {
    display: flex;
    min-height: 100vh;
}

.admin-sidebar {
    background: var(--primary);
    color: white;
    width: 250px;
    min-height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
}

.sidebar-header {
    padding: 20px 15px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    background: rgba(0,0,0,0.2);
}

.sidebar-header h3 {
    margin: 0;
    font-size: 1.3rem;
    color: white;
}

.sidebar-header i {
    color: var(--secondary);
    margin-right: 8px;
}

.sidebar-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-nav li {
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.sidebar-nav a {
    color: #bdc3c7;
    display: block;
    padding: 15px 20px;
    text-decoration: none;
    transition: all 0.2s;
}

.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: var(--secondary);
    color: white;
    padding-left: 25px;
}

.sidebar-nav i {
    width: 20px;
    margin-right: 10px;
    text-align: center;
}

.admin-main {
    flex: 1;
    padding: 20px;
    margin-left: 250px;
    min-height: 100vh;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--secondary);
}

.admin-header h1 {
    color: #2c3e50;
    font-weight: 700;
    margin: 0;
}

.admin-header i {
    color: #3498db;
    margin-right: 10px;
}

.me-2 {
    margin-right: 0.5rem !important;
}

.admin-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    overflow: hidden;
}

.bulk-actions {
    background: #f8f9fa;
    padding: 15px 20px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    align-items: center;
    gap: 15px;
}

.bulk-actions select {
    padding: 8px 12px;
    border: 1px solid #ced4da;
    border-radius: 4px;
    background: white;
}

.bulk-actions .btn {
    margin: 0;
}

.table-responsive {
    overflow-x: auto;
}

.table {
    width: 100%;
    border-collapse: collapse;
}

.table thead th {
    background: var(--primary);
    color: white;
    border: none;
    padding: 15px;
    text-align: left;
    font-weight: 600;
}

.table tbody td {
    padding: 12px 15px;
    border-bottom: 1px solid #e9ecef;
    vertical-align: middle;
}

.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,0.02);
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    text-align: center;
}

.btn-sm {
    padding: 6px 12px;
    font-size: 0.875rem;
}

.btn-info {
    background: var(--secondary);
    color: white;
    border: none;
}

.btn-info:hover {
    background: #2980b9;
    color: white;
}

.btn-danger {
    background: var(--accent);
    color: white;
    border: none;
}

.btn-danger:hover {
    background: #c0392b;
    color: white;
}

.btn-warning {
    background: #f39c12;
    color: white;
    border: none;
}

.btn-warning:hover {
    background: #e67e22;
    color: white;
}

.badge {
    font-size: 0.8rem;
    padding: 6px 12px;
    border-radius: 20px;
    font-weight: 500;
    color: white;
}

.bg-warning {
    background: #f39c12 !important;
}

.bg-info {
    background: #3498db !important;
}

.bg-primary {
    background: var(--secondary) !important;
}

.bg-success {
    background: var(--success) !important;
}

.bg-danger {
    background: var(--accent) !important;
}

strong {
    color: var(--primary);
    font-weight: 600;
}

small {
    color: #6c757d;
    font-size: 0.875rem;
}

.alert {
    padding: 12px 20px;
    border-radius: 6px;
    margin-bottom: 20px;
    border: 1px solid transparent;
}

.alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
}

.alert-danger {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
}

.checkbox-cell {
    width: 40px;
    text-align: center;
}

.checkbox-cell input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.select-all-cell {
    width: 40px;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-container {
        flex-direction: column;
    }
    
    .admin-sidebar {
        width: 100%;
        min-height: auto;
        position: relative;
    }
    
    .admin-main {
        margin-left: 0;
        padding: 15px;
    }
    
    .admin-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .bulk-actions {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .btn-sm {
        padding: 4px 8px;
        font-size: 0.8rem;
    }
    
    .badge {
        font-size: 0.7rem;
        padding: 4px 8px;
    }
    
    .btn-group {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
}
</style>
<body>
<div class="admin-container">
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-car"></i> Car Sale Admin</h3>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="manage_cars.php"><i class="fas fa-car"></i> Manage Cars</a></li>
                <li><a href="makers.php"><i class="fas fa-industry"></i> Car Makers</a></li>
                <li><a href="models.php"><i class="fas fa-cog"></i> Car Models</a></li>
                <li><a href="features.php"><i class="fas fa-cogs"></i> Manage Features</a></li>
                <li><a href="colors.php"><i class="fas fa-palette"></i> Colors</a></li>
                <li><a href="fuel_types.php"><i class="fas fa-gas-pump"></i> Fuel Types</a></li>
                <li><a href="transmissions.php"><i class="fas fa-cogs"></i> Transmissions</a></li>
                <li><a href="countries.php"><i class="fas fa-globe"></i> Countries</a></li>
                <li><a href="manage_shipments.php"><i class="fas fa-globe"></i>Shipment Ports</a></li>
                <li><a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Customer Orders</a></li>
                <li><a href="contact_queries.php"><i class="fas fa-envelope"></i> Customer Queries</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>

    <div class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-shopping-cart me-2"></i>Customer Orders</h1>
        </div>

        <!-- Success/Error Messages -->
        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] == 'deleted'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> Order deleted successfully!
                </div>
            <?php elseif ($_GET['msg'] == 'multi_deleted'): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $_GET['count'] ?> orders deleted successfully!
                </div>
            <?php elseif ($_GET['msg'] == 'error'): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> Error deleting order(s). Please try again.
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="admin-card">
            <!-- Bulk Actions -->
            <form method="POST" id="bulkForm">
                <div class="bulk-actions">
                    <select id="bulkAction" class="form-select">
                        <option value="">Bulk Actions</option>
                        <option value="delete">Delete Selected</option>
                    </select>
                    <button type="button" id="applyBulkAction" class="btn btn-warning btn-sm">
                        <i class="fas fa-play"></i> Apply
                    </button>
                    <span id="selectedCount" class="text-muted" style="margin-left: auto;">
                        0 orders selected
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th class="select-all-cell">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Vehicle</th>
                                <th>Delivery To</th>
                                <th>Total</th>
                                
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($order = $orders->fetch_assoc()): ?>
                            <tr>
                                <td class="checkbox-cell">
                                    <input type="checkbox" name="selected_orders[]" value="<?= $order['order_id'] ?>" class="order-checkbox">
                                </td>
                                <td>#<?= $order['order_id'] ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($order['customer_name']) ?></strong><br>
                                    <small><?= htmlspecialchars($order['customer_email']) ?></small><br>
                                    <small><?= htmlspecialchars($order['customer_phone']) ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars($order['maker_name'] . ' ' . $order['model_name']) ?><br>
                                    <small>Year: <?= $order['year'] ?></small>
                                </td>
                                <td>
                                    <?= htmlspecialchars($order['delivery_country']) ?><br>
                                    <small>Port: <?= htmlspecialchars($order['delivery_port']) ?></small>
                                </td>
                                <td>$<?= number_format($order['total_amount'], 2) ?></td>
                               
                                <td><?= date('M j, Y', strtotime($order['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group">
                                        <a href="view_order.php?id=<?= $order['order_id'] ?>" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <a href="orders.php?delete_id=<?= $order['order_id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Are you sure you want to delete order #<?= $order['order_id'] ?>? This action cannot be undone.')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Hidden submit button for bulk delete -->
                <button type="submit" name="delete_selected" id="deleteSelected" style="display: none;"></button>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.order-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    const bulkAction = document.getElementById('bulkAction');
    const applyBulkAction = document.getElementById('applyBulkAction');
    const deleteSelected = document.getElementById('deleteSelected');

    // Select All functionality
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Update selected count
    function updateSelectedCount() {
        const selected = document.querySelectorAll('.order-checkbox:checked').length;
        selectedCount.textContent = selected + ' order(s) selected';
    }

    // Individual checkbox change
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    // Bulk action apply
    applyBulkAction.addEventListener('click', function() {
        const selected = document.querySelectorAll('.order-checkbox:checked').length;
        
        if (selected === 0) {
            alert('Please select at least one order to perform bulk action.');
            return;
        }

        if (bulkAction.value === 'delete') {
            if (confirm(`Are you sure you want to delete ${selected} order(s)? This action cannot be undone.`)) {
                deleteSelected.click();
            }
        } else {
            alert('Please select a bulk action.');
        }
    });

    // Initial count update
    updateSelectedCount();
});

// Single delete confirmation
function confirmDelete(orderId) {
    return confirm('Are you sure you want to delete order #' + orderId + '? This action cannot be undone.');
}
</script>

</body>
</html>