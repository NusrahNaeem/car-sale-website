<?php
// car_detail.php - full updated file with carousel + modal + thumbnails
require_once __DIR__ . '/includes/db.php';

// Debugging - enable if you need PHP errors (disable on production)
// ini_set('display_errors', 1); error_reporting(E_ALL);

// Get car_id from URL
$car_id = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;
if ($car_id <= 0) die("Invalid Car ID");

// -------------------------------
// 1. Fetch car details (includes transmission, fuel_type, color)
// -------------------------------
$stmt = $conn->prepare("
    SELECT c.*, m.name AS maker, mo.name AS model, t.name AS type, co.name AS country,
           tr.name AS transmission, f.name AS fuel_type, col.name AS color
    FROM cars c
    LEFT JOIN makers m ON c.maker_id = m.maker_id
    LEFT JOIN models mo ON c.model_id = mo.model_id
    LEFT JOIN types t ON c.type_id = t.type_id
    LEFT JOIN countries co ON c.country_id = co.country_id
    LEFT JOIN transmissions tr ON c.transmission_id = tr.transmission_id
    LEFT JOIN fuel_types f ON c.fuel_type_id = f.fuel_type_id
    LEFT JOIN colors col ON c.color_id = col.color_id
    WHERE c.car_id = ?
");
$stmt->bind_param("i", $car_id);
$stmt->execute();
$car = $stmt->get_result()->fetch_assoc();
if (!$car) die("Car not found!");

// -------------------------------
// 2. Fetch car images
// -------------------------------
$stmtImg = $conn->prepare("SELECT * FROM car_images WHERE car_id=? ORDER BY is_primary DESC, image_id ASC");
$stmtImg->bind_param("i", $car_id);
$stmtImg->execute();
$imagesRes = $stmtImg->get_result();

$gallery = [];
while ($img = $imagesRes->fetch_assoc()) {
    $gallery[] = "uploads/cars/" . $img['filename'];
}
if (empty($gallery)) {
    $gallery[] = "img/no-image.png";
}

// -------------------------------
// 3. Fetch additional features
// -------------------------------
$stmtFeat = $conn->prepare("
    SELECT f.name
    FROM car_features cf
    INNER JOIN features f ON cf.feature_id = f.feature_id
    WHERE cf.car_id = ?
    ORDER BY f.name
");
$stmtFeat->bind_param("i", $car_id);
$stmtFeat->execute();
$featuresRes = $stmtFeat->get_result();

$featureList = [];
while ($f = $featuresRes->fetch_assoc()) {
    $featureList[] = $f['name'];
}
// =============================
// Related Cars Query - LIMITED but high number
// =============================
$related_sql = "
    SELECT DISTINCT c.car_id, c.year, c.price, c.engine_cc, c.steering,
           m.name AS maker, mo.name AS model, t.name AS type, co.name AS country,
           (SELECT filename FROM car_images WHERE car_id=c.car_id ORDER BY is_primary DESC LIMIT 1) AS thumbnail
    FROM cars c
    LEFT JOIN makers m ON c.maker_id = m.maker_id
    LEFT JOIN models mo ON c.model_id = mo.model_id
    LEFT JOIN types t ON c.type_id = t.type_id
    LEFT JOIN countries co ON c.country_id = co.country_id
    WHERE c.car_id != ? 
      AND (c.maker_id = ? OR c.type_id = ?)
    ORDER BY 
        CASE 
            WHEN c.maker_id = ? AND c.type_id = ? THEN 1
            WHEN c.maker_id = ? THEN 2
            ELSE 3
        END,
        RAND()
    LIMIT 12  -- Set a reasonable high limit
";
$related_stmt = $conn->prepare($related_sql);
$related_stmt->bind_param('iiiiii', 
    $car_id,
    $car['maker_id'], 
    $car['type_id'],
    $car['maker_id'],
    $car['type_id'],
    $car['maker_id']
);
$related_stmt->execute();
$related_result = $related_stmt->get_result();

// Count actual related cars for smart carousel settings
$related_count = $related_result->num_rows;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Adami Motors Thailand co ltd</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet">

    <!-- Icon Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Bootstrap -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="css/style.css" rel="stylesheet">
</head>
<body>

<!-- Topbar Start -->
    <div class="container-fluid bg-light p-0">
        <div class="row gx-0 d-none d-lg-flex">
            <div class="col-lg-7 px-5 text-start">
                <div class="h-100 d-inline-flex align-items-center py-3 me-4">
                    <small class="fa fa-map-marker-alt text-primary me-2"></small>
                    <small>127/2 Kaha Romklao Road, Rat Phatthana Subdistrict, Saphan Sung District, Bangkok 10240, Thailand</small>
                </div>
                <div class="h-100 d-inline-flex align-items-center py-3">
                    <small class="far fa-clock text-primary me-2"></small>
                    <small>Mon - Fri : 09.00 AM - 09.00 PM</small>
                </div>
            </div>
            <div class="col-lg-5 px-5 text-end">
                <div class="h-100 d-inline-flex align-items-center py-3 me-4">
                    <small class="fa fa-phone-alt text-primary me-2"></small>
                    <small>+66 2 002 2899</small>
                </div>
                <div class="h-100 d-inline-flex align-items-center">
                    <a class="btn btn-sm-square bg-white text-primary me-1" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-sm-square bg-white text-primary me-1" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-sm-square bg-white text-primary me-1" href=""><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-sm-square bg-white text-primary me-0" href=""><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
     <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0">
            <a href="index.php" class="navbar-brand d-flex align-items-center px-4 px-lg-5">
                <h2 class="m-0 text-primary"><i class="fa fa-car me-3"></i>Adami Motors</h2>
             </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="index.php" class="nav-item nav-link">Home</a>
                    
                    <a href="vehicles.php" class="nav-item nav-link">Vehicles</a>

                    <!-- Shop by Maker -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Shop by Maker</a>
                        <div class="dropdown-menu fade-up m-0">
                            <?php
                            require_once __DIR__ . '/includes/db.php';
                            $makers = $conn->query("SELECT maker_id, name FROM makers ORDER BY name ASC");
                            while($maker = $makers->fetch_assoc()):
                            ?>
                                <a href="search_results.php?maker=<?= $maker['maker_id'] ?>" class="dropdown-item">
                                    <?= htmlspecialchars($maker['name']) ?>
                                </a>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    <!-- Shop by Type -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Shop by Type</a>
                        <div class="dropdown-menu fade-up m-0">
                            <?php
                            $types = $conn->query("SELECT type_id, name FROM types ORDER BY name ASC");
                            while($type = $types->fetch_assoc()):
                            ?>
                                <a href="search_results.php?type=<?= $type['type_id'] ?>" class="dropdown-item">
                                    <?= htmlspecialchars($type['name']) ?>
                                </a>
                            <?php endwhile; ?>
                        </div>
                    </div>

                    
                    <a href="contact.php" class="nav-item nav-link">Contact Us</a>
                    
                    <a href="about.php" class="nav-item nav-link">About</a>
                </div>
                <img src="img/log.png" alt="">
            </div>
        </nav>
    <!-- Navbar End -->

    <div class="container my-5">
        <h2 class="mb-3"><?= htmlspecialchars($car['maker'] . ' ' . $car['model']) ?></h2>

        <!-- MAIN CAROUSEL -->
        <div id="carGallery" class="carousel slide mb-3" data-bs-interval="false">
            <div class="carousel-inner">
                <?php foreach ($gallery as $i => $g): ?>
                    <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                       <img src="<?= htmlspecialchars($g) ?>" 
                         class="d-block w-100 main-car-img" 
                         alt="Car image <?= $i ?>"
                         data-bs-toggle="modal" 
                         data-bs-target="#imageModal" 
                         data-slide-to="<?= $i ?>">
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (count($gallery) > 1): ?>
            <button class="carousel-control-prev" type="button" data-bs-target="#carGallery" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carGallery" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
            <?php endif; ?>
        </div>

        <!-- THUMBNAIL STRIP WITH ARROWS -->
        <?php if (count($gallery) > 1): ?>
        <div class="thumb-strip-wrapper">
          <button class="thumb-nav left" onclick="scrollThumbs(-1)">&#10094;</button>
          
          <div class="thumb-row" id="thumbRow">
            <?php foreach ($gallery as $i => $g): ?>
                <img src="<?= htmlspecialchars($g) ?>" 
                     class="thumb-img <?= $i === 0 ? 'active' : '' ?>" 
                     data-index="<?= $i ?>" 
                     alt="thumb-<?= $i ?>">
            <?php endforeach; ?>
          </div>
          
          <button class="thumb-nav right" onclick="scrollThumbs(1)">&#10095;</button>
        </div>
        <?php endif; ?>

        <!-- Enhanced Car Information Section -->
        <div class="car-info-section">
            <div class="car-info-header">
                <h4>Car Information</h4>
            </div>
            
            <div class="car-info-content">
                <div class="info-grid">
                    <div class="info-column">
                        <div class="info-item">
                            <div class="info-label">Type</div>
                            <div class="info-value"><?= htmlspecialchars($car['type'] ?? 'N/A') ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Year</div>
                            <div class="info-value"><?= htmlspecialchars($car['year'] ?? 'N/A') ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Available In</div>
                            <div class="info-value">
                                <?php
                                // Fetch all countries where this car specification is available
                                $similarCars = $conn->query("
                                    SELECT DISTINCT co.name as country_name
                                    FROM cars c2 
                                    LEFT JOIN countries co ON c2.country_id = co.country_id
                                    WHERE c2.maker_id = {$car['maker_id']} 
                                    AND c2.model_id = {$car['model_id']} 
                                    AND c2.year = {$car['year']} 
                                    AND c2.price = {$car['price']}
                                    ORDER BY co.name
                                ");
                                
                                $availableCountries = [];
                                while ($country = $similarCars->fetch_assoc()) {
                                    $availableCountries[] = $country['country_name'];
                                }
                                
                                if (!empty($availableCountries)) {
                                    echo implode(', ', $availableCountries);
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </div>
                        </div>
                        
                        <div class="info-item price-highlight">
                            <div class="info-label">Price</div>
                            <div class="info-value">$<?= number_format($car['price'] ?? 0, 2) ?></div>
                        </div>
                    </div>
                    
                    <div class="info-column">
                        <div class="info-item">
                            <div class="info-label">Engine (cc)</div>
                            <div class="info-value"><?= htmlspecialchars($car['engine_cc'] ?? 'N/A') ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Transmission</div>
                            <div class="info-value"><?= htmlspecialchars($car['transmission'] ?? 'N/A') ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Fuel Type</div>
                            <div class="info-value"><?= htmlspecialchars($car['fuel_type'] ?? 'N/A') ?></div>
                        </div>
                        
                        <div class="info-item">
                            <div class="info-label">Color</div>
                            <div class="info-value"><?= htmlspecialchars($car['color'] ?? 'N/A') ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- FULLSCREEN MODAL -->
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
          <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">
              <div class="modal-body p-0 d-flex align-items-center justify-content-center">
                <div id="modalCarousel" class="carousel slide w-100" data-bs-interval="false">
                  <div class="carousel-inner">
                    <?php foreach ($gallery as $i => $g): ?>
                      <div class="carousel-item <?= $i === 0 ? 'active' : '' ?> text-center">
                        <img src="<?= htmlspecialchars($g) ?>" class="img-fluid"
                             style="max-height:100vh; object-fit:contain; margin:auto;">
                      </div>
                    <?php endforeach; ?>
                  </div>
                  <?php if (count($gallery) > 1): ?>
                    <button class="carousel-control-prev" type="button" data-bs-target="#modalCarousel" data-bs-slide="prev">
                      <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#modalCarousel" data-bs-slide="next">
                      <span class="carousel-control-next-icon"></span>
                    </button>
                  <?php endif; ?>
                </div>
              </div>
              <button type="button" 
                class="custom-close" 
                data-bs-dismiss="modal" 
                aria-label="Close">
                &times;
              </button>
            </div>
          </div>
        </div>
    </div>

    <!-- Vehicle Features & Specifications -->
    <div class="car-features-compact">
        <div class="header">
            <h1>Vehicle Features & Specifications</h1>
            <p>Highlighted features are available in this vehicle</p>
        </div>
        
        <div class="features-grid">
            <!-- Safety & Security -->
            <div class="feature-category">
                <div class="category-title">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Safety & Security</h3>
                </div>
                <div class="features-list">
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        ABS
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Side Airbag
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        SRS
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Central Locking
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Keyless Entry
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Grill Guard
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        ESC
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Back Camera
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Rear View Camera
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        360° Camera
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Parking Pack
                    </div>
                </div>
            </div>
            
            <!-- Infotainment & Electronics -->
            <div class="feature-category">
                <div class="category-title">
                    <i class="fas fa-tv"></i>
                    <h3>Infotainment & Electronics</h3>
                </div>
                <div class="features-list">
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Navigation
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        CD Player
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Radio
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        AM/FM Radio
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        TV
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        DVD
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        CD Charger
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Smart Devices
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Laptop Internet
                    </div>
                </div>
            </div>
            
            <!-- Interior Comfort & Convenience -->
            <div class="feature-category">
                <div class="category-title">
                    <i class="fas fa-couch"></i>
                    <h3>Interior Comfort & Convenience</h3>
                </div>
                <div class="features-list">
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Power Seat
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Power Window
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Power Steering
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Power Mirror
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Air Conditioning
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Leather Seats
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Sun Roof
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Push Start
                    </div>
                </div>
            </div>
            
            <!-- Exterior & Styling -->
            <div class="feature-category">
                <div class="category-title">
                    <i class="fas fa-car"></i>
                    <h3>Exterior & Styling</h3>
                </div>
                <div class="features-list">
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Alloy Wheels
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Fog Lights
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Rear Spoiler
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Front Lip Spoiler
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Body Kit
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Roof Back
                    </div>
                </div>
            </div>
            
            <!-- Drivetrain & Performance -->
            <div class="feature-category">
                <div class="category-title">
                    <i class="fas fa-tachometer-alt"></i>
                    <h3>Drivetrain & Performance</h3>
                </div>
                <div class="features-list">
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Turbo
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        2WD
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        4WD
                    </div>
                </div>
            </div>
            
            <!-- Miscellaneous -->
            <div class="feature-category">
                <div class="category-title">
                    <i class="fas fa-ellipsis-h"></i>
                    <h3>Miscellaneous</h3>
                </div>
                <div class="features-list">
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        One Owner
                    </div>
                    <div class="feature available">
                        <i class="fas fa-check-circle"></i>
                        Non-Smoker
                    </div>
                    <div class="feature">
                        <i class="far fa-circle"></i>
                        Back Tire
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Form -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Place Your Order</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="admin/submit_order.php">
                            <input type="hidden" name="car_id" value="<?= $car_id ?>">
                            <input type="hidden" name="car_price" value="<?= $car['price'] ?>">
                            <input type="hidden" name="car_name" value="<?= htmlspecialchars($car['maker'] . ' ' . $car['model']) ?>">
                            <input type="hidden" id="shipment_cost" name="shipment_cost" value="0">

                            <h5 class="border-bottom pb-2 mb-3">Your Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="customer_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" name="customer_email" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number *</label>
                                    <input type="tel" class="form-control" name="customer_phone" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Your Country *</label>
                                    <input type="text" class="form-control" name="customer_country" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Complete Address *</label>
                                <textarea class="form-control" name="customer_address" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">City *</label>
                                <input type="text" class="form-control" name="customer_city" required>
                            </div>

                            <h5 class="border-bottom pb-2 mb-3 mt-4">Delivery Information</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Delivery Country *</label>
                                    <input type="text" class="form-control" name="delivery_country" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Port / Destination *</label>
                                    <select name="port_id" id="port" class="form-control" required>
                                        <option value="">-- Select Port --</option>
                                        <?php
                                        $ports = $conn->query("SELECT shipment_id, port_name, shipment_cost FROM shipment_costs");
                                        while ($p = $ports->fetch_assoc()) {
                                            echo '<option value="'.$p['shipment_id'].'" data-cost="'.$p['shipment_cost'].'">'.$p['port_name'].'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Special Requirements</label>
                                <textarea class="form-control" name="special_requirements" rows="3" placeholder="Any special requests..."></textarea>
                            </div>

                            <!-- Order Summary -->
                            <div class="order-summary bg-light p-3 rounded mb-3">
                                <h6>Order Summary</h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <strong>Maker:</strong> <?= htmlspecialchars($car['maker']) ?><br>
                                        <strong>Model:</strong> <?= htmlspecialchars($car['model']) ?><br>
                                        <strong>Year:</strong> <?= $car['year'] ?><br>
                                        <strong>Transmission:</strong> <?= $car['transmission'] ?><br>
                                        <strong>Fuel Type:</strong> <?= $car['fuel_type'] ?><br>
                                        <strong>Color:</strong> <?= $car['color'] ?><br>
                                        
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <strong>Car Price:</strong> $<?= number_format($car['price'], 2) ?><br>
                                        <strong>Shipment Cost:</strong> $<span id="shipmentCostText">0.00</span><br>
                                        <hr>
                                        <strong class="text-primary">Total: $<span id="totalPrice"><?= number_format($car['price'], 2) ?></span></strong>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-paper-plane me-2"></i>Place Order
                            </button>
                        </form>
                    </div>
                </div>
            
                <!-- Payment Details -->
                <div class="card mt-4 border-info">
                    <div class="card-header bg-info text-white">
                        <h5><i class="fas fa-university me-2"></i>Payment Instructions</h5>
                    </div>
                    <div class="card-body">
                        <?php
                        $payment = $conn->query("SELECT * FROM payment_details ORDER BY id DESC LIMIT 1")->fetch_assoc();
                        if ($payment):
                        ?>
                        <p><strong>Beneficiary:</strong> <?= htmlspecialchars($payment['beneficiary_name']) ?></p>
                        <p><strong>Bank:</strong> <?= htmlspecialchars($payment['bank_name']) ?></p>
                        <p><strong>Account Number:</strong> <?= htmlspecialchars($payment['account_number']) ?></p>
                        <?php if ($payment['iban']) echo "<p><strong>IBAN:</strong> {$payment['iban']}</p>"; ?>
                        <?php if ($payment['swift_code']) echo "<p><strong>SWIFT Code:</strong> {$payment['swift_code']}</p>"; ?>
                        <?php if ($payment['additional_info']) echo "<p><strong>Note:</strong> {$payment['additional_info']}</p>"; ?>
                        <?php else: ?>
                        <p class="text-muted">Payment details will be provided after your order is confirmed.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Cars Section -->
    <div class="container my-5">
        <h3 class="mb-4 text-danger text-center">Related Cars</h3>

        <?php if ($related_result->num_rows > 0): ?>
        <div class="owl-carousel owl-theme">
            <?php while ($rel = $related_result->fetch_assoc()): 
                $thumbnail = !empty($rel['thumbnail']) ? "uploads/cars/{$rel['thumbnail']}" : "img/no-image.png";
            ?>
                <div class="item">
                    <div class="card shadow-sm border-0 h-100">
                        <img src="<?= htmlspecialchars($thumbnail) ?>" 
                             class="card-img-top related-car-img" 
                             alt="<?= htmlspecialchars($rel['maker'].' '.$rel['model']) ?>"
                             onerror="this.src='img/no-image.png'">
                        <div class="card-body">
                            <h6 class="card-title"><?= htmlspecialchars($rel['maker'].' '.$rel['model']) ?></h6>
                            <p class="card-text mb-1">Type: <?= htmlspecialchars($rel['type'] ?? 'N/A') ?></p>
                            <p class="card-text mb-1">Year: <?= htmlspecialchars($rel['year'] ?? 'N/A') ?></p>
                            <p class="card-text fw-bold text-success mb-1">$<?= number_format($rel['price'] ?? 0, 2) ?></p>
                            <a href="car_detail.php?car_id=<?= $rel['car_id'] ?>" class="btn btn-outline-primary btn-sm mt-2">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
            <p class="text-center text-muted">No related cars found.</p>
            
        <?php endif; ?>
    </div>
    

    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Address</h4>
                    <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>127/2 Kaha Romklao Road, Rat Phatthana Subdistrict, Saphan Sung District, Bangkok 10240, Thailand</p>
                    <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+66 2 002 2899</p>
                    <p class="mb-2"><i class="fa fa-envelope me-3"></i>adamimotorsthailand@gmail.com</p>
                    <a href="./admin/login.php" class="nav-item nav-link" style="color: #9bb6d7ff; font-weight: 500;">Sign in</a>
                    <div class="d-flex pt-2">
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-twitter"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-youtube"></i></a>
                        <a class="btn btn-outline-light btn-social" href=""><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Opening Hours</h4>
                    <h6 class="text-light">Monday - Friday:</h6>
                    <p class="mb-4">09.00 AM - 09.00 PM</p>
                    <h6 class="text-light">Saturday - Sunday:</h6>
                    <p class="mb-0">09.00 AM - 07.00 PM</p>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">What We Specialize In</h4>
                    <a class="btn btn-link" href="">Modification of Vehicles</a>
                    <a class="btn btn-link" href="">Accessories Installation</a>
                     <a class="btn btn-link" href="">Vehicles Maintenance</a>
                     <a class="btn btn-link" href="">Electrical & Mechanical Repair</a>
                     <a class="btn btn-link" href="">Sourcing & Procurement of Thai Vehicles</a>
                      <a class="btn btn-link" href="">Customer Service</a>
                      <a class="btn btn-link" href="">Swift Delivery of Vehicles</a>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h4 class="text-light mb-4">Our Work</h4>
                    <a class="btn btn-link" href="">Specialize in Thai Vehicles</a>
                    <a class="btn btn-link" href="">Also Specialized in World-Famous Vehicle Brands</a>
                    <a class="btn btn-link" href="">Export Luxury & Commercial Thai Vehicles Worldwide</a>
                    <a class="btn btn-link" href="">Deal in Brand New & Used Vehicles</a>
                    <a class="btn btn-link" href="">Vehicle Customization</a>
                    <a class="btn btn-link" href="">Configure as per Customer Needs</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>

    <!-- JavaScript Libraries - SINGLE INSTANCE OF EACH -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>

    <script>


   // Initialize Owl Carousel for Related Cars
  // Replace your existing Owl Carousel initialization with this:
$(document).ready(function(){
    if (typeof $.fn.owlCarousel !== 'undefined') {
        $(".owl-carousel").owlCarousel({
            loop: <?= $related_count > 1 ? 'true' : 'false' ?>,
            margin: 20,
            nav: true,
            dots: false,
            navText: ['', ''], // Empty text since we're using CSS icons
            responsive: {
                0: { 
                    items: 1,
                    nav: <?= $related_count > 1 ? 'true' : 'false' ?>
                },
                576: { 
                    items: 2,
                    nav: <?= $related_count > 2 ? 'true' : 'false' ?>
                },
                768: { 
                    items: 3,
                    nav: <?= $related_count > 3 ? 'true' : 'false' ?>
                },
                992: { 
                    items: 4,
                    nav: <?= $related_count > 4 ? 'true' : 'false' ?>
                },
                1200: { 
                    items: 5,
                    nav: <?= $related_count > 5 ? 'true' : 'false' ?>
                }
            },
            navContainer: false,
            navElement: 'button'
        });
        
        // Force refresh the carousel to ensure proper rendering
        setTimeout(function() {
            $(".owl-carousel").trigger('refresh.owl.carousel');
        }, 100);
    } else {
        console.error('Owl Carousel not loaded');
    }
});

    

    // Shipment cost calculation
    $('#port').change(function() {
        const selected = this.options[this.selectedIndex];
        const shipmentCost = parseFloat(selected.getAttribute('data-cost')) || 0;
        const carPrice = parseFloat(<?= $car['price'] ?>);
        const total = carPrice + shipmentCost;

        $('#shipmentCostText').text(shipmentCost.toFixed(2));
        $('#totalPrice').text(total.toFixed(2));
        $('#shipment_cost').val(shipmentCost);
    });

    // Features interactivity
    $('.car-features-compact .feature').on('click', function() {
        $(this).toggleClass('available');
        
        const icon = $(this).find('i');
        if ($(this).hasClass('available')) {
            icon.removeClass('far fa-circle').addClass('fas fa-check-circle');
        } else {
            icon.removeClass('fas fa-check-circle').addClass('far fa-circle');
        }
    });


    // Carousel and Modal functionality
    document.addEventListener('DOMContentLoaded', function(){
        // Your existing carousel and modal code here...
        // [Keep all your existing carousel and modal JavaScript code]
        
        // Elements
        var galleryEl = document.getElementById('carGallery');
        var modalEl = document.getElementById('imageModal');
        var modalCarouselEl = document.getElementById('modalCarousel');
        var thumbnails = document.querySelectorAll('.thumb-img');
        
        // Carousel instances
        var galleryCarousel = null;
        var modalCarousel = null;
        var imageModal = null;

        // Initialize carousels only if elements exist
        try {
            if (galleryEl) {
                galleryCarousel = bootstrap.Carousel.getOrCreateInstance(galleryEl);
            }
            
            if (modalCarouselEl) {
                modalCarousel = bootstrap.Carousel.getOrCreateInstance(modalCarouselEl);
            }
            
            if (modalEl) {
                imageModal = new bootstrap.Modal(modalEl);
            }
        } catch (error) {
            console.error('Error initializing carousels:', error);
        }

        // Set active thumbnail
        function setActiveThumb(idx) {
            thumbnails.forEach(function(t){
                var thumbIndex = parseInt(t.dataset.index);
                t.classList.toggle('active', thumbIndex === idx);
            });
        }

        // Get current active index from carousel
        function getActiveIndex(carouselElement) {
            if (!carouselElement) return 0;
            var activeItem = carouselElement.querySelector('.carousel-item.active');
            var allItems = carouselElement.querySelectorAll('.carousel-item');
            return Array.from(allItems).indexOf(activeItem);
        }

        // Sync thumbnails with main carousel
        if (galleryEl) {
            galleryEl.addEventListener('slid.bs.carousel', function(e){
                var activeIndex = getActiveIndex(galleryEl);
                setActiveThumb(activeIndex);
                
                // Update data-index on main image for modal opening
                var mainImages = document.querySelectorAll('.main-car-img');
                if (mainImages.length > activeIndex) {
                    mainImages[activeIndex].setAttribute('data-slide-to', activeIndex);
                }
            });
        }

        // Thumbnails click: open modal directly at that image
        thumbnails.forEach(function(t){
            t.addEventListener('click', function(){
                var idx = parseInt(this.dataset.index);
                
                // First update main carousel to match thumbnail
                if (galleryCarousel) {
                    galleryCarousel.to(idx);
                }
                
                // Then open modal
                if (imageModal) {
                    imageModal.show();
                    
                    // Move modal carousel to the right index after a short delay
                    setTimeout(function(){
                        if (modalCarousel) {
                            modalCarousel.to(idx);
                        }
                    }, 100);
                }
            });
        });

        // Click main image -> open fullscreen modal at same index
        document.querySelectorAll('.main-car-img').forEach(function(img, index){
            img.addEventListener('click', function(){
                var idx = parseInt(this.getAttribute('data-slide-to')) || index;
                
                if (imageModal) {
                    imageModal.show();
                    
                    setTimeout(function(){
                        if (modalCarousel) {
                            modalCarousel.to(idx);
                        }
                    }, 100);
                }
            });
        });

        // When modal opens -> sync with current gallery position
        if (modalEl) {
            modalEl.addEventListener('show.bs.modal', function(){
                var currentIndex = getActiveIndex(galleryEl);
                setTimeout(function(){
                    if (modalCarousel) {
                        modalCarousel.to(currentIndex);
                    }
                }, 50);
            });
        }

        // When modal closes -> sync back to main gallery
        if (modalEl) {
            modalEl.addEventListener('hide.bs.modal', function(){
                var activeModalIndex = getActiveIndex(modalCarouselEl);
                if (galleryCarousel) {
                    galleryCarousel.to(activeModalIndex);
                }
                setActiveThumb(activeModalIndex);
            });
        }

        // Sync modal carousel with thumbnails
        if (modalCarouselEl) {
            modalCarouselEl.addEventListener('slid.bs.carousel', function(e){
                var activeModalIndex = getActiveIndex(modalCarouselEl);
                setActiveThumb(activeModalIndex);
            });
        }

        // Keyboard navigation inside modal
        document.addEventListener('keydown', function(e) {
            if (!modalEl || !modalEl.classList.contains('show')) return;
            
            if (e.key === "ArrowLeft") {
                if (modalCarousel) modalCarousel.prev();
                e.preventDefault();
            } else if (e.key === "ArrowRight") {
                if (modalCarousel) modalCarousel.next();
                e.preventDefault();
            } else if (e.key === "Escape") {
                if (imageModal) imageModal.hide();
                e.preventDefault();
            }
        });

        // Update thumbnail navigation buttons state
        function updateThumbNavButtons() {
            const row = document.getElementById('thumbRow');
            const leftBtn = document.querySelector('.thumb-nav.left');
            const rightBtn = document.querySelector('.thumb-nav.right');
            
            if (!row || !leftBtn || !rightBtn) return;
            
            // Check if at start
            leftBtn.disabled = row.scrollLeft <= 0;
            
            // Check if at end
            rightBtn.disabled = row.scrollLeft + row.clientWidth >= row.scrollWidth - 1;
        }

        // Initialize thumbnail navigation
        const thumbRow = document.getElementById('thumbRow');
        if (thumbRow) {
            thumbRow.addEventListener('scroll', updateThumbNavButtons);
            // Initial check
            setTimeout(updateThumbNavButtons, 100);
        }
    });

    // Thumbnail scrolling with smooth behavior and bounds checking
    function scrollThumbs(direction) {
        const row = document.getElementById('thumbRow');
        if (!row) return;
        
        const scrollAmount = 200;
        const newScrollPos = row.scrollLeft + (direction * scrollAmount);
        
        // Smooth scroll with bounds checking
        row.scrollTo({
            left: newScrollPos,
            behavior: 'smooth'
        });
        
        // Update button states after scroll
        setTimeout(function() {
            const leftBtn = document.querySelector('.thumb-nav.left');
            const rightBtn = document.querySelector('.thumb-nav.right');
            
            if (leftBtn) leftBtn.disabled = row.scrollLeft <= 0;
            if (rightBtn) rightBtn.disabled = row.scrollLeft + row.clientWidth >= row.scrollWidth - 1;
        }, 300);
    }

    // Additional helper function to center active thumbnail
    function centerActiveThumb() {
        const activeThumb = document.querySelector('.thumb-img.active');
        const thumbRow = document.getElementById('thumbRow');
        
        if (activeThumb && thumbRow) {
            const thumbRect = activeThumb.getBoundingClientRect();
            const rowRect = thumbRow.getBoundingClientRect();
            const scrollLeft = thumbRow.scrollLeft;
            const thumbCenter = thumbRect.left - rowRect.left + scrollLeft + (thumbRect.width / 2);
            const rowCenter = thumbRow.clientWidth / 2;
            
            thumbRow.scrollTo({
                left: scrollLeft + (thumbCenter - rowCenter),
                behavior: 'smooth'
            });
        }
    }

    // Call this when carousel changes to center the active thumbnail
    document.addEventListener('DOMContentLoaded', function() {
        const galleryEl = document.getElementById('carGallery');
        if (galleryEl) {
            galleryEl.addEventListener('slid.bs.carousel', function() {
                setTimeout(centerActiveThumb, 100);
            });
        }
        
        // Initial center on load
        setTimeout(centerActiveThumb, 500);
    });
    </script>
</body>
</html>

