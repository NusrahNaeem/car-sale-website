<?php
// contact.php - Contact Us Page
$page_title = "Contact Us - Adami Motors";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title><?= $page_title ?></title>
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
    --danger: #dc3545
    #007bff;
}

  .page-header {
            background: linear-gradient(rgba(23, 23, 24, 0.3), rgba(11, 33, 84, 0.8)), url('img/contact.jpg');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 150px 0 100px;
        }

         .page-header h1{
            color: white;
         }

.contact-card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.1);
    margin-top: -50px;
    position: relative;
    z-index: 1;
}

.info-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    height: 100%;
    border-left: 4px solid #007bff;
    transition: all 0.3s ease;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.info-icon {
    width: 60px;
    height: 60px;
    background: #007bff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    margin-bottom: 20px;
}

.form-control {
    border-radius: 10px;
    padding: 12px 15px;
    border: 2px solid var(--light);
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
}

.btn-contact {
    background: var(--primary);
    border: none;
    padding: 15px 40px;
    font-size: 1.1em;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.btn-contact:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(216, 19, 36, 0.3);
}

.map-container {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
    </style>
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

           
            
             <a href="contact.php" class="nav-item nav-link active">Contact Us</a>
            
             <a href="about.php" class="nav-item nav-link ">About</a>
        </div>
        <img src="img/log.png" alt="">
    </div>
</nav>
    <!-- Navbar End -->

   



<div class="page-header text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Get In Touch</h1>
            <p class="lead">We're here to help you find your perfect vehicle</p>
        </div>
    </div>

<!-- Contact Content -->
<div class="container py-5">
    <div class="row">
        <!-- Contact Information -->
        <div class="col-lg-4 mb-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h4>Our Location</h4>
                <p class="text-muted">127/2 Kaha Romklao Road, Rat Phatthana Subdistrict, Saphan Sung District, Bangkok 10240, Thailand</p>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h4>Phone Number</h4>
                <p class="text-muted">+66 2 002 2899</p>
            </div>
        </div>
        
        <div class="col-lg-4 mb-4">
            <div class="info-card">
                <div class="info-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h4>Email Address</h4>
                <p class="text-muted">adamimotorsthailand@gmail.com</p>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Contact Form -->

            <div class="col-lg-8 mb-4">
                <div class="card contact-card">
                    <div class="card-body p-5">
                        <h3 class="mb-4">Send Us a Message</h3>
                        <form method="POST" action="admin/submit_contact.php">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" class="form-control" name="phone">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Subject *</label>
                                    <input type="text" class="form-control" name="subject" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Your Message *</label>
                                <textarea class="form-control" name="message" rows="6" required placeholder="Tell us how we can help you..."></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">How did you hear about us?</label>
                                <select class="form-control" name="referral_source">
                                    <option value="">Select an option</option>
                                    <option value="Google">Google Search</option>
                                    <option value="Facebook">Facebook</option>
                                    <option value="Instagram">Instagram</option>
                                    <option value="Friend">Friend Referral</option>
                                    <option value="Advertisement">Advertisement</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-primary py-3 px-5 animated slideInDown">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        
        <!-- Business Hours & Map -->
        <div class="col-lg-4">
            <div class="card contact-card mb-4">
                <div class="card-body p-4">
                    <h4 class="mb-3"><i class="fas fa-clock me-2"></i>Business Hours</h4>
                    <div class="business-hours">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>Monday - Friday</span>
                            <strong>9:00 AM - 9:00 PM</strong>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span>Saturday</span>
                            <strong>9:00 AM - 7:00 PM</strong>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span>Sunday</span>
                            <strong>9:00 AM - 7:00 PM</strong>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card contact-card">
                <div class="card-body p-4">
                    <h4 class="mb-3"><i class="fas fa-map me-2"></i>Our Location</h4>
                    <div class="map-container">
                        <!-- Google Map Embed -->
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2785.248433869859!2d100.70555767329581!3d13.771138186622728!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x311d610032286cfd%3A0x6e913a856b1281ae!2sADAMI%20MOTORS%20THAILAND!5e1!3m2!1sen!2s!4v1762842106279!5m2!1sen!2s"  
                            width="100%" 
                            height="200" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Why Choose Us Section -->
<div class="container-fluid bg-light py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Why Choose Adami Motors?</h2>
            <p class="text-muted">We provide exceptional service and quality vehicles</p>
        </div>
        <div class="row">
            <div class="col-md-3 text-center mb-4">
                <div class="info-icon mx-auto mb-3">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h5>Quality Guarantee</h5>
                <p class="text-muted">All vehicles thoroughly inspected and certified</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="info-icon mx-auto mb-3">
                    <i class="fas fa-shipping-fast"></i>
                </div>
                <h5>Global Shipping</h5>
                <p class="text-muted">We deliver vehicles worldwide</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="info-icon mx-auto mb-3">
                    <i class="fas fa-headset"></i>
                </div>
                <h5>24/7 Support</h5>
                <p class="text-muted">Round-the-clock customer service</p>
            </div>
            <div class="col-md-3 text-center mb-4">
                <div class="info-icon mx-auto mb-3">
                    <i class="fas fa-handshake"></i>
                </div>
                <h5>Trusted Partner</h5>
                <p class="text-muted">Years of experience in vehicle export</p>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->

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
                <div class="d-flex pt-2 align-items-center">
                    <a class="btn btn-outline-light btn-social me-2" href=""><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-outline-light btn-social me-2" href=""><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-outline-light btn-social me-2" href=""><i class="fab fa-youtube"></i></a>
                    <a class="btn btn-outline-light btn-social me-3" href=""><i class="fab fa-linkedin-in"></i></a>
                    <!-- Admin Sign In Link -->
                   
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
</body>
</html>