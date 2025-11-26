<?php
session_start();
require_once __DIR__ . '/includes/db.php';

// Fetch New Arrivals
$new_arrivals = $conn->query("
    SELECT c.car_id, m.name AS maker, mo.name AS model, t.name AS type,
           c.year, c.price, co.name AS country
    FROM cars c
    LEFT JOIN makers m ON c.maker_id = m.maker_id
    LEFT JOIN models mo ON c.model_id = mo.model_id
    LEFT JOIN types t ON c.type_id = t.type_id
    LEFT JOIN countries co ON c.country_id = co.country_id
    WHERE c.status = 'new'
    ORDER BY c.car_id DESC
");

// Fetch Discounted Cars
$discounted = $conn->query("
    SELECT c.car_id, m.name AS maker, mo.name AS model, t.name AS type,
           c.year, c.price, co.name AS country
    FROM cars c
    LEFT JOIN makers m ON c.maker_id = m.maker_id
    LEFT JOIN models mo ON c.model_id = mo.model_id
    LEFT JOIN types t ON c.type_id = t.type_id
    LEFT JOIN countries co ON c.country_id = co.country_id
    WHERE c.status = 'discounted'
    ORDER BY c.car_id DESC
");

// Fetch Available Cars
$available = $conn->query("
    SELECT c.car_id, m.name AS maker, mo.name AS model, t.name AS type,
           c.year, c.price, co.name AS country
    FROM cars c
    LEFT JOIN makers m ON c.maker_id = m.maker_id
    LEFT JOIN models mo ON c.model_id = mo.model_id
    LEFT JOIN types t ON c.type_id = t.type_id
    LEFT JOIN countries co ON c.country_id = co.country_id
    WHERE c.status = 'available'
    ORDER BY c.car_id DESC
");

// Fetch Sold Cars
$sold = $conn->query("
    SELECT c.car_id, m.name AS maker, mo.name AS model, t.name AS type,
           c.year, c.price, co.name AS country
    FROM cars c
    LEFT JOIN makers m ON c.maker_id = m.maker_id
    LEFT JOIN models mo ON c.model_id = mo.model_id
    LEFT JOIN types t ON c.type_id = t.type_id
    LEFT JOIN countries co ON c.country_id = co.country_id
    WHERE c.status = 'sold'
    ORDER BY c.car_id DESC
");

// Function to count cars in a result
function countCars($result) {
    return $result->num_rows;
}

// Function to render cars with limit
function renderCars($cars, $conn, $limit = null) {
    $count = 0;
    while($car = $cars->fetch_assoc()):
        $count++;
        // If limit is set and we've reached the limit, add hidden class
        $hidden_class = ($limit !== null && $count > $limit) ? 'car-hidden' : '';
        
        $stmtImg = $conn->prepare("SELECT filename FROM car_images WHERE car_id=? ORDER BY is_primary DESC, image_id ASC LIMIT 1");
        $stmtImg->bind_param("i", $car['car_id']);
        $stmtImg->execute();
        $imgRes = $stmtImg->get_result();
        $imgRow = $imgRes->fetch_assoc();
        $img_path = $imgRow ? 'uploads/cars/' . $imgRow['filename'] : 'img/no-image.png';
?>
        <div class="col-xxl-2 col-xl-2 col-lg-3 col-md-4 col-sm-6 col-6 mb-3 car-card <?php echo $hidden_class; ?>">
            <div class="card car-card-item shadow-sm h-100">
                <div class="car-image-container">
                    <img src="<?= htmlspecialchars($img_path) ?>" 
                         class="card-img-top car-image" 
                         alt="<?= htmlspecialchars($car['maker'] . ' ' . $car['model']) ?>">
                </div>
                <div class="card-body p-2">
                    <h6 class="card-title car-title mb-1">
                        <?= htmlspecialchars($car['maker'] . ' ' . $car['model']) ?>
                    </h6>
                    <div class="car-details mb-2">
                        <div class="car-detail-item">
                            <i class="fas fa-calendar-alt me-1"></i>
                            <small><?= htmlspecialchars($car['year']) ?></small>
                        </div>
                        <div class="car-detail-item">
                            <i class="fas fa-tag me-1"></i>
                            <small class="car-price">$<?= number_format($car['price'], 0) ?></small>
                        </div>
                    </div>
                    <a href="car_detail.php?car_id=<?= $car['car_id'] ?>" 
                       class="btn btn-primary btn-view w-100 py-1">
                       <i class="fas fa-eye me-1"></i>View
                    </a>
                </div>
            </div>
        </div>
<?php
    endwhile;
    return $count;
}

// Get counts for each section
$new_count = countCars($new_arrivals);
$discounted_count = countCars($discounted);
$available_count = countCars($available);
$sold_count = countCars($sold);

// Reset pointers for rendering
$new_arrivals->data_seek(0);
$discounted->data_seek(0);
$available->data_seek(0);
$sold->data_seek(0);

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
    
    <style>
:root {
    --primary: #D81324;
    --secondary: #0B2154;
    --light: #F2F2F2;
    --dark: #111111;
    --success: #28a745;
    --danger: #dc3545;
    --radius: 10px;
    --shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    --transition: all 0.3s ease;
}

body {
    font-family: 'Ubuntu', sans-serif;
    background-color: var(--light);
    color: var(--dark);
}

.page-header {
            background: linear-gradient(rgba(23, 23, 24, 0.3), rgba(11, 33, 84, 0.8)), url('img/hero_background.jpeg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 150px 0 100px;
        }
        .page-header h1{
            color: white;
         }


/* Section headers */
.section-header {
    text-align: left;
    border-left: 5px solid var(--primary);
    padding-left: 1rem;
    margin-bottom: 2rem;
}
.section-header h2 {
    font-family: 'Barlow', sans-serif;
    font-weight: 700;
    color: var(--secondary);
    font-size: 1.8rem;
}
/* ===============================
   Section Spacing & Separator Style
   =============================== */
.section-spacer {
  margin-bottom: 80px;              /* space between sections */
  padding: 40px 30px;              /* inner spacing */
  background: #dad6d6ff;                /* clean white background */
  border-radius: 12px;             /* smooth rounded corners */
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05); /* soft shadow */
  transition: all 0.3s ease;
}

/* subtle hover elevation for interactivity */
.section-spacer:hover {
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
  transform: translateY(-2px);
}

/* section headers styling */
.section-header h2 {
  margin-bottom: 25px;
  font-weight: 600;
  color: var(--secondary);
  border-left: 4px solid var(--primary);
  padding-left: 12px;
}

/* optional subtle gradient line between sections */
.section-spacer:not(:last-child)::after {
  content: "";
  display: block;
  height: 1px;
  margin-top: 60px;
  background: linear-gradient(to right, transparent, rgba(0, 0, 0, 0.1), transparent);
}



/* Car cards */
.car-card-item {
    background: #fff;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    border: 1px solid #eee;
    transition: var(--transition);
}
.car-card-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.1);
}
.car-image-container {
    position: relative;
    overflow: hidden;
}
.car-image {
    height: 160px;
    width: 100%;
    object-fit: cover;
    transition: var(--transition);
}
.car-card-item:hover .car-image {
    transform: scale(1.05);
}

.card-body {
    padding: 0.75rem;
}
.car-title {
    font-family: 'Barlow', sans-serif;
    font-weight: 600;
    color: var(--secondary);
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}
.car-details {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.8rem;
    color: #555;
    margin-bottom: 0.6rem;
}
.car-price {
    color: var(--primary);
    font-weight: 700;
}

/* Buttons */
.btn {
    font-weight: 500;
    text-transform: uppercase;
    transition: .5s;
}

.btn.btn-primary,
.btn.btn-secondary {
    color: #FFFFFF;
}

.btn-square {
    width: 38px;
    height: 38px;
}

.btn-sm-square {
    width: 32px;
    height: 32px;
}

.btn-lg-square {
    width: 48px;
    height: 48px;
}

.btn-square,
.btn-sm-square,
.btn-lg-square {
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: normal;
    border-radius: 2px;
}


/* "More Options" buttons */
/* "More Options" buttons - minimal and elegant */
.toggle-btn {
    background: none;
    border: none;
    color: var(--secondary);
    font-weight: 500;
    font-size: 1.3rem;
    letter-spacing: 0.3px;
    text-transform: none;
    padding: 6px 16px;
    transition: var(--transition);
    cursor: pointer;
}

.toggle-btn:hover {
    color: var(--primary);
    text-decoration: underline;
    transform: none;
}

/* Responsive layout */
@media (max-width: 1200px) {
    .car-image { height: 140px; }
}
@media (max-width: 992px) {
    .car-image { height: 130px; }
    .section-header h2 { font-size: 1.5rem; }
}
@media (max-width: 768px) {
    .car-image { height: 120px; }
    .section-header h2 { font-size: 1.3rem; }
}
@media (max-width: 576px) {
    .car-image { height: 110px; }
    .section-header h2 { font-size: 1.2rem; }
}

/* Animation for cards */
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}
.car-card { animation: fadeInUp 0.4s ease forwards; }

.car-hidden {
    display: none !important;
}
</style>
</head>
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
            <a href="index.php" class="nav-item nav-link ">Home</a>
            
            <a href="vehicles.php" class="nav-item nav-link active">Vehicles</a>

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


   <div class="page-header text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Our Vehicles</h1>
        <p class="lead">Explore our wide range of cars to find the one that perfectly fits your style and needs.</p>
    </div>
</div>

  

<div class="container my-4 py-3">

    <!-- New Arrivals Section -->
    <div class="section-spacer">
        <div class="section-header">
            <h2>🚗 New Arrivals</h2>
        </div>
        <div class="row car-section" id="section-new">
            <?php renderCars($new_arrivals, $conn, 12); ?>
        </div>
        <?php if ($new_count > 12): ?>
        <div class="text-center">
            <button class="btn btn-primary py-3 px-5 animated slideInDown" data-target="section-new">More Options ⬇</button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Discounted Cars Section -->
    <div class="section-spacer">
        <div class="section-header">
            <h2>💲 Discounted Cars</h2>
        </div>
        <div class="row car-section" id="section-discounted">
            <?php renderCars($discounted, $conn, 12); ?>
        </div>
        <?php if ($discounted_count > 12): ?>
        <div class="text-center">
            <button class="btn toggle-btn" data-target="section-discounted">More Options ⬇</button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Available Cars Section -->
    <div class="section-spacer">
        <div class="section-header">
            <h2>✅ Available Cars</h2>
        </div>
        <div class="row car-section" id="section-available">
            <?php renderCars($available, $conn, 12); ?>
        </div>
        <?php if ($available_count > 12): ?>
        <div class="text-center">
            <button class="btn toggle-btn" data-target="section-available">More Options ⬇</button>
        </div>
        <?php endif; ?>
    </div>

    <!-- Sold Cars Section -->
    <div class="section-spacer">
        <div class="section-header">
            <h2>❌ Sold Cars</h2>
        </div>
        <div class="row car-section" id="section-sold">
            <?php renderCars($sold, $conn, 12); ?>
        </div>
        <?php if ($sold_count > 12): ?>
        <div class="text-center">
            <button class="btn toggle-btn" data-target="section-sold">More Options ⬇</button>
        </div>
        <?php endif; ?>
    </div>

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


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const toggleButtons = document.querySelectorAll('.toggle-btn');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const section = document.getElementById(targetId);
            const hiddenCards = section.querySelectorAll('.car-hidden');
            const isExpanded = this.getAttribute('data-expanded') === 'true';
            
            if (!isExpanded) {
                // Show all hidden cards
                hiddenCards.forEach(card => {
                    card.classList.remove('car-hidden');
                });
                this.innerHTML = 'Show Less ▲';
                this.setAttribute('data-expanded', 'true');
            } else {
                // Hide cards beyond first 12
                const allCards = section.querySelectorAll('.car-card');
                allCards.forEach((card, index) => {
                    if (index >= 12) {
                        card.classList.add('car-hidden');
                    }
                });
                this.innerHTML = 'More Options ⬇';
                this.setAttribute('data-expanded', 'false');
                
                // Scroll to section top
                section.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
</script>
</body>
</html>