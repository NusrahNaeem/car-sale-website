<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

// Start session for messages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle delete actions
if (isset($_POST['delete_selected'])) {
    // Delete multiple cars
    if (!empty($_POST['selected_cars'])) {
        $placeholders = str_repeat('?,', count($_POST['selected_cars']) - 1) . '?';
        $stmt = $conn->prepare("DELETE FROM cars WHERE car_id IN ($placeholders)");
        
        // Bind parameters
        $types = str_repeat('i', count($_POST['selected_cars']));
        $stmt->bind_param($types, ...$_POST['selected_cars']);
        
        if ($stmt->execute()) {
            $deleted_count = $stmt->affected_rows;
            $_SESSION['message'] = "$deleted_count car(s) deleted successfully!";
        } else {
            $_SESSION['error'] = "Error deleting cars: " . $stmt->error;
        }
        
        header("Location: manage_cars.php");
        exit();
    }
} elseif (isset($_GET['delete_id'])) {
    // Delete single car
    $delete_id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM cars WHERE car_id = ?");
    $stmt->bind_param("i", $delete_id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Car deleted successfully!";
    } else {
        $_SESSION['error'] = "Error deleting car: " . $stmt->error;
    }
    
    header("Location: manage_cars.php");
    exit();
}

// Display messages
if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle"></i> ' . $_SESSION['error'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['error']);
}

if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> ' . $_SESSION['message'] . '
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
    unset($_SESSION['message']);
}

// Fetch dropdown data for select lists
function fetchOptions($conn, $table, $idField, $nameField) {
    $result = $conn->query("SELECT $idField, $nameField FROM $table ORDER BY $nameField");
    $arr = [];
    while ($r = $result->fetch_assoc()) {
        $arr[$r[$idField]] = $r[$nameField];
    }
    return $arr;
}

$makersArr      = fetchOptions($conn, "makers", "maker_id", "name");
$modelsArr      = fetchOptions($conn, "models", "model_id", "name");
$typesArr       = fetchOptions($conn, "types", "type_id", "name");
$countriesArr   = fetchOptions($conn, "countries", "country_id", "name");
$fuelTypesArr   = fetchOptions($conn, "fuel_types", "fuel_type_id", "name");
$transmissionsArr = fetchOptions($conn, "transmissions", "transmission_id", "name");
$colorsArr      = fetchOptions($conn, "colors", "color_id", "name");

// Function to validate foreign keys
function validateForeignKey($conn, $table, $idField, $idValue) {
    if (empty($idValue) || $idValue <= 0) {
        return false;
    }
    $stmt = $conn->prepare("SELECT $idField FROM $table WHERE $idField = ?");
    $stmt->bind_param("i", $idValue);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0;
}

// Function to get default IDs for invalid data
function getDefaultId($conn, $table, $idField) {
    $result = $conn->query("SELECT $idField FROM $table ORDER BY $idField LIMIT 1");
    if ($result && $row = $result->fetch_assoc()) {
        return $row[$idField];
    }
    return 1; // Fallback
}

