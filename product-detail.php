<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php'; 

if (isset($_GET['id'])) {
    $pd_id = (int)$_GET['id'];
 
    $query = "SELECT * FROM tbl_product WHERE pd_id = $pd_id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if (!$product) {
        header("Location: store.php");
        exit();
    }
} else {
    header("Location: store.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['pd_name']; ?> | Detail</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; color: #4a4a4a; padding-bottom: 60px; }
        .container { width: 94%; max-width: 1200px; margin: 0 auto; }
        
        /* Nav Bar */
        nav { background-color: #ffffff; border-bottom: 1px solid #ffe3e8; padding: 15px 0; margin-bottom: 40px; }
        nav .nav-container { display: flex; justify-content: space-between; align-items: center; }
        nav .logo { font-size: 20px; font-weight: 800; text-decoration: none; color: #ff6b8b; letter-spacing: 2px; }
        nav .menu a { text-decoration: none; color: #666; margin-left: 20px; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        nav .menu a:hover { color: #ff85a2; }
        nav .menu .auth-btn { background-color: #fff0f2; color: #ff85a2; padding: 6px 14px; border-radius: 15px; }

        .detail-wrapper { display: flex; gap: 40px; background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.05); }
        .detail-image { flex: 1; max-width: 450px; height: 550px; background-color: #fff0f2; border-radius: 8px; overflow: hidden; border: 1px solid #ffe3e8; }
        .detail-image img { width: 100%; height: 100%; object-fit: cover; }
        
        .detail-info { flex: 1; display: flex; flex-direction: column; justify-content: center; }
        .detail-info h1 { font-size: 28px; color: #333; margin-bottom: 10px; font-weight: 700; }
        .detail-info .price { font-size: 24px; color: #ff4d73; font-weight: 700; margin-bottom: 20px; }
        .detail-info .description { font-size: 15px; color: #777; line-height: 1.6; margin-bottom: 25px; border-top: 1px dashed #ffe3e8; padding-top: 15px; }
        
        .size-section { margin-bottom: 25px; }
        .size-section h3 { font-size: 14px; text-transform: uppercase; letter-spacing: 1px; color: #666; margin-bottom: 10px; }
        .size-options { display: flex; gap: 10px; }
        .size-options input[type="radio"] { display: none; }
        .size-options label { display: inline-block; background: #fff; border: 1px solid #ffe3e8; padding: 8px 18px; font-size: 13px; font-weight: 600; border-radius: 20px; cursor: pointer; transition: all 0.2s; }
        .size-options input[type="radio"]:checked + label { background-color: #ff85a2; color: #fff; border-color: #ff85a2; box-shadow: 0 3px 8px rgba(255,133,162,0.3); }

        
        .stock-status { font-size: 13px; font-weight: 600; margin-bottom: 20px; }
        .in-stock { color: #2ecc71; }
        .out-of-stock { color: #e74c3c; }

        .qty-section { display: flex; align-items: center; gap: 15px; margin-bottom: 30px; }
        .qty-section h3 { font-size: 14px; text-transform: uppercase; color: #666; }
        .qty-input { width: 70px; padding: 8px; border: 1px solid #ffe3e8; border-radius: 8px; text-align: center; font-weight: 600; color: #4a4a4a; }

        .btn-add-to-cart { background-color: #ff85a2; color: #fff; border: none; padding: 15px 35px; font-size: 14px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border-radius: 25px; cursor: pointer; width: 100%; max-width: 300px; transition: background 0.2s; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.3); }
        .btn-add-to-cart:hover { background-color: #ff4d73; }
        .btn-disabled { background-color: #cccccc !important; color: #ffffff !important; cursor: not-allowed; box-shadow: none !important; }

        @media (max-width: 768px) {
            .detail-wrapper { flex-direction: column; }
            .detail-image { max-width: 100%; height: 400px; }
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

    <nav>
        <div class="container nav-container">
            <a href="index.php" class="logo">HAZEL CLOTHING</a>
            <div class="menu">
                <a href="index.php">Home</a>
                <a href="store.php">Store</a> 
                <a href="cart.php">Cart 🛒
    <?php 
    if (!empty($_SESSION['cart'])) {
        $cart_count = 0;
        foreach ($_SESSION['cart'] as $item) {
            $cart_count += $item['qty'];
        }
        echo "<span style='background-color: #ff4d73; color: white; padding: 2px 7px; border-radius: 50%; font-size: 11px; font-weight: bold; margin-left: 3px;'>$cart_count</span>";
    } else {
        echo "<span style='background-color: #ccc; color: white; padding: 2px 7px; border-radius: 50%; font-size: 11px; font-weight: bold; margin-left: 3px;'>0</span>";
    }
    ?>
    </a>
                <a href="contact.php">Contact</a>
                <?php 
    if (isset($_SESSION['username'])) { 
    ?>

        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) { ?>
            <a href="admin/dashboard.php" style="background: #333; color: #fff; padding: 5px 10px; border-radius: 4px;">Admin Panel 🛠️</a>
        <?php } ?>

        <span style="color: #ff6b8b; font-weight: 700; margin-left: 20px; font-size: 14px;">
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> ✨
        </span>
        <a href="logout.php" class="auth-btn">Logout</a>
    <?php 
    } else { 
    ?>
        <a href="login.php" class="auth-btn">Login</a>
    <?php 
    } 
    ?>
            </div>
        </div>
    </nav>

    <main class="container">
        <div class="detail-wrapper">
            
            <div class="detail-image">
                <?php $img_name = trim($product['pd_image']); ?>
                <img src="img/<?php echo !empty($img_name) ? $img_name : 'placeholder.jpg'; ?>" onerror="this.src='https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=500'">
                     onerror="this.src='https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=500'" 
                     alt="<?php echo $product['pd_name']; ?>">
            </div>
            
            <form action="cart-action.php" method="POST" class="detail-info">
                <input type="hidden" name="pd_id" value="<?php echo $product['pd_id']; ?>">
                
                <h1><?php echo $product['pd_name']; ?></h1>
                <p class="price"><?php echo number_format($product['pd_price'], 2); ?> USD</p>
                
                <p class="description"><?php echo $product['pd_description']; ?></p>
                
                <div class="size-section">
                    <h3>Select Size</h3>
                    <div class="size-options">
                        <?php 
                        $sizes = explode(',', $product['size']); // 'S,M,L' ကို Array ပြောင်းတာ
                        $is_first = true;
                        foreach($sizes as $s) {
                            $s = trim($s);
                            if(!empty($s)) {
                        ?>
                            <input type="radio" name="selected_size" id="size-<?php echo $s; ?>" value="<?php echo $s; ?>" <?php echo $is_first ? 'checked' : ''; ?>>
                            <label for="size-<?php echo $s; ?>"><?php echo $s; ?></label>
                        <?php 
                            $is_first = false;
                            }
                        } 
                        ?>
                    </div>
                </div>

                <div class="stock-status">
                    <?php if($product['pd_qty'] > 0) { ?>
                        <span class="in-stock">● In Stock (<?php echo $product['pd_qty']; ?> items left)</span>
                    <?php } else { ?>
                        <span class="out-of-stock">● Out of Stock</span>
                    <?php } ?>
                </div>
                
                <div class="qty-section">
                    <h3>Quantity:</h3>
                    <input type="number" name="qty" class="qty-input" value="1" min="1" max="<?php echo $product['pd_qty']; ?>" <?php echo ($product['pd_qty'] == 0) ? 'disabled' : ''; ?>>
                </div>
                
                <?php if($product['pd_qty'] > 0) { ?>
                    <button type="submit" name="add_to_cart" class="btn-add-to-cart">Add To Cart 🛒</button>
                <?php } else { ?>
                    <button type="button" class="btn-add-to-cart btn-disabled" disabled>Out of Stock ❌</button>
                <?php } ?>
                
            </form>
        </div>
    </main>

</body>
</html>