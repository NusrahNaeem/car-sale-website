<?php
// admin/submit_contact.php - Process contact form
require_once __DIR__ . '/../includes/db.php';

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Prevent direct access
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Access denied");
}

try {
    // Validate required fields
    $required = ['name', 'email', 'subject', 'message'];
    
    foreach ($required as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    // Get form data
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone'] ?? '');
    $subject = $conn->real_escape_string($_POST['subject']);
    $message = $conn->real_escape_string($_POST['message']);
    $referral_source = $conn->real_escape_string($_POST['referral_source'] ?? '');
    $ip_address = $_SERVER['REMOTE_ADDR'];

    // Insert into contact_queries table
    $stmt = $conn->prepare("INSERT INTO contact_queries (name, email, phone, subject, message, referral_source, ip_address) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        throw new Exception("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("sssssss", $name, $email, $phone, $subject, $message, $referral_source, $ip_address);

    if ($stmt->execute()) {
        $query_id = $stmt->insert_id;
        $stmt->close();
        
        // Create admin notification
        $notification_title = "New Contact Query";
        $notification_message = "New message from {$name} - {$subject}";
        
        $notif_stmt = $conn->prepare("INSERT INTO admin_notifications (type, title, message, reference_id) VALUES ('new_query', ?, ?, ?)");
        if ($notif_stmt) {
            $notif_stmt->bind_param("ssi", $notification_title, $notification_message, $query_id);
            $notif_stmt->execute();
            $notif_stmt->close();
        }
        
        // Redirect to success page
        header("Location: ../success.php?type=contact");
        exit;
        
    } else {
        throw new Exception("Failed to save message: " . $stmt->error);
    }

} catch (Exception $e) {
    // If there's an error, show error message
    echo "<script>alert('Error: " . $e->getMessage() . "'); window.history.back();</script>";
}
?>