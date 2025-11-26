<?php
require_once __DIR__ . '/includes/db.php';

// ---------------------------
// 1. Build SQL with filters
// ---------------------------
$sql = "SELECT DISTINCT c.car_id, c.year, c.price, c.engine_cc, c.steering,
               m.name AS maker, mo.name AS model, t.name AS type, co.name AS country,
               (SELECT filename FROM car_images WHERE car_id=c.car_id ORDER BY is_primary DESC LIMIT 1) AS thumbnail
        FROM cars c
        LEFT JOIN makers m ON c.maker_id = m.maker_id
        LEFT JOIN models mo ON c.model_id = mo.model_id
        LEFT JOIN types t ON c.type_id = t.type_id
        LEFT JOIN countries co ON c.country_id = co.country_id
        WHERE 1 ";

$params = [];

// Basic filters (flexible)
if(!empty($_GET['maker'])) { $sql .= " AND c.maker_id = ? "; $params[] = $_GET['maker']; }
if(!empty($_GET['model'])) { $sql .= " AND c.model_id = ? "; $params[] = $_GET['model']; }
if(!empty($_GET['type'])) { $sql .= " AND c.type_id = ? "; $params[] = $_GET['type']; }
if(!empty($_GET['min_year'])) { $sql .= " AND c.year >= ? "; $params[] = $_GET['min_year']; }
if(!empty($_GET['max_year'])) { $sql .= " AND c.year <= ? "; $params[] = $_GET['max_year']; }
if(!empty($_GET['min_price'])) { $sql .= " AND c.price >= ? "; $params[] = $_GET['min_price']; }
if(!empty($_GET['max_price'])) { $sql .= " AND c.price <= ? "; $params[] = $_GET['max_price']; }
if(!empty($_GET['transmission'])) { $sql .= " AND c.transmission = ? "; $params[] = $_GET['transmission']; }
if(!empty($_GET['fuel_type'])) { $sql .= " AND c.fuel_type = ? "; $params[] = $_GET['fuel_type']; }
if(!empty($_GET['color'])) { $sql .= " AND c.color = ? "; $params[] = $_GET['color']; }
if(!empty($_GET['country'])) { $sql .= " AND c.country_id = ? "; $params[] = $_GET['country']; }
if(!empty($_GET['steering'])) { $sql .= " AND c.steering = ? "; $params[] = $_GET['steering']; }

// ---------------------------
// 2. Handle feature filters
// ---------------------------
if (!empty($_GET['features']) && is_array($_GET['features'])) {
    $features = array_map('trim', $_GET['features']);
    $count = count($features);

    // Create placeholders for IN (...)
    $placeholders = implode(',', array_fill(0, $count, '?'));

    // Subquery: cars having all selected features by name
    $sql .= " AND c.car_id IN (
                SELECT car_id
                FROM car_features cf
                INNER JOIN features f ON cf.feature_id = f.feature_id
                WHERE f.name IN ($placeholders)
                GROUP BY car_id
                HAVING COUNT(DISTINCT f.name) = $count
              )";

    foreach ($features as $fname) {
        $params[] = $fname;
    }
}


// ---------------------------
// 3. Prepare and execute
// ---------------------------
$sql .= " ORDER BY m.name ASC, mo.name ASC ";
$stmt = $conn->prepare($sql);

if(count($params) > 0){
    $types = str_repeat('s', count($params));
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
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
<body>
  <!-- Topbar and Navbar sections remain the same -->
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

            <!-- Shop by Country -->
            <!-- <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Shop by Country</a>
                <div class="dropdown-menu fade-up m-0">
                    <?php
                    $countries = $conn->query("SELECT country_id, name FROM countries ORDER BY name ASC");
                    while($country = $countries->fetch_assoc()):
                    ?>
                        <a href="search_results.php?country=<?= $country['country_id'] ?>" class="dropdown-item">
                            <?= htmlspecialchars($country['name']) ?>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div> -->

            
             <a href="contact.php" class="nav-item nav-link">Contact Us</a>
            
             <a href="about.php" class="nav-item nav-link">About</a>
        </div>
        <img src="img/log.png" alt="">
    </div>
</nav>
    <!-- Navbar End -->


<div class="container my-5">
  <h2>Search Results</h2>
  <div class="row">
    <?php if ($result->num_rows > 0): ?>
      <?php while($car = $result->fetch_assoc()): ?>
        <div class="col-md-4 mb-4">
          <div class="card shadow-sm">
            <img src="uploads/cars/<?= htmlspecialchars($car['thumbnail'] ?? 'no-image.png') ?>" 
                 class="card-img-top" alt="Car image">
            <div class="card-body">
              <h5 class="card-title"><?= htmlspecialchars($car['maker'].' '.$car['model']) ?></h5>
              <p class="card-text">
                Year: <?= $car['year'] ?><br>
                Price: $<?= number_format($car['price'], 2) ?><br>
                Type: <?= htmlspecialchars($car['type']) ?><br>
                Country: <?= htmlspecialchars($car['country']) ?><br>
                Engine: <?= htmlspecialchars($car['engine_cc']) ?><br>
                Steering: <?= htmlspecialchars($car['steering']) ?>
              </p>
              <a href="car_detail.php?car_id=<?= $car['car_id'] ?>" class="btn btn-primary">View Details</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p>No cars found matching your criteria.</p>
    <?php endif; ?>
  </div>
</div>
<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>
