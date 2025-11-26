<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/config.php';

// Start session for messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Create database connection
try {
    $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_fuel_type'])) {
        $name = trim($_POST['name']);
        
        if (!empty($name)) {
            try {
                $stmt = $db->prepare("INSERT INTO fuel_types (name) VALUES (?)");
                $stmt->execute([$name]);
                $success = "Fuel type added successfully!";
            } catch (PDOException $e) {
                $error = "Error adding fuel type: " . $e->getMessage();
            }
        }
    }
    
    if (isset($_POST['update_fuel_type'])) {
        $fuel_type_id = (int)$_POST['fuel_type_id'];
        $name = trim($_POST['name']);
        
        if (!empty($name)) {
            try {
                $stmt = $db->prepare("UPDATE fuel_types SET name = ? WHERE fuel_type_id = ?");
                $stmt->execute([$name, $fuel_type_id]);
                $success = "Fuel type updated successfully!";
            } catch (PDOException $e) {
                $error = "Error updating fuel type: " . $e->getMessage();
            }
        }
    }
}

// Handle deletion - ONLY THIS PART IS CHANGED
if (isset($_GET['delete'])) {
    $fuel_type_id = (int)$_GET['delete'];
    try {
        // Check if fuel type is used in any cars
        $check_cars = $db->prepare("SELECT COUNT(*) FROM cars WHERE fuel_type_id = ?");
        $check_cars->execute([$fuel_type_id]);
        $car_count = $check_cars->fetchColumn();
        
        if ($car_count > 0) {
            // Get fuel type name for the error message
            $name_stmt = $db->prepare("SELECT name FROM fuel_types WHERE fuel_type_id = ?");
            $name_stmt->execute([$fuel_type_id]);
            $fuel_type_name = $name_stmt->fetchColumn();
            
            $error = "Cannot delete \"$fuel_type_name\" because it is used in $car_count car(s).";
        } else {
            $delete_stmt = $db->prepare("DELETE FROM fuel_types WHERE fuel_type_id = ?");
            $delete_stmt->execute([$fuel_type_id]);
            $success = "Fuel type deleted successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error deleting fuel type: " . $e->getMessage();
    }
}

// Fetch all fuel types
$fuel_types = $db->query("SELECT * FROM fuel_types ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Fuel Types</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/admin.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

        <style>
        /*** Unified Admin Panel CSS ***/
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
            --accent-color: #e74c3c;
            --success-color: #27ae60;
            --warning-color: #f39c12;
            --light-bg: #f8f9fa;
            --dark-bg: #2c3e50;
            --sidebar-width: 250px;
            --transition-speed: 0.3s;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f7fa;
            color: #333;
            line-height: 1.6;
        }

        /* Admin Container Layout */
        .admin-container {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .admin-sidebar {
            background: var(--primary-color);
            color: white;
            width: var(--sidebar-width);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all var(--transition-speed);
        }

        .sidebar-header {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            background-color: rgba(0, 0, 0, 0.2);
        }

        .sidebar-header h3 {
            font-size: 1.3rem;
            margin: 0;
            font-weight: 600;
            color: #bdc3c7;
        }

        .sidebar-header i {
            color: var(--secondary-color);
            margin-right: 8px;
        }

        .sidebar-nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-nav li {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .sidebar-nav a {
            color: #bdc3c7;
            display: block;
            padding: 15px 20px;
            text-decoration: none;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .sidebar-nav a:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            padding-left: 25px;
        }

        .sidebar-nav a.active {
            background-color: var(--secondary-color);
            color: white;
            
        }

        .sidebar-nav i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }

        /* Main Content Area */
        .admin-main {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 30px;
            min-height: 100vh;
            background: var(--light-bg);
            transition: all var(--transition-speed);
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--secondary-color);
        }

        .admin-header h1 {
            color: var(--primary-color);
            font-weight: 700;
            margin: 0;
        }

        .admin-header i {
            color: var(--secondary-color);
            margin-right: 10px;
        }

        .admin-user {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-user span {
            color: var(--primary-color);
            font-weight: 500;
        }

        .user-badge {
            background: var(--secondary-color);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .user-badge i {
            margin-right: 5px;
        }

        /* Card Styles */
        .admin-card, .card {
            background: white;
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .admin-card:hover, .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
            border-bottom: none;
        }

        .card-header h3, .card-header h5 {
            margin: 0;
            font-weight: 600;
            color: #bdc3c7;
        }

        .card-header h3 i, .card-header h5 i {
            color: var(--secondary-color);
            margin-right: 8px;
        }

        .card-body {
            padding: 20px;
        }

        /* Button Styles */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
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

        .btn-primary {
            background: var(--secondary-color);
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(52, 152, 219, 0.3);
        }

        .btn-outline-warning {
            color: var(--warning-color);
            border: 1px solid var(--warning-color);
            background: transparent;
        }

        .btn-outline-warning:hover {
            background-color: var(--warning-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-danger {
            color: var(--accent-color);
            border: 1px solid var(--accent-color);
            background: transparent;
        }

        .btn-outline-danger:hover {
            background-color: var(--accent-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-primary {
            color: var(--secondary-color);
            border: 1px solid var(--secondary-color);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background-color: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.875rem;
            border-radius: 6px;
        }

        /* Table Styles */
        .table {
            border-radius: 10px;
            overflow: hidden;
        }

        .table thead th {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 15px;
            font-weight: 600;
        }

        .table tbody tr {
            transition: all 0.2s;
        }

        .table tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.05);
        }

        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #f1f2f6;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 152, 219, 0.08);
        }

        /* Badge Styles */
        .badge {
            font-size: 0.8rem;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        .badge.bg-primary {
            background: var(--secondary-color) !important;
        }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 10px;
            padding: 15px 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }

        .alert-success {
            background: var(--success-color);
            color: white;
        }

        .alert-danger {
            background: var(--accent-color);
            color: white;
        }

        .alert-info {
            background: var(--secondary-color);
            color: white;
        }

        /* Form Styles */
        .form-control, .form-select {
            border-radius: 6px;
            border: 1px solid #e1e5eb;
            padding: 10px 15px;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        /* Modal Styles */
        .modal-content {
            border: none;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            background: var(--primary-color);
            color: white;
            border-radius: 10px 10px 0 0;
            border-bottom: none;
            padding: 15px 20px;
        }

        .modal-footer {
            border-top: 1px solid #e1e5eb;
            padding: 15px 20px;
        }

        /* Grid System */
        .g-3 {
            gap: 1rem !important;
        }

        .col-auto {
            flex: 0 0 auto;
            width: auto;
        }

        .col-md-2 {
            flex: 0 0 auto;
            width: 16.66666667%;
        }

        .col-md-4 {
            flex: 0 0 auto;
            width: 33.33333333%;
        }

        .col-md-5 {
            flex: 0 0 auto;
            width: 41.66666667%;
        }

        .col-md-8 {
            flex: 0 0 auto;
            width: 66.66666667%;
        }

        .col-md-12 {
            flex: 0 0 auto;
            width: 100%;
        }

        .col-12 {
            flex: 0 0 auto;
            width: 100%;
        }

        /* Display Utilities */
        .d-flex {
            display: flex !important;
        }

        .align-items-center {
            align-items: center !important;
        }

        .align-items-end {
            align-items: flex-end !important;
        }

        .justify-content-between {
            justify-content: space-between !important;
        }

        /* Spacing Utilities */
        .me-1 {
            margin-right: 0.25rem !important;
        }

        .me-2 {
            margin-right: 0.5rem !important;
        }

        .mb-3 {
            margin-bottom: 1rem !important;
        }

        .mb-4 {
            margin-bottom: 1.5rem !important;
        }

        .py-4 {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }

        /* Text Utilities */
        .text-center {
            text-align: center;
        }

        .text-muted {
            color: #6c757d !important;
        }

        /* Table Responsive */
        .table-responsive {
            overflow-x: auto;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 70px;
                overflow: hidden;
            }
            
            .sidebar-header h3, .sidebar-nav a span {
                display: none;
            }
            
            .sidebar-nav a {
                text-align: center;
                padding: 15px 5px;
            }
            
            .sidebar-nav i {
                margin-right: 0;
                font-size: 1.2rem;
            }
            
            .admin-main {
                margin-left: 70px;
                padding: 15px;
            }
            
            .admin-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .col-md-2,
            .col-md-4,
            .col-md-5,
            .col-md-8,
            .col-md-12 {
                width: 100%;
            }
        }
    </style>


</head>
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
                <li><a href="fuel_types.php" class="active"><i class="fas fa-gas-pump"></i> Fuel Types</a></li>
                <li><a href="transmissions.php"><i class="fas fa-cogs"></i> Transmissions</a></li>
                <li><a href="countries.php"><i class="fas fa-globe"></i> Countries</a></li>
                <li><a href="manage_shipments.php"><i class="fas fa-globe"></i>Shipment Ports</a></li>
                <li><a href="orders.php"><i class="fas fa-globe"></i> Customer Orders</a></li>
                <li><a href="contact_queries.php"><i class="fas fa-globe"></i> Customer Queries</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-gas-pump"></i> Manage Fuel Types</h1>
            <div class="admin-user">
                <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
                <div class="user-badge">
                    <i class="fas fa-user-shield"></i>
                    Admin
                </div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (isset($success)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>


        <!-- Add Fuel Type Form -->
        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-plus-circle"></i> Add New Fuel Type</h3>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-8">
                        <label for="name" class="form-label">Fuel Type Name</label>
                        <input type="text" class="form-control" id="name" name="name" required 
                               placeholder="Enter fuel type (e.g., Petrol, Diesel, Electric, Hybrid)">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" name="add_fuel_type" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Add Fuel Type
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Fuel Types List -->
         
        <!-- Fuel Types List -->
        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> All Fuel Types (<?= count($fuel_types) ?>)</h3>
            </div>
            <div class="card-body">
                <?php if (empty($fuel_types)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-gas-pump fa-3x text-muted mb-3"></i>
                        <p class="text-muted">No fuel types found. Add your first fuel type above.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $sn = 1; ?>
                                <?php foreach ($fuel_types as $fuel_type): ?>
                                <tr>
                                    <td><?= $sn++; ?></td>
                                    <td><?= htmlspecialchars($fuel_type['name']) ?></td>
                                    <td>
                                        <a href="?delete=<?= $fuel_type['fuel_type_id'] ?>" 
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Are you sure you want to delete this fuel type?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Fuel Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="fuel_type_id" id="edit_fuel_type_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Fuel Type Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_fuel_type" class="btn btn-primary">Update Fuel Type</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
<script>
// Edit modal functionality
document.addEventListener('DOMContentLoaded', function() {
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const fuelTypeId = button.getAttribute('data-id');
        const fuelTypeName = button.getAttribute('data-name');
        
        document.getElementById('edit_fuel_type_id').value = fuelTypeId;
        document.getElementById('edit_name').value = fuelTypeName;
    });
});
</script>
</body>
</html>