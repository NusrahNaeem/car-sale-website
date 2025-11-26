<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/_auth.php';

$query_id = intval($_GET['id']);
$query = $conn->query("SELECT * FROM contact_queries WHERE query_id = $query_id")->fetch_assoc();

// Mark as read
$conn->query("UPDATE contact_queries SET status = 'read' WHERE query_id = $query_id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Query #<?= $query_id ?> - Admin</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-container">
    <div class="admin-sidebar">
        <!-- Your sidebar code -->
    </div>
    <div class="admin-main">
        <div class="admin-header">
            <h1>Contact Query #<?= $query_id ?></h1>
            <a href="contact_queries.php" class="btn btn-secondary">← Back to Queries</a>
        </div>

        <div class="admin-card">
            <div class="row">
                <div class="col-md-6">
                    <h4>Contact Information</h4>
                    <p><strong>Name:</strong> <?= htmlspecialchars($query['name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($query['email']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($query['phone']) ?></p>
                    <p><strong>Referral Source:</strong> <?= htmlspecialchars($query['referral_source']) ?></p>
                </div>
                <div class="col-md-6">
                    <h4>Query Details</h4>
                    <p><strong>Subject:</strong> <?= htmlspecialchars($query['subject']) ?></p>
                    <p><strong>Date:</strong> <?= date('M j, Y g:i A', strtotime($query['created_at'])) ?></p>
                    <p><strong>IP Address:</strong> <?= htmlspecialchars($query['ip_address']) ?></p>
                </div>
            </div>
            
            <div class="mt-4">
                <h4>Message</h4>
                <div class="bg-light p-3 rounded">
                    <?= nl2br(htmlspecialchars($query['message'])) ?>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="mailto:<?= htmlspecialchars($query['email']) ?>?subject=Re: <?= urlencode($query['subject']) ?>" class="btn btn-primary">
                    <i class="fas fa-reply"></i> Reply via Email
                </a>
            </div>
        </div>
    </div>
</div>
</body>
</html>