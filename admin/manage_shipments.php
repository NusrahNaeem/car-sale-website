<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

// Check admin login
if (!isset($_SESSION['admin_id'])) {
    header('Location: admin_login.php');
    exit;
}

// Handle Add or Update Shipment
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $country_id = intval($_POST['country_id']);
    $port_name = trim($_POST['port_name']);
    $shipment_cost = floatval($_POST['shipment_cost']);
    $shipment_id = intval($_POST['shipment_id'] ?? 0);

    if ($shipment_id > 0) {
        // Update
        $stmt = $conn->prepare("UPDATE shipment_costs SET country_id=?, port_name=?, shipment_cost=? WHERE shipment_id=?");
        $stmt->bind_param("isdi", $country_id, $port_name, $shipment_cost, $shipment_id);
        $stmt->execute();
        $message = "Shipment cost updated successfully!";
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO shipment_costs (country_id, port_name, shipment_cost) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $country_id, $port_name, $shipment_cost);
        $stmt->execute();
        $message = "Shipment cost added successfully!";
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM shipment_costs WHERE shipment_id = $id");
    $message = "Shipment cost deleted successfully!";
}

// Fetch countries
$countries = $conn->query("SELECT country_id, name FROM countries ORDER BY name ASC");

// Fetch all shipment costs
$shipments = $conn->query("
    SELECT s.*, c.name AS country_name
    FROM shipment_costs s
    JOIN countries c ON s.country_id = c.country_id
    ORDER BY c.name ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Shipments</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- ✅ Unified Admin Panel CSS -->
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
        * {margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
        body {background-color: #f5f7fa; color: #333; line-height: 1.6;}
        .admin-container {display: flex; min-height: 100vh;}
        .admin-sidebar {background: var(--primary-color); color: white; width: var(--sidebar-width); min-height: 100vh; position: fixed; left: 0; top: 0; box-shadow: 3px 0 10px rgba(0,0,0,0.1); z-index: 1000; transition: all var(--transition-speed);}
        .sidebar-header {padding: 20px 15px; border-bottom: 1px solid rgba(255,255,255,0.1); text-align: center; background-color: rgba(0,0,0,0.2);}
        .sidebar-header h3 {font-size: 1.3rem; margin: 0; font-weight: 600; color: #bdc3c7;}
        .sidebar-header i {color: var(--secondary-color); margin-right: 8px;}
        .sidebar-nav ul {list-style: none; padding: 0; margin: 0;}
        .sidebar-nav li {border-bottom: 1px solid rgba(255,255,255,0.05);}
        .sidebar-nav a {color: #bdc3c7; display: block; padding: 15px 20px; text-decoration: none; transition: all 0.2s; font-size: 0.95rem;}
        .sidebar-nav a:hover {background-color: rgba(255,255,255,0.1); color: white; padding-left: 25px;}
        .sidebar-nav a.active {background-color: var(--secondary-color); color: white; }
        .sidebar-nav i {width: 20px; margin-right: 10px; text-align: center;}
        .admin-main {flex: 1; margin-left: var(--sidebar-width); padding: 30px; min-height: 100vh; background: var(--light-bg); transition: all var(--transition-speed);}
        .admin-header {display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; padding-bottom: 15px; border-bottom: 2px solid var(--secondary-color);}
        .admin-header h1 {color: var(--primary-color); font-weight: 700; margin: 0;}
        .admin-header i {color: var(--secondary-color); margin-right: 10px;}
        .admin-user {display: flex; align-items: center; gap: 15px;}
        .admin-user span {color: var(--primary-color); font-weight: 500;}
        .user-badge {background: var(--secondary-color); color: white; padding: 6px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 500;}
        .user-badge i {margin-right: 5px;}
        .admin-card,.card {background: white; border: none; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-bottom: 20px; transition: transform 0.3s, box-shadow 0.3s;}
        .admin-card:hover,.card:hover {transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1);}
        .card-header {background: var(--primary-color); color: white; border-radius: 10px 10px 0 0 !important; padding: 15px 20px; border-bottom: none;}
        .card-header h3 {margin: 0; font-weight: 600; color: #bdc3c7;}
        .card-header h3 i {color: var(--secondary-color); margin-right: 8px;}
        .card-body {padding: 20px;}
        .btn {display: inline-flex; align-items: center; gap: 8px; padding: 8px 16px; border-radius: 6px; font-size: 14px; font-weight: 500; cursor: pointer; transition: all 0.3s;}
        .btn-primary {background: var(--secondary-color); color: white; border: none;}
        .btn-primary:hover {background: #2980b9; transform: translateY(-2px);}
        .btn-success {background: var(--success-color); color: white; border: none;}
        .btn-success:hover {background: #219653; transform: translateY(-2px);}
        .btn-outline-danger {color: var(--accent-color); border: 1px solid var(--accent-color); background: transparent;}
        .btn-outline-danger:hover {background-color: var(--accent-color); color: white; transform: translateY(-2px);}
        .btn-outline-primary {color: var(--secondary-color); border: 1px solid var(--secondary-color); background: transparent;}
        .btn-outline-primary:hover {background-color: var(--secondary-color); color: white; transform: translateY(-2px);}
        .table thead th {background: var(--primary-color); color: white; border: none; padding: 15px; font-weight: 600;}
        .table tbody tr:hover {background-color: rgba(52,152,219,0.05);}
        .alert-success {background: var(--success-color); color: white; border: none;}
        .alert-danger {background: var(--accent-color); color: white; border: none;}
        @media (max-width:768px){.admin-sidebar{width:70px;overflow:hidden}.sidebar-header h3,.sidebar-nav a span{display:none}.sidebar-nav a{text-align:center;padding:15px 5px}.sidebar-nav i{margin-right:0;font-size:1.2rem}.admin-main{margin-left:70px;padding:15px}}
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
                <li><a href="features.php"><i class="fas fa-cogs"></i>Manage Features</a></li>
                <li><a href="colors.php"><i class="fas fa-palette"></i> Colors</a></li>
                <li><a href="fuel_types.php"><i class="fas fa-gas-pump"></i> Fuel Types</a></li>
                <li><a href="transmissions.php"><i class="fas fa-cogs"></i> Transmissions</a></li>
                <li><a href="countries.php"><i class="fas fa-globe"></i> Countries</a></li>
                <li><a href="manage_shipments.php" class="active"><i class="fas fa-ship"></i> Shipment Ports</a></li>
                <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Customer Orders</a></li>
                <li><a href="contact_queries.php"><i class="fas fa-question-circle"></i> Customer Queries</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Main -->
    <div class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-ship"></i> Manage Shipment Ports</h1>
            <div class="admin-user">
                <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong></span>
                <div class="user-badge"><i class="fas fa-user-shield"></i> Admin</div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <!-- Add/Edit Shipment Form -->
        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-plus-circle"></i> Manage Shipment Costs</h3>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <input type="hidden" name="shipment_id" id="shipment_id">

                    <div class="col-md-4">
                        <label class="form-label">Country</label>
                        <select name="country_id" id="country_id" class="form-select" required>
                            <option value="">-- Select Country --</option>
                            <?php while ($row = $countries->fetch_assoc()): ?>
                                <option value="<?= $row['country_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Port Name</label>
                        <input type="text" name="port_name" id="port_name" class="form-control" placeholder="e.g. Karachi Port" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Shipment Cost ($)</label>
                        <input type="number" step="0.01" name="shipment_cost" id="shipment_cost" class="form-control" required>
                    </div>

                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save me-2"></i>Save
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Shipment Costs List -->
        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> Existing Shipment Costs</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Country</th>
                                <th>Port Name</th>
                                <th>Shipment Cost ($)</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($shipments->num_rows > 0): $i=1; ?>
                            <?php while ($s = $shipments->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $i++ ?></td>
                                    <td><?= htmlspecialchars($s['country_name']) ?></td>
                                    <td><?= htmlspecialchars($s['port_name']) ?></td>
                                    <td><?= number_format($s['shipment_cost'], 2) ?></td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary me-1 edit-btn"
                                                data-id="<?= $s['shipment_id'] ?>"
                                                data-country="<?= $s['country_id'] ?>"
                                                data-port="<?= htmlspecialchars($s['port_name']) ?>"
                                                data-cost="<?= $s['shipment_cost'] ?>">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <a href="?delete=<?= $s['shipment_id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this entry?')">
                                            <i class="fas fa-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center text-muted">No shipment records found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Populate edit form
document.querySelectorAll('.edit-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('shipment_id').value = this.dataset.id;
        document.getElementById('country_id').value = this.dataset.country;
        document.getElementById('port_name').value = this.dataset.port;
        document.getElementById('shipment_cost').value = this.dataset.cost;
        window.scrollTo({top: 0, behavior: 'smooth'});
    });
});
</script>

</body>
</html>