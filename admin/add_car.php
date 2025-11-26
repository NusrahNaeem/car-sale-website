<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

// Fetch dropdown data
$makers = $conn->query("SELECT maker_id, name FROM makers ORDER BY name");
$models = $conn->query("SELECT model_id, name FROM models ORDER BY name");
$types = $conn->query("SELECT type_id, name FROM types ORDER BY name");
$countries = $conn->query("SELECT country_id, name FROM countries ORDER BY name");
$fuelTypes = $conn->query("SELECT fuel_type_id, name FROM fuel_types ORDER BY name");
$transmissions = $conn->query("SELECT transmission_id, name FROM transmissions ORDER BY name");
$colors = $conn->query("SELECT color_id, name FROM colors ORDER BY name");

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $maker_id = isset($_POST['maker_id']) ? intval($_POST['maker_id']) : 0;
    $type_id = isset($_POST['type_id']) ? intval($_POST['type_id']) : 0;
    $fuel_type_id = !empty($_POST['fuel_type_id']) ? intval($_POST['fuel_type_id']) : null;
    $transmission_id = isset($_POST['transmission_id']) ? intval($_POST['transmission_id']) : 0;
    $color_id = isset($_POST['color_id']) ? intval($_POST['color_id']) : 0;
    $year = isset($_POST['year']) ? intval($_POST['year']) : 0;
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : '';

    // Handle multiple countries - we'll use the FIRST country as primary
    $selected_countries = isset($_POST['countries']) ? $_POST['countries'] : [];
    $primary_country_id = !empty($selected_countries) ? intval($selected_countries[0]) : 0;

    // Handle new model
    $new_model = trim($_POST['new_model'] ?? '');
    if ($new_model !== '') {
        $stmtM = $conn->prepare("INSERT INTO models (name, maker_id) VALUES (?, ?)");
        $stmtM->bind_param("si", $new_model, $maker_id);
        $stmtM->execute();
        $model_id = $stmtM->insert_id;
    } else {
        $model_id = !empty($_POST['model_id']) ? intval($_POST['model_id']) : 0;
    }

    if (!$model_id || !$maker_id || !$type_id || empty($selected_countries) || !$year || !$price) {
        $error = "Please fill in all required fields including at least one country.";
    } else {
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Insert ONLY ONE car record with the first country as primary
            $stmt = $conn->prepare("INSERT INTO cars 
                (maker_id, model_id, type_id, country_id, fuel_type_id, transmission_id, color_id, year, price, description, available_countries)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            
            // Store all country IDs as comma-separated string
            $available_countries_str = implode(',', $selected_countries);
            
            $stmt->bind_param("iiiiiidsiss", 
                $maker_id, 
                $model_id, 
                $type_id, 
                $primary_country_id, 
                $fuel_type_id, 
                $transmission_id, 
                $color_id, 
                $year, 
                $price, 
                $description,
                $available_countries_str
            );

            if ($stmt->execute()) {
                $car_id = $stmt->insert_id;
                
                // Handle image uploads (ONCE for the single car)
                if (!empty($_FILES['images']['name'][0])) {
                    $totalFiles = count($_FILES['images']['name']);
                    for ($i = 0; $i < $totalFiles; $i++) {
                        $tmpName = $_FILES['images']['tmp_name'][$i];
                        $filename = time().'_'.$i.'_'.basename($_FILES['images']['name'][$i]);
                        $target = __DIR__ . '/../uploads/cars/' . $filename;

                        if (move_uploaded_file($tmpName, $target)) {
                            $is_primary = ($i === 0) ? 1 : 0;
                            $stmt2 = $conn->prepare("INSERT INTO car_images (car_id, filename, is_primary, uploaded_at) VALUES (?, ?, ?, NOW())");
                            $stmt2->bind_param("isi", $car_id, $filename, $is_primary);
                            $stmt2->execute();
                        }
                    }
                }
                
                // Commit transaction
                $conn->commit();
                $success = "Car added successfully for " . count($selected_countries) . " countries!";
                header("Location: manage_cars.php?added=1");
                exit;
            }
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $error = "Failed to add car: " . $e->getMessage();
        }
    }
}



$page_title = "Add New Car";
require_once 'includes/admin-header.php';
?>

