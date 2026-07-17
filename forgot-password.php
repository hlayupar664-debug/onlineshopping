<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';

$error = "";
$success = "";

if (isset($_POST['reset_password'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone']));
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    $sql = "SELECT * FROM tbl_user WHERE user_email = '$email' AND user_phone = '$phone'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) === 1) {
 
        if ($new_password === $confirm_password) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_sql = "UPDATE tbl_user SET password = '$hashed_password' WHERE user_email = '$email'";
            
            if (mysqli_query($conn, $update_sql)) {
                $success = "Password reset successfully! 🎉 Redirecting to login...";
                header("Refresh:2; url=login.php"); 
            } else {
                $error = "Something went wrong! Please try again. ❌";
            }
            
        } else {
            $error = "New password and confirm password do not match! ❌";
        }
        
    } else {
        $error = "Email and Phone number do not match our records! ❌";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Hazel Clothing</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .auth-card { background: #fff; padding: 35px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.1); width: 100%; max-width: 420px; text-align: center; }
        .auth-card h2 { color: #ff6b8b; margin-bottom: 10px; text-transform: uppercase; }
        .auth-card p { font-size: 13px; color: #777; margin-bottom: 25px; }
        .form-group { margin-bottom: 15px; text-align: left; }
        .form-group label { display: block; font-size: 11px; font-weight: 700; color: #666; margin-bottom: 6px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ffe3e8; background-color: #fff5f6; border-radius: 8px; font-size: 14px; outline: none; }
        .form-control:focus { border-color: #ff85a2; background-color: #fff; }
        .btn-auth { background-color: #ff85a2; color: #fff; border: none; padding: 13px; width: 100%; font-size: 14px; font-weight: 700; border-radius: 25px; cursor: pointer; text-transform: uppercase; margin-top: 15px; transition: 0.2s; }
        .btn-auth:hover { background-color: #ff4d73; }
        .msg-error { padding: 10px; border-radius: 6px; font-size: 13px; font-weight: 600; margin-bottom: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .msg-success { padding: 10px; border-radius: 6px; font-size: 13px; font-weight: 600; margin-bottom: 15px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .switch-page { margin-top: 20px; font-size: 13px; color: #666; }
        .switch-page a { color: #ff6b8b; text-decoration: none; font-weight: 600; }
      
        @media (max-width: 480px) {
            
            body {
                padding-top: 110px !important; 
            }

            nav {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                width: 100% !important;
                z-index: 9999 !important;
                padding: 10px 0 !important;
                background-color: #ffffff !important;
                box-shadow: 0 2px 10px rgba(255, 133, 162, 0.1) !important;
            }

            
            nav .nav-container { 
                flex-direction: column !important; 
                gap: 8px !important;
                text-align: center !important;
            }

            nav .logo {
                font-size: 16px !important; 
                letter-spacing: 1px !important;
            }

            nav .menu { 
                display: flex !important;
                flex-direction: row !important; 
                flex-wrap: wrap !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 12px !important; 
                width: 100% !important;
                margin-left: 0 !important;
            }

            nav .menu a { 
                font-size: 11px !important; 
                margin: 0 !important;
                font-weight: 700 !important;
            }

            nav .menu span {
                font-size: 11px !important;
                margin: 0 !important;
                display: inline-block !important;
            }

            nav .menu .auth-btn {
                padding: 3px 8px !important;
                font-size: 10px !important;
            }

            .detail-wrapper { flex-direction: column !important; padding: 15px !important; }
            .detail-image { max-width: 100% !important; height: 320px !important; }
            .detail-info h1 { font-size: 20px !important; text-align: center !important; }
            .btn-add-to-cart { max-width: 100% !important; }
            .cart-table, .order-table, table { display: block !important; width: 100% !important; overflow-x: auto !important; }
        }
    </style>
</head>
<body>

    <div class="auth-card">
        <h2>Reset Password 🔒</h2>
        <p>Verify your email & phone number to reset your password.</p>
        
        <?php if(!empty($error)) { echo "<div class='msg-error'>$error</div>"; } ?>
        <?php if(!empty($success)) { echo "<div class='msg-success'>$success</div>"; } ?>
        
        <form action="forgot-password.php" method="POST">
            <div class="form-group">
                <label>Your Registered Email</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label>Your Registered Phone No.</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter your phone number" required>
            </div>
            
            <div class="form-group" style="border-top: 1px dashed #ffe3e8; padding-top: 15px; margin-top: 20px;">
                <label>New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
            </div>
            
            <div class="form-group">
                <label>Confirm New Password</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm new password" required>
            </div>
            
            <button type="submit" name="reset_password" class="btn-auth">Update Password</button>
        </form>
        
        <div class="switch-page">Remembered your password? <a href="login.php">Login here</a></div>
    </div>

</body>
</html>