<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Database Connection
$hostname = "localhost";
$username = "root";
$password = ""; 
$dbname   = "onlineshopping"; 

$conn = mysqli_connect($hostname, $username, $password, $dbname);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

if (!isset($_GET['user_id'])) {
    header("Location: dashboard.php");
    exit();
}

$user_id = (int)$_GET['user_id'];
$message = "";

// 💾 Profile Update လုပ်မည့် အပိုင်း
if (isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    
   
    $update_sql = "UPDATE tbl_user SET 
                    user_name = '$fullname', 
                    user_phone = '$phone',
                    user_email = '$email',
                    updated_at = NOW()
                   WHERE user_id = $user_id";
                   
    if (mysqli_query($conn, $update_sql)) {
        
        if (!empty($_POST['new_password'])) {
            $new_pwd = $_POST['new_password'];

            $hashed_password = password_hash($new_pwd, PASSWORD_DEFAULT);
            $pwd_sql = "UPDATE tbl_user SET password = '$hashed_password' WHERE user_id = $user_id";
            mysqli_query($conn, $pwd_sql);
        }

        $city = mysqli_real_escape_string($conn, $_POST['city']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        
        $update_orders = "UPDATE tbl_order SET 
                            od_name = '$fullname', 
                            od_phone = '$phone', 
                            od_city = '$city', 
                            od_address = '$address' 
                          WHERE user_id = $user_id";
        mysqli_query($conn, $update_orders);
        
        $message = "<div class='alert alert-success'>User Profile and Data Updated Successfully! ✅</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

$user_sql = "SELECT * FROM tbl_user WHERE user_id = $user_id";
$user_result = mysqli_query($conn, $user_sql);
$user_data = mysqli_fetch_assoc($user_result);

if (!$user_data) {
    echo "<h2>User not found!</h2>";
    exit();
}

$order_sql = "SELECT od_city, od_address FROM tbl_order WHERE user_id = $user_id ORDER BY od_id DESC LIMIT 1";
$order_result = mysqli_query($conn, $order_sql);
$order_data = mysqli_fetch_assoc($order_result);

$current_city = $order_data['od_city'] ?? '';
$current_address = $order_data['od_address'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Edit User Profile</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .edit-card { background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.1); width: 100%; max-width: 500px; }
        .edit-card h2 { color: #ff6b8b; text-align: center; margin-bottom: 20px; text-transform: uppercase; font-size: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; color: #666; margin-bottom: 5px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ffe3e8; background-color: #fff5f6; border-radius: 8px; outline: none; font-size: 14px; }
        .form-control:focus { border-color: #ff85a2; background-color: #fff; }
        .btn-submit { background-color: #ff85a2; color: #fff; border: none; padding: 14px; width: 100%; font-size: 14px; font-weight: 700; border-radius: 25px; cursor: pointer; margin-top: 15px; text-transform: uppercase; }
        .btn-submit:hover { background-color: #ff4d73; }
        .btn-back { display: block; text-align: center; margin-top: 15px; color: #6c757d; text-decoration: none; font-size: 13px; font-weight: 600; }
        .btn-back:hover { color: #333; }
        .alert { padding: 12px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; font-weight: 600; text-align: center; }
        .alert-success { background-color: #e8f8f0; color: #2ecc71; border: 1px solid #d4edda; }
        .alert-danger { background-color: #fce8e6; color: #ea4335; border: 1px solid #f8d7da; }
    </style>
</head>
<body>

    <div class="edit-card">
        <h2>✏️ Edit User Profile</h2>
        <p style="text-align: center; color: #999; font-size: 13px; margin-bottom: 20px;">User ID: #<?php echo $user_id; ?></p>
        
        <?php echo $message; ?>

        <form action="" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control" value="<?php echo htmlspecialchars($user_data['user_name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user_data['user_email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user_data['user_phone'] ?? ''); ?>" required>
            </div>
            


            <div class="form-group" style="border-top: 1px dashed #ffe3e8; padding-top: 15px; margin-top: 25px;">
                <label>Change User Password (Leave blank to keep current)</label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new password if needed">
            </div>
            
            <button type="submit" name="update_profile" class="btn-submit">Save Changes 💾</button>
            <a href="dashboard.php" class="btn-back">⬅️ Back to Dashboard</a>
        </form>
    </div>

</body>
</html>