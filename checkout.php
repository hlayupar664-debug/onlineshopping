<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['place_order'])) {
    $user_id = (int)$_SESSION['user_id'];
    $customer_name = mysqli_real_escape_string($conn, $_POST['fullname']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $city = mysqli_real_escape_string($conn, $_POST['city']); 
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $payment_method = mysqli_real_escape_string($conn, $_POST['payment_method']);
 
    $total_amount = 0;
    $order_sizes = [];

    foreach ($_SESSION['cart'] as $item) {
        $total_amount += $item['price'] * $item['qty'];
        if (isset($item['size'])) {
            $order_sizes[] = $item['size'];
        }
    }

    $final_size = !empty($order_sizes) ? implode(', ', array_unique($order_sizes)) : 'None';
    
 
    $sql = "INSERT INTO tbl_order (user_id, od_name, od_phone, od_city, od_address, od_cost, od_status, od_date, size, payment_method) 
            VALUES ($user_id, '$customer_name', '$phone', '$city', '$address', $total_amount, 'New', NOW(), '$final_size', '$payment_method')";
            
    if (mysqli_query($conn, $sql)) {
    
        $new_order_id = mysqli_insert_id($conn);
        
        foreach ($_SESSION['cart'] as $product_id => $item) {
            // အကယ်၍ Session array key က pd_id မဟုတ်ခဲ့ရင် $item ထဲက pd_id ကို ယူပါမယ်
            $pd_id = isset($item['pd_id']) ? (int)$item['pd_id'] : (int)$product_id;
            $qty = (int)$item['qty'];
            $item_size = isset($item['size']) ? mysqli_real_escape_string($conn, $item['size']) : '-';
            
            $sql_item = "INSERT INTO tbl_order_item (od_id, pd_id, od_qty, size) 
                         VALUES ($new_order_id, $pd_id, $qty, '$item_size')";
            mysqli_query($conn, $sql_item);
        }
       
        $_SESSION['cart'] = [];
        
        header("Location: thankyou.php");
        exit();
    } else {
        echo "<h2 style='color:red; text-align:center; margin-top:50px;'>Order Error: " . mysqli_error($conn) . "</h2>";
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hazel Clothing | Checkout</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .checkout-card { background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.1); width: 100%; max-width: 500px; }
        .checkout-card h2 { color: #ff6b8b; text-align: center; margin-bottom: 20px; text-transform: uppercase; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12px; font-weight: 600; color: #666; margin-bottom: 5px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 12px; border: 1px solid #ffe3e8; background-color: #fff5f6; border-radius: 8px; outline: none; font-size: 14px; background: #fff5f6; }
        .form-control:focus { border-color: #ff85a2; background-color: #fff; }
        .btn-order { background-color: #ff85a2; color: #fff; border: none; padding: 14px; width: 100%; font-size: 14px; font-weight: 700; border-radius: 25px; cursor: pointer; margin-top: 15px; text-transform: uppercase; }
        .btn-order:hover { background-color: #ff4d73; }
        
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
    <div class="checkout-card">
        <h2>Delivery Details</h2>
        <form action="checkout.php" method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="fullname" class="form-control" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
            </div>
            
            <div class="form-group">
                <label>City / Township</label>
                <input type="text" name="city" class="form-control" placeholder="e.g. Yangon, Mandalay" required>
            </div>

            <div class="form-group">
                <label>Payment Method</label>
                <select name="payment_method" class="form-control" required>
                    <option value="Cash on Delivery">Cash on Delivery (COD)</option>
                    <option value="Kpay">Kpay</option>
                    <option value="WavePay">WavePay</option>
                </select>
            </div>

            <div class="form-group">
                <label>Shipping Address</label>
                <textarea name="address" class="form-control" rows="3" placeholder="Enter full address" required></textarea>
            </div>
            <button type="submit" name="place_order" class="btn-order">Place Order 🛍️</button>
        </form>
    </div>
</body>
</html>