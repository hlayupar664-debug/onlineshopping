<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php'; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hazel Clothing | Home</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; scroll-behavior: smooth; }
        body { background-color: #fff5f6; color: #4a4a4a; }
        
        .container { width: 94%; max-width: 1200px; margin: 0 auto; }
        
       
        nav { background-color: #ffffff; border-bottom: 1px solid #ffe3e8; position: sticky; top: 0; z-index: 1000; padding: 15px 0; }
        nav .nav-container { display: flex; justify-content: space-between; align-items: center; }
        nav .logo { font-size: 20px; font-weight: 800; text-decoration: none; color: #ff6b8b; letter-spacing: 2px; }
        nav .menu a { text-decoration: none; color: #666; margin-left: 20px; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        nav .menu a:hover { color: #ff85a2; }
        nav .menu .auth-btn { background-color: #fff0f2; color: #ff85a2; padding: 6px 14px; border-radius: 15px; }

        .welcome-screen {
            height: 70vh;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            background-image: linear-gradient(rgba(255, 192, 203, 0.3), rgba(0, 0, 0, 0.4)), url('https://images.unsplash.com/photo-1483985988355-763728e1935b?q=80&w=1200');
            background-size: cover; background-position: center; text-align: center; padding: 20px;
        }
        .welcome-screen h1 { font-size: 50px; font-weight: 800; color: #fff; letter-spacing: 5px; margin-bottom: 10px; }
        .welcome-screen p { font-size: 15px; color: #fff; letter-spacing: 2px; margin-bottom: 25px; }
        .btn-shop-now { display: inline-block; background-color: #fff; color: #ff85a2; padding: 12px 35px; text-decoration: none; font-weight: 700; border-radius: 25px; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.3); }

        .cat-section { padding: 60px 0; text-align: center; }
        .store-title { font-size: 24px; font-weight: 700; color: #ff6b8b; margin-bottom: 35px; text-transform: uppercase; }
        
        .category-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .category-card {
            background: #ffffff; border: 1px solid #ffe3e8; border-radius: 12px; padding: 30px 20px;
            text-decoration: none; color: #4a4a4a; font-weight: 700; font-size: 18px; letter-spacing: 1px;
            text-transform: uppercase; box-shadow: 0 3px 10px rgba(255,133,162,0.05); transition: all 0.3s ease;
        }
        .category-card:hover { transform: translateY(-5px); background-color: #ff85a2; color: #fff; border-color: #ff85a2; }
        .category-card span { display: block; font-size: 35px; margin-bottom: 10px; }

        .modern-footer {
            background-color: #ffffff;
            border-top: 1px solid #ffe3e8;
            padding: 60px 0 40px 0;
            margin-top: 60px;
            width: 100%;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 30px;
            width: 100%;
        }
        .footer-col h3 {
            font-size: 13px;
            font-weight: 700;
            color: #000000;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 22px;
        }
        .footer-col ul { list-style: none; }
        .footer-col ul li { margin-bottom: 12px; }
        .footer-col ul li a { font-size: 13px; color: #555555; text-decoration: none; transition: color 0.2s; }
        .footer-col ul li a:hover { color: #ff85a2; }
        
        .social-icons { display: flex; gap: 22px; margin-top: 10px; }
        .social-icons a { color: #111111; font-size: 22px; text-decoration: none; transition: opacity 0.2s; }
        .social-icons a:hover { opacity: 0.7; }


        .footer-bottom-line { border: 0; border-top: 1px solid #eeeeee; margin-top: 40px; padding-top: 25px; width: 100%; }
        .footer-bottom-text { font-size: 13px; color: #777777; text-align: center; }

       
.cookie-banner {
    display: none; 
    position: fixed !important;
    bottom: 25px !important; 
    right: 25px !important;
    background: #FFFFFF !important; 
    padding: 24px !important; 
    border-radius: 16px !important; 
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08) !important; 
    z-index: 999999 !important; 
    width: 340px !important; 
    border: 1px solid #ECEEF2 !important;
    animation: cookieSlideUp 0.4s ease-out; 
}

.cookie-banner p {
    margin: 0 0 15px 0 !important; 
    color: #2B221E !important; 
    font-size: 0.95rem !important;
    line-height: 1.5 !important;
    font-weight: 500 !important;
}

.cookie-banner-btn { 
    background:  #ff85a2 !important; 
    color: #FFFFFF !important; 
    border: none !important; 
    padding: 12px 20px !important; 
    border-radius: 12px !important; 
    cursor: pointer !important; 
    width: 100% !important;
    font-weight: 700 !important;
    font-size: 0.9rem !important;
    transition: all 0.2s ease;
}

.cookie-banner-btn:hover {
    background:#777777!important; 
    transform: translateY(-1px);
}

@keyframes cookieSlideUp {
    from { 
        transform: translateY(50px); 
        opacity: 0; 
    }
    to { 
        transform: translateY(0); 
        opacity: 1; 
    }
}

@media (max-width: 1023px) {
    .cookie-banner {
        width: calc(100% - 40px) !important;
        left: 20px !important;
        right: 20px !important;
        bottom: 20px !important;
    }
}
     
        @media (max-width: 480px) {
            body { padding-top: 110px !important; }
            nav {
                position: fixed !important; top: 0 !important; left: 0 !important; width: 100% !important; z-index: 9999 !important; padding: 10px 0 !important; background-color: #ffffff !important; box-shadow: 0 2px 10px rgba(255, 133, 162, 0.1) !important;
            }
            nav .nav-container { flex-direction: column !important; gap: 8px !important; text-align: center !important; }
            nav .logo { font-size: 16px !important; letter-spacing: 1px !important; }
            nav .menu { display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: center !important; align-items: center !important; gap: 12px !important; width: 100% !important; margin-left: 0 !important; }
            nav .menu a { font-size: 11px !important; margin: 0 !important; font-weight: 700 !important; }
            nav .menu span { font-size: 11px !important; margin: 0 !important; display: inline-block !important; }
            nav .menu .auth-btn { padding: 3px 8px !important; font-size: 10px !important; }

            .footer-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 20px !important;
                text-align: left !important;
            }
            .footer-col h3 { font-size: 12px !important; margin-bottom: 12px !important; }
            .footer-col ul li { margin-bottom: 8px !important; }
            .social-icons { gap: 15px !important; }

            /* Mobile Cookie Style */
            .cookie-banner { bottom: 15px !important; border-radius: 15px !important; padding: 15px !important; }
            .cookie-content { flex-direction: column !important; text-align: center !important; }
            .cookie-btn { width: 100% !important; }
        }

        @keyframes cookieSlideUp {
            from { bottom: -100px; opacity: 0; }
            to { bottom: 20px; opacity: 1; }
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
    <div class="welcome-screen">
        <h1>HAZEL CLOTHING</h1>
        <p>FOR WOMEN • PREMIUM COLLECTION</p>
        <a href="store.php" class="btn-shop-now">EXPLORE STORE</a>
    </div>

    <main class="container cat-section">
        <h2 class="store-title">✿ Shop Our Collections ✿</h2>
        <div class="category-grid">
            <a href="store.php?type=clearance" class="category-card">
                <span style="font-size: 30px;">🛍️</span>
                <strong style="color: #ff4d73; display: block; margin-top: 5px;">Clearance 50%</strong>
            </a>
            
            <a href="store.php?type=new" class="category-card">
                <span style="font-size: 30px;">✨</span>
                <strong style="display: block; margin-top: 5px;">New Arrival</strong>
            </a>
            
            <a href="store.php?type=trending" class="category-card">
                <span style="font-size: 30px;">🔥</span>
                <strong style="display: block; margin-top: 5px;">Trending Now</strong>
            </a>
        </div>
    </main>

    <footer class="modern-footer">
        <div class="container">
            
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>Company Info</h3>
                    <ul>
                        <li><a href="#">About HAZEL</a></li>
                        <li><a href="#">Social Responsibility</a></li>
                        <li><a href="#">Fashion Blogger</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Help & Support</h3>
                    <ul>
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns & Refunds</a></li>
                        <li><a href="#">How To Order</a></li>
                        <li><a href="#">Size Guide</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Customer Care</h3>
                    <ul>
                        <li><a href="contact.php">Contact Us</a></li>
                        <li><a href="#">Payment & Tax</a></li>
                        <li><a href="#">Bonus Point</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3>Find Us On</h3>
                    <div class="social-icons">
                        <a href="https://facebook.com" target="_blank"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://instagram.com" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://tiktok.com" target="_blank"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom-line">
                <p class="footer-bottom-text">&copy; 2026 Hazel Clothing. All Rights Reserved. 👗</p>
            </div>

        </div>
    </footer>

<div id="mainCookieBanner" class="cookie-banner">
    <p>We use cookies to optimize your browsing experience. 🍪</p>
    <button onclick="triggerAcceptCookies()" class="cookie-banner-btn">Accept Cookies</button>
</div>

    <script>
window.addEventListener("DOMContentLoaded", function() {
    const cookieBanner = document.getElementById("mainCookieBanner");
    if (sessionStorage.getItem("cookie_accepted") !== "true") {
        cookieBanner.style.setProperty('display', 'block', 'important');
    } else {
        cookieBanner.style.setProperty('display', 'none', 'important');
    }
});

function triggerAcceptCookies() { 
    sessionStorage.setItem("cookie_accepted", "true"); 
    document.getElementById("mainCookieBanner").style.setProperty('display', 'none', 'important'); 
}
    </script>

</body>
</html>