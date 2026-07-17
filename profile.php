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
    } else {
        $error_msg = "Something went wrong! ❌: " . mysqli_error($conn);
    }
}

$query = "SELECT * FROM tbl_user WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Hazel Clothing</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; color: #4a4a4a; min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 20px 0; }
        .container { width: 94%; max-width: 500px; margin: auto; }
        
        .profile-card { background: #fff; padding: 35px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.05); }
        
        .profile-avatar-wrapper { text-align: center; margin-bottom: 25px; }
        .profile-avatar { width: 85px; height: 85px; background-color: #ff85a2; color: #fff; border-radius: 50%; display: inline-flex; justify-content: center; align-items: center; font-size: 36px; font-weight: bold; text-transform: uppercase; box-shadow: 0 4px 10px rgba(255, 133, 162, 0.2); }
        .profile-card h2 { color: #ff6b8b; font-size: 22px; text-transform: uppercase; margin-top: 10px; letter-spacing: 1px; }
        
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 11px; font-weight: 600; color: #ff6b8b; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        /* Form Inputs & Readonly States */
        .form-control { width: 100%; padding: 12px; border: 1px solid #ffe3e8; background-color: #fff5f6; border-radius: 8px; font-size: 14px; outline: none; color: #333; font-weight: 500; transition: 0.3s; }
        .form-control:focus { border-color: #ff85a2; background-color: #fff; }
        .form-control:disabled { background-color: #fffbfb; border-color: #fff0f2; color: #666; cursor: not-allowed; }
        
        /* Action Buttons */
        .btn-box { display: flex; gap: 10px; margin-top: 25px; }
        .btn-submit, .btn-edit { background-color: #ff85a2; color: #fff; border: none; padding: 12px; flex: 2; font-size: 14px; font-weight: 700; border-radius: 25px; cursor: pointer; text-transform: uppercase; text-align: center; transition: 0.2s; text-decoration: none; }
        .btn-submit:hover, .btn-edit:hover { background-color: #ff4d73; }
        
        .btn-home, .btn-cancel { background-color: #666; color: #fff; text-decoration: none; padding: 12px; flex: 1; font-size: 14px; font-weight: 700; border-radius: 25px; text-align: center; text-transform: uppercase; transition: 0.2s; border: none; cursor: pointer; }
        .btn-home:hover, .btn-cancel:hover { background-color: #444; }
        
        .msg-success { padding: 12px; border-radius: 6px; font-size: 14px; font-weight: 600; margin-bottom: 20px; background: #d4edda; color: #155724; border: 1px solid #c3e6cb; text-align: center; }
        .msg-error { padding: 12px; border-radius: 6px; font-size: 14px; font-weight: 600; margin-bottom: 20px; background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; text-align: center; }
        
        .logout-link { display: block; text-align: center; margin-top: 20px; font-size: 13px; color: #888; text-decoration: none; font-weight: 600; }
        .logout-link:hover { color: #ff4d73; text-decoration: underline; }
    </style>
</head>
<body>

    <div class="container">
        <div class="profile-card">
            
            <div class="profile-avatar-wrapper">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($user['user_name'] ?? 'U', 0, 1)); ?>
                </div>
                <h2>My Profile</h2>
            </div>
            
            <?php if(!empty($success_msg)) { echo "<div class='msg-success'>$success_msg</div>"; } ?>
            <?php if(!empty($error_msg)) { echo "<div class='msg-error'>$error_msg</div>"; } ?>
            
            <form action="profile.php" method="POST" id="profileForm">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($user['user_name'] ?? ''); ?>" required disabled>
                </div>
                
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['user_email'] ?? ''); ?>" required disabled>
                </div>

                <div class="form-group">
                    <label>Phone Number</label>
                    <input type="tel" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['user_phone'] ?? ''); ?>" required disabled>
                </div>
                
                <div class="form-group" id="pwdGroup" style="border-top: 1px dashed #ffe3e8; padding-top: 15px; margin-top: 25px;">
                    <label id="pwdLabel">Password</label>
                    <input type="password" id="pwdInput" name="new_password" class="form-control" value="••••••••" placeholder="ချန်ထားခဲ့ပါက နဂိုအတိုင်းပဲ ဖြစ်ပါမည်" disabled>
                </div>
 
                <div class="btn-box">
                   
                    <a href="index.php" id="leftBtn" class="btn-home">Shop</a>
                    <button type="button" id="cancelBtn" class="btn-cancel" style="display: none;" onclick="toggleEditMode(false)">Cancel</button>

                   
                    <button type="button" id="editBtn" class="btn-edit" onclick="toggleEditMode(true)">Edit Profile</button>
                    <button type="submit" name="update_profile" id="saveBtn" class="btn-submit" style="display: none;">Save Changes</button>
                </div>
            </form>
            
            <a href="logout.php" class="logout-link">Logout Account</a>
        </div>
    </div>

   
    <script>
        function toggleEditMode(isEdit) {
            const inputs = document.querySelectorAll('#profileForm .form-control');
            const editBtn = document.getElementById('editBtn');
            const saveBtn = document.getElementById('saveBtn');
            const leftBtn = document.getElementById('leftBtn');
            const cancelBtn = document.getElementById('cancelBtn');
            const pwdLabel = document.getElementById('pwdLabel');
            const pwdInput = document.getElementById('pwdInput');

            if (isEdit) {
            
                inputs.forEach(input => input.disabled = false);
                pwdInput.value = ""; 
                pwdLabel.innerText = "New Password (ပြင်ချင်မှ ရိုက်ထည့်ပါ)";
        
                editBtn.style.display = 'none';
                leftBtn.style.display = 'none';
                saveBtn.style.display = 'block';
                cancelBtn.style.display = 'block';
            } else {
                inputs.forEach(input => input.disabled = true);
                pwdInput.value = "••••••••";
                pwdLabel.innerText = "Password";
                
                editBtn.style.display = 'block';
                leftBtn.style.display = 'block';
                saveBtn.style.display = 'none';
                cancelBtn.style.display = 'none';
            }
        }
    </script>
</body>
</html>