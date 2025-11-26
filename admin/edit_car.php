<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

// Get car ID from URL
$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if (!$car_id) {
    header("Location: manage_cars.php");
    exit;
}

// Fetch car data with available_countries
$car = $conn->query("
    SELECT c.*, m.name as maker_name, mo.name as model_name, t.name as type_name, 
           co.name as country_name, f.name as fuel_name, tr.name as transmission_name,
           col.name as color_name
    FROM cars c
    LEFT JOIN makers m ON c.maker_id = m.maker_id
    LEFT JOIN models mo ON c.model_id = mo.model_id
    LEFT JOIN types t ON c.type_id = t.type_id
    LEFT JOIN countries co ON c.country_id = co.country_id
    LEFT JOIN fuel_types f ON c.fuel_type_id = f.fuel_type_id
    LEFT JOIN transmissions tr ON c.transmission_id = tr.transmission_id
    LEFT JOIN colors col ON c.color_id = col.color_id
    WHERE c.car_id = $car_id
")->fetch_assoc();

if (!$car) {
    header("Location: manage_cars.php");
    exit;
}

// Fetch dropdown data
$makers = $conn->query("SELECT maker_id, name FROM makers ORDER BY name");
$models = $conn->query("SELECT model_id, name FROM models ORDER BY name");
$types = $conn->query("SELECT type_id, name FROM types ORDER BY name");
$countries = $conn->query("SELECT country_id, name FROM countries ORDER BY name");
$fuelTypes = $conn->query("SELECT fuel_type_id, name FROM fuel_types ORDER BY name");
$transmissions = $conn->query("SELECT transmission_id, name FROM transmissions ORDER BY name");
$colors = $conn->query("SELECT color_id, name FROM colors ORDER BY name");

// Fetch existing images
$images = $conn->query("SELECT * FROM car_images WHERE car_id = $car_id ORDER BY is_primary DESC, uploaded_at DESC");

// Get current available countries
$current_countries = [];
if (!empty($car['available_countries'])) {
    $current_countries = explode(',', $car['available_countries']);
} else {
    // Fallback to current country if no available_countries stored
    $current_countries = [$car['country_id']];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get values from form - use existing values as defaults if not provided
    $maker_id = isset($_POST['maker_id']) && !empty($_POST['maker_id']) ? intval($_POST['maker_id']) : $car['maker_id'];
    $type_id = isset($_POST['type_id']) && !empty($_POST['type_id']) ? intval($_POST['type_id']) : $car['type_id'];
    $fuel_type_id = isset($_POST['fuel_type_id']) && !empty($_POST['fuel_type_id']) ? intval($_POST['fuel_type_id']) : $car['fuel_type_id'];
    $transmission_id = isset($_POST['transmission_id']) && !empty($_POST['transmission_id']) ? intval($_POST['transmission_id']) : $car['transmission_id'];
    $color_id = isset($_POST['color_id']) && !empty($_POST['color_id']) ? intval($_POST['color_id']) : $car['color_id'];
    $year = isset($_POST['year']) && !empty($_POST['year']) ? intval($_POST['year']) : $car['year'];
    $price = isset($_POST['price']) && !empty($_POST['price']) ? floatval($_POST['price']) : $car['price'];
    $description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : $car['description'];

    // Handle model - use existing if not provided
    $new_model = trim($_POST['new_model'] ?? '');
    if ($new_model !== '') {
        $stmtM = $conn->prepare("INSERT INTO models (name, maker_id) VALUES (?, ?)");
        $stmtM->bind_param("si", $new_model, $maker_id);
        $stmtM->execute();
        $model_id = $stmtM->insert_id;
    } else {
        $model_id = !empty($_POST['model_id']) ? intval($_POST['model_id']) : $car['model_id'];
    }

    // Handle countries - use existing if not provided
    $selected_countries = isset($_POST['countries']) ? $_POST['countries'] : $current_countries;
    $available_countries_str = implode(',', $selected_countries);
    
    // Use first country as primary country_id
    $primary_country_id = !empty($selected_countries) ? intval($selected_countries[0]) : $car['country_id'];

    // Update the SINGLE car record
    $stmt = $conn->prepare("
        UPDATE cars 
        SET maker_id=?, model_id=?, type_id=?, country_id=?, fuel_type_id=?, 
            transmission_id=?, color_id=?, year=?, price=?, description=?, available_countries=?
        WHERE car_id=?
    ");
    
    $stmt->bind_param("iiiiiiiidsii", 
        $maker_id, $model_id, $type_id, $primary_country_id, $fuel_type_id,
        $transmission_id, $color_id, $year, $price, $description, 
        $available_countries_str, $car_id
    );

    if ($stmt->execute()) {
        // Handle image uploads
        if (!empty($_FILES['images']['name'][0])) {
            $totalFiles = count($_FILES['images']['name']);
            for ($i = 0; $i < $totalFiles; $i++) {
                $tmpName = $_FILES['images']['tmp_name'][$i];
                $filename = time().'_'.$i.'_'.basename($_FILES['images']['name'][$i]);
                $target = __DIR__ . '/../uploads/cars/' . $filename;

                if (move_uploaded_file($tmpName, $target)) {
                    $is_primary = 0; // New images are not primary by default
                    $stmt2 = $conn->prepare("INSERT INTO car_images (car_id, filename, is_primary, uploaded_at) VALUES (?, ?, ?, NOW())");
                    $stmt2->bind_param("isi", $car_id, $filename, $is_primary);
                    $stmt2->execute();
                }
            }
        }

        // Handle image deletions
        if (isset($_POST['delete_images'])) {
            foreach ($_POST['delete_images'] as $image_id) {
                $image_id = intval($image_id);
                // Get filename first
                $imgData = $conn->query("SELECT filename FROM car_images WHERE image_id = $image_id")->fetch_assoc();
                if ($imgData) {
                    // Delete file from server
                    $filepath = __DIR__ . '/../uploads/cars/' . $imgData['filename'];
                    if (file_exists($filepath)) {
                        unlink($filepath);
                    }
                    // Delete from database
                    $conn->query("DELETE FROM car_images WHERE image_id = $image_id");
                }
            }
        }

        // Handle primary image change
        if (isset($_POST['primary_image'])) {
            $primary_image_id = intval($_POST['primary_image']);
            // Reset all to not primary
            $conn->query("UPDATE car_images SET is_primary = 0 WHERE car_id = $car_id");
            // Set selected as primary
            $conn->query("UPDATE car_images SET is_primary = 1 WHERE image_id = $primary_image_id");
        }

        $success = "Car updated successfully!";
        // Refresh car data
        $car = $conn->query("SELECT * FROM cars WHERE car_id = $car_id")->fetch_assoc();
        $current_countries = !empty($car['available_countries']) ? explode(',', $car['available_countries']) : [$car['country_id']];
    } else {
        $error = "Error updating car: " . $stmt->error;
    }
}

$page_title = "Edit Car";
require_once 'includes/admin-header.php';
?>

<div class="admin-card">
    <!-- Card Header -->
    <div class="card-header">
        <h3><i class="fas fa-edit"></i> Edit Car #<?= $car_id ?></h3>
        <a href="manage_cars.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Cars
        </a>
    </div>

    <!-- Alerts -->
    <?php if($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <!-- Main Form -->
    <form method="post" enctype="multipart/form-data" class="admin-form">
        <input type="hidden" name="car_id" value="<?= $car_id ?>">
        
        <div class="form-section">
            <h4><i class="fas fa-car"></i> Basic Information</h4>
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> You can update individual fields - all fields are optional for editing.
            </div>
            <div class="form-row">
                <!-- Left Column -->
                <div>
                    <div class="form-group">
                        <label for="maker_id">Maker</label>
                        <select name="maker_id" id="maker_id" class="form-control">
                            <option value="">-- Keep Current (<?= htmlspecialchars($car['maker_name']) ?>) --</option>
                            <?php while($m = $makers->fetch_assoc()): ?>
                                <option value="<?= $m['maker_id'] ?>" <?= $car['maker_id'] == $m['maker_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="type_id">Vehicle Type</label>
                        <select name="type_id" id="type_id" class="form-control">
                            <option value="">-- Keep Current (<?= htmlspecialchars($car['type_name']) ?>) --</option>
                            <?php while($t = $types->fetch_assoc()): ?>
                                <option value="<?= $t['type_id'] ?>" <?= $car['type_id'] == $t['type_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fuel_type_id">Fuel Type</label>
                        <select name="fuel_type_id" id="fuel_type_id" class="form-control">
                            <option value="">-- Keep Current (<?= !empty($car['fuel_name']) ? htmlspecialchars($car['fuel_name']) : 'Not Set' ?>) --</option>
                            <?php while($f = $fuelTypes->fetch_assoc()): ?>
                                <option value="<?= $f['fuel_type_id'] ?>" <?= $car['fuel_type_id'] == $f['fuel_type_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($f['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="year">Manufacturing Year</label>
                        <input type="number" name="year" id="year" class="form-control" 
                               min="1900" max="<?= date('Y') + 1 ?>" 
                               value="<?= htmlspecialchars($car['year']) ?>" 
                               placeholder="Enter year">
                        <div class="helper-text">
                            <i class="fas fa-info-circle"></i> Current: <?= $car['year'] ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div class="form-group">
                        <label for="transmission_id">Transmission</label>
                        <select name="transmission_id" id="transmission_id" class="form-control">
                            <option value="">-- Keep Current (<?= !empty($car['transmission_name']) ? htmlspecialchars($car['transmission_name']) : 'Not Set' ?>) --</option>
                            <?php while($tr = $transmissions->fetch_assoc()): ?>
                                <option value="<?= $tr['transmission_id'] ?>" <?= $car['transmission_id'] == $tr['transmission_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($tr['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="color_id">Color</label>
                        <select name="color_id" id="color_id" class="form-control">
                            <option value="">-- Keep Current (<?= !empty($car['color_name']) ? htmlspecialchars($car['color_name']) : 'Not Set' ?>) --</option>
                            <?php while($col = $colors->fetch_assoc()): ?>
                                <option value="<?= $col['color_id'] ?>" <?= $car['color_id'] == $col['color_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($col['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price ($)</label>
                        <input type="number" name="price" id="price" class="form-control" 
                               step="0.01" min="0" 
                               value="<?= htmlspecialchars($car['price']) ?>" 
                               placeholder="0.00">
                        <div class="helper-text">
                            <i class="fas fa-dollar-sign"></i> Current: $<?= number_format($car['price'], 2) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4><i class="fas fa-cog"></i> Model Information</h4>
            <div class="form-row">
                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="model_id">Select Existing Model</label>
                    <select name="model_id" id="model_id" class="form-control">
                        <option value="">-- Keep Current (<?= htmlspecialchars($car['model_name']) ?>) --</option>
                        <?php 
                        $models->data_seek(0);
                        while($m = $models->fetch_assoc()): ?>
                            <option value="<?= $m['model_id'] ?>" <?= $car['model_id'] == $m['model_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="new_model">Or Create New Model</label>
                    <input type="text" name="new_model" id="new_model" class="form-control" 
                           placeholder="Enter new model name (will override selection above)">
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" 
                              rows="4" placeholder="Enter car description, features, condition..."><?= htmlspecialchars($car['description']) ?></textarea>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4><i class="fas fa-globe"></i> Available Countries</h4>
            <div class="form-group">
                <label>Select countries where this car is available:</label>
                
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle"></i> 
                    Currently available in <strong><?= count($current_countries) ?> countries</strong>.
                    Update the selection below to change availability.
                </div>

                <div class="countries-selection" style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; background: #f8f9fa;">
                    <button type="button" id="selectAllBtn" class="btn btn-sm btn-outline-secondary mb-3">
                        <i class="fas fa-check-double"></i> Select All Countries
                    </button>
                    
                    <div class="countries-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                        <?php 
                        $countries->data_seek(0);
                        while($c = $countries->fetch_assoc()): 
                            $is_current = in_array($c['country_id'], $current_countries);
                        ?>
                            <div class="country-item" style="display: flex; align-items: center; gap: 8px; padding: 8px; border-radius: 4px; transition: background 0.2s; <?= $is_current ? 'background: #e7f3ff; border-left: 3px solid #0d6efd;' : '' ?>">
                                <input type="checkbox" name="countries[]" 
                                       value="<?= $c['country_id'] ?>" 
                                       id="country_<?= $c['country_id'] ?>"
                                       class="country-checkbox"
                                       <?= $is_current ? 'checked' : '' ?>>
                                <label for="country_<?= $c['country_id'] ?>" style="margin: 0; cursor: pointer; flex: 1;">
                                    <i class="fas fa-flag me-2 <?= $is_current ? 'text-primary' : 'text-muted' ?>"></i>
                                    <?= htmlspecialchars($c['name']) ?>
                                    <?php if ($is_current): ?>
                                        <span class="badge bg-primary ms-1" style="font-size: 10px;">Current</span>
                                    <?php endif; ?>
                                </label>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i> 
                    <span id="selected-countries-count" style="font-weight: bold; color: #0d6efd;">
                        <?= count($current_countries) ?> countries selected
                    </span>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4><i class="fas fa-images"></i> Car Images</h4>
            
            <!-- Existing Images -->
            <?php if ($images->num_rows > 0): ?>
            <div class="form-group">
                <label>Current Images</label>
                <div class="existing-images" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px;">
                    <?php 
                    $images->data_seek(0);
                    while($img = $images->fetch_assoc()): ?>
                    <div class="image-item" style="position: relative; border: 2px solid <?= $img['is_primary'] ? '#0d6efd' : '#dee2e6' ?>; border-radius: 8px; padding: 10px; text-align: center;">
                        <img src="../uploads/cars/<?= htmlspecialchars($img['filename']) ?>" 
                             alt="Car Image" 
                             style="width: 100%; height: 100px; object-fit: cover; border-radius: 4px;">
                        <div style="margin-top: 8px;">
                            <?php if ($img['is_primary']): ?>
                                <span class="badge bg-primary">Primary</span>
                            <?php else: ?>
                                <button type="submit" name="primary_image" value="<?= $img['image_id'] ?>" 
                                        class="btn btn-sm btn-outline-primary" style="font-size: 11px;">
                                    Set Primary
                                </button>
                            <?php endif; ?>
                            <div class="form-check" style="margin-top: 5px;">
                                <input type="checkbox" name="delete_images[]" value="<?= $img['image_id'] ?>" 
                                       id="delete_<?= $img['image_id'] ?>" class="form-check-input">
                                <label for="delete_<?= $img['image_id'] ?>" class="form-check-label" style="font-size: 12px;">
                                    Delete
                                </label>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- New Image Upload -->
            <div class="form-group">
                <label for="images">Add New Images</label>
                <input type="file" name="images[]" id="images" class="form-control" 
                       multiple accept="image/*">
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i> Optional: You can select multiple images to add.
                </div>
                <div id="image-preview" class="image-preview"></div>
            </div>
        </div>

        <div class="form-group text-center" style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="min-width: 200px; padding: 16px 32px;">
                <i class="fas fa-save"></i> Update Car
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const makerSelect = document.getElementById('maker_id');
    const modelSelect = document.getElementById('model_id');
    const newModelInput = document.getElementById('new_model');
    const imageInput = document.getElementById('images');
    const previewContainer = document.getElementById('image-preview');
    const countryCheckboxes = document.querySelectorAll('.country-checkbox');
    const selectedCountSpan = document.getElementById('selected-countries-count');
    const selectAllBtn = document.getElementById('selectAllBtn');

    // Update selected countries count
    function updateSelectedCountriesCount() {
        const selectedCount = document.querySelectorAll('.country-checkbox:checked').length;
        selectedCountSpan.textContent = selectedCount + ' countries selected';
        selectedCountSpan.style.color = '#0d6efd';
    }

    // Initialize count
    updateSelectedCountriesCount();

    // Add event listeners to country checkboxes
    countryCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCountriesCount);
    });

    // Select All functionality
    selectAllBtn.addEventListener('click', function() {
        const allChecked = Array.from(countryCheckboxes).every(cb => cb.checked);
        
        countryCheckboxes.forEach(checkbox => {
            checkbox.checked = !allChecked;
        });
        updateSelectedCountriesCount();
        
        this.innerHTML = allChecked ? 
            '<i class="fas fa-check-double"></i> Select All Countries' : 
            '<i class="fas fa-times"></i> Deselect All';
    });

    // Model selection logic
    newModelInput.addEventListener('input', function() {
        if (this.value.trim() !== '') {
            modelSelect.value = '';
        }
    });
    
    modelSelect.addEventListener('change', function() {
        if (this.value !== '') {
            newModelInput.value = '';
        }
    });

    // Image preview for new images
    imageInput.addEventListener('change', function(e) {
        previewContainer.innerHTML = '';
        Array.from(e.target.files).forEach((file, index) => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-image';
                    img.title = file.name;
                    img.style.width = '100px';
                    img.style.height = '100px';
                    img.style.objectFit = 'cover';
                    img.style.borderRadius = '8px';
                    img.style.margin = '5px';
                    img.style.border = '2px solid #dee2e6';
                    
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(file);
            }
        });
    });

    // REMOVED ALL FORM VALIDATION - fields are optional for editing
});
</script>

<style>
.country-item:hover {
    background: #e9ecef !important;
}
.preview-image {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    margin: 5px;
    border: 2px solid #dee2e6;
}
.image-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 10px;
}
.existing-images img {
    transition: transform 0.2s;
}
.existing-images img:hover {
    transform: scale(1.05);
}
</style>

<?php require_once 'includes/admin-footer.php'; ?>