<?php
require_once __DIR__ . '/includes/db.php';

if (basename($_SERVER['PHP_SELF']) === 'index.php' && isset($_GET['maker'])) {
    include 'search_result.php';
    exit;
}


// Fetch makers with car count
$makersQuery = $conn->query("
    SELECT m.maker_id, m.name, COUNT(c.car_id) AS total
    FROM makers m
    LEFT JOIN cars c ON m.maker_id = c.maker_id
    GROUP BY m.maker_id
");

// Fetch types with car count
$typesQuery = $conn->query("
    SELECT t.type_id, t.name, COUNT(c.car_id) AS total
    FROM types t
    LEFT JOIN cars c ON t.type_id = c.type_id
    GROUP BY t.type_id
");

// Fetch models
$modelsQuery = $conn->query("SELECT model_id, name FROM models ORDER BY name ASC");

// Fetch countries
$countriesQuery = $conn->query("SELECT country_id, name FROM countries ORDER BY name ASC");
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Adami Motors</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@600;700&family=Ubuntu:wght@400;500&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    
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
            <a href="index.php" class="nav-item nav-link active">Home</a>
            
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

    <!-- Carousel Start -->
    <div class="container-fluid p-0 mb-5">
        <div id="header-carousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="w-100" src="img/pexels-vargaphotography-20412127.jpg" alt="Image">
                    <div class="carousel-caption d-flex align-items-center">
                        <div class="container">
                            <div class="row align-items-center justify-content-center justify-content-lg-start">
                                <div class="col-10 col-lg-7 text-center text-lg-start">
                                    <h6 class="text-white text-uppercase mb-3 animated slideInDown">Cars, Care, and Customization</h6>
                                    <h1 class="display-3 text-white mb-4 pb-3 animated slideInDown">Complete Automotive Sales & Services</h1>
                                    <a href="vehicles.php" class="btn btn-primary py-3 px-5 animated slideInDown">Learn More<i class="fa fa-arrow-right ms-3"></i></a>
                                </div>
                                <div class="col-lg-5 d-none d-lg-flex animated zoomIn">
                                    <img class="img-fluid" src="img/carousel-1.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="w-100" src="img/carsol.jpg" alt="Image">
                    <div class="carousel-caption d-flex align-items-center">
                        <div class="container">
                            <div class="row align-items-center justify-content-center justify-content-lg-start">
                                <div class="col-10 col-lg-7 text-center text-lg-start">
                                    <h6 class="text-white text-uppercase mb-3 animated slideInDown">Buy & Sell Cars </h6>
                                    <h1 class="display-3 text-white mb-4 pb-3 animated slideInDown">All-in-One Vehicle Hub</h1>
                                    <a href="" class="btn btn-primary py-3 px-5 animated slideInDown">Learn More<i class="fa fa-arrow-right ms-3"></i></a>
                                </div>
                                <div class="col-lg-5 d-none d-lg-flex animated zoomIn">
                                    <img class="img-fluid" src="img/carousel-2.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#header-carousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#header-carousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <!-- Carousel End -->



  <!-- Responsive Search Form -->
<div class="container-xxl py-5">
  <div class="container">
    <section class="car-search">
      <form action="./search_results.php" method="GET" class="search-form">

        <!-- Main Fields -->
        <div class="form-row">
          <select name="maker">
            <option value="">Select Maker</option>
            <?php
            $makersQuery->data_seek(0);
            while($maker = $makersQuery->fetch_assoc()):
            ?>
              <option value="<?php echo $maker['maker_id']; ?>">
                <?php echo htmlspecialchars($maker['name']); ?>
              </option>
            <?php endwhile; ?>
          </select>

          <select name="model">
            <option value="">Select Model</option>
            <?php
            $modelsQuery->data_seek(0);
            while($model = $modelsQuery->fetch_assoc()):
            ?>
              <option value="<?php echo $model['model_id']; ?>">
                <?php echo htmlspecialchars($model['name']); ?>
              </option>
            <?php endwhile; ?>
          </select>

          <select name="type">
            <option value="">Select Type</option>
            <?php
            $typesQuery->data_seek(0);
            while($type = $typesQuery->fetch_assoc()):
            ?>
              <option value="<?php echo $type['type_id']; ?>">
                <?php echo htmlspecialchars($type['name']); ?>
              </option>
            <?php endwhile; ?>
          </select>

          <select name="min_year">
            <option value="">Min Year</option>
            <?php for($y=2004;$y<=2045;$y++): ?>
              <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
            <?php endfor; ?>
          </select>

          <select name="max_year">
            <option value="">Max Year</option>
            <?php for($y=2004;$y<=2045;$y++): ?>
              <option value="<?php echo $y; ?>"><?php echo $y; ?></option>
            <?php endfor; ?>
          </select>
        </div>

        <div class="form-row">
          <select name="min_price">
            <option value="">Min Price</option>
            <?php for($p=5000;$p<=100000;$p+=5000): ?>
              <option value="<?php echo $p; ?>"><?php echo $p; ?></option>
            <?php endfor; ?>
          </select>

          <select name="max_price">
            <option value="">Max Price</option>
            <?php for($p=5000;$p<=100000;$p+=5000): ?>
              <option value="<?php echo $p; ?>"><?php echo $p; ?></option>
            <?php endfor; ?>
          </select>

          <select name="engine">
            <option value="">Select Engine</option>
            <option value="1.0L">1.0L</option>
            <option value="2.0L">2.0L</option>
          </select>

          <select name="transmission">
            <option value="">Select Transmission</option>
            <option value="Manual">Manual</option>
            <option value="Automatic">Automatic</option>
          </select>
        </div>

        <div class="form-row">
          <select name="fuel_type">
            <option value="">Select Fuel Type</option>
            <option value="Petrol">Petrol</option>
            <option value="Diesel">Diesel</option>
          </select>

          <select name="color">
            <option value="">Select Color</option>
            <option value="Red">Red</option>
            <option value="Black">Black</option>
          </select>

          <select name="country">
            <option value="">Select Country</option>
            <?php
            $countriesQuery->data_seek(0);
            while($country = $countriesQuery->fetch_assoc()):
            ?>
              <option value="<?php echo $country['country_id']; ?>">
                <?php echo htmlspecialchars($country['name']); ?>
              </option>
            <?php endwhile; ?>
          </select>

          <select name="steering">
            <option value="">Select Steering</option>
            <option value="Left">Left</option>
            <option value="Right">Right</option>
          </select>
        </div>

        <!-- Buttons -->
        <div class="form-row">
          <button type="submit" class="search-btn">Search</button>
          <button type="reset" class="search-btn reset-btn">Reset</button>
          <button type="button" class="search-btn" onclick="document.getElementById('more-options').classList.toggle('d-none')">
            More Options
          </button>
        </div>

        <!-- More Options Section -->
        <div id="more-options" class="d-none mt-3" style="background:#fff; padding:15px; border-radius:8px; color:#000;">
          
          <!-- Safety & Security -->
          <h6>Safety & Security</h6>
          <div class="row">
            <div class="col-md-4"><input type="checkbox" name="features[]" value="ABS"> ABS</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Side Airbag"> Side Airbag</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="SRS"> SRS</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Central Locking"> Central Locking</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Keyless Entry"> Keyless Entry</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Grill Guard"> Grill Guard</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="ESC"> ESC</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Back Camera"> Back Camera</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Rear View Camera"> Rear View Camera</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="360 Camera"> 360° Camera</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Parking Pack"> Parking Pack</div>
          </div>

          <!-- Infotainment & Electronics -->
          <h6 class="mt-3">Infotainment & Electronics</h6>
          <div class="row">
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Navigation"> Navigation</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="CD Player"> CD Player</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Radio"> Radio</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="AM/FM Radio"> AM/FM Radio</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="TV"> TV</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="DVD"> DVD</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="CD Charger"> CD Charger</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Smart Devices"> Smart Devices</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Laptop Internet"> Laptop Internet</div>
          </div>

          <!-- Interior Comfort & Convenience -->
          <h6 class="mt-3">Interior Comfort & Convenience</h6>
          <div class="row">
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Power Seat"> Power Seat</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Power Window"> Power Window</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Power Steering"> Power Steering</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Power Mirror"> Power Mirror</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="AC"> Air Conditioning</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Leather Seats"> Leather Seats</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Sun Roof"> Sun Roof</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Push Start"> Push Start</div>
          </div>

          <!-- Exterior & Styling -->
          <h6 class="mt-3">Exterior & Styling</h6>
          <div class="row">
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Alloy Wheels"> Alloy Wheels</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Fog Lights"> Fog Lights</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Rear Spoiler"> Rear Spoiler</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Front Lip Spoiler"> Front Lip Spoiler</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Body Kit"> Body Kit</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Roof Rack"> Roof Rack</div>
          </div>

          <!-- Drivetrain & Performance -->
          <h6 class="mt-3">Drivetrain & Performance</h6>
          <div class="row">
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Turbo"> Turbo</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="2WD"> 2WD</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="4WD"> 4WD</div>
          </div>

          <!-- Miscellaneous -->
          <h6 class="mt-3">Miscellaneous</h6>
          <div class="row">
            <div class="col-md-4"><input type="checkbox" name="features[]" value="One Owner"> One Owner</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Non-Smoker"> Non-Smoker</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Back Tire"> Back Tire</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Side Skirts"> Side Skirts</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Jack"> Jack</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Spare Tire"> Spare Tire</div>
            <div class="col-md-4"><input type="checkbox" name="features[]" value="Wheel Spanner"> Wheel Spanner</div>
          </div>

        </div>

      </form>
    </section>
  </div>
</div>>




    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 pt-4" style="min-height: 400px;">
                    <div class="position-relative h-100 wow fadeIn" data-wow-delay="0.1s">
                        <img class="position-absolute img-fluid w-100 h-100" src="img/ab.jpg" style="object-fit: cover;" alt="">
                        <div class="position-absolute top-0 end-0 mt-n4 me-n4 py-4 px-5" style="background: rgba(0, 0, 0, .08);">
                            <h1 class="display-4 text-white mb-0">15 <span class="fs-4">Years</span></h1>
                            <h4 class="text-white">Experience</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h6 class="text-primary text-uppercase"> About Us </h6>
                    <h1 class="mb-4"><span class="text-primary">Adami Motors</span> Is The Best Place For Your Auto Purchase</h1>
                    <p class="mb-4">At Adami, we go beyond car buying and selling. Whether you’re looking to purchase your dream car, sell your vehicle, or enhance it with custom modifications, we’ve got you covered.</p>
                    <div class="row g-4 mb-3 pb-3">
                        <div class="col-12 wow fadeIn" data-wow-delay="0.1s">
                            <div class="d-flex">
                                <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width: 45px; height: 45px;">
                                    <span class="fw-bold text-secondary">01</span>
                                </div>
                                <div class="ps-3">
                                    <h6>Vehicle Sales & Procurement</h6>
                                    <span>Buy, sell, or source high-quality cars, including specialized Thai vehicles.</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeIn" data-wow-delay="0.3s">
                            <div class="d-flex">
                                <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width: 45px; height: 45px;">
                                    <span class="fw-bold text-secondary">02</span>
                                </div>
                                <div class="ps-3">
                                    <h6>Custom Modifications</h6>
                                    <span>Upgrade your ride with performance and aesthetic enhancements.</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                            <div class="d-flex">
                                <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width: 45px; height: 45px;">
                                    <span class="fw-bold text-secondary">03</span>
                                </div>
                                <div class="ps-3">
                                    <h6>Accessories Installation</h6>
                                    <span>From essential add-ons to premium upgrades, we install it all.</span>
                                </div>
                            </div>
                        </div>
                         <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                            <div class="d-flex">
                                <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width: 45px; height: 45px;">
                                    <span class="fw-bold text-secondary">04</span>
                                </div>
                                <div class="ps-3">
                                    <h6>Maintenance & Repairs</h6>
                                    <span>Expert electrical and mechanical services to keep your vehicle running smoothly.</span>
                                </div>
                            </div>
                        </div>
                         <div class="col-12 wow fadeIn" data-wow-delay="0.5s">
                            <div class="d-flex">
                                <div class="bg-light d-flex flex-shrink-0 align-items-center justify-content-center mt-1" style="width: 45px; height: 45px;">
                                    <span class="fw-bold text-secondary">05</span>
                                </div>
                                <div class="ps-3">
                                    <h6>Customer Care & Swift Delivery</h6>
                                    <span>Dedicated support and on-time delivery, ensuring a hassle-free experience.</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <a href="about.php" class="btn btn-primary py-3 px-5">Read More<i class="fa fa-arrow-right ms-3"></i></a>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->


     <!-- Facts -->
        <div class="fact">
            <!-- Fact content here -->
    <div class="container-fluid fact bg-dark my-5 py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.1s">
                    <i class="fa fa-check fa-2x text-white mb-3"></i>
                    <h2 class="text-white mb-2" data-toggle="counter-up">1000</h2>
                    <p class="text-white mb-0">Cars Sold</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.3s">
                    <i class="fa fa-users-cog fa-2x text-white mb-3"></i>
                    <h2 class="text-white mb-2" data-toggle="counter-up">300</h2>
                    <p class="text-white mb-0">Cars Modified</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.5s">
                    <i class="fa fa-users fa-2x text-white mb-3"></i>
                    <h2 class="text-white mb-2" data-toggle="counter-up">700</h2>
                    <p class="text-white mb-0">Satisfied Clients</p>
                </div>
                <div class="col-md-6 col-lg-3 text-center wow fadeIn" data-wow-delay="0.7s">
                    <i class="fa fa-car fa-2x text-white mb-3"></i>
                    <h2 class="text-white mb-2" data-toggle="counter-up">15</h2>
                    <p class="text-white mb-0">Years of Experience</p>
                </div>
            </div>
        </div>
    </div>
        </div>

        <!-- Services -->
        <div class="service">
            <!-- Service content here -->
               <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="d-flex py-5 px-4">
                        <i class="fa fa-certificate fa-3x text-primary flex-shrink-0"></i>
                        <div class="ps-4">
                            <h5 class="mb-3">Quality Servicing</h5>
                            <p>We deliver reliable, trusted car servicing with attention to detail.</p>
                            <a class="text-secondary border-bottom" href="">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="d-flex bg-light py-5 px-4">
                        <i class="fa fa-users-cog fa-3x text-primary flex-shrink-0"></i>
                        <div class="ps-4">
                            <h5 class="mb-3">Expert Workers</h5>
                            <p>Our skilled professionals ensure every vehicle gets the care it deserves.</p>
                            <a class="text-secondary border-bottom" href="">Read More</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="d-flex py-5 px-4">
                        <i class="fa fa-tools fa-3x text-primary flex-shrink-0"></i>
                        <div class="ps-4">
                            <h5 class="mb-3">Modern Equipment</h5>
                            <p>We use advanced tools and technology for precise automotive solutions daily.</p>
                            <a class="text-secondary border-bottom" href="">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>

        <!-- Image carousel -->
        <div class="carousel-section">
            <!-- Carousel content here -->
             <div class="carousel-section py-5 wow fadeInUp" data-wow-delay="0.1s">
    <div class="container">
        <div class="text-center">
            <h6 class="text-primary text-uppercase">Top Brands</h6>
            <h1 class="mb-5">Our Car Collection</h1>
        </div>
        <div class="owl-carousel image-carousel position-relative">
            
            <div class="image-item text-center">
                <img class="img-fluid rounded shadow" src="img/audi.jpg" alt="Audi">
                <h5 class="mt-3">Audi</h5>
                <p class="small text-muted">
                    Audi is known for its luxury, comfort, and cutting-edge technology.  
                    With German precision, these cars deliver both performance and style.  
                    Perfect for those who seek elegance with speed.
                </p>
            </div>

            <div class="image-item text-center">
                <img class="img-fluid rounded shadow" src="img/bmw (2).jpg" alt="BMW">
                <h5 class="mt-3">BMW</h5>
                <p class="small text-muted">
                    BMW represents the ultimate driving experience.  
                    Blending luxury with innovation, it delivers unmatched road performance.  
                    A true icon of German engineering excellence.
                </p>
            </div>

            <div class="image-item text-center">
                <img class="img-fluid rounded shadow" src="img/merce.jpg" alt="Mercedes-Benz">
                <h5 class="mt-3">Mercedes-Benz</h5>
                <p class="small text-muted">
                    Mercedes redefines luxury with every model.  
                    Known for prestige, safety, and timeless elegance.  
                    A symbol of class and comfort worldwide.
                </p>
            </div>

            <div class="image-item text-center">
                <img class="img-fluid rounded shadow" src="img/toyota.jpg" alt="Toyota">
                <h5 class="mt-3">Toyota</h5>
                <p class="small text-muted">
                    Toyota builds cars that are reliable and affordable.  
                    Trusted by families and businesses worldwide.  
                    Designed for durability and long-lasting journeys.
                </p>
            </div>

            <div class="image-item text-center">
                <img class="img-fluid rounded shadow" src="img/honda.jpg" alt="Honda">
                <h5 class="mt-3">Honda</h5>
                <p class="small text-muted">
                    Honda cars blend efficiency with smart design.  
                    Affordable yet innovative for everyday use.  
                    A global favorite trusted for generations.
                </p>
            </div>

            <div class="image-item text-center">
                <img class="img-fluid rounded shadow" src="img/tesla.jpg" alt="Tesla">
                <h5 class="mt-3">Tesla</h5>
                <p class="small text-muted">
                    Tesla leads the world in electric vehicles.  
                    Futuristic design with cutting-edge autopilot.  
                    Driving sustainable innovation into the future.
                </p>
            </div>

            <div class="image-item text-center">
                <img class="img-fluid rounded shadow" src="img/chev.jpg" alt="Ford">
                <h5 class="mt-3">Ford</h5>
                <p class="small text-muted">
                    Ford stands for strength and dependability.  
                    From muscle cars to heavy-duty trucks.  
                    Over a century of automotive innovation.
                </p>
            </div>

            <div class="image-item text-center">
                <img class="img-fluid rounded shadow" src="img/chevrolet.jpg" alt="Chevrolet">
                <h5 class="mt-3">Chevrolet</h5>
                <p class="small text-muted">
                    Chevrolet blends bold design with power.  
                    Known for stylish SUVs and iconic muscle cars.  
                    A trusted choice for drivers everywhere.
                </p>
            </div>

        </div>
    </div>
</div>
        </div>
   <!-- Testimonial -->
        <div class="testimonial">
            <!-- Testimonial content here -->
              <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container">
            <div class="text-center">
                <h6 class="text-primary text-uppercase">Customer Review</h6>
                <h1 class="mb-5">Our Clients Say!</h1>
            </div>
            <div class="owl-carousel testimonial-carousel position-relative">
                <div class="testimonial-item text-center">
                    <img class="bg-light rounded-circle p-2 mx-auto mb-3" src="img/testimonial-4.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">Anna Rodriguez</h5>
                    <p>Marketing Consultan</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">“I ordered accessories installation and customization for my sedan. The modifications were top quality, perfectly done, and delivered faster than promised. Professional team with great expertise.”</p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="bg-light rounded-circle p-2 mx-auto mb-3" src="img/testimonial-2.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">Michael Tan</h5>
                    <p>Financial Analyst</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">"I purchased a Toyota through this website. The process was transparent, smooth, and quick. Excellent customer support and timely delivery made the entire experience truly stress-free.”</p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="bg-light rounded-circle p-2 mx-auto mb-3" src="img/testimonial-3.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">Hiroshi Nakamura</h5>
                    <p>Entrepreneur</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">“I sourced a rare Thai vehicle through them. Communication was clear, delivery was swift, and the car arrived in perfect condition. I’ll definitely use their services again.”</p>
                    </div>
                </div>
                <div class="testimonial-item text-center">
                    <img class="bg-light rounded-circle p-2 mx-auto mb-3" src="img/testimonial-4.jpg" style="width: 80px; height: 80px;">
                    <h5 class="mb-0">Emily Johnson</h5>
                    <p>Architect</p>
                    <div class="testimonial-text bg-light text-center p-4">
                    <p class="mb-0">“My car required mechanical and electrical repairs. Their technicians were knowledgeable, efficient, and detail-oriented. I’m impressed with the reliability and precision of their automotive services.”</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </main>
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

<!-- Carousel Init -->
<script>
$(document).ready(function(){
  $(".image-carousel").owlCarousel({
      loop:true,
      margin:15,
      autoplay:true,
      autoplayTimeout:2500,
      autoplayHoverPause:true,
      responsive:{
          0:{ items:1 },
          576:{ items:2 },
          768:{ items:3 },
          992:{ items:4 }
      }
  });
});
</script>
</body>

</html>