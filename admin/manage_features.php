<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

// Get car_id
$car_id = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;
if ($car_id <= 0) die("Invalid Car ID");

// Fetch car info
$stmt = $conn->prepare("SELECT * FROM cars WHERE car_id=?");
$stmt->bind_param("i", $car_id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
if (!$car) die("Car not found!");

// Define feature columns in cars table
$car_features_columns = [
    'abs', 'side_airbag', 'srs', 'central_locking', 'keyless_entry', 'grill_guard',
    'esc', 'back_camera', 'rear_view_camera', 'camera_360', 'parking_pack',
    'navigation', 'cd_player', 'radio', 'tv', 'dvd', 'cd_charger', 'smart_devices',
    'laptop_internet', 'power_seat', 'power_windows', 'power_steering', 'power_mirror',
    'ac', 'leather_seats', 'sun_roof', 'push_start', 'alloy_wheels', 'fog_lights',
    'rear_spoiler', 'front_lip_spoiler', 'body_kit', 'roof_rack', 'turbo', 'two_wd',
    'four_wd', 'one_owner', 'non_smoker', 'back_tire', 'side_skirts', 'jack',
    'spare_tire', 'wheel_spanner', 'sumout'
];

// Group features by category for better organization
$feature_categories = [
    'Safety & Security' => [
        'abs', 'side_airbag', 'srs', 'central_locking', 'keyless_entry', 'esc'
    ],
    'Entertainment & Tech' => [
        'navigation', 'cd_player', 'radio', 'tv', 'dvd', 'cd_charger', 'smart_devices', 'laptop_internet'
    ],
    'Comfort & Convenience' => [
        'power_seat', 'power_windows', 'power_steering', 'power_mirror', 'ac', 'leather_seats', 'sun_roof', 'push_start'
    ],
    'Exterior & Styling' => [
        'alloy_wheels', 'fog_lights', 'rear_spoiler', 'front_lip_spoiler', 'body_kit', 'roof_rack', 'grill_guard'
    ],
    'Cameras & Parking' => [
        'back_camera', 'rear_view_camera', 'camera_360', 'parking_pack'
    ],
    'Performance & Drivetrain' => [
        'turbo', 'two_wd', 'four_wd'
    ],
    'Ownership & Condition' => [
        'one_owner', 'non_smoker'
    ],
    'Accessories & Tools' => [
        'back_tire', 'side_skirts', 'jack', 'spare_tire', 'wheel_spanner', 'sumout'
    ]
];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update each feature column in cars table
    $update_sql = "UPDATE cars SET ";
    $set_parts = [];
    foreach ($car_features_columns as $col) {
        $set_parts[] = "$col = ?";
    }
    $update_sql .= implode(", ", $set_parts) . " WHERE car_id = ?";
    
    $stmtUpdate = $conn->prepare($update_sql);

    // Build types string and values array
    $types = str_repeat("i", count($car_features_columns)) . "i"; // one extra for car_id
    $values = [];
    foreach ($car_features_columns as $col) {
        $values[] = isset($_POST['features']) && in_array($col, $_POST['features']) ? 1 : 0;
    }
    $values[] = $car_id;

    // Bind parameters dynamically
    $stmtUpdate->bind_param($types, ...$values);
    $stmtUpdate->execute();

    $success_message = "Features updated successfully!";

    // Refresh car data
    $stmt->execute();
    $car = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Features</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                <li><a href="manage_makers.php"><i class="fas fa-industry"></i> Car Makers</a></li>
                <li><a href="manage_features.php" class="active"><i class="fas fa-cog"></i> Manage Features</a></li>
                <li><a href="change_password.php"><i class="fas fa-key"></i> Change Password</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-cogs"></i> Manage Features</h1>
            <div class="admin-user">
                <span>Welcome, Admin</span>
            </div>
        </div>

        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-list-check"></i> Car Features - ID <?= $car_id ?></h3>
                <a href="manage_cars.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Cars
                </a>
            </div>

            <!-- Success Message -->
            <?php if (isset($success_message)): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $success_message ?>
                </div>
            <?php endif; ?>

            <!-- Features Form -->
            <form method="post" class="admin-form">
                <div class="features-container">
                    <?php foreach ($feature_categories as $category => $features): ?>
                        <div class="feature-category">
                            <h4 class="category-title">
                                <i class="fas fa-folder"></i> <?= $category ?>
                                <small><?= count($features) ?> features</small>
                            </h4>
                            <div class="features-grid">
                                <?php foreach ($features as $feature): ?>
                                    <div class="feature-checkbox">
                                        <input type="checkbox" 
                                               name="features[]" 
                                               value="<?= $feature ?>" 
                                               id="feature_<?= $feature ?>"
                                               <?= !empty($car[$feature]) ? 'checked' : '' ?>>
                                        <label for="feature_<?= $feature ?>" class="feature-label">
                                            <span class="feature-icon">
                                                <?php 
                                                // Assign icons based on feature type
                                                $icons = [
                                                    'abs' => 'fas fa-shield-alt',
                                                    'airbag' => 'fas fa-user-shield',
                                                    'locking' => 'fas fa-lock',
                                                    'camera' => 'fas fa-camera',
                                                    'navigation' => 'fas fa-map-marker-alt',
                                                    'radio' => 'fas fa-music',
                                                    'power' => 'fas fa-bolt',
                                                    'ac' => 'fas fa-snowflake',
                                                    'seats' => 'fas fa-chair',
                                                    'wheels' => 'fas fa-cog',
                                                    'lights' => 'fas fa-lightbulb',
                                                    'turbo' => 'fas fa-tachometer-alt',
                                                    'wd' => 'fas fa-car-side',
                                                    'owner' => 'fas fa-user-check',
                                                    'tire' => 'fas fa-tire',
                                                    'default' => 'fas fa-check-circle'
                                                ];
                                                
                                                $icon = 'fas fa-check-circle';
                                                foreach ($icons as $key => $icon_class) {
                                                    if (strpos($feature, $key) !== false) {
                                                        $icon = $icon_class;
                                                        break;
                                                    }
                                                }
                                                ?>
                                                <i class="<?= $icon ?>"></i>
                                            </span>
                                            <span class="feature-text">
                                                <?= ucwords(str_replace('_', ' ', $feature)) ?>
                                            </span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save All Features
                    </button>
                    <button type="reset" class="btn btn-secondary">
                        <i class="fas fa-undo"></i> Reset Changes
                    </button>
                    <a href="manage_cars.php" class="btn btn-outline">
                        <i class="fas fa-times"></i> Cancel
                    </a>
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
    
    mobileToggle.addEventListener('click', function() {
        sidebar.classList.toggle('active');
    });

    // Select all checkboxes in a category
    const categoryTitles = document.querySelectorAll('.category-title');
    categoryTitles.forEach(title => {
        title.addEventListener('click', function(e) {
            if (e.target.tagName === 'H4' || e.target.classList.contains('category-title')) {
                const category = this.closest('.feature-category');
                const checkboxes = category.querySelectorAll('input[type="checkbox"]');
                const allChecked = Array.from(checkboxes).every(cb => cb.checked);
                
                checkboxes.forEach(cb => {
                    cb.checked = !allChecked;
                });
            }
        });
    });

    // Count selected features
    function updateFeatureCount() {
        const totalFeatures = document.querySelectorAll('input[type="checkbox"]').length;
        const selectedFeatures = document.querySelectorAll('input[type="checkbox"]:checked').length;
        
        const countBadge = document.querySelector('.feature-count') || document.createElement('span');
        countBadge.className = 'feature-count badge-primary';
        countBadge.textContent = `${selectedFeatures}/${totalFeatures} features selected`;
        
        const submitBtn = document.querySelector('button[type="submit"]');
        if (!document.querySelector('.feature-count')) {
            submitBtn.parentNode.insertBefore(countBadge, submitBtn);
        } else {
            document.querySelector('.feature-count').textContent = `${selectedFeatures}/${totalFeatures} features selected`;
        }
    }

    // Update count on checkbox change
    document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
        checkbox.addEventListener('change', updateFeatureCount);
    });

    // Initial count
    updateFeatureCount();
});
</script>

