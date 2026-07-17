<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php'; 
$query = "SELECT * FROM tbl_product WHERE 1=1";
if (isset($_GET['type'])) {
    $type = $_GET['type'];
    if ($type === 'clearance') { 
        $query = "SELECT * FROM tbl_product WHERE pd_id IN (26, 33, 42) "; 
    } elseif ($type === 'new') {
         $query = "SELECT * FROM tbl_product WHERE pd_id IN (40, 41, 34, 37, 27) ";
    } elseif ($type === 'trending') {
        $query = "SELECT * FROM tbl_product WHERE pd_id IN (25, 28, 29, 43) ";
    }
} else {
    $query = "SELECT * FROM tbl_product ";
}
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hazel Clothing | Store</title>
    <!-- FontAwesome Link for Search Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; color: #4a4a4a; }
        .container { width: 94%; max-width: 1200px; margin: 0 auto; }
        
    
        nav { background-color: #ffffff; border-bottom: 1px solid #ffe3e8; padding: 15px 0; margin-bottom: 40px; }
        nav .nav-container { display: flex; justify-content: space-between; align-items: center; }
        
        .nav-left-group { display: flex; align-items: center; gap: 20px; }
        nav .logo { font-size: 20px; font-weight: 800; text-decoration: none; color: #ff6b8b; letter-spacing: 2px; white-space: nowrap; }
        
        .search-container { position: relative; width: 240px; }
        .search-box { 
            width: 100%; 
            height: 36px; 
            padding: 8px 12px 8px 36px; 
            font-size: 13px; 
            font-weight: 500;
            color: #4a4a4a; 
            background: #ffffff; 
            border: 1px solid #ffe3e8; 
            border-radius: 6px; 
            outline: none; 
            transition: all 0.2s ease-in-out;
        }
        .search-box:focus { border-color: #ff6b8b; box-shadow: 0 0 8px rgba(255, 107, 139, 0.15); }
        .search-icon { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #ff85a2; font-size: 13px; pointer-events: none; }

        nav .menu { display: flex; align-items: center; }
        nav .menu a { text-decoration: none; color: #666; margin-left: 20px; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        nav .menu a:hover { color: #ff85a2; }
        nav .menu .auth-btn { background-color: #fff0f2; color: #ff85a2; padding: 6px 14px; border-radius: 15px; }

        /* Store Title */
        .store-header { text-align: center; margin-bottom: 35px; }
        .store-header h2 { font-size: 26px; font-weight: 700; color: #ff6b8b; margin-bottom: 20px; text-transform: uppercase; }

        /* Product Grid */
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(170px, 1fr)); gap: 20px; padding-bottom: 60px; }
        .product-card { background: #ffffff; border: 1px solid #ffe3e8; border-radius: 8px; padding: 10px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 2px 8px rgba(255, 133, 162, 0.05); transition: transform 0.3s; }
        .product-card:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(255, 133, 162, 0.15); }
        .product-image-wrapper { width: 100%; height: 220px; background-color: #fff0f2; overflow: hidden; border-radius: 6px; margin-bottom: 10px; }
        .product-card img { width: 100%; height: 100%; object-fit: cover; }
        .product-info { margin-bottom: 10px; padding: 0 4px; }
        .product-card h3 { font-size: 14px; font-weight: 600; color: #4a4a4a; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-card .price { color: #ff4d73; font-weight: 700; font-size: 14px; }
        .btn-buy { display: block; text-align: center; background-color: #ff85a2; color: #fff; padding: 8px 0; text-decoration: none; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .btn-buy:hover { background-color: #ff4d73; }

        @media (max-width: 480px) {
            body { padding-top: 150px !important; }
            nav { position: fixed !important; top: 0 !important; left: 0 !important; width: 100% !important; z-index: 9999 !important; padding: 10px 0 !important; background-color: #ffffff !important; box-shadow: 0 2px 10px rgba(255, 133, 162, 0.1) !important; }
            nav .nav-container { flex-direction: column !important; gap: 8px !important; text-align: center !important; }
            .nav-left-group { flex-direction: column !important; gap: 6px !important; width: 100%; }
            .search-container { width: 80%; margin: 0 auto; }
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
        <div class="store-header">
            <h2>♥ Our Boutique ♥</h2>
        </div>

        <div class="product-grid">
            <?php 
            if(mysqli_num_rows($result) > 0) {
                while($product = mysqli_fetch_assoc($result)) {
                    $img_name = trim($product['pd_image']);
                    $price = $product['pd_price'];
            ?>
                <div class="product-card">
                    <div class="product-image-wrapper">
                        <img src="img/<?php echo !empty($img_name) ? $img_name : 'placeholder.jpg'; ?>" onerror="this.src='https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=500'">
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['pd_name']); ?></h3>
                        
                        <div class="price-box" style="display: flex; align-items: center; gap: 8px; margin-bottom: 4px;">
                            <?php if (isset($_GET['type']) && $_GET['type'] === 'clearance') { 
                                
                                $old_price = $price * 2;
                            ?>
                                <span class="price-old" style="color: #888; text-decoration: line-through; font-size: 12px; font-weight: 500;">
                                    <?php echo number_format($old_price, 2); ?> USD
                                </span>
                            <?php } ?>
                            
                            <p class="price" style="color: #ff4d73; font-weight: 700; font-size: 14px;">
                                <?php echo number_format($price, 2); ?> USD
                            </p>
                        </div>
                    </div>
                    <a href="product-detail.php?id=<?php echo $product['pd_id']; ?>" class="btn-buy">BUY NOW</a>
                </div>
            <?php 
                }
            } else {
                echo "<p style='text-align:center; color:#ff85a2; grid-column: 1/-1; padding: 40px 0;'>No products found.</p>";
            }
            ?>
        </div>
    </main>

    <script>
    document.getElementById('clothingSearch').addEventListener('keyup', function() {
        let filter = this.value.toUpperCase();
        let productCards = document.querySelectorAll('.product-card');

        productCards.forEach(function(card) {
            let titleElement = card.querySelector('h3');
            if (titleElement) {
                let titleText = titleElement.innerText || titleElement.textContent;
                
                if (titleText.toUpperCase().indexOf(filter) > -1) {
                    card.style.display = ""; 
                } else {
                    card.style.display = "none"; 
                }
            }
        });
    });
    </script>

</body>
</html>