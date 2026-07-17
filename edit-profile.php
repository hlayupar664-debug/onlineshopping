<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_msg = "";
$error_msg = "";

$query = "SELECT * FROM tbl_user WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if (isset($_POST['update_profile'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $phone = mysqli_real_escape_string($conn, trim($_POST['phone'])); 
    $new_password = $_POST['new_password'];

    $update_sql = "UPDATE tbl_user SET user_name = '$username', user_email = '$email', user_phone = '$phone' WHERE user_id = $user_id";
    
    if (mysqli_query($conn, $update_sql)) {
        $_SESSION['username'] = $username; 
        $success_msg = "Profile updated successfully! ✨";

        if (!empty($new_password)) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $pwd_sql = "UPDATE tbl_user SET password = '$hashed_password' WHERE user_id = $user_id";
            mysqli_query($conn, $pwd_sql);
            $success_msg = "Profile and Password updated successfully! 🔐";
        }
        
        header("Refresh:2; url=edit-profile.php");
    } else {
        $error_msg = "Something went wrong! ❌: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Hazel Clothing</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; color: #4a4a4a; }
        .container { width: 94%; max-width: 600px; margin: 40px auto; }
        
        .profile-card { background: #fff; padding: 35px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.05); }
        .profile-card h2 { color: #ff6b8b; margin-bottom: 25px; text-transform: uppercase; font-size: 22px; text-align: center; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; color: #666; margin-bottom: 8px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ffe3e8; background-color: #fff5f6; border-radius: 8px; font-size: 14px; outline: none; }
        .form-control:focus { border-color: #ff85a2; background-color: #fff; }
        
        .btn-submit { background-color: #ff85a2; color: #fff; border: none; padding: 13px; width: 100%; font-size: 14px; font-weight: 700; border-radius: 25px; cursor: pointer; text-transform: uppercase; margin-top: 10px; transition: 0.2s; }
        .btn-submit:hover { background-color: #ff4d73; }
        
        .msg-success { padding: 12px; border-radius: 6px; font-size: 14px; font-weight: 600; margin-bottom: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; text-align: center; }
        .msg-error { padding: 12px; border-radius: 6px; font-size: 14px; font-weight: 600; margin-bottom: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; text-align: center; }
        .back-link { display: block; text-align: center; margin-top: 20px; font-size: 14px; color: #ff6b8b; text-decoration: none; font-weight: 600; }

        @media (max-width: 480px) {
            body { padding-top: 110px !important; }
            nav { position: fixed !important; top: 0 !important; left: 0 !important; width: 100% !important; z-index: 9999 !important; padding: 10px 0 !important; background-color: #ffffff !important; box-shadow: 0 2px 10px rgba(255, 133, 162, 0.1) !important; }
            nav .nav-container { flex-direction: column !important; gap: 8px !important; text-align: center !important; }
            nav .logo { font-size: 16px !important; letter-spacing: 1px !important; }
            nav .menu { display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: center !important; align-items: center !important; gap: 12px !important; width: 100% !important; margin-left: 0 !important; }
            nav .menu a { font-size: 11px !important; margin: 0 !important; font-weight: 700 !important; }
            nav .menu span { font-size: 11px !important; margin: 0 !important; display: inline-block !important; }
            nav .menu .auth-btn { padding: 3px 8px !important; font-size: 10px !important; }
            .detail-wrapper { flex-direction: column !important; padding: 15px !important; }
            .detail-image { max-width: 100% !important; height: 320px !important; }
            .detail-info h1 { font-size: 20px !important; text-align: center !important; }
            .btn-add-to-cart { max-width: 100% !important; }
            .cart-table, .order-table, table { display: block !important; width: 100% !important; overflow-x: auto !important; }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="profile-card">
            <h2>Edit Account Profile 👤</h2>
            
            <?php if(!empty($success_msg)) { echo "<div class='msg-success'>$success_msg</div>"; } ?>
            <?php if(!empty($error_msg)) { echo "<div class='msg-error'>$error_msg</div>"; } ?>
            
            <form action="edit-profile.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['user_name'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['user_email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                
                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['user_phone'] ?? ''); ?>" required>
                </div>
                
                <div class="form-group" style="border-top: 1px dashed #ffe3e8; padding-top: 15px; margin-top: 25px;">
                    <label>New Password (Leave blank to keep current password)</label>
                    <input type="password" name="new_password" class="form-control" placeholder="Leave blank to keep current password">
                </div>
                
                <button type="submit" name="update_profile" class="btn-submit">Save Changes</button>
            </form>
            
            <a href="index.php" class="back-link">← Back to Home</a>
        </div>
    </div>

</body>
</html>