<style>
/* Features Container */
.features-container {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.feature-category {
    background: linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%);
    border-radius: 15px;
    padding: 25px;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.feature-category:hover {
    border-color: var(--admin-primary);
    box-shadow: 0 6px 25px rgba(0,0,0,0.1);
}

.category-title {
    color: var(--admin-secondary);
    font-size: 1.3rem;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 3px solid var(--admin-primary);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    justify-content: between;
    align-items: center;
}

.category-title:hover {
    color: var(--admin-primary);
}

.category-title small {
    font-size: 0.8rem;
    color: var(--admin-gray);
    margin-left: auto;
    background: var(--admin-light);
    padding: 4px 8px;
    border-radius: 12px;
}

/* Features Grid */
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 12px;
}

.feature-checkbox {
    position: relative;
}

.feature-checkbox input[type="checkbox"] {
    display: none;
}

.feature-label {
    display: flex;
    align-items: center;
    padding: 15px;
    background: white;
    border: 2px solid #e9ecef;
    border-radius: 10px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 500;
    color: var(--admin-secondary);
}

.feature-label:hover {
    border-color: var(--admin-primary);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.feature-checkbox input[type="checkbox"]:checked + .feature-label {
    background: linear-gradient(135deg, var(--admin-primary) 0%, rgba(216, 19, 36, 0.1) 100%);
    border-color: var(--admin-primary);
    color: var(--admin-primary);
    font-weight: 600;
}

.feature-icon {
    margin-right: 12px;
    font-size: 1.2rem;
    width: 24px;
    text-align: center;
    color: var(--admin-primary);
}

.feature-checkbox input[type="checkbox"]:checked + .feature-label .feature-icon {
    color: var(--admin-primary);
}

.feature-text {
    flex: 1;
}

/* Feature Count Badge */
.feature-count {
    background: linear-gradient(135deg, var(--admin-primary) 0%, #c5111f 100%);
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.9rem;
    margin-right: 15px;
}

/* Form Actions */
.form-actions {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    margin-top: 40px;
    padding-top: 30px;
    border-top: 3px solid #f1f3f4;
    flex-wrap: wrap;
}

.btn-outline {
    background: transparent;
    border: 2px solid var(--admin-gray);
    color: var(--admin-gray);
}

.btn-outline:hover {
    background: var(--admin-gray);
    color: white;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .features-grid {
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    }
}

@media (max-width: 768px) {
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .feature-category {
        padding: 20px;
    }
    
    .form-actions {
        flex-direction: column;
        gap: 12px;
    }
    
    .feature-count {
        margin-right: 0;
        margin-bottom: 10px;
        order: -1;
    }
}

@media (max-width: 480px) {
    .feature-label {
        padding: 12px;
    }
    
    .category-title {
        font-size: 1.1rem;
    }
}
</style>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>