// ---------- Single update ----------
if (isset($_POST['update_single'])) {
    $car_id = intval($_POST['update_single']);
    if (isset($_POST['cars'][$car_id])) {
        $data = $_POST['cars'][$car_id];
        $year = intval($data['year']);
        $price = floatval($data['price']);
        $maker_id = intval($data['maker_id']);
        $model_id = intval($data['model_id']);
        $type_id = intval($data['type_id']);
        $country_id = intval($data['country_id']);
        $fuel_type_id = intval($data['fuel_type_id']);
        $transmission_id = intval($data['transmission_id']);
        $color_id = intval($data['color_id']);
        $available_countries = isset($data['available_countries']) ? $data['available_countries'] : '';

        // Validate and fix foreign keys
        $defaultFuel = getDefaultId($conn, "fuel_types", "fuel_type_id");
        $defaultTransmission = getDefaultId($conn, "transmissions", "transmission_id");
        $defaultColor = getDefaultId($conn, "colors", "color_id");

        // Fix invalid fuel_type_id
        if (!validateForeignKey($conn, "fuel_types", "fuel_type_id", $fuel_type_id)) {
            $fuel_type_id = $defaultFuel;
        }
        
        // Fix invalid transmission_id
        if (!validateForeignKey($conn, "transmissions", "transmission_id", $transmission_id)) {
            $transmission_id = $defaultTransmission;
        }
        
        // Fix invalid color_id
        if (!validateForeignKey($conn, "colors", "color_id", $color_id)) {
            $color_id = $defaultColor;
        }

        // Validate required fields
        $errors = [];
        if (!validateForeignKey($conn, "makers", "maker_id", $maker_id)) {
            $errors[] = "Invalid maker selected";
        }
        if (!validateForeignKey($conn, "models", "model_id", $model_id)) {
            $errors[] = "Invalid model selected";
        }
        if (!validateForeignKey($conn, "types", "type_id", $type_id)) {
            $errors[] = "Invalid type selected";
        }
        if (!validateForeignKey($conn, "countries", "country_id", $country_id)) {
            $errors[] = "Invalid country selected";
        }

        if (empty($errors)) {
            $stmt = $conn->prepare("
                UPDATE cars 
                SET year=?, price=?, maker_id=?, model_id=?, type_id=?, country_id=?, fuel_type_id=?, transmission_id=?, color_id=?, available_countries=?
                WHERE car_id=?
            ");
            $stmt->bind_param("idiiiiiiisi", $year, $price, $maker_id, $model_id, $type_id, $country_id, $fuel_type_id, $transmission_id, $color_id, $available_countries, $car_id);
            
            try {
                if ($stmt->execute()) {
                    $_SESSION['message'] = "Car updated successfully!";
                } else {
                    $_SESSION['error'] = "Error updating car: " . $stmt->error;
                }
            } catch (mysqli_sql_exception $e) {
                $_SESSION['error'] = "Database error: " . $e->getMessage();
            }
        } else {
            $_SESSION['error'] = implode(", ", $errors);
        }
        
        header("Location: manage_cars.php");
        exit();
    }
}
// ---------- Bulk update ----------
if (isset($_POST['update_all']) && isset($_POST['cars']) && is_array($_POST['cars'])) {
    $successCount = 0;
    $errorCount = 0;
    
    // Get default values for invalid data
    $defaultFuel = getDefaultId($conn, "fuel_types", "fuel_type_id");
    $defaultTransmission = getDefaultId($conn, "transmissions", "transmission_id");
    $defaultColor = getDefaultId($conn, "colors", "color_id");
    
    foreach ($_POST['cars'] as $car_id => $data) {
        $car_id = intval($car_id);
        $year = intval($data['year']);
        $price = floatval($data['price']);
        $maker_id = intval($data['maker_id']);
        $model_id = intval($data['model_id']);
        $type_id = intval($data['type_id']);
        $country_id = intval($data['country_id']);
        $fuel_type_id = intval($data['fuel_type_id']);
        $transmission_id = intval($data['transmission_id']);
        $color_id = intval($data['color_id']);

        // Fix invalid foreign keys
        if (!validateForeignKey($conn, "fuel_types", "fuel_type_id", $fuel_type_id)) {
            $fuel_type_id = $defaultFuel;
        }
        if (!validateForeignKey($conn, "transmissions", "transmission_id", $transmission_id)) {
            $transmission_id = $defaultTransmission;
        }
        if (!validateForeignKey($conn, "colors", "color_id", $color_id)) {
            $color_id = $defaultColor;
        }

        // Only update if required fields are valid
        if (validateForeignKey($conn, "makers", "maker_id", $maker_id) &&
            validateForeignKey($conn, "models", "model_id", $model_id) &&
            validateForeignKey($conn, "types", "type_id", $type_id) &&
            validateForeignKey($conn, "countries", "country_id", $country_id)) {
            
            $stmt = $conn->prepare("
                UPDATE cars 
                SET year=?, price=?, maker_id=?, model_id=?, type_id=?, country_id=?, fuel_type_id=?, transmission_id=?, color_id=?
                WHERE car_id=?
            ");
            $stmt->bind_param("idiiiiiiii", $year, $price, $maker_id, $model_id, $type_id, $country_id, $fuel_type_id, $transmission_id, $color_id, $car_id);
            
            try {
                if ($stmt->execute()) {
                    $successCount++;
                } else {
                    $errorCount++;
                }
            } catch (mysqli_sql_exception $e) {
                $errorCount++;
            }
        } else {
            $errorCount++;
        }
    }
    
    if ($errorCount > 0) {
        $_SESSION['error'] = "Updated $successCount cars. Failed to update $errorCount cars (invalid data).";
    } else {
        $_SESSION['message'] = "Successfully updated all $successCount cars!";
    }
    
    header("Location: manage_cars.php");
    exit();
}

// Fetch cars with their available countries
$result = $conn->query("
    SELECT c.car_id, c.year, c.price, c.status, c.available_countries,
           c.maker_id AS c_maker_id, c.model_id AS c_model_id, c.type_id AS c_type_id, 
           c.country_id AS c_country_id, c.fuel_type_id AS c_fuel_type_id, 
           c.transmission_id AS c_transmission_id, c.color_id AS c_color_id,
           m.name AS maker_name, mo.name AS model_name, t.name AS type_name, 
           co.name AS country_name, f.name AS fuel_name, tr.name AS transmission_name,
           col.name AS color_name
    FROM cars c
    LEFT JOIN makers m ON c.maker_id = m.maker_id
    LEFT JOIN models mo ON c.model_id = mo.model_id
    LEFT JOIN types t ON c.type_id = t.type_id
    LEFT JOIN countries co ON c.country_id = co.country_id
    LEFT JOIN fuel_types f ON c.fuel_type_id = f.fuel_type_id
    LEFT JOIN transmissions tr ON c.transmission_id = tr.transmission_id
    LEFT JOIN colors col ON c.color_id = col.color_id
    ORDER BY c.car_id ASC
");

// Process car data
$carsData = [];
// Get default values for auto-fixing
$defaultFuel = getDefaultId($conn, "fuel_types", "fuel_type_id");
$defaultTransmission = getDefaultId($conn, "transmissions", "transmission_id");
$defaultColor = getDefaultId($conn, "colors", "color_id");

while ($row = $result->fetch_assoc()) {
    $car_id = $row['car_id'];
    
    // Auto-fix any invalid foreign keys in the database
    if (!validateForeignKey($conn, "fuel_types", "fuel_type_id", $row['c_fuel_type_id'])) {
        $fixStmt = $conn->prepare("UPDATE cars SET fuel_type_id = ? WHERE car_id = ?");
        $fixStmt->bind_param("ii", $defaultFuel, $car_id);
        $fixStmt->execute();
        $row['c_fuel_type_id'] = $defaultFuel;
    }
    
    if (!validateForeignKey($conn, "transmissions", "transmission_id", $row['c_transmission_id'])) {
        $fixStmt = $conn->prepare("UPDATE cars SET transmission_id = ? WHERE car_id = ?");
        $fixStmt->bind_param("ii", $defaultTransmission, $car_id);
        $fixStmt->execute();
        $row['c_transmission_id'] = $defaultTransmission;
    }
    
    if (!validateForeignKey($conn, "colors", "color_id", $row['c_color_id'])) {
        $fixStmt = $conn->prepare("UPDATE cars SET color_id = ? WHERE car_id = ?");
        $fixStmt->bind_param("ii", $defaultColor, $car_id);
        $fixStmt->execute();
        $row['c_color_id'] = $defaultColor;
    }
    
    // Get available countries from the available_countries field
    $availableCountries = [];
    if (!empty($row['available_countries'])) {
        $country_ids = explode(',', $row['available_countries']);
        $country_ids_str = implode(',', array_map('intval', $country_ids));
        $country_result = $conn->query("SELECT country_id, name FROM countries WHERE country_id IN ($country_ids_str) ORDER BY name");
        while ($country = $country_result->fetch_assoc()) {
            $availableCountries[$country['country_id']] = $country['name'];
        }
    } else {
        // Fallback: if no available_countries stored, use the current country
        $availableCountries[$row['c_country_id']] = $row['country_name'];
    }
    
    $row['available_countries_list'] = $availableCountries;
    $carsData[] = $row;
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Cars</title>
<link href="css/bootstrap.min.css" rel="stylesheet">
<link href="css/admin.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
.table-container {
    overflow-x: auto;
    width: 100%;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    background: white;
    position: relative;
}
.admin-table {
    min-width: 1500px;
    margin-bottom: 0;
}
.admin-table th {
    background: #f8f9fa;
    position: sticky;
    top: 0;
    z-index: 10;
    white-space: nowrap;
    padding: 12px 8px;
    font-weight: 600;
}
.admin-table td {
    padding: 8px;
    vertical-align: middle;
    white-space: nowrap;
}
.form-control-sm {
    min-width: 120px;
}
.select-sm {
    min-width: 140px;
}
.country-dropdown {
    min-width: 180px;
}
.action-buttons {
    display: flex;
    gap: 6px;
    flex-wrap: nowrap;
}
.action-buttons .btn {
    padding: 8px 10px;
    font-size: 14px;
    border-radius: 6px;
    transition: all 0.3s ease;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}
.action-buttons .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
}
.status-badge {
    font-size: 11px;
    padding: 4px 8px;
}
.scroll-hint {
    background: #fff3cd;
    border: 1px solid #ffeaa7;
    border-radius: 4px;
    padding: 8px 12px;
    margin-bottom: 15px;
    font-size: 14px;
    color: #856404;
}
.scroll-hint i {
    margin-right: 8px;
}
.nav-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(13, 110, 253, 0.9);
    color: white;
    border: none;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    cursor: pointer;
    z-index: 1000;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}
.nav-arrow:hover {
    background: #0b5ed7;
    transform: translateY(-50%) scale(1.1);
}
.arrow-left {
    left: 10px;
}
.arrow-right {
    right: 10px;
}
.table-container {
    position: relative;
    overflow-x: auto;
    width: 100%;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    background: white;
}
.country-badge {
    font-size: 10px;
    padding: 2px 6px;
    margin: 1px;
    display: inline-block;
}
.country-info {
    font-size: 11px;
    color: #6c757d;
    margin-top: 4px;
}
.available-countries {
    min-width: 200px;
}
.invalid-field {
    border: 2px solid #dc3545 !important;
    background-color: #f8d7da;
}
.field-warning {
    color: #dc3545;
    font-size: 11px;
    font-weight: bold;
}
.alert {
    margin: 15px;
}
.bulk-actions {
    background: #f8f9fa;
    padding: 15px 20px;
    border-bottom: 1px solid #dee2e6;
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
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
.prominent-icons .btn {
    font-size: 16px !important;
    padding: 10px 12px !important;
    border-radius: 8px !important;
    box-shadow: 0 3px 6px rgba(0,0,0,0.15) !important;
}
.prominent-icons .btn-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800);
    border-color: #d39e00;
}
.prominent-icons .btn-danger {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border-color: #bd2130;
}
.prominent-icons .btn-info {
    background: linear-gradient(135deg, #17a2b8, #138496);
    border-color: #117a8b;
}
.prominent-icons .btn-secondary {
    background: linear-gradient(135deg, #6c757d, #5a6268);
    border-color: #545b62;
}
.prominent-icons .btn:hover {
    transform: translateY(-3px) !important;
    box-shadow: 0 6px 12px rgba(0,0,0,0.25) !important;
}

.alert {
  position: relative;
  z-index: 2000;
  margin-left: 260px; /* adjust same as sidebar width */
  width: calc(100% - 280px);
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
                    <li><a href="manage_cars.php" class="active"><i class="fas fa-car"></i> Manage Cars</a></li>
                    <li><a href="makers.php"><i class="fas fa-industry"></i> Car Makers</a></li>
                    <li><a href="models.php"><i class="fas fa-cog"></i> Car Models</a></li>
                    <li><a href="features.php"><i class="fas fa-cogs"></i> Manage Features</a></li>
                    <li><a href="colors.php"><i class="fas fa-palette"></i> Colors</a></li>
                    <li><a href="fuel_types.php"><i class="fas fa-gas-pump"></i> Fuel Types</a></li>
                    <li><a href="transmissions.php"><i class="fas fa-cogs"></i> Transmissions</a></li>
                    <li><a href="countries.php"><i class="fas fa-globe"></i> Countries</a></li>
                    <li><a href="manage_shipments.php"><i class="fas fa-globe"></i>Shipment Ports</a></li>
                    <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Customer Orders</a></li>
                    <li><a href="contact_queries.php"><i class="fas fa-question-circle"></i> Customer Orders</a></li>
                    <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-car-side"></i> Manage Cars</h1>
            <div class="admin-user">
                <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
                <div class="user-badge">
                    <i class="fas fa-user-shield"></i>
                    Admin
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-list"></i> All Cars</h3>
                <a href="add_car.php" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Add New Car
                </a>
            </div>

            <!-- Bulk Actions -->
            <form method="POST" id="bulkForm">
                <div class="bulk-actions">
                    <select id="bulkAction" class="form-select">
                        <option value="">Bulk Actions</option>
                        <option value="delete">Delete Selected</option>
                    </select>
                    <button type="button" id="applyBulkAction" class="btn btn-primary py-3 px-5 animated slideInDown">
                        <i class="fas fa-play"></i> Apply
                    </button>
                    <span id="selectedCount" class="text-muted" style="margin-left: auto;">
                        0 cars selected
                    </span>
                </div>

                <!-- Hidden submit button for bulk delete -->
                <button type="submit" name="delete_selected" id="deleteSelected" style="display: none;"></button>

                <div class="form-actions mt-3">
                    <button type="submit" name="update_all" value="1" class="btn btn-primary py-3 px-5 animated slideInDown">
                        <i class="fas fa-save"></i> Update All Cars
                    </button>
                    <span class="text-muted ms-3">
                        <i class="fas fa-info-circle"></i> Updates all changes made above
                    </span>
                </div>

                <div class="scroll-hint">
                    <i class="fas fa-arrows-alt-h"></i>
                    Scroll horizontally to see all options and features
                </div>

                <!-- Navigation Arrows -->
                <button type="button" class="nav-arrow arrow-left" id="scrollLeft">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button type="button" class="nav-arrow arrow-right" id="scrollRight">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <div class="table-container">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th class="select-all-cell">
                                    <input type="checkbox" id="selectAll">
                                </th>
                                <th>ID</th>
                                <th>Maker</th>
                                <th>Model</th>
                                <th>Type</th>
                                <th>Year</th>
                                <th>Price</th>
                                <th>Available In</th>
                                <th>Fuel Type</th>
                                <th>Transmission</th>
                                <th>Color</th>
                                <th>Status</th>
                                <th>Actions</th>
                                <th>Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $counter = 1; ?>
                        <?php foreach ($carsData as $row): ?>
                            
                            
                            <?php 

                            $id = (int)$row['car_id']; 
                            $availableCountries = $row['available_countries'];
                            $hasValidFuel = validateForeignKey($conn, "fuel_types", "fuel_type_id", $row['c_fuel_type_id']);
                            $hasValidTransmission = validateForeignKey($conn, "transmissions", "transmission_id", $row['c_transmission_id']);
                            $hasValidColor = validateForeignKey($conn, "colors", "color_id", $row['c_color_id']);
                            ?>
                            <tr>
                                <!-- Checkbox for bulk selection -->
                                <td class="checkbox-cell">
                                    <input type="checkbox" name="selected_cars[]" value="<?= $id ?>" class="car-checkbox">
                                </td>

                                
                                <td><strong><?= $counter ?></strong></td>

                                <!-- Maker -->
                                <td>
                                    <select name="cars[<?= $id ?>][maker_id]" class="form-control form-control-sm select-sm">
                                        <?php foreach ($makersArr as $mid => $mname): ?>
                                            <option value="<?= $mid ?>" <?= $row['c_maker_id']==$mid ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($mname) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>

                                <!-- Model -->
                                <td>
                                    <select name="cars[<?= $id ?>][model_id]" class="form-control form-control-sm select-sm">
                                        <?php foreach ($modelsArr as $mid => $mname): ?>
                                            <option value="<?= $mid ?>" <?= $row['c_model_id']==$mid ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($mname) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>

                                <!-- Type -->
                                <td>
                                    <select name="cars[<?= $id ?>][type_id]" class="form-control form-control-sm select-sm">
                                        <?php foreach ($typesArr as $tid => $tname): ?>
                                            <option value="<?= $tid ?>" <?= $row['c_type_id']==$tid ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($tname) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>

                                <!-- Year -->
                                <td>
                                    <input type="number" name="cars[<?= $id ?>][year]" value="<?= htmlspecialchars($row['year']) ?>" 
                                           class="form-control form-control-sm" min="1900" max="2030" style="min-width: 80px;">
                                </td>

                                <!-- Price -->
                                <td>
                                    <input type="number" step="0.01" name="cars[<?= $id ?>][price]" value="<?= htmlspecialchars($row['price']) ?>" 
                                           class="form-control form-control-sm" style="min-width: 100px;">
                                </td>
                                    <!-- Available Countries -->
                                        <td class="available-countries">
                                            <div class="country-select-wrapper">
                                                <select name="cars[<?= $id ?>][country_id]" class="form-control form-control-sm country-dropdown">
                                                    <?php foreach ($row['available_countries_list'] as $cid => $cname): ?>
                                                        <option value="<?= $cid ?>" <?= $row['c_country_id']==$cid ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($cname) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                                <div class="country-info">
                                                    <i class="fas fa-globe-americas"></i>
                                                    Available in <?= count($row['available_countries_list']) ?> countr<?= count($row['available_countries_list']) === 1 ? 'y' : 'ies' ?>
                                                </div>
                                                <!-- Hidden field to preserve available countries -->
                                                <input type="hidden" name="cars[<?= $id ?>][available_countries]" value="<?= !empty($row['available_countries']) ? htmlspecialchars($row['available_countries']) : $row['c_country_id'] ?>">
                                            </div>
                                        </td>


                                                                                                            <!-- Fuel Type -->
                                <td>
                                    <select name="cars[<?= $id ?>][fuel_type_id]" class="form-control form-control-sm select-sm <?= !$hasValidFuel ? 'invalid-field' : '' ?>" required>
                                        <option value="">Select Fuel Type</option>
                                        <?php foreach ($fuelTypesArr as $fid => $fname): ?>
                                            <option value="<?= $fid ?>" <?= $row['c_fuel_type_id']==$fid ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($fname) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (!$hasValidFuel): ?>
                                        <div class="field-warning">
                                            <i class="fas fa-exclamation-triangle"></i> Invalid fuel type - please select one
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Transmission -->
                                <td>
                                    <select name="cars[<?= $id ?>][transmission_id]" class="form-control form-control-sm select-sm <?= !$hasValidTransmission ? 'invalid-field' : '' ?>" required>
                                        <option value="">Select Transmission</option>
                                        <?php foreach ($transmissionsArr as $tid => $tname): ?>
                                            <option value="<?= $tid ?>" <?= $row['c_transmission_id']==$tid ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($tname) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (!$hasValidTransmission): ?>
                                        <div class="field-warning">
                                            <i class="fas fa-exclamation-triangle"></i> Invalid transmission - please select one
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Color -->
                                <td>
                                    <select name="cars[<?= $id ?>][color_id]" class="form-control form-control-sm select-sm <?= !$hasValidColor ? 'invalid-field' : '' ?>">
                                        <option value="">Select Color</option>
                                        <?php foreach ($colorsArr as $cid => $cname): ?>
                                            <option value="<?= $cid ?>" <?= $row['c_color_id']==$cid ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($cname) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (!$hasValidColor): ?>
                                        <div class="field-warning">
                                            <i class="fas fa-exclamation-triangle"></i> Invalid color - please select one
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Status -->
                                
                                    <td>
                                        <?php
                                        $statusClass = [
                                            'available' => 'bg-success',
                                            'new' => 'bg-primary',
                                            'discounted' => 'bg-warning',
                                            'sold' => 'bg-secondary'
                                        ];
                                        $statusText = [
                                            'available' => 'Available',
                                            'new' => 'New',
                                            'discounted' => 'Discounted',
                                            'sold' => 'Sold'
                                        ];
                                        ?>
                                        <select class="form-control form-control-sm select-sm status-dropdown" data-car-id="<?= $id ?>">
                                            <?php foreach ($statusText as $key => $text): ?>
                                                <option value="<?= $key ?>" <?= $row['status']==$key ? 'selected' : '' ?>>
                                                    <?= $text ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                <!-- Actions - Prominent Icons -->
                                <td>
                                    <div class="action-buttons prominent-icons">
                                        <a href="edit_car.php?id=<?= $id ?>" class="btn btn-warning" title="Edit Details">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="manage_cars.php?delete_id=<?= $id ?>" onclick="return confirm('Delete this car?');" class="btn btn-danger" title="Delete Car">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                        <a href="manage_features.php?car_id=<?= $id ?>" class="btn btn-info" title="Manage Features">
                                            <i class="fas fa-cog"></i>
                                        </a>
                                        <a href="manage_gallery.php?car_id=<?= $id ?>" class="btn btn-secondary" title="Manage Gallery">
                                            <i class="fas fa-images"></i>
                                        </a>
                                    </div>
                                </td>

                                <!-- Single update -->
                                <td>
                                    <button type="submit" name="update_single" value="<?= $id ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-save"></i> Update
                                    </button>
                                </td>
                            </tr>
                            <?php $counter++; ?>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                
            </form>
        </div>
    </div>
</div>

<!-- Mobile Menu Toggle -->
<button class="mobile-menu-toggle">
    <i class="fas fa-bars"></i>
</button>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const sidebar = document.querySelector('.admin-sidebar');
    const tableContainer = document.querySelector('.table-container');
    const scrollLeft = document.getElementById('scrollLeft');
    const scrollRight = document.getElementById('scrollRight');
    
    // Bulk selection functionality
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.car-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    const bulkAction = document.getElementById('bulkAction');
    const applyBulkAction = document.getElementById('applyBulkAction');
    const deleteSelected = document.getElementById('deleteSelected');

    mobileToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
    });

    // Navigation arrows functionality
    scrollLeft.addEventListener('click', function() {
        tableContainer.scrollBy({ left: -300, behavior: 'smooth' });
    });

    scrollRight.addEventListener('click', function() {
        tableContainer.scrollBy({ left: 300, behavior: 'smooth' });
    });

    // Select All functionality
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    // Update selected count
    function updateSelectedCount() {
        const selected = document.querySelectorAll('.car-checkbox:checked').length;
        selectedCount.textContent = selected + ' car(s) selected';
    }

    // Individual checkbox change
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCount);
    });

    // Bulk action apply
    applyBulkAction.addEventListener('click', function() {
        const selected = document.querySelectorAll('.car-checkbox:checked').length;
        
        if (selected === 0) {
            alert('Please select at least one car to perform bulk action.');
            return;
        }

        if (bulkAction.value === 'delete') {
            if (confirm(`Are you sure you want to delete ${selected} car(s)? This action cannot be undone.`)) {
                deleteSelected.click();
            }
        } else {
            alert('Please select a bulk action.');
        }
    });

    // Initial count update
    updateSelectedCount();

    function updateArrowVisibility() {
        const scrollableWidth = tableContainer.scrollWidth - tableContainer.clientWidth;
        const scrollPosition = tableContainer.scrollLeft;
        
        scrollLeft.style.display = scrollPosition > 0 ? 'flex' : 'none';
        scrollRight.style.display = scrollPosition < scrollableWidth - 10 ? 'flex' : 'none';
    }

    function smartArrowPositioning() {
        const containerRect = tableContainer.getBoundingClientRect();
        const viewportHeight = window.innerHeight;
        
        const visibleTop = Math.max(0, containerRect.top);
        const visibleBottom = Math.min(viewportHeight, containerRect.bottom);
        const visibleHeight = visibleBottom - visibleTop;
        
        if (visibleHeight > 100) {
            const arrowTop = visibleTop + (visibleHeight / 2);
            const relativeTop = arrowTop - containerRect.top;
            const boundedTop = Math.max(30, Math.min(relativeTop, containerRect.height - 30));
            
            scrollLeft.style.top = boundedTop + 'px';
            scrollRight.style.top = boundedTop + 'px';
            
            scrollLeft.style.display = 'flex';
            scrollRight.style.display = 'flex';
        } else {
            scrollLeft.style.display = 'none';
            scrollRight.style.display = 'none';
        }
    }

    tableContainer.addEventListener('scroll', updateArrowVisibility);
    window.addEventListener('scroll', smartArrowPositioning);
    window.addEventListener('resize', function() {
        updateArrowVisibility();
        smartArrowPositioning();
    });

    setTimeout(function() {
        updateArrowVisibility();
        smartArrowPositioning();
    }, 100);

    // Add some interactive features
    const inputs = document.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('change', function() {
            this.style.borderColor = '#0d6efd';
            this.style.boxShadow = '0 0 0 0.2rem rgba(13, 110, 253, 0.25)';
        });
    });
});



// AJAX status update
document.querySelectorAll('.status-dropdown').forEach(dropdown => {
    dropdown.addEventListener('change', function() {
        const carId = this.getAttribute('data-car-id');
        const newStatus = this.value;
        
        // Show loading state
        const originalValue = this.value;
        this.disabled = true;
        
        // Send AJAX request
        fetch('change_status.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `car_id=${carId}&status=${newStatus}`
        })
        .then(response => response.text())
        .then(data => {
            // Re-enable dropdown
            this.disabled = false;
            
            // Show success message
            const badge = this.parentElement.querySelector('.status-badge');
            if (badge) {
                badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
            }
            
            console.log('Status updated successfully');
        })
        .catch(error => {
            // Re-enable dropdown and revert value on error
            this.disabled = false;
            this.value = originalValue;
            console.error('Error updating status:', error);
            alert('Error updating status. Please try again.');
        });
    });
});
</script>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>