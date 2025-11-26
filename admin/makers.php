<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/_auth.php';

// Handle Add Maker
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_maker'])) {
    $name = trim($_POST['name']);

    if (!empty($name)) {
        $check_stmt = $conn->prepare("SELECT maker_id FROM makers WHERE name = ?");
        $check_stmt->bind_param("s", $name);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {
            $_SESSION['message'] = ['type' => 'error', 'text' => 'Maker already exists!'];
        } else {
            $stmt = $conn->prepare("INSERT INTO makers (name) VALUES (?)");
            $stmt->bind_param("s", $name);
            if ($stmt->execute()) {
                $_SESSION['message'] = ['type' => 'success', 'text' => 'Maker added successfully!'];
            } else {
                $_SESSION['message'] = ['type' => 'error', 'text' => 'Error adding maker!'];
            }
        }
        $check_stmt->close();
    } else {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Maker name cannot be empty!'];
    }

    header("Location: makers.php");
    exit;
}

// Handle Delete Maker
if (isset($_GET['delete_id'])) {
    $maker_id = intval($_GET['delete_id']);

    $check_cars = $conn->prepare("SELECT COUNT(*) FROM cars WHERE maker_id = ?");
    $check_cars->bind_param("i", $maker_id);
    $check_cars->execute();
    $check_cars->bind_result($car_count);
    $check_cars->fetch();
    $check_cars->close();

    if ($car_count > 0) {
        $_SESSION['message'] = ['type' => 'error', 'text' => 'Cannot delete maker! It is used in ' . $car_count . ' car(s).'];
    } else {
        $delete_stmt = $conn->prepare("DELETE FROM makers WHERE maker_id = ?");
        $delete_stmt->bind_param("i", $maker_id);
        if ($delete_stmt->execute()) {
            $_SESSION['message'] = ['type' => 'success', 'text' => 'Maker deleted successfully!'];
        } else {
            $_SESSION['message'] = ['type' => 'error', 'text' => 'Error deleting maker!'];
        }
        $delete_stmt->close();
    }

    header("Location: makers.php");
    exit;
}

// Fetch all makers
$res = $conn->query("
    SELECT m.maker_id, m.name, COUNT(c.car_id) AS car_count
    FROM makers m
    LEFT JOIN cars c ON m.maker_id = c.maker_id
    GROUP BY m.maker_id
    ORDER BY m.name
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Makers - Car Sale Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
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
    <aside class="admin-sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-car"></i> Admin Panel</h3>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
                <li><a href="manage_cars.php"><i class="fas fa-car"></i> <span>Manage Cars</span></a></li>
                <li><a href="makers.php" class="active"><i class="fas fa-industry"></i> <span>Car Makers</span></a></li>
                <li><a href="models.php"><i class="fas fa-cog"></i> <span>Car Models</span></a></li>
                <li><a href="features.php"><i class="fas fa-cogs"></i> <span>Features</span></a></li>
                <li><a href="colors.php"><i class="fas fa-palette"></i> <span>Colors</span></a></li>
                <li><a href="fuel_types.php"><i class="fas fa-gas-pump"></i> <span>Fuel Types</span></a></li>
                <li><a href="transmissions.php"><i class="fas fa-cogs"></i> <span>Transmissions</span></a></li>
                <li><a href="countries.php"><i class="fas fa-globe"></i> <span>Countries</span></a></li>
                <li><a href="manage_shipments.php"><i class="fas fa-globe"></i>Shipment Ports</a></li>
               <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Customer Orders</a></li>
                    <li><a href="contact_queries.php"><i class="fas fa-question-circle"></i> Customer Orders</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="admin-main">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 text-primary"><i class="fas fa-industry"></i> Manage Makers</h1>
            <div class="user-badge text-secondary">
                Welcome, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>
            </div>
        </div>

        <!-- Alerts -->
        <?php if (isset($_SESSION['message'])): ?>
            <?php 
                $msg = $_SESSION['message'];
                $alertClass = $msg['type'] === 'success' ? 'alert-success' : 'alert-danger';
            ?>
            <div class="alert <?= $alertClass ?> alert-dismissible fade show">
                <?= e($msg['text']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <!-- Add Maker -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Maker</h5>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3 align-items-center">
                    <div class="col-md-6 col-lg-4">
                        <input type="text" name="name" class="form-control" placeholder="Enter maker name" required>
                    </div>
                    <div class="col-auto">
                        <button type="submit" name="add_maker" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Maker
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Maker List -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list"></i> All Makers (<?= $res->num_rows; ?>)</h5>
            </div>
            <div class="card-body">
                <?php if ($res->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Maker Name</th>
                                    <th>Total Cars</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $sn = 1; ?>
                                <?php while($r = $res->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $sn++; ?></td>
                                        <td><strong><?= e($r['name']); ?></strong></td>
                                        <td><span class="badge bg-primary"><?= $r['car_count']; ?> cars</span></td>
                                        <td>
                                            <a href="maker_edit.php?id=<?= $r['maker_id']; ?>" class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmDelete(<?= $r['maker_id']; ?>, '<?= e($r['name']); ?>', <?= $r['car_count']; ?>)">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>

                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No makers found.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="deleteMessage"></p>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <a id="confirmDeleteBtn" href="#" class="btn btn-danger">Delete</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function confirmDelete(id, name, cars) {
    let msg = cars > 0 
        ? `Cannot delete "${name}" because it is used in ${cars} car(s).`
        : `Are you sure you want to delete "${name}"?`;
    document.getElementById('deleteMessage').textContent = msg;
    const btn = document.getElementById('confirmDeleteBtn');
    if (cars > 0) btn.style.display = 'none';
    else {
        btn.style.display = 'inline-block';
        btn.href = 'makers.php?delete_id=' + id;
    }
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}
</script>
</body>
</html>
