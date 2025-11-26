<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$error = "";
$success = "";

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit;
}

// Handle Forget Password Request
if (isset($_POST['forget_password'])) {
    $email = trim($_POST['email'] ?? '');
    
    if (!empty($email)) {
        $stmt = $conn->prepare("SELECT admin_id, username FROM admins WHERE email = ? AND is_active = 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();
        $stmt->close();
        
        if ($admin) {
            // Generate secure reset token
            $reset_token = bin2hex(random_bytes(32));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database
            $update_stmt = $conn->prepare("UPDATE admins SET reset_token = ?, reset_expires = ? WHERE admin_id = ?");
            $update_stmt->bind_param("ssi", $reset_token, $expires, $admin['admin_id']);
            
            if ($update_stmt->execute()) {
                // In production, you would send an email here
                // For demo, we'll show the reset link
                $reset_link = "http://" . $_SERVER['HTTP_HOST'] . "/admin/reset-password.php?token=" . $reset_token;
                $success = "Password reset link generated: <a href='$reset_link' target='_blank'>$reset_link</a><br><small>In production, this would be sent via email.</small>";
            } else {
                $error = "Error generating reset token. Please try again.";
            }
            $update_stmt->close();
        } else {
            $error = "No active admin account found with that email address.";
        }
    } else {
        $error = "Please enter your email address.";
    }
}

// Handle Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND is_active = 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    if ($admin && password_verify($password, $admin['password_hash'])) {
        // Update last login time
        $update_stmt = $conn->prepare("UPDATE admins SET last_login = NOW() WHERE admin_id = ?");
        $update_stmt->bind_param("i", $admin['admin_id']);
        $update_stmt->execute();
        $update_stmt->close();
        
        $_SESSION['admin_id'] = $admin['admin_id'];
        $_SESSION['username'] = $admin['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #c5c3c3ff;
            padding: 20px;
        }
        
        .login-box {
            background: #fff;
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            
        }
        
        .login-box h2 {
            margin-bottom: 25px;
            font-weight: 600;
            color: #333;
            font-size: 1.8rem;
        }
        
        .login-box input {
            width: 100%;
            padding: 14px 15px;
            margin: 10px 0;
            border: 2px solid #e1e5e9;
            border-radius: 8px;
            font-size: 15px;
            transition: all 0.3s;
            background: #f8f9fa;
        }
        
        .login-box input:focus {
            outline: none;
            border-color: #D81324;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(216, 19, 36, 0.1);
        }
        
        .login-box button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #D81324, #b5101d);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 10px;
        }
        
        .login-box button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(216, 19, 36, 0.3);
        }
        
        .login-box button.secondary {
            background: linear-gradient(135deg, #0B2154, #081732);
        }
        
        .login-box button.secondary:hover {
            box-shadow: 0 5px 15px rgba(11, 33, 84, 0.3);
        }
        
        .login-links {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }
        
        .login-links button {
            flex: 1;
            padding: 10px;
            font-size: 14px;
        }
        
        .error {
            color: #dc3545;
            margin-top: 15px;
            padding: 10px;
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .success {
            color: #155724;
            margin-top: 15px;
            padding: 10px;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 6px;
            font-size: 14px;
        }
        
        .success a {
            color: #0B2154;
            text-decoration: none;
            font-weight: 600;
        }
        
        .success a:hover {
            text-decoration: underline;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
            position: relative;
        }
        
        .close-modal {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #666;
        }
        
        .close-modal:hover {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h2>Admin Login</h2>
            
            <?php if(!empty($error)) echo "<div class='error'>$error</div>"; ?>
            <?php if(!empty($success)) echo "<div class='success'>$success</div>"; ?>
            
            <form method="post" id="loginForm">
                <input type="text" name="username" placeholder="Username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
            
            <!-- <div class="login-links">
                <button type="button" class="secondary" onclick="openForgetPassword()">Forgot Password?</button>
                <button type="button" class="secondary" onclick="openChangePassword()">Change Password</button>
            </div> -->
        </div>
    </div>

    <!-- Forget Password Modal -->
    <!-- <div id="forgetPasswordModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeForgetPassword()">&times;</span>
            <h3>Reset Password</h3>
            <form method="post" id="forgetPasswordForm">
                <input type="email" name="email" placeholder="Enter your email" required>
                <button type="submit" name="forget_password">Send Reset Link</button>
            </form>
        </div>
    </div> -->

    <!-- Change Password Modal -->
    <!-- <div id="changePasswordModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeChangePassword()">&times;</span>
            <h3>Change Password</h3>
            <p style="color: #666; margin-bottom: 20px; font-size: 14px;">
                Please contact the system administrator to change your password, or use the forgot password feature if you have access to your registered email.
            </p>
            <button type="button" onclick="closeChangePassword()" style="background: #6c757d;">Close</button>
        </div>
    </div> -->

    <script>
        function openForgetPassword() {
            document.getElementById('forgetPasswordModal').style.display = 'flex';
        }
        
        function closeForgetPassword() {
            document.getElementById('forgetPasswordModal').style.display = 'none';
        }
        
        function openChangePassword() {
            document.getElementById('changePasswordModal').style.display = 'flex';
        }
        
        function closeChangePassword() {
            document.getElementById('changePasswordModal').style.display = 'none';
        }
        
        window.onclick = function(event) {
            const forgetModal = document.getElementById('forgetPasswordModal');
            const changeModal = document.getElementById('changePasswordModal');
            
            if (event.target === forgetModal) closeForgetPassword();
            if (event.target === changeModal) closeChangePassword();
        }
        
        <?php if(!empty($success)): ?>
            setTimeout(() => {
                const successMsg = document.querySelector('.success');
                if (successMsg) successMsg.style.display = 'none';
            }, 10000);
        <?php endif; ?>
    </script>
</body>
</html>