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
    if (isset($_POST['add_model'])) {
        $name = trim($_POST['name']);
        $maker_id = !empty($_POST['maker_id']) ? (int)$_POST['maker_id'] : null;
        
        if (!empty($name)) {
            try {
                $stmt = $db->prepare("INSERT INTO models (name, maker_id) VALUES (?, ?)");
                $stmt->execute([$name, $maker_id]);
                $success = "Model added successfully!";
            } catch (PDOException $e) {
                $error = "Error adding model: " . $e->getMessage();
            }
        }
    }
    
    if (isset($_POST['update_model'])) {
        $model_id = (int)$_POST['model_id'];
        $name = trim($_POST['name']);
        $maker_id = !empty($_POST['maker_id']) ? (int)$_POST['maker_id'] : null;
        
        if (!empty($name)) {
            try {
                $stmt = $db->prepare("UPDATE models SET name = ?, maker_id = ? WHERE model_id = ?");
                $stmt->execute([$name, $maker_id, $model_id]);
                $success = "Model updated successfully!";
            } catch (PDOException $e) {
                $error = "Error updating model: " . $e->getMessage();
            }
        }
    }
}

// Handle deletion
if (isset($_GET['delete'])) {
    $model_id = (int)$_GET['delete'];
    try {
        $stmt = $db->prepare("DELETE FROM models WHERE model_id = ?");
        $stmt->execute([$model_id]);
        $success = "Model deleted successfully!";
    } catch (PDOException $e) {
        $error = "Error deleting model: " . $e->getMessage();
    }
}

// Fetch all models with maker names
$models = $db->query("
    SELECT m.model_id, m.name as model_name, mk.name as maker_name, mk.maker_id 
    FROM models m 
    LEFT JOIN makers mk ON m.maker_id = mk.maker_id 
    ORDER BY mk.name, m.name
")->fetchAll(PDO::FETCH_ASSOC);

// Fetch all makers for dropdown
$makers = $db->query("SELECT * FROM makers ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Models</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/admin.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="css/changes.css" rel="stylesheet">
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
        }

        .sidebar-header {
            padding: 20px 15px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.2);
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 1.3rem;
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
        }

        .admin-main {
            flex: 1;
            padding: 20px;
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
                color: var(--primary-color);
                font-weight: 700;
                margin: 0;
            }

            .admin-header i {
                color: var(--secondary-color);
                margin-right: 10px;
            }


        .user-badge {
            background: var(--secondary);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .admin-card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }

        .card-header {
            background: var(--primary);
            color: white;
            padding: 15px 20px;
            border: none;
        }

        .card-header h3 {
            margin: 0;
            font-size: 1.2rem;
            color: #bdc3c7;
        }

        .card-body {
            padding: 20px;
        }

        .btn-primary {
            background: var(--secondary);
            border: none;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .table thead th {
            background: var(--primary);
            color: white;
            border: none;
        }

        .badge.bg-primary {
            background: var(--secondary) !important;
        }

        .alert-success {
            background: var(--success);
            color: white;
            border: none;
        }

        .alert-danger {
            background: var(--accent);
            color: white;
            border: none;
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                min-height: auto;
            }
            
            .admin-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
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
                <li><a href="models.php"  class="active"><i class="fas fa-cog"></i> Car Models</a></li>
                <li><a href="features.php"><i class="fas fa-cogs"></i> Manage Features</a></li>
                <li><a href="colors.php"><i class="fas fa-palette"></i> Colors</a></li>
                <li><a href="fuel_types.php"><i class="fas fa-gas-pump"></i> Fuel Types</a></li>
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
                <h1><i class="fas fa-cog"></i> Manage Car Models</h1>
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

            <!-- Add Model Form -->
            <div class="admin-card">
                <div class="card-header">
                    <h3><i class="fas fa-plus-circle"></i> Add New Model</h3>
                </div>
                <div class="card-body">
                    <form method="POST" class="row g-3">
                        <div class="col-md-5">
                            <label for="name" class="form-label">Model Name</label>
                            <input type="text" class="form-control" id="name" name="name" required 
                                   placeholder="Enter model name (e.g., Camry, Mustang, Civic)">
                        </div>
                        <div class="col-md-5">
                            <label for="maker_id" class="form-label">Maker (Optional)</label>
                            <select class="form-select" id="maker_id" name="maker_id">
                                <option value="">Select Maker (Optional)</option>
                                <?php foreach ($makers as $maker): ?>
                                    <option value="<?= $maker['maker_id'] ?>"><?= htmlspecialchars($maker['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" name="add_model" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Model
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Models List -->
            <div class="admin-card">
                <div class="card-header">
                    <h3><i class="fas fa-list"></i> All Models (<?= count($models) ?>)</h3>
                </div>
                <div class="card-body">
                    <?php if (empty($models)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-car fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No models found. Add your first model above.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Model Name</th>
                                        <th>Maker</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $sn = 1; // start serial number ?>
                                    <?php foreach ($models as $model): ?>
                                    <tr>
                                        <td><?= $sn++; ?></td>
                                        
                                        <td><?= htmlspecialchars($model['model_name']) ?></td>

                                        <td>
                                            <?php if ($model['maker_name']): ?>
                                                <span class="badge bg-primary"><?= htmlspecialchars($model['maker_name']) ?></span>
                                            <?php else: ?>
                                                <span class="text-muted">No maker</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <a href="?delete=<?= $model['model_id'] ?>" 
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Are you sure you want to delete this model?')">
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
                <div class="modal-header">
                    <h5 class="modal-title">Edit Model</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="model_id" id="edit_model_id">
                        <div class="mb-3">
                            <label for="edit_name" class="form-label">Model Name</label>
                            <input type="text" class="form-control" id="edit_name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_maker_id" class="form-label">Maker</label>
                            <select class="form-select" id="edit_maker_id" name="maker_id">
                                <option value="">Select Maker (Optional)</option>
                                <?php foreach ($makers as $maker): ?>
                                    <option value="<?= $maker['maker_id'] ?>"><?= htmlspecialchars($maker['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" name="update_model" class="btn btn-primary">Update Model</button>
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
        const modelId = button.getAttribute('data-id');
        const modelName = button.getAttribute('data-name');
        const makerId = button.getAttribute('data-maker-id');
        
        document.getElementById('edit_model_id').value = modelId;
        document.getElementById('edit_name').value = modelName;
        document.getElementById('edit_maker_id').value = makerId || '';
    });
});
</script>
</body>
</html>