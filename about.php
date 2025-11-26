<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>CarServ - Car Repair HTML Template</title>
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
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
          box-sizing: border-box;
          margin: 0;
          padding: 0;
        }

        html, body {
          height: auto !important;
          min-height: 100%;
          margin: 0 !important;
          padding: 0 !important;
          overflow-x: hidden;
          background: #fff;
        }
        body {
          position: relative;
          overflow-y: auto;
        }
        footer {
          position: relative;
          bottom: 0;
        }

        /********** Template CSS **********/
        :root {
            --primary: #D81324;
            --secondary: #0B2154;
            --light: #F2F2F2;
            --dark: #111111;
            --success: #28a745;
            --danger: #D81324;
        }

        .fw-medium {
            font-weight: 600 !important;
        }

        .back-to-top {
            position: fixed;
            display: none;
            right: 45px;
            bottom: 45px;
            z-index: 99;
        }

        /*** Spinner ***/
        #spinner {
            opacity: 0;
            visibility: hidden;
            transition: opacity .5s ease-out, visibility 0s linear .5s;
            z-index: 99999;
        }

        #spinner.show {
            transition: opacity .5s ease-out, visibility 0s linear 0s;
            visibility: visible;
            opacity: 1;
        }

        /*** Button ***/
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

        /* Custom Styles for About Page */
        .section-title {
            position: relative;
            display: inline-block;
            text-transform: uppercase;
            color: var(--secondary);
        }

        .section-title::before {
            position: absolute;
            content: "";
            width: 50px;
            height: 2px;
            top: 50%;
            left: -60px;
            margin-top: -1px;
            background: var(--primary);
        }

        .section-title::after {
            position: absolute;
            content: "";
            width: 50px;
            height: 2px;
            top: 50%;
            right: -60px;
            margin-top: -1px;
            background: var(--primary);
        }

        .team-member {
            transition: transform 0.3s;
        }

        .team-member:hover {
            transform: translateY(-10px);
        }

        .founder-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }

        .founder-card:hover {
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .founder-img {
            height: 300px;
            object-fit: cover;
        }

        .staff-img {
            height: 200px;
            object-fit: cover;
        }

        .mission-section {
            background: linear-gradient(rgba(11, 33, 84, 0.3), rgba(11, 33, 84, 0.9)), url('img/photo.jpeg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }

        .service-card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }

        .service-icon {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--primary);
            color: white;
            font-size: 2rem;
            margin: 0 auto 20px;
        }

        .page-header {
            background: linear-gradient(rgba(11, 33, 84, 0.3), rgba(11, 33, 84, 0.8)), url('img/about1.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 150px 0 100px;
        }
        .page-header h1{
            color: white;
         }

        .nav-pills .nav-link.active {
            background-color: var(--primary);
            color: white;
        }

        .nav-pills .nav-link {
            color: var(--secondary);
            font-weight: 600;
        }

        .tab-content {
            padding: 30px 0;
        }
    </style>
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
                
                <a href="about.php" class="nav-item nav-link  active">About</a>
            </div>
            <img src="img/log.png" alt="">
        </div>
</nav>
    <!-- Navbar End -->


   

<!-- Page Header -->
    <div class="page-header text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">About Us</h1>
            <p class="lead">Connecting Thailand with the world through quality vehicles</p>
        </div>
    </div>

    <!-- About Content -->
    <div class="container py-5">
        <!-- Mission Statement -->
        <div class="row mb-5">
            <div class="col-lg-10 mx-auto text-center">
                <h2 class="section-title mb-4">Our Mission</h2>
                <p class="lead mb-4">Our mission is to connect Thailand with the world by delivering high-quality Used/New vehicles. We are committed to building lasting partnerships, ensuring seamless global trade, and representing the excellence of Thai vehicles with integrity, efficiency, and trust.</p>
            </div>
        </div>

        <!-- Founders Section -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Co-founders</h2>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="founder-card h-100">
                    <div class="row g-0 h-100">
                        <div class="col-md-5">
                            <img src="img/firdous.jpeg" class="founder-img w-100" alt="Aditsorn Gulikhandan">
                        </div>
                        <div class="col-md-7 d-flex align-items-center">
                            <div class="card-body p-4">
                                <h4 class="card-title">Aditsorn Gulikhandan Firdous khan</h4>
                                <p class="text-muted mb-3">Co-founder (Legal, Business Development)</p>
                                <p class="card-text">"Our vision is to create a global network where quality Thai vehicles reach customers worldwide. We believe in transparency, trust, and delivering beyond expectations."</p>
                                <div class="social-icons mt-3">
                                    <a href="#" class="btn btn-sm btn-square btn-primary mx-1"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="btn btn-sm btn-square btn-primary mx-1"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="founder-card h-100">
                    <div class="row g-0 h-100">
                        <div class="col-md-5">
                            <img src="img/hamza.jpeg" class="founder-img w-100" alt="Hamza Mohammad Yoshioka">
                        </div>
                        <div class="col-md-7 d-flex align-items-center">
                            <div class="card-body p-4">
                                <h4 class="card-title">Hamza Mohammad Yoshioka</h4>
                                <p class="text-muted mb-3">Co-founder (Marketing, Sales, Shipping )</p>
                                <p class="card-text">"Efficiency and customer satisfaction are at the core of our operations. We've built processes that ensure every transaction is smooth and every client is happy."</p>
                                <div class="social-icons mt-3">
                                    <a href="#" class="btn btn-sm btn-square btn-primary mx-1"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="btn btn-sm btn-square btn-primary mx-1"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="founder-card h-100">
                    <div class="row g-0 h-100">
                        <div class="col-md-5">
                            <img src="img/Rameez.jpeg" class="founder-img w-100" alt="Rameez Zubair">
                        </div>
                        <div class="col-md-7 d-flex align-items-center">
                            <div class="card-body p-4">
                                <h4 class="card-title">Rameez Zubair</h4>
                                <p class="text-muted mb-3">Co-founder (Operations, Sales, Modifications)</p>
                                <p class="card-text">"Technology drives our business forward. We leverage cutting-edge solutions to streamline operations and enhance the customer experience at every touchpoint."</p>
                                <div class="social-icons mt-3">
                                    <a href="#" class="btn btn-sm btn-square btn-primary mx-1"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="btn btn-sm btn-square btn-primary mx-1"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-4">
                <div class="founder-card h-100">
                    <div class="row g-0 h-100">
                        <div class="col-md-5">
                            <img src="img/Nadeem.jpeg" class="founder-img w-100" alt="Behlum Mohammad Nadeem">
                        </div>
                        <div class="col-md-7 d-flex align-items-center">
                            <div class="card-body p-4">
                                <h4 class="card-title">Behlum Mohammad Nadeem</h4>
                                <p class="text-muted mb-3">Co-founder (Marketing, Operations, Sales)</p>
                                <p class="card-text">"Financial integrity is the foundation of our business. We ensure transparent transactions and sustainable growth while delivering value to our customers and partners."</p>
                                <div class="social-icons mt-3">
                                    <a href="#" class="btn btn-sm btn-square btn-primary mx-1"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="btn btn-sm btn-square btn-primary mx-1"><i class="fab fa-twitter"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Staff Section -->
        <div class="row mb-5">
            <div class="col-12 text-center mb-5">
                <h2 class="section-title">Our Staff</h2>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card team-member border-0 text-center h-100">
                    <!-- <img src="img/Shoaib.jpeg" alt="Shoaib Khokhar"> -->
                    <div class="card-body">
                        <h5 class="card-title">Shoaib Khokhar</h5>
                        <p class="text-muted">Accounts Manager</p>
                        <p class="card-text">With over 8 years of experience in accounts and field operations, Shoaib ensures seamless financial management and client satisfaction.</p>                   
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card team-member border-0 text-center h-100">
                    <!-- <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="staff-img card-img-top" alt="Bibiasmina Arabshah"> -->
                    <div class="card-body">
                        <h5 class="card-title">Bibiasmina Arabshah</h5>
                        <p class="text-muted">Accounts Specialist</p>
                        <p class="card-text">Bibiasmina manages financial operations with precision, ensuring transparency and smooth transactions for every client.</p>
                        </div>

                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card team-member border-0 text-center h-100">
                    <!-- <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="staff-img card-img-top" alt="Basri"> -->
                    <div class="card-body">
                        <h5 class="card-title">Basri</h5>
                        <p class="text-muted">Vehicle Modification Specialist</p>
                        <p class="card-text">Basri is a skilled vehicle modification specialist who transforms ordinary cars into customized, high-performance machines.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mission Section -->
        <div class="mission-section rounded-3 mb-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 mx-auto text-center">
                        <h2 class="mb-4">Our Commitment</h2>
                        <p class="lead mb-4">At Adami Motors, we go beyond simply buying and selling vehicles. We create lasting relationships with our clients, providing comprehensive automotive solutions that meet diverse needs and exceed expectations.</p>
                        <p>Whether you're looking to purchase your dream car, sell your vehicle, or enhance it with custom modifications, we've got you covered with our expertise, quality service, and dedication to excellence.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Services Section -->
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-12 text-center">
                <h2 class="section-title">Our Services</h2>
                <p class="lead">Comprehensive automotive solutions tailored to your needs</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h4 class="mb-3">Vehicle Sales & Procurement</h4>
                    <p class="mb-3">Buy, sell, or source high-quality cars, including specialized Thai vehicles. We offer a diverse inventory to meet every preference and budget.</p>
                    <a href="#" class="btn btn-outline-primary">Learn More</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h4 class="mb-3">Custom Modifications</h4>
                    <p class="mb-3">Upgrade your ride with performance and aesthetic enhancements. Our expert team transforms vehicles to match your vision.</p>
                    <a href="#" class="btn btn-outline-primary">Learn More</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h4 class="mb-3">Accessories Installation</h4>
                    <p class="mb-3">From essential add-ons to premium upgrades, we install it all. Enhance functionality and style with our professional installation services.</p>
                    <a href="#" class="btn btn-outline-primary">Learn More</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-oil-can"></i>
                    </div>
                    <h4 class="mb-3">Maintenance & Repairs</h4>
                    <p class="mb-3">Keep your vehicle in optimal condition with our comprehensive maintenance and repair services. Our skilled technicians ensure reliability and performance.</p>
                    <a href="#" class="btn btn-outline-primary">Learn More</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 class="mb-3">Vehicle Inspection</h4>
                    <p class="mb-3">Thorough pre-purchase inspections to ensure quality and reliability. Make informed decisions with our detailed vehicle assessment reports.</p>
                    <a href="#" class="btn btn-outline-primary">Learn More</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="service-card text-center p-4">
                    <div class="service-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4 class="mb-3">Global Shipping</h4>
                    <p class="mb-3">Seamless international vehicle delivery. We handle all logistics to ensure your vehicle arrives safely at its destination, anywhere in the world.</p>
                    <a href="#" class="btn btn-outline-primary">Learn More</a>
                </div>
            </div>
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
</body>

</html>