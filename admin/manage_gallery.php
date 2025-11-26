<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

// Get car_id
$car_id = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;
if ($car_id <= 0) die("Invalid Car ID");

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['images'])) {
    foreach ($_FILES['images']['name'] as $key => $name) {
        $tmp_name = $_FILES['images']['tmp_name'][$key];
        $is_primary = (isset($_POST['primary']) && $_POST['primary'] == $key) ? 1 : 0;

        $ext = pathinfo($name, PATHINFO_EXTENSION);
        $new_name = time() . "_" . rand(100,999) . ".$ext";
        move_uploaded_file($tmp_name, __DIR__ . "/../uploads/cars/$new_name");

        $stmt = $conn->prepare("INSERT INTO car_images (car_id, filename, is_primary) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $car_id, $new_name, $is_primary);
        $stmt->execute();
    }
}

// Handle delete image
if (isset($_GET['delete_image_id'])) {
    $img_id = intval($_GET['delete_image_id']);
    $res = $conn->query("SELECT filename FROM car_images WHERE image_id=$img_id");
    $img = $res->fetch_assoc();
    if ($img) {
        @unlink(__DIR__ . "/../uploads/cars/" . $img['filename']);
        $conn->query("DELETE FROM car_images WHERE image_id=$img_id");
    }
}

// Fetch car images
$images = $conn->query("SELECT * FROM car_images WHERE car_id=$car_id ORDER BY is_primary DESC, image_id ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Gallery</title>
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
                <li><a href="manage_features.php"><i class="fas fa-cog"></i> Manage Features</a></li>
                <li><a href="change_password.php"><i class="fas fa-key"></i> Change Password</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-images"></i> Manage Gallery</h1>
            <div class="admin-user">
                <span>Welcome, Admin</span>
            </div>
        </div>

        <div class="admin-card">
            <div class="card-header">
                <h3><i class="fas fa-camera"></i> Car ID <?= $car_id ?> - Image Gallery</h3>
                <a href="manage_cars.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Cars
                </a>
            </div>

            <!-- Upload Form -->
            <div class="form-section">
                <h4><i class="fas fa-upload"></i> Upload New Images</h4>
                <form method="post" enctype="multipart/form-data" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="images">Select Images</label>
                            <input type="file" name="images[]" id="images" class="form-control" multiple required accept="image/*">
                            <div class="helper-text">
                                <i class="fas fa-info-circle"></i> You can select multiple images (JPEG, PNG, GIF)
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="primary">Primary Image Index</label>
                            <input type="number" name="primary" id="primary" class="form-control" min="0" value="0">
                            <div class="helper-text">
                                <i class="fas fa-star"></i> Set which image should be primary (0 = first image)
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Images
                        </button>
                    </div>
                </form>
            </div>

            <!-- Existing Images -->
            <div class="form-section">
                <h4><i class="fas fa-image"></i> Existing Images (<?= $images->num_rows ?>)</h4>
                
                <?php if ($images->num_rows > 0): ?>
                    <div class="gallery-grid">
                        <?php while ($img = $images->fetch_assoc()): ?>
                            <div class="gallery-item">
                                <div class="gallery-image-container">
                                    <img src="../uploads/cars/<?= htmlspecialchars($img['filename']) ?>" 
                                         alt="Car Image" 
                                         class="gallery-image">
                                    <div class="gallery-overlay">
                                        <?php if ($img['is_primary']): ?>
                                            <span class="primary-badge">
                                                <i class="fas fa-star"></i> Primary
                                            </span>
                                        <?php endif; ?>
                                        <div class="gallery-actions">
                                            <a href="?delete_image_id=<?= $img['image_id'] ?>&car_id=<?= $car_id ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Are you sure you want to delete this image?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="gallery-info">
                                    <small class="text-muted">ID: <?= $img['image_id'] ?></small>
                                    <?php if ($img['is_primary']): ?>
                                        <span class="badge-primary">Primary Image</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-images fa-4x"></i>
                        <h3>No Images Uploaded</h3>
                        <p>Upload images using the form above to get started.</p>
                    </div>
                <?php endif; ?>
            </div>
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

    // Image preview for upload
    const imageInput = document.getElementById('images');
    imageInput.addEventListener('change', function(e) {
        const files = e.target.files;
        const primaryInput = document.getElementById('primary');
        
        if (files.length > 0) {
            primaryInput.max = files.length - 1;
            primaryInput.placeholder = `0 to ${files.length - 1}`;
        }
    });
});
</script>

<style>
/* Gallery Grid */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.gallery-item {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.gallery-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.gallery-image-container {
    position: relative;
    overflow: hidden;
    aspect-ratio: 4/3;
}

.gallery-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.gallery-item:hover .gallery-image {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0.7) 0%, transparent 30%, transparent 70%, rgba(0,0,0,0.7) 100%);
    opacity: 0;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 15px;
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.primary-badge {
    background: linear-gradient(135deg, var(--admin-primary) 0%, #c5111f 100%);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    align-self: flex-start;
}

.gallery-actions {
    display: flex;
    justify-content: center;
    gap: 8px;
}

.gallery-info {
    padding: 15px;
    text-align: center;
    background: #f8f9fa;
}

.badge-primary {
    background: var(--admin-primary);
    color: white;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.75rem;
    font-weight: 600;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: var(--admin-gray);
}

.empty-state i {
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-state h3 {
    margin-bottom: 10px;
    color: var(--admin-secondary);
}

.empty-state p {
    font-size: 1.1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .gallery-overlay {
        padding: 10px;
    }
    
    .gallery-actions .btn {
        padding: 6px 10px;
        font-size: 0.8rem;
    }
}

@media (max-width: 480px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
        gap: 10px;
    }
}
</style>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>