<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/_auth.php'; // secure the page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
  <style>
:root {
    --primary: #2c3e50;
    --secondary: #3498db;
    --accent: #e74c3c;
    --success: #27ae60;
    --light-bg: #f8f9fa;
}

body {
    font-family: 'Segoe UI', sans-serif;
    background-color: var(--light-bg);
    margin: 0;
    padding: 0;
}

.admin-container {
    display: flex;
    min-height: 100vh;
}

.admin-sidebar {
    background: var(--primary);
    color: white;
    width: 250px;
    min-height: 100vh;
    position: fixed;
    left: 0;
    top: 0;
}

.sidebar-header {
    padding: 20px 15px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    background: rgba(0,0,0,0.2);
}

.sidebar-header h3 {
    margin: 0;
    font-size: 1.3rem;
    color: white;
}

.sidebar-header i {
    color: var(--secondary);
    margin-right: 8px;
}

.sidebar-nav ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-nav li {
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.sidebar-nav a {
    color: #bdc3c7;
    display: block;
    padding: 15px 20px;
    text-decoration: none;
    transition: all 0.2s;
}

.sidebar-nav a:hover,
.sidebar-nav a.active {
    background: var(--secondary);
    color: white;
    padding-left: 25px;
}

.sidebar-nav i {
    width: 20px;
    margin-right: 10px;
    text-align: center;
}

.admin-main {
    flex: 1;
    padding: 20px;
    margin-left: 250px;
    min-height: 100vh;
}

.admin-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 15px;
    border-bottom: 2px solid var(--secondary);
}

.admin-header h1 {
            color: #2c3e50;
            font-weight: 700;
            margin: 0;
        }

.admin-header i {
    color: #3498db;
    margin-right: 10px;
}


.admin-user {
    display: flex;
    align-items: center;
    gap: 15px;
}

.admin-user span {
    color: #bdc3c7;
}

.admin-user strong {
    color: var(--primary);
}

.user-badge {
    background: var(--secondary);
    color: white;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85rem;
}

.user-badge i {
    margin-right: 5px;
}

.admin-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 20px;
    overflow: hidden;
}

.card-header {
    background: var(--primary);
    color: white;
    padding: 15px 20px;
    border: none;
}

.card-header h3 {
    margin: 0;
    font-size: 1.2rem;
    color: #bdc3c7;
}

.card-header i {
    color: var(--secondary);
    margin-right: 8px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    text-align: center;
}

.btn-primary {
    background: var(--secondary);
    color: white;
    border: none;
}

.btn-primary:hover {
    background: #2980b9;
    color: white;
}

/* Dashboard Grid */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.dashboard-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 20px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.dashboard-card:hover {
    border-color: var(--secondary);
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.card-icon {
    width: 60px;
    height: 60px;
    background: var(--primary);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-bottom: 15px;
}

.card-content {
    flex: 1;
    margin-bottom: 15px;
}

.card-content h4 {
    color: var(--primary);
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 8px;
}

.card-content p {
    color: #6c757d;
    line-height: 1.5;
    margin: 0;
}

.card-actions {
    text-align: right;
}

/* Quick Actions */
.quick-actions {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    padding: 20px;
}

.quick-action-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    background: #f8f9fa;
    border: 2px solid #e9ecef;
    border-radius: 6px;
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
}

.quick-action-btn:hover {
    border-color: var(--secondary);
    background: white;
    color: var(--secondary);
}

.quick-action-btn.logout-btn:hover {
    border-color: var(--accent);
    color: var(--accent);
}

.quick-action-btn i {
    font-size: 1.2rem;
    width: 20px;
    text-align: center;
}

