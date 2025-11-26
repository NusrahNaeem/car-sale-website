<?php
// success.php - Thank you page after order/contact
$page_title = "Thank You - Adami Motors";
$success_type = $_GET['type'] ?? 'general'; // order, contact, general
$order_id = $_GET['order_id'] ?? null;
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
        .success-hero {
            background: #D81324;
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        
        .success-icon {
            font-size: 80px;
            margin-bottom: 30px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {transform: translateY(0);}
            40% {transform: translateY(-30px);}
            60% {transform: translateY(-15px);}
        }
        
        .success-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.1);
            margin-top: -50px;
            position: relative;
            z-index: 1;
        }
        
        .next-steps {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 30px;
            margin: 30px 0;
        }
        
        .step-item {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-radius: 10px;
            border-left: 4px solid #007bff;
        }
        
        .step-number {
            width: 40px;
            height: 40px;
            background: #007bff;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 15px;
        }
        
        .contact-info {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            border-radius: 15px;
            padding: 30px;
        }
        
        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin: 40px 0;
        }
        
        .action-card {
            background: white;
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
        }
        
        .action-card:hover {
            border-color: #007bff;
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,123,255,0.2);
            text-decoration: none;
            color: inherit;
        }
        
        .action-icon {
            font-size: 40px;
            color: #007bff;
            margin-bottom: 15px;
        }
        
        .order-badge {
            background: #ffc107;
            color: #212529;
            padding: 8px 15px;
            border-radius: 20px;
            font-weight: bold;
            display: inline-block;
            margin: 10px 0;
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

           

            <a href="./admin/login.php" class="nav-item nav-link">Admin</a>
             <a href="contact.php" class="nav-item nav-link">Contact Us</a>
            
             <a href="about.php" class="nav-item nav-link">About</a>
        </div>
        <img src="img/log.png" alt="">
    </div>
</nav>
    <!-- Navbar End -->

<!-- Success Hero Section -->
<div class="success-hero">
    <div class="container">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="display-4 fw-bold mb-3">
            <?php if ($success_type == 'order'): ?>
                Order Placed Successfully!
            <?php elseif ($success_type == 'contact'): ?>
                Message Sent Successfully!
            <?php else: ?>
                Thank You!
            <?php endif; ?>
        </h1>
        <p class="lead mb-4">
            <?php if ($success_type == 'order'): ?>
                Your vehicle order has been received and is being processed.
            <?php elseif ($success_type == 'contact'): ?>
                Your message has been sent. We'll get back to you soon.
            <?php else: ?>
                Your request has been received successfully.
                We'll get back to you soon.
            <?php endif; ?>
        </p>
        
        <?php if ($order_id): ?>
            <div class="order-badge">
                <i class="fas fa-receipt me-2"></i>Order Reference: #<?= $order_id ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Success Content -->
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Main Success Card -->
            <div class="card success-card">
                <div class="card-body p-5">
                    
                    <?php if ($success_type == 'order'): ?>
                    <!-- Order Specific Content -->
                    <div class="text-center mb-5">
                        <h3 class="text-primary mb-3">What Happens Next?</h3>
                        <p class="text-muted">Our team will contact you within 24 hours to confirm your order details and discuss delivery arrangements.</p>
                    </div>
                    
                    <div class="next-steps">
                        <h4 class="mb-4 text-center"><i class="fas fa-list-ol me-2"></i>Next Steps</h4>
                        
                        <div class="step-item">
                            <div class="step-number">1</div>
                            <div>
                                <h5 class="mb-1">Order Confirmation</h5>
                                <p class="mb-0 text-muted">We'll call/email you to verify all order details and payment information.</p>
                            </div>
                        </div>
                        
                        <div class="step-item">
                            <div class="step-number">2</div>
                            <div>
                                <h5 class="mb-1">Vehicle Preparation</h5>
                                <p class="mb-0 text-muted">Your vehicle will be inspected, serviced, and prepared for shipment.</p>
                            </div>
                        </div>
                        
                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div>
                                <h5 class="mb-1">Shipping & Documentation</h5>
                                <p class="mb-0 text-muted">We'll handle all shipping logistics and provide necessary documentation.</p>
                            </div>
                        </div>
                        
                        <div class="step-item">
                            <div class="step-number">4</div>
                            <div>
                                <h5 class="mb-1">Delivery & Support</h5>
                                <p class="mb-0 text-muted">Your vehicle will be delivered to the specified port with ongoing support.</p>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Quick Actions -->
                    <div class="quick-actions">
                        <a href="vehicles.php" class="action-card">
                            <div class="action-icon">
                                <i class="fas fa-car"></i>
                            </div>
                            <h5>Browse More Vehicles</h5>
                            <p class="text-muted">Explore our full inventory</p>
                        </a>
                        
                        <a href="index.php" class="action-card">
                            <div class="action-icon">
                                <i class="fas fa-home"></i>
                            </div>
                            <h5>Return Home</h5>
                            <p class="text-muted">Back to main page</p>
                        </a>
                        
                        <a href="contact.html" class="action-card">
                            <div class="action-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <h5>Contact Support</h5>
                            <p class="text-muted">Get immediate assistance</p>
                        </a>
                    </div>

                    <!-- Contact Information -->
                    <div class="contact-info text-center">
                        <h4 class="mb-3"><i class="fas fa-headset me-2"></i>Need Immediate Assistance?</h4>
                        <p class="mb-4">Our customer support team is ready to help you with any questions.</p>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-phone me-2"></i>
                                <strong>+012 345 67890</strong>
                            </div>
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-envelope me-2"></i>
                                <strong>info@adamimotors.com</strong>
                            </div>
                            <div class="col-md-4 mb-3">
                                <i class="fas fa-clock me-2"></i>
                                <strong>24/7 Support</strong>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


    <!-- Footer Start -->
   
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
// Add some interactive animations
document.addEventListener('DOMContentLoaded', function() {
    // Animate step items on scroll
    const stepItems = document.querySelectorAll('.step-item');
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateX(0)';
            }
        });
    }, { threshold: 0.1 });

    stepItems.forEach((item, index) => {
        item.style.opacity = '0';
        item.style.transform = 'translateX(-50px)';
        item.style.transition = `all 0.6s ease ${index * 0.2}s`;
        observer.observe(item);
    });

    // Add confetti effect for celebration
    function createConfetti() {
        const colors = ['#007bff', '#28a745', '#ffc107', '#dc3545', '#6f42c1'];
        for (let i = 0; i < 50; i++) {
            const confetti = document.createElement('div');
            confetti.style.cssText = `
                position: fixed;
                width: 10px;
                height: 10px;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                top: -10px;
                left: ${Math.random() * 100}vw;
                border-radius: 50%;
                pointer-events: none;
                z-index: 1000;
                animation: fall linear forwards;
            `;
            
            const style = document.createElement('style');
            style.textContent = `
                @keyframes fall {
                    to {
                        transform: translateY(100vh) rotate(${Math.random() * 360}deg);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
            
            document.body.appendChild(confetti);
            confetti.style.animationDuration = `${Math.random() * 3 + 2}s`;
            
            setTimeout(() => confetti.remove(), 5000);
        }
    }

    // Trigger confetti on page load
    setTimeout(createConfetti, 500);
});
</script>

</body>
</html>