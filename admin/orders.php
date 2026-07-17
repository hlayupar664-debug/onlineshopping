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

if (isset($_GET['action']) && $_GET['action'] == 'deliver' && isset($_GET['id'])) {
    $order_id = (int)$_GET['id'];
    $update_sql = "UPDATE tbl_order SET od_status = 'Completed' WHERE od_id = $order_id";
    mysqli_query($conn, $update_sql);
    header("Location: orders.php");
    exit();
}

$sql_count = "SELECT COUNT(*) AS new_orders_count FROM tbl_order WHERE od_status = 'New'";
$count_result = mysqli_query($conn, $sql_count);
$count_row = mysqli_fetch_assoc($count_result);
$new_orders = $count_row['new_orders_count'];

$sql = "SELECT * FROM tbl_order ORDER BY od_id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Order Management</title>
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

        .container { max-width: 1450px; margin: 30px auto; padding: 0 20px; }
        .panel-card { background: white; padding: 30px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.05); }
        .panel-card h2 { color: #ff6b8b; margin-bottom: 25px; text-transform: uppercase; font-size: 20px; border-bottom: 2px solid #ffe3e8; padding-bottom: 10px; }
        
        .order-table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 14px; }
        .order-table th { background-color: #fff5f6; color: #ff6b8b; font-weight: 700; text-align: left; padding: 12px; border-bottom: 2px solid #ffe3e8; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; }
        .order-table td { padding: 14px 12px; border-bottom: 1px solid #ffe3e8; vertical-align: middle; }
        
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 700; text-transform: uppercase; display: inline-block; }
        .status-new { background-color: #ffeef1; color: #ff4d73; }
        .status-completed { background-color: #e8f8f0; color: #2ecc71; }
        .status-other { background-color: #f1f2f6; color: #57606f; }

        @media (max-width: 480px) {
            .container, .panel-card { width: 100% !important; max-width: 100% !important; margin: 10px 0 !important; padding: 10px !important; box-sizing: border-box !important; }
            .table-responsive, table, .container div { display: block !important; width: 100% !important; overflow-x: auto !important; -webkit-overflow-scrolling: touch; white-space: nowrap !important; }
            table th, table td { padding: 8px 12px !important; font-size: 12px !important; }
            .admin-nav, nav { display: flex !important; flex-direction: column !important; align-items: center !important; justify-content: center !important; gap: 10px !important; padding: 12px 8px !important; height: auto !important; width: 100% !important; box-sizing: border-box !important; }
            .admin-nav .logo, nav h1, .brand-logo, nav div:first-child { font-size: 15px !important; text-align: center !important; margin: 0 0 5px 0 !important; width: 100% !important; }
            .admin-nav div, nav .nav-container, .nav-links, nav > div:nth-child(2) { display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: center !important; align-items: center !important; gap: 10px !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
            .admin-nav a, nav a { font-size: 11px !important; padding: 4px 8px !important; margin: 0 !important; display: inline-flex !important; align-items: center !important; gap: 4px !important; }
            .admin-nav .visit-btn, nav a[href*="store"], .btn-success, [style*="background-color: green"] { padding: 5px 10px !important; font-size: 11px !important; line-height: 1.2 !important; height: auto !important; }
        }
    </style>
</head>
<body>

    <nav class="admin-nav">
        <div class="logo">HAZEL CLOTHING ADMIN 🛠️</div>
        <div class="nav-links">
            <a href="dashboard.php">📊 Dashboard</a>
            <a href="orders.php" class="active">
                Orders 
                <?php if ($new_orders > 0) { ?>
                    <span class="badge"><?php echo $new_orders; ?></span>
                <?php } ?>
            </a>
            <a href="add-product.php">👗 Add Product</a>
            <a href="../index.php" target="_blank" class="visit-shop">🛒 Visit Store</a>
            <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>?action=logout" class="auth-btn" onclick="return confirm('Are you sure you want to logout?');">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="panel-card">
            <h2>🛒 Order Management Panel</h2>
            
            <table class="order-table">
                <thead>
                    <tr>
                        <th>ORDER ID</th>
                        <th>CUSTOMER NAME</th>
                        <th>PRODUCT ID</th>
                        <th>PRODUCT NAME</th>
                        <th>SIZE</th>
                        <th>PHONE</th>
                        <th>SHIPPING ADDRESS</th>
                        <th>TOTAL AMOUNT</th>
                        <th>PAYMENT</th>
                        <th>STATUS</th>
                        <th>ACTION</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0) { ?>
                        <?php while ($order = mysqli_fetch_assoc($result)) { 
                            $current_od_id = (int)$order['od_id'];
                            
                            $item_sql = "SELECT i.pd_id, i.size AS item_size, p.pd_name 
                                         FROM tbl_order_item i 
                                         INNER JOIN tbl_product p ON i.pd_id = p.pd_id 
                                         WHERE i.od_id = $current_od_id";
                            $item_result = mysqli_query($conn, $item_sql);
                            
                            $ids = [];
                            $names = [];
                            $sizes = [];
                            
                            if ($item_result && mysqli_num_rows($item_result) > 0) {
                                while ($item = mysqli_fetch_assoc($item_result)) {
                                    $ids[] = "ID: " . $item['pd_id'];
                                    $names[] = htmlspecialchars($item['pd_name']);
                                    $sizes[] = !empty($item['item_size']) ? htmlspecialchars($item['item_size']) : '-';
                                }
                            }
                        ?>
                        <tr>
                            <td>#<?php echo $order['od_id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($order['od_name']); ?></strong></td>
                            
                            <td style="font-weight: 700; color: #ff4d73; line-height: 1.6;">
                                <?php echo !empty($ids) ? implode("<br>", $ids) : '<span style="color:#999;">-</span>'; ?>
                            </td>
                            
                            <td style="font-weight: 600; color: #2c3e50; line-height: 1.6; max-width: 200px;">
                                <?php echo !empty($names) ? implode("<br>", $names) : '<span style="color:#999; font-style:italic;">No Item</span>'; ?>
                            </td>
                            
                            <td style="font-weight: 700; color: #2ecc71; line-height: 1.6; text-align: center;">
                                <?php echo !empty($sizes) ? implode("<br>", $sizes) : '<span style="color:#999;">-</span>'; ?>
                            </td>

                            <td><?php echo htmlspecialchars($order['od_phone']); ?></td>
                            <td><?php echo htmlspecialchars($order['od_address'] . ", " . $order['od_city']); ?></td>
                            <td style="color: #ff4d73; font-weight: 700;"><?php echo number_format($order['od_cost'], 2); ?> USD</td>
                            <td style="font-weight: 600; color: #555;"><?php echo htmlspecialchars($order['payment_method']); ?></td>
                            <td>
                                <?php 
                                $status = $order['od_status'];
                                $badge_class = ($status === 'New') ? 'status-new' : (($status === 'Completed') ? 'status-completed' : 'status-other');
                                ?>
                                <span class="status-badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                            </td>
                            <td>
                                <?php if ($status === 'New') { ?>
                                    <a href="orders.php?action=deliver&id=<?php echo $order['od_id']; ?>" 
                                       style="display: inline-block; white-space: nowrap; background-color: #007bff; color: white; padding: 7px 12px; border-radius: 4px; text-decoration: none; font-size: 12px; font-weight: 600;"
                                       onclick="return confirm('Are you sure you want to mark this order as completed?');">
                                        Mark as Completed ✅
                                    </a>
                                <?php } else { ?>
                                    <span style="color: #6c757d; font-size: 13px;">Completed</span>
                                <?php } ?>
                            </td>
                        </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="11" style="text-align: center; color: #999; padding: 30px;">No orders found.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>