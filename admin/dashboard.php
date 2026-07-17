<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['admin_logged_in']);
    unset($_SESSION['is_admin']);
    header("Location: ../login.php"); 
    exit();
}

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

$sql_new = "SELECT COUNT(*) AS total FROM tbl_order WHERE od_status = 'New'";
$res_new = mysqli_query($conn, $sql_new);
$row_new = mysqli_fetch_assoc($res_new);
$new_orders = $row_new['total'];

$sql_all = "SELECT COUNT(*) AS total FROM tbl_order";
$res_all = mysqli_query($conn, $sql_all);
$row_all = mysqli_fetch_assoc($res_all);
$total_orders = $row_all['total'];

$sql_prod = "SELECT COUNT(*) AS total FROM tbl_product";
$res_prod = mysqli_query($conn, $sql_prod);
$row_prod = mysqli_fetch_assoc($res_prod);
$total_products = $row_prod['total'];

$sql_revenue = "SELECT SUM(od_cost) AS total_earn FROM tbl_order WHERE od_status = 'Completed'";
$res_revenue = mysqli_query($conn, $sql_revenue);
$row_revenue = mysqli_fetch_assoc($res_revenue);
$total_revenue = $row_revenue['total_earn'] ? $row_revenue['total_earn'] : 0;

$sql_msg = "SELECT COUNT(*) AS total FROM tbl_message WHERE msg_status = 'Unread'";
$res_msg = mysqli_query($conn, $sql_msg);
$row_msg = mysqli_fetch_assoc($res_msg);
$total_messages = $row_msg['total'];

