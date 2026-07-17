<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';

$error = "";

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
    $sql = "SELECT * FROM tbl_user WHERE user_email = '$email'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            // Standard User Sessions
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['user_name'];
            
            if ((isset($user['user_is_admin']) && $user['user_is_admin'] == 1) || $email === 'admin@gmail.com') {
            
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['is_admin'] = true;
            
                header("Location: admin/dashboard.php");
                exit();
            } else {
               
                $_SESSION['is_admin'] = false;
                header("Location: index.php");
                exit();
            }
            
        } else {
            $error = "Incorrect password! ❌";
        }
    } else {
        $error = "Email not found! Please register first";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hazel Clothing | Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .auth-card { background: #fff; padding: 35px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.1); width: 100%; max-width: 400px; text-align: center; }
        .auth-card h2 { color: #ff6b8b; margin-bottom: 25px; text-transform: uppercase; }
        .form-group { margin-bottom: 20px; text-align: left; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; color: #666; margin-bottom: 8px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ffe3e8; background-color: #fff5f6; border-radius: 8px; font-size: 14px; outline: none; }
        .form-control:focus { border-color: #ff85a2; background-color: #fff; }
        .btn-auth { background-color: #ff85a2; color: #fff; border: none; padding: 12px; width: 100%; font-size: 14px; font-weight: 700; border-radius: 25px; cursor: pointer; margin-top: 10px; }
        .btn-auth:hover { background-color: #ff4d73; }
        .msg-error { padding: 10px; border-radius: 6px; font-size: 13px; font-weight: 600; margin-bottom: 15px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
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
        <h2>Login</h2>
        <?php if(!empty($error)) { echo "<div class='msg-error'>$error</div>"; } ?>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
            </div>
            <button type="submit" name="login" class="btn-auth">Sign In</button>
            <div class="switch-page" style="margin-top: 15px;">
        <a href="forgot-password.php" style="color: #666; font-size: 12px; font-weight: normal; text-decoration: underline;">Forgot Password?</a>
        </div>
        </form>
        <div class="switch-page">Don't have an account? <a href="register.php">Register here</a></div>
    </div>
</body>
</html>