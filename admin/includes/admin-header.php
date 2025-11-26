<?php
// Check if user is logged in for protected pages
if (!isset($skip_auth) && !isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Admin Panel'; ?> - Car Sale</title>
    <link rel="stylesheet" href="css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <?php if (!isset($hide_sidebar)): ?>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-car"></i> Car Sale Admin</h3>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a></li>
                    <li><a href="manage_cars.php" class="<?php echo in_array(basename($_SERVER['PHP_SELF']), ['manage_cars.php', 'add_car.php', 'edit_car.php']) ? 'active' : ''; ?>">
                        <i class="fas fa-car-side"></i> Manage Cars
                    </a></li>
                    <li><a href="makers.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'makers.php' ? 'active' : ''; ?>">
                        <i class="fas fa-industry"></i> Car Makers
                    </a></li>
                    <li><a href="models.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'models.php' ? 'active' : ''; ?>">
                        <i class="fas fa-cog"></i> Car Models
                    </a></li>
                    <li><a href="manage_features.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'manage_features.php' ? 'active' : ''; ?>">
                        <i class="fas fa-cogs"></i> Manage Features
                    </a></li>
                    <li><a href="colors.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'colors.php' ? 'active' : ''; ?>">
                        <i class="fas fa-palette"></i> Colors
                    </a></li>
                    <li><a href="fuel_types.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'fuel_types.php' ? 'active' : ''; ?>">
                        <i class="fas fa-gas-pump"></i> Fuel Types
                    </a></li>
                    <li><a href="transmissions.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'transmissions.php' ? 'active' : ''; ?>">
                        <i class="fas fa-cogs"></i> Transmissions
                    </a></li>
                    <li><a href="countries.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'countries.php' ? 'active' : ''; ?>">
                        <i class="fas fa-globe"></i> Countries
                    </a></li>
                    <li><a href="orders.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-cart"></i> Customer Orders
                    </a></li>
                    <li><a href="contact_queries.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'contact_queries.php' ? 'active' : ''; ?>">
                        <i class="fas fa-envelope"></i> Customer Queries
                    </a></li>
                    <li><a href="change-password.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'change-password.php' ? 'active' : ''; ?>">
                        <i class="fas fa-key"></i> Change Password
                    </a></li>
                    <li><a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a></li>
                </ul>
            </nav>

            
        </aside>

        <!-- Main Content -->
        <main class="admin-main">
            
    <?php endif; ?>