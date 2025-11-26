<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
$success = '';

// Database connection with error handling
try {
    require_once __DIR__ . '/../includes/db.php';
    
    // Verify $conn is set
    if (!isset($conn)) {
        throw new Exception("Database connection not established");
    }
} catch (Exception $e) {
    $error = "Database connection error: " . $e->getMessage();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($conn)) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validate inputs
    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required!";
    } elseif ($new_password !== $confirm_password) {
        $error = "New password and confirm password do not match!";
    } elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters long!";
    } else {
        try {
            // Get admin details - UPDATED TABLE AND COLUMN NAMES
            $admin_id = $_SESSION['admin_id'];
            $stmt = $conn->prepare("SELECT password_hash FROM admins WHERE admin_id = ?");
            $stmt->bind_param("i", $admin_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            
            if ($admin && password_verify($current_password, $admin['password_hash'])) {
                // Update password - UPDATED TABLE AND COLUMN NAMES
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_stmt = $conn->prepare("UPDATE admins SET password_hash = ? WHERE admin_id = ?");
                $update_stmt->bind_param("si", $hashed_password, $admin_id);
                
                if ($update_stmt->execute()) {
                    $success = "Password changed successfully!";
                } else {
                    $error = "Failed to update password. Please try again.";
                }
                $update_stmt->close();
            } else {
                $error = "Current password is incorrect!";
            }
            $stmt->close();
        } catch (Exception $e) {
            $error = "Database error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        .password-wrapper {
            position: relative;
        }
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 10px 40px 10px 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #666;
            font-size: 14px;
            padding: 5px;
        }
        .toggle-password:hover {
            color: #333;
        }
        button[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        button[type="submit"]:hover {
            background-color: #0056b3;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007bff;
            text-decoration: none;
        }
        .password-strength {
            margin-top: 5px;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Change Password</h2>
        
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <?php if (isset($conn)): ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="current_password">Current Password:</label>
                <div class="password-wrapper">
                    <input type="password" id="current_password" name="current_password" required>
                    <button type="button" class="toggle-password" data-target="current_password">👁️</button>
                </div>
            </div>
            
            <div class="form-group">
                <label for="new_password">New Password:</label>
                <div class="password-wrapper">
                    <input type="password" id="new_password" name="new_password" required minlength="6">
                    <button type="button" class="toggle-password" data-target="new_password">👁️</button>
                </div>
                <div class="password-strength">Must be at least 6 characters long</div>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm New Password:</label>
                <div class="password-wrapper">
                    <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                    <button type="button" class="toggle-password" data-target="confirm_password">👁️</button>
                </div>
            </div>
            
            <button type="submit">Change Password</button>
        </form>
        <?php else: ?>
            <div class="error">Cannot load form due to database connection issues.</div>
        <?php endif; ?>
        
        <a href="dashboard.php" class="back-link">← Back to Dashboard</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle password visibility
            const toggleButtons = document.querySelectorAll('.toggle-password');
            
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const passwordInput = document.getElementById(targetId);
                    const icon = this;
                    
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.textContent = '🔒';
                    } else {
                        passwordInput.type = 'password';
                        icon.textContent = '👁️';
                    }
                });
            });
            
            // Real-time password confirmation check
            const newPassword = document.getElementById('new_password');
            const confirmPassword = document.getElementById('confirm_password');
            
            function checkPasswordMatch() {
                if (newPassword.value && confirmPassword.value) {
                    if (newPassword.value !== confirmPassword.value) {
                        confirmPassword.style.borderColor = '#dc3545';
                    } else {
                        confirmPassword.style.borderColor = '#28a745';
                    }
                } else {
                    confirmPassword.style.borderColor = '#ddd';
                }
            }
            
            newPassword.addEventListener('input', checkPasswordMatch);
            confirmPassword.addEventListener('input', checkPasswordMatch);
            
            // Password strength indicator (optional enhancement)
            newPassword.addEventListener('input', function() {
                const strengthText = document.querySelector('.password-strength');
                const password = this.value;
                
                if (password.length === 0) {
                    strengthText.textContent = 'Must be at least 6 characters long';
                    strengthText.style.color = '#666';
                } else if (password.length < 6) {
                    strengthText.textContent = 'Too short - minimum 6 characters';
                    strengthText.style.color = '#dc3545';
                } else if (password.length < 8) {
                    strengthText.textContent = 'Fair';
                    strengthText.style.color = '#ffc107';
                } else if (password.length < 12) {
                    strengthText.textContent = 'Good';
                    strengthText.style.color = '#28a745';
                } else {
                    strengthText.textContent = 'Strong';
                    strengthText.style.color = '#218838';
                }
            });
        });
    </script>
</body>
</html>