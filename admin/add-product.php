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
$sql_count = "SELECT COUNT(*) AS new_orders_count FROM tbl_order WHERE od_status = 'New'";
$count_result = mysqli_query($conn, $sql_count);
$count_row = mysqli_fetch_assoc($count_result);
$new_orders = $count_row['new_orders_count'];

$message = "";

if (isset($_POST['add_product'])) {
    $cat_id = (int)$_POST['cat_id']; 
    $pd_name = mysqli_real_escape_string($conn, $_POST['pd_name']); 
    $pd_description = mysqli_real_escape_string($conn, $_POST['pd_description']);
    $pd_price = mysqli_real_escape_string($conn, $_POST['pd_price']);
    $pd_qty = (int)$_POST['pd_qty']; 
    $size = mysqli_real_escape_string($conn, $_POST['size']); 
    

    $image_name = $_FILES['pd_image']['name'];
    $image_tmp = $_FILES['pd_image']['tmp_name'];
    $upload_dir = "../img/"; 
    
    if (!empty($image_name)) {
        $unique_image_name = time() . "_" . $image_name;
        $target_file = $upload_dir . $unique_image_name;
        
        if (move_uploaded_file($image_tmp, $target_file)) {
            
            $sql = "INSERT INTO tbl_product (cat_id, pd_name, pd_description, pd_price, pd_qty, pd_image, size) 
                    VALUES ($cat_id, '$pd_name', '$pd_description', '$pd_price', $pd_qty, '$unique_image_name', '$size')";
                            
            if (mysqli_query($conn, $sql)) {
               $message = "<p class='success'>🎉 New product has been successfully added to the store!</p>";
            } else {
                $message = "<p class='error'>Database Error: " . mysqli_error($conn) . "</p>";
            }
        } else {
            $message = "<p class='error'>Upload failed! Please check if the 'img/' folder exists.</p>";
        }
    } else {
        $message = "<p class='error'>Product image is required.</p>";
    }
}

$cat_query = "SELECT * FROM tbl_category";
$cat_result = mysqli_query($conn, $cat_query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Add Product</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #f8f9fa; padding: 30px 10px; display: flex; justify-content: center; }
        .form-container { background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); width: 100%; max-width: 550px; }
        h2 { color: #333; margin-bottom: 20px; border-bottom: 2px solid #ff6b8b; padding-bottom: 10px; text-transform: uppercase; font-size: 20px; display: flex; justify-content: space-between; }
        .back-link { font-size: 13px; color: #ff6b8b; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 12px; font-weight: 700; color: #555; margin-bottom: 5px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; outline: none; font-size: 14px; background: #fff; }
        .form-control:focus { border-color: #ff6b8b; }
        
        .btn-submit { background-color: #ff6b8b; color: white; border: none; padding: 12px; width: 100%; border-radius: 4px; font-weight: 700; font-size: 14px; cursor: pointer; text-transform: uppercase; margin-top: 10px; }
        .btn-submit:hover { background-color: #ff4d73; }
        
        .success { color: #2ecc71; background: #e8f8f0; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px; text-align: center; }
        .error { color: #e74c3c; background: #fceae9; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 13px; text-align: center; }
         @media (max-width: 576px) {
            .product-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
            .product-image-wrapper { height: 180px; }
        }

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

<div class="form-container">
    <h2>
        <div>👗 Add Product</div>
        <div>
            <a href="../store.php" target="_blank" class="back-link" style="margin-right: 15px; color: #2ecc71;">🛒 Go to Store</a>
            
            <a href="orders.php" class="back-link">
                ← View Orders 
                <?php if ($new_orders > 0) { ?>
                    <span style="background-color: #ff4d73; color: white; padding: 2px 6px; border-radius: 50%; font-size: 11px; font-weight: bold; margin-left: 5px; display: inline-block;">
                        <?php echo $new_orders; ?>
                    </span>
                <?php } ?>
            </a>
        </div>
    </h2>
    
    <?php echo $message; ?>

    <form action="add-product.php" method="POST" enctype="multipart/form-data">
        
        <div class="form-group">
            <label>Product Category</label>
            <select name="cat_id" class="form-control" required>
                <option value="">-- Select Category --</option>
                <?php 
                if (mysqli_num_rows($cat_result) > 0) {
                    while($cat = mysqli_fetch_assoc($cat_result)) {
                        echo "<option value='".$cat['cat_id']."'>".htmlspecialchars($cat['cat_name'])."</option>";
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="pd_name" class="form-control" placeholder="Product Name" required>
        </div>
        
        <div class="form-group">
            <label>Price (USD)</label>
            <input type="number" step="0.01" name="pd_price" class="form-control" placeholder="17.00" required>
        </div>

        <div class="form-group">
            <label>Stock Quantity</label>
            <input type="number" name="pd_qty" class="form-control" placeholder="10" required>
        </div>

        <div class="form-group">
            <label>Size</label>
            <input type="text" name="size" class="form-control" placeholder="S, M, L, XL" required>
        </div>

        <div class="form-group">
            <label>Product Description</label>
            <textarea name="pd_description" class="form-control" rows="3" placeholder="Product Description..." required></textarea>
        </div>
        
        <div class="form-group">
            <label>Product Image</label>
            <input type="file" name="pd_image" class="form-control" accept="image/*" required>
        </div>
        
        <button type="submit" name="add_product" class="btn-submit">Upload To Store </button>
    </form>
</div>

</body>
</html>