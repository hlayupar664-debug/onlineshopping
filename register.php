<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';

$error = "";
$success = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone'])); 
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    
   
    $check_email = "SELECT * FROM tbl_user WHERE user_email = '$email'";
    $res = mysqli_query($conn, $check_email);
    
    if (mysqli_num_rows($res) > 0) {
        $error = "This email is already registered! ❌";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
       
        $sql = "INSERT INTO tbl_user (user_name, user_email, user_phone, password) VALUES ('$username', '$email', '$phone', '$hashed_password')";
        if (mysqli_query($conn, $sql)) {
            $success = "Registration successful! Please login. ♥";
            header("refresh:2; url=login.php");
        } else {
            $error = "Something went wrong! Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hazel Clothing | Register</title>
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
        .msg { padding: 10px; border-radius: 6px; font-size: 13px; font-weight: 600; margin-bottom: 15px; }
        .msg-error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        .msg-success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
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
        <h2>Sign Up</h2>
        <?php if(!empty($error)) { echo "<div class='msg msg-error'>$error</div>"; } ?>
        <?php if(!empty($success)) { echo "<div class='msg msg-success'>$success</div>"; } ?>
        <form action="register.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter your phone number" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="Create a password" required>
            </div>
            <button type="submit" name="register" class="btn-auth">Register</button>
        </form>
        <div class="switch-page">Already have an account? <a href="login.php">Login here</a></div>
    </div>
</body>
</html>