<div class="admin-card">
    <!-- Card Header -->
    <div class="card-header">
        <h3><i class="fas fa-plus-circle"></i> Add New Car</h3>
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
        <div class="form-section">
            <h4><i class="fas fa-car"></i> Basic Information</h4>
            <div class="form-row">
                <!-- Left Column -->
                <div>
                    <div class="form-group">
                        <label for="maker_id">Maker *</label>
                        <select name="maker_id" id="maker_id" class="form-control" required>
                            <option value="">-- Select Maker --</option>
                            <?php while($m = $makers->fetch_assoc()): ?>
                                <option value="<?= $m['maker_id'] ?>" <?= isset($_POST['maker_id']) && $_POST['maker_id'] == $m['maker_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($m['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="type_id">Vehicle Type *</label>
                        <select name="type_id" id="type_id" class="form-control" required>
                            <option value="">-- Select Type --</option>
                            <?php while($t = $types->fetch_assoc()): ?>
                                <option value="<?= $t['type_id'] ?>" <?= isset($_POST['type_id']) && $_POST['type_id'] == $t['type_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="fuel_type_id">Fuel Type</label>
                        <select name="fuel_type_id" id="fuel_type_id" class="form-control">
                            <option value="">-- Select Fuel Type --</option>
                            <?php while($f = $fuelTypes->fetch_assoc()): ?>
                                <option value="<?= $f['fuel_type_id'] ?>" <?= isset($_POST['fuel_type_id']) && $_POST['fuel_type_id'] == $f['fuel_type_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($f['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="year">Manufacturing Year *</label>
                        <input type="number" name="year" id="year" class="form-control" 
                               min="1900" max="<?= date('Y') + 1 ?>" 
                               value="<?= htmlspecialchars($_POST['year'] ?? '') ?>" 
                               required placeholder="Enter year">
                        <div class="helper-text">
                            <i class="fas fa-info-circle"></i> Current year: <?= date('Y') ?>
                        </div>
                    </div>
                </div>

                <!-- Right Column -->
                <div>
                    <div class="form-group">
                        <label for="transmission_id">Transmission</label>
                        <select name="transmission_id" id="transmission_id" class="form-control">
                            <option value="">-- Select Transmission --</option>
                            <?php while($tr = $transmissions->fetch_assoc()): ?>
                                <option value="<?= $tr['transmission_id'] ?>" <?= isset($_POST['transmission_id']) && $_POST['transmission_id'] == $tr['transmission_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($tr['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="color_id">Color</label>
                        <select name="color_id" id="color_id" class="form-control">
                            <option value="">-- Select Color --</option>
                            <?php while($col = $colors->fetch_assoc()): ?>
                                <option value="<?= $col['color_id'] ?>" <?= isset($_POST['color_id']) && $_POST['color_id'] == $col['color_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($col['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="price">Price ($) *</label>
                        <input type="number" name="price" id="price" class="form-control" 
                               step="0.01" min="0" 
                               value="<?= htmlspecialchars($_POST['price'] ?? '') ?>" 
                               required placeholder="0.00">
                        <div class="helper-text">
                            <i class="fas fa-dollar-sign"></i> Enter the selling price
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
                        <option value="">-- Choose from existing models --</option>
                        <?php while($m = $models->fetch_assoc()): ?>
                            <option value="<?= $m['model_id'] ?>" <?= isset($_POST['model_id']) && $_POST['model_id'] == $m['model_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($m['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                    <div class="helper-text">
                        <i class="fas fa-database"></i> Choose from pre-defined models
                    </div>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="new_model">Or Create New Model</label>
                    <input type="text" name="new_model" id="new_model" class="form-control" 
                           value="<?= htmlspecialchars($_POST['new_model'] ?? '') ?>" 
                           placeholder="Enter new model name">
                    <div class="helper-text">
                        <i class="fas fa-plus"></i> Create a new model if it doesn't exist
                    </div>
                </div>

                <div class="form-group" style="grid-column: 1 / -1;">
                    <label for="description">Description</label>
                    <textarea name="description" id="description" class="form-control" 
                              rows="4" placeholder="Enter car description, features, condition..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4><i class="fas fa-globe"></i> Available Countries *</h4>
            <div class="form-group">
                <label>Select countries where this car is available:</label>
                <div class="countries-selection" style="max-height: 300px; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 8px; padding: 15px; background: #f8f9fa;">
                    <div class="countries-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px;">
                        <?php while($c = $countries->fetch_assoc()): ?>
                            <div class="country-item" style="display: flex; align-items: center; gap: 8px; padding: 8px; border-radius: 4px; transition: background 0.2s;">
                                <input type="checkbox" name="countries[]" 
                                       value="<?= $c['country_id'] ?>" 
                                       id="country_<?= $c['country_id'] ?>"
                                       class="country-checkbox"
                                       <?= isset($_POST['countries']) && in_array($c['country_id'], $_POST['countries']) ? 'checked' : '' ?>>
                                <label for="country_<?= $c['country_id'] ?>" style="margin: 0; cursor: pointer;">
                                    <i class="fas fa-flag me-2 text-muted"></i>
                                    <?= htmlspecialchars($c['name']) ?>
                                </label>
                            </div>
                        <?php endwhile; ?>
                    </div>
                </div>
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i> Select one or multiple countries. The car will be listed in all selected countries.
                    <span id="selected-countries-count" style="font-weight: bold; color: #0d6efd;">0 countries selected</span>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h4><i class="fas fa-images"></i> Car Images</h4>
            <div class="form-group">
                <label for="images">Upload Images</label>
                <input type="file" name="images[]" id="images" class="form-control" 
                       multiple accept="image/*">
                <div class="helper-text">
                    <i class="fas fa-info-circle"></i> You can select multiple images. First image will be primary.
                </div>
                <div id="image-preview" class="image-preview"></div>
            </div>
        </div>

        <div class="form-group text-center" style="margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="min-width: 200px; padding: 16px 32px;">
                <i class="fas fa-plus-circle"></i> Add New Car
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

    // Update selected countries count
    function updateSelectedCountriesCount() {
        const selectedCount = document.querySelectorAll('.country-checkbox:checked').length;
        selectedCountSpan.textContent = selectedCount + ' countr' + (selectedCount === 1 ? 'y' : 'ies') + ' selected';
        
        // Update color based on count
        if (selectedCount === 0) {
            selectedCountSpan.style.color = '#dc3545';
        } else {
            selectedCountSpan.style.color = '#0d6efd';
        }
    }

    // Initialize count
    updateSelectedCountriesCount();

    // Add event listeners to country checkboxes
    countryCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelectedCountriesCount);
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

    // Image preview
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
                    
                    if (index === 0) {
                        const badge = document.createElement('div');
                        badge.style.position = 'absolute';
                        badge.style.top = '5px';
                        badge.style.left = '5px';
                        badge.style.background = 'var(--admin-primary)';
                        badge.style.color = 'white';
                        badge.style.padding = '2px 6px';
                        badge.style.borderRadius = '4px';
                        badge.style.fontSize = '10px';
                        badge.style.fontWeight = 'bold';
                        badge.textContent = 'Primary';
                        
                        const container = document.createElement('div');
                        container.style.position = 'relative';
                        container.appendChild(img);
                        container.appendChild(badge);
                        previewContainer.appendChild(container);
                    } else {
                        previewContainer.appendChild(img);
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    });

    // Form validation
    const form = document.querySelector('form');
    form.addEventListener('submit', function(e) {
        const requiredFields = ['maker_id', 'type_id', 'year', 'price'];
        let isValid = true;
        
        // Check required fields
        requiredFields.forEach(field => {
            const element = document.getElementById(field);
            if (!element.value.trim()) {
                isValid = false;
                element.style.borderColor = 'var(--admin-danger)';
            } else {
                element.style.borderColor = '';
            }
        });

        // Check model selection
        if (!modelSelect.value && !newModelInput.value.trim()) {
            isValid = false;
            modelSelect.style.borderColor = 'var(--admin-danger)';
            newModelInput.style.borderColor = 'var(--admin-danger)';
        } else {
            modelSelect.style.borderColor = '';
            newModelInput.style.borderColor = '';
        }

        // Check countries selection
        const selectedCountries = document.querySelectorAll('.country-checkbox:checked').length;
        if (selectedCountries === 0) {
            isValid = false;
            document.querySelector('.countries-selection').style.borderColor = 'var(--admin-danger)';
            alert('Please select at least one country where the car is available.');
        } else {
            document.querySelector('.countries-selection').style.borderColor = '';
        }

        if (!isValid) {
            e.preventDefault();
        }
    });

    // Select all countries functionality
    const selectAllBtn = document.createElement('button');
    selectAllBtn.type = 'button';
    selectAllBtn.className = 'btn btn-sm btn-outline-secondary';
    selectAllBtn.innerHTML = '<i class="fas fa-check-double"></i> Select All';
    selectAllBtn.style.marginBottom = '10px';
    
    selectAllBtn.addEventListener('click', function() {
        countryCheckboxes.forEach(checkbox => {
            checkbox.checked = true;
        });
        updateSelectedCountriesCount();
    });

    // Add select all button before countries grid
    const countriesGrid = document.querySelector('.countries-grid');
    countriesGrid.parentNode.insertBefore(selectAllBtn, countriesGrid);
});
</script>


<?php require_once 'includes/admin-footer.php'; ?>