<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hazel Clothing | Your Cart 🛒</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; color: #4a4a4a; padding-bottom: 60px; }
        .container { width: 94%; max-width: 1200px; margin: 0 auto; }
        
        nav { background-color: #ffffff; border-bottom: 1px solid #ffe3e8; padding: 15px 0; margin-bottom: 40px; }
        nav .nav-container { display: flex; justify-content: space-between; align-items: center; }
        nav .logo { font-size: 20px; font-weight: 800; text-decoration: none; color: #ff6b8b; letter-spacing: 2px; }
        nav .menu a { text-decoration: none; color: #666; margin-left: 20px; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        nav .menu a:hover { color: #ff85a2; }
        nav .menu .auth-btn { background-color: #fff0f2; color: #ff85a2; padding: 6px 14px; border-radius: 15px; }
        
        .cart-wrapper { background: #fff; padding: 25px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.05); }
        h2 { font-size: 22px; color: #ff6b8b; margin-bottom: 20px; text-transform: uppercase; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ffe3e8; }
        th { background-color: #fff0f2; color: #ff6b8b; font-size: 14px; text-transform: uppercase; }
        
        .cart-img { width: 60px; height: 75px; object-fit: cover; border-radius: 4px; background-color: #fff0f2; }
        .btn-remove { color: #e74c3c; text-decoration: none; font-size: 13px; font-weight: 600; }
        .btn-remove:hover { text-decoration: underline; }

        .cart-summary { display: flex; justify-content: space-between; align-items: center; background-color: #fff0f2; padding: 20px; border-radius: 8px; margin-top: 15px; }
        .total-price { font-size: 20px; font-weight: 700; color: #ff4d73; }

        .action-btns { display: flex; justify-content: space-between; margin-top: 30px; }
        .btn-continue { display: inline-block; padding: 12px 25px; background: #fff; border: 1px solid #ff85a2; color: #ff85a2; text-decoration: none; font-weight: 600; border-radius: 20px; font-size: 13px; }
        .btn-checkout { display: inline-block; padding: 12px 35px; background: #ff85a2; color: #fff; text-decoration: none; font-weight: 700; border-radius: 20px; font-size: 13px; box-shadow: 0 4px 12px rgba(255, 133, 162, 0.2); }
        .btn-checkout:hover { background-color: #ff4d73; }
        
        .empty-cart { text-align: center; padding: 50px 0; color: #777; }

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

    <nav>
    <div class="container nav-container">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

        <a href="index.php" class="logo">HAZEL CLOTHING</a>
        <div class="menu">
            <a href="index.php">Home</a>
            <a href="store.php">Store</a> 
            <a href="cart.php">Cart 🛒 
            <?php 
            if (!empty($_SESSION['cart'])) {
                $cart_count = 0;
                foreach ($_SESSION['cart'] as $item) { $cart_count += $item['qty']; }
                echo "<span style='background-color: #ff4d73; color: white; padding: 2px 7px; border-radius: 50%; font-size: 11px; font-weight: bold; margin-left: 3px;'>$cart_count</span>";
            } else {
                echo "<span style='background-color: #ccc; color: white; padding: 2px 7px; border-radius: 50%; font-size: 11px; font-weight: bold; margin-left: 3px;'>0</span>";
            }
            ?>
            </a>
            <a href="contact.php">Contact</a>
            
            <?php if (isset($_SESSION['username'])) { ?>
                <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) { ?>
                    <a href="admin/orders.php" style="background: #333; color: #fff; padding: 5px 10px; border-radius: 4px;">Admin Panel 🛠️</a>
                <?php } ?>  

        
                <span style="color: #ff6b8b; font-weight: 700; margin-left: 15px; font-size: 13px;">
                    Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> ✨
                </span>

                <a href="profile.php" class="nav-profile-btn" title="View Profile">
                    <i class="fa-solid fa-user"></i> My Profile
                </a>

                <a href="logout.php" class="auth-btn">Logout</a>
            <?php } else { ?>
                <a href="login.php" class="auth-btn">Login</a>
            <?php } ?>
        </div>
    </div>
</nav>
    <main class="container">
        <div class="cart-wrapper">
            <h2>Your Shopping Cart 🛍️</h2>
            
            <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) { ?>
                <table>
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Name</th>
                            <th>Size</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_bill = 0;
                        foreach ($_SESSION['cart'] as $key => $item) { 
                            $subtotal = $item['price'] * $item['qty'];
                            $total_bill += $subtotal;
                            $img_name = trim($item['image']);
                        ?>
                            <tr>
                                <td>
                                    <img src="img/<?php echo !empty($img_name) ? $img_name : 'placeholder.jpg'; ?>" 
                                         onerror="this.src='https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=100'" 
                                         class="cart-img">
                                </td>
                                <td><strong><?php echo $item['name']; ?></strong></td>
                                <td><span style="background:#fff0f2; padding:3px 8px; border-radius:10px; font-size:12px; font-weight:600;"><?php echo $item['size']; ?></span></td>
                                <td><?php echo number_format($item['price'], 2); ?> USD</td>
                                <td><?php echo $item['qty']; ?></td>
                                <td><strong style="color:#ff4d73;"><?php echo number_format($subtotal, 2); ?> USD</strong></td>
                                <td>
                                    <a href="cart-action.php?action=remove&key=<?php echo $key; ?>" class="btn-remove">Remove ❌</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <div class="cart-summary">
                    <span>Grand Total:</span>
                    <span class="total-price"><?php echo number_format($total_bill, 2); ?> USD</span>
                </div>

                <div class="action-btns">
                    <a href="store.php" class="btn-continue">← Continue Shopping</a>
                    <a href="checkout.php" class="btn-checkout">Proceed to Checkout ➔</a>
                </div>

            <?php } else { ?>
                <div class="empty-cart">
                    <p style="font-size: 18px; margin-bottom: 20px;">Your cart is currently empty. 💁‍♀️</p>
                    <a href="store.php" class="btn-checkout">Go To Boutique</a>
                </div>
            <?php } ?>
        </div>
    </main>

</body>
</html>