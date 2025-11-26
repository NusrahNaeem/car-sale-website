<?php
require_once __DIR__ . '/_auth.php';
require_once __DIR__ . '/../config/config.php';

// Create database connection
try {
    $db = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Add country
    if (isset($_POST['add_country'])) {
        $name = trim($_POST['name']);
        if (!empty($name)) {
            try {
                $stmt = $db->prepare("INSERT INTO countries (name) VALUES (?)");
                $stmt->execute([$name]);
                $success = "Country added successfully!";
            } catch (PDOException $e) {
                $error = "Error adding country: " . $e->getMessage();
            }
        }
    }

    // Update country
    if (isset($_POST['update_country'])) {
        $country_id = (int)$_POST['country_id'];
        $name = trim($_POST['name']);
        if (!empty($name)) {
            try {
                $stmt = $db->prepare("UPDATE countries SET name = ? WHERE country_id = ?");
                $stmt->execute([$name, $country_id]);
                $success = "Country updated successfully!";
            } catch (PDOException $e) {
                $error = "Error updating country: " . $e->getMessage();
            }
        }
    }
}

// Handle deletion with dependency check
if (isset($_GET['delete'])) {
    $country_id = (int)$_GET['delete'];
    try {
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM cars WHERE country_id = ?");
        $checkStmt->execute([$country_id]);
        $carCount = $checkStmt->fetchColumn();

        if ($carCount > 0) {
            $error = "Cannot delete country. It is used by $carCount car(s). Update those cars first.";
        } else {
            $stmt = $db->prepare("DELETE FROM countries WHERE country_id = ?");
            $stmt->execute([$country_id]);
            $success = "Country deleted successfully!";
        }
    } catch (PDOException $e) {
        $error = "Error deleting country: " . $e->getMessage();
    }
}

// Fetch all countries
$countries = $db->query("SELECT * FROM countries ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Countries</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <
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
        .btn-primary {background: var(--secondary-color); color: white;}
        .btn-primary:hover {background: #2980b9; transform: translateY(-2px);}
        .btn-outline-danger {color: var(--accent-color); border: 1px solid var(--accent-color);}
        .btn-outline-danger:hover {background-color: var(--accent-color); color: white; transform: translateY(-2px);}
        .btn-outline-primary {color: var(--secondary-color); border: 1px solid var(--secondary-color);}
        .btn-outline-primary:hover {background-color: var(--secondary-color); color: white; transform: translateY(-2px);}
        .table thead th {background: var(--primary-color); color: white; border: none; padding: 15px; font-weight: 600;}
        .table tbody tr:hover {background-color: rgba(52,152,219,0.05);}
        .alert-success {background: var(--success-color); color: white;}
        .alert-danger {background: var(--accent-color); color: white;}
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
                <li><a href="countries.php" class="active"><i class="fas fa-globe"></i> Countries</a></li>
                <li><a href="manage_shipments.php"><i class="fas fa-globe"></i>Shipment Ports</a></li>
                <li><a href="orders.php"><i class="fas fa-globe"></i> Customer Orders</a></li>
                <li><a href="contact_queries.php"><i class="fas fa-globe"></i> Customer Queries</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Main -->
    <div class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-globe"></i> Manage Countries</h1>
            <div class="admin-user">
                <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
                <div class="user-badge"><i class="fas fa-user-shield"></i> Admin</div>
            </div>
        </div>

        <!-- Messages -->
        <?php if (isset($success)): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
        <?php if (isset($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>

        <!-- Add Country Form -->
        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-plus-circle"></i> Add New Country</h3>
            </div>
            <div class="card-body">
                <form method="POST" class="row g-3">
                    <div class="col-md-8">
                        <label for="name" class="form-label">Country Name</label>
                        <input type="text" class="form-control" id="name" name="name" required placeholder="e.g., Pakistan, Japan">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" name="add_country" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Add Country
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Countries List -->
        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> All Countries (<?= count($countries) ?>)</h3>
                <div class="header-actions">
                    <div class="input-group input-group-sm" style="width: 250px;">
                        <input type="text" class="form-control" placeholder="Search countries..." id="searchCountries">
                        <button class="btn btn-outline-secondary" type="button" id="clearSearch"><i class="fas fa-times"></i></button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (empty($countries)): ?>
                    <div class="text-center py-4 text-muted">No countries found.</div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Usage</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                           <tbody id="countriesTable">
                                <?php 
                                $carCounts = [];
                                $countStmt = $db->prepare("SELECT country_id, COUNT(*) as car_count FROM cars GROUP BY country_id");
                                $countStmt->execute();
                                $carCountsResult = $countStmt->fetchAll(PDO::FETCH_ASSOC);
                                foreach ($carCountsResult as $row) {
                                    $carCounts[$row['country_id']] = $row['car_count'];
                                }

                                $sn = 1;
                                foreach ($countries as $country):
                                    $carCount = $carCounts[$country['country_id']] ?? 0;
                                ?>
                                <tr>
                                    <td><?= $sn++ ?></td>
                                    <td><?= htmlspecialchars($country['name']) ?></td>
                                    <td>
                                        <?php if ($carCount > 0): ?>
                                            <span class="used-count text-muted"><i class="fas fa-car me-1"></i><?= $carCount ?> car(s)</span>
                                        <?php else: ?>
                                            <span class="text-muted">Not used</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="?delete=<?= $country['country_id'] ?>" 
                                        class="btn btn-sm btn-outline-danger <?= $carCount > 0 ? 'disabled' : '' ?>"
                                        onclick="<?= $carCount > 0 ? 'return false' : "return confirm('Are you sure you want to delete this country?')" ?>">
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

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Country</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="country_id" id="edit_country_id">
                    <div class="mb-3">
                        <label for="edit_name" class="form-label">Country Name</label>
                        <input type="text" class="form-control" id="edit_name" name="name" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="update_country" class="btn btn-primary">Update Country</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        document.getElementById('edit_country_id').value = button.getAttribute('data-id');
        document.getElementById('edit_name').value = button.getAttribute('data-name');
    });

    const searchInput = document.getElementById('searchCountries');
    const clearSearch = document.getElementById('clearSearch');
    const countryRows = document.querySelectorAll('#countriesTable tr');
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        countryRows.forEach(row => {
            const countryName = row.cells[1].textContent.toLowerCase();
            row.style.display = countryName.includes(searchTerm) ? '' : 'none';
        });
    });
    clearSearch.addEventListener('click', function() {
        searchInput.value = '';
        countryRows.forEach(row => row.style.display = '');
    });
});
</script>
</body>
</html>