$sql_users = "SELECT * FROM tbl_user ORDER BY user_id DESC";
$res_users = mysqli_query($conn, $sql_users);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Overview</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; color: #333; }
        
        .admin-nav { background-color: #2c3e50; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .admin-nav .logo { font-size: 18px; font-weight: bold; color: #ff6b8b; text-transform: uppercase; letter-spacing: 1px; }
        .nav-links { display: flex; gap: 25px; align-items: center; }
        .nav-links a { color: #b8c7ce; text-decoration: none; font-weight: 600; font-size: 14px; transition: 0.3s; }
        .nav-links a:hover, .nav-links a.active { color: white; }
        .badge { background-color: #ff4d73; color: white; padding: 2px 7px; border-radius: 50%; font-size: 11px; font-weight: bold; margin-left: 5px; display: inline-block; }
        .visit-shop { background-color: #2ecc71; color: white !important; padding: 7px 14px; border-radius: 4px; font-size: 13px; }
        .visit-shop:hover { background-color: #27ae60; }

        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .panel-card { background: white; padding: 30px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.05); margin-bottom: 25px; }
        .panel-card h2 { color: #ff6b8b; margin-bottom: 25px; text-transform: uppercase; font-size: 20px; border-bottom: 2px solid #ffe3e8; padding-bottom: 10px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-top: 10px; }
        .card { background: white; padding: 25px; border-radius: 8px; border: 1px solid #ffe3e8; box-shadow: 0 4px 12px rgba(0,0,0,0.02); border-left: 5px solid; text-decoration: none; display: block; transition: transform 0.2s, box-shadow 0.2s; }
        .card:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.05); }
        
        .card.card-new { border-left-color: #ff4d73; }
        .card.card-orders { border-left-color: #3498db; }
        .card.card-products { border-left-color: #9b59b6; }
        .card.card-revenue { border-left-color: #2ecc71; }
        .card.card-messages { border-left-color: #f1c40f; }
        
        .card h4 { font-size: 11px; color: #7f8c8d; text-transform: uppercase; font-weight: 700; margin-bottom: 10px; letter-spacing: 0.5px; }
        .card .value { font-size: 28px; font-weight: 700; color: #2c3e50; }
        
    
        .user-table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        .user-table th { background-color: #fff5f6; color: #ff6b8b; font-weight: 700; text-align: left; padding: 12px; border-bottom: 2px solid #ffe3e8; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; }
        .user-table td { padding: 12px; border-bottom: 1px solid #ffe3e8; vertical-align: middle; color: #444; }
        .btn-edit { background-color: #ff85a2; color: white; padding: 6px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-block; transition: 0.2s; }
        .btn-edit:hover { background-color: #ff4d73; }

        .welcome-box { background: #fff5f6; padding: 25px; border-radius: 8px; border: 1px dashed #ff6b8b; margin-top: 30px; text-align: center; }
        .welcome-box h3 { color: #ff6b8b; margin-bottom: 8px; font-size: 18px; }
        
        @media (max-width: 480px) {
            .admin-nav { display: flex !important; flex-direction: column !important; align-items: center !important; gap: 12px !important; padding: 15px 10px !important; height: auto !important; }
            .admin-nav .logo { font-size: 16px !important; text-align: center !important; line-height: 1.3 !important; margin: 0 !important; }
            .nav-links { display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: center !important; align-items: center !important; gap: 15px !important; width: 100% !important; }
            .nav-links a { display: flex !important; flex-direction: column !important; align-items: center !important; justify-content: center !important; text-align: center !important; font-size: 11px !important; text-decoration: none !important; gap: 4px !important; min-width: 70px !important; }
            .table-responsive { display: block !important; width: 100% !important; overflow-x: auto !important; }
        }
    </style>
</head>
<body>

    <nav class="admin-nav">
        <div class="logo">HAZEL CLOTHING ADMIN 🛠️</div>
        <div class="nav-links">
            <a href="dashboard.php" class="active">📊 Dashboard</a>
            <a href="orders.php">
                🛍️ Orders 
                <?php if ($new_orders > 0) { ?>
                    <span class="badge"><?php echo $new_orders; ?></span>
                <?php } ?>
            </a>
            <a href="add-product.php">👗 Add Product</a>
            <a href="messages.php">
                ✉️ Messages
                <?php if ($total_messages > 0) { ?>
                    <span class="badge"><?php echo $total_messages; ?></span>
                <?php } ?>
            </a>
            <a href="../index.php" target="_blank" class="visit-shop">🛒 Visit Store</a>
            <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>?action=logout" style="color: #ff4d73;" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
        </div>
    </nav>

    <div class="container">
        
        <div class="panel-card">
            <h2>📊 Dashboard Overview</h2>
            <div class="stats-grid">
                <div class="card card-new">
                    <h4>New Orders</h4>
                    <div class="value" style="color: #ff4d73;"><?php echo $new_orders; ?></div>
                </div>
                <div class="card card-orders">
                    <h4>Total Orders</h4>
                    <div class="value"><?php echo $total_orders; ?></div>
                </div>
                <div class="card card-products">
                    <h4>Active Products</h4>
                    <div class="value"><?php echo $total_products; ?></div>
                </div>
                <div class="card card-revenue">
                    <h4>Total Earnings</h4>
                    <div class="value" style="color: #2ecc71;"><?php echo number_format($total_revenue, 2); ?> USD</div>
                </div>
                <a href="messages.php" class="card card-messages">
                    <h4>Customer Messages</h4>
                    <div class="value" style="color: #f1c40f;"><?php echo $total_messages; ?></div>
                </a>
            </div>
        </div>

        <div class="panel-card">
            <h2>👤 Customer Profiles Management</h2>
            <div class="table-responsive">
                <table class="user-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Customer Name</th>
                            <th>Phone Number</th>
                            
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
    <?php if (mysqli_num_rows($res_users) > 0) { ?>
        <?php while ($user = mysqli_fetch_assoc($res_users)) { 
            
            $u_id = $user['user_id'];
            $order_check = mysqli_query($conn, "SELECT od_city, od_address FROM tbl_order WHERE user_id = $u_id ORDER BY od_id DESC LIMIT 1");
            $order_info = mysqli_fetch_assoc($order_check);
            
            $city_value = $order_info['od_city'] ?? '-';
            $address_value = $order_info['od_address'] ?? '-';
        ?>
        <tr>
            <td>#<?php echo $user['user_id']; ?></td>
            <td><strong><?php echo htmlspecialchars($user['user_name'] ?? ''); ?></strong></td>
            <td><?php echo htmlspecialchars($user['user_phone'] ?? ''); ?></td>
            <td>
            
                <a href="edit-user.php?user_id=<?php echo $user['user_id']; ?>" class="btn-edit">
                    ✏️ Edit Profile
                </a>
            </td>
        </tr>
        <?php } ?>
    <?php } else { ?>
        <tr>
            <td colspan="6" style="text-align: center; color: #999; padding: 20px;">No customers found.</td>
        </tr>
    <?php } ?>
</tbody>
                </table>
            </div>
        </div>
        
    </div>

</body>
</html>