/* Mobile Menu Toggle */
.mobile-menu-toggle {
    display: none;
    background: var(--secondary);
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1.2rem;
    position: fixed;
    top: 20px;
    left: 20px;
    z-index: 1002;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-container {
        flex-direction: column;
    }
    
    .admin-sidebar {
        width: 100%;
        min-height: auto;
        position: relative;
    }
    
    .admin-main {
        margin-left: 0;
        padding: 15px;
    }
    
    .admin-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 15px;
    }
    
    .dashboard-grid {
        grid-template-columns: 1fr;
    }
    
    .quick-actions {
        grid-template-columns: 1fr;
    }
    
    .mobile-menu-toggle {
        display: block;
    }
}
</style>
<body> 
  <div class="admin-container">
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-car"></i> Car Sale Admin</h3>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="manage_cars.php" ><i class="fas fa-car"></i> Manage Cars</a></li>
                <li><a href="makers.php"><i class="fas fa-industry"></i> Car Makers</a></li>
                <li><a href="models.php"><i class="fas fa-cog"></i> Car Models</a></li>
                <li><a href="features.php"><i class="fas fa-cogs"></i> Manage Features</a></li>
                <li><a href="colors.php"><i class="fas fa-palette"></i> Colors</a></li>
                <li><a href="fuel_types.php"><i class="fas fa-gas-pump"></i> Fuel Types</a></li>
                <li><a href="transmissions.php"><i class="fas fa-cogs"></i> Transmissions</a></li>
                <li><a href="countries.php"><i class="fas fa-globe"></i> Countries</a></li>
                <li><a href="manage_shipments.php"><i class="fas fa-globe"></i>Shipment Ports</a></li>
                <li><a href="orders.php"><i class="fas fa-globe"></i> Customer Orders</a></li>
                <li><a href="contact_queries.php"><i class="fas fa-globe"></i> Customer Queries</a></li>
                <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="admin-main">
        <div class="admin-header">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
            <div class="admin-user">
                <span>Welcome, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong></span>
                <div class="user-badge">
                    <i class="fas fa-user-shield"></i>
                    Admin
                </div>
            </div>
        </div>

       
        
        

            <div class="dashboard-grid">
                <!-- Manage Cars -->
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="card-content">
                        <h4>Cars</h4>
                        <p>Add, edit, or delete cars, manage features and galleries.</p>
                    </div>
                    <div class="card-actions">
                        <a href="manage_cars.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Manage
                        </a>
                    </div>
                </div>

                <!-- Manage Makers -->
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-industry"></i>
                    </div>
                    <div class="card-content">
                        <h4>Makers</h4>
                        <p>Add, edit, or delete car manufacturers and brands.</p>
                    </div>
                    <div class="card-actions">
                        <a href="makers.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Manage
                        </a>
                    </div>
                </div>

                <!-- Manage Models -->
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-industry"></i>
                    </div>
                    <div class="card-content">
                        <h4>Models</h4>
                        <p>Add, edit, or delete car models</p>
                    </div>
                    <div class="card-actions">
                        <a href="models.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Manage
                        </a>
                    </div>
                </div>

                <!-- Manage Features -->
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-cog"></i>
                    </div>
                    <div class="card-content">
                        <h4>Features</h4>
                        <p>Add, edit, or delete car features and specifications.</p>
                    </div>
                    <div class="card-actions">
                        <a href="features.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Manage
                        </a>
                    </div>
                </div>

                <!-- Manage Colors -->
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <div class="card-content">
                        <h4>Colors</h4>
                        <p>Add or manage car colors and paint options.</p>
                    </div>
                    <div class="card-actions">
                        <a href="colors.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Manage
                        </a>
                    </div>
                </div>

                <!-- Manage Fuel Types -->
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-gas-pump"></i>
                    </div>
                    <div class="card-content">
                        <h4>Fuel Types</h4>
                        <p>Add or manage fuel types and energy sources.</p>
                    </div>
                    <div class="card-actions">
                        <a href="fuel_types.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Manage
                        </a>
                    </div>
                </div>

                <!-- Manage Countries -->
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="card-content">
                        <h4>Transmissions</h4>
                        <p>Add or manage transmissions</p>
                    </div>
                    <div class="card-actions">
                        <a href="transmissions.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Manage
                        </a>
                    </div>
                </div>

                <!-- Manage Shipments  -->
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <div class="card-content">
                        <h4>Shipment Ports</h4>
                        <p>Add or manage Shipment Ports</p>
                    </div>
                    <div class="card-actions">
                        <a href="manage_shipments.php" class="btn btn-primary">
                            <i class="fas fa-arrow-right"></i> Manage
                        </a>
                    </div>
                </div>


                
            </div>
        </div>


        <!-- Quick Actions -->
<div class="admin-card">
    <div class="card-header">
        <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
    </div>
   
        <a href="manage_cars.php" class="quick-action-btn">
            <i class="fas fa-list"></i>
            <span>View All Cars</span>
        </a>
        <a href="logout.php" class="quick-action-btn logout-btn">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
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

    // Add some interactive animations
    const cards = document.querySelectorAll('.dashboard-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

