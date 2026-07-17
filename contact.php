<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php'; 

$msg_status = "";


if (isset($_POST['send_message'])) {
    if (!isset($_SESSION['username'])) {
        header("Location: login.php");
        exit();
    }

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
 
    $sql = "INSERT INTO tbl_message (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if (mysqli_query($conn, $sql)) {
        $msg_status = "Thank you! Your message has been sent to Admin. ♥";
    } else {
        $msg_status = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hazel Clothing | Contact Us</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; color: #4a4a4a; }
        .container { width: 94%; max-width: 1200px; margin: 0 auto; }
        
        nav { background-color: #ffffff; border-bottom: 1px solid #ffe3e8; padding: 15px 0; margin-bottom: 40px; position: sticky; top: 0; z-index: 1000; }
        nav .nav-container { display: flex; justify-content: space-between; align-items: center; }
        nav .logo { font-size: 20px; font-weight: 800; text-decoration: none; color: #ff6b8b; letter-spacing: 2px; }
        nav .menu a { text-decoration: none; color: #666; margin-left: 20px; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        nav .menu a:hover { color: #ff85a2; }
        nav .menu .auth-btn { background-color: #fff0f2; color: #ff85a2; padding: 6px 14px; border-radius: 15px; }

        .contact-wrapper { display: flex; gap: 40px; margin-top: 20px; margin-bottom: 60px; }
 
        .contact-info { flex: 1; background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.05); }
        .contact-info h2 { color: #ff6b8b; font-size: 24px; margin-bottom: 15px; font-weight: 700; text-transform: uppercase; }
        .contact-info p { color: #777; font-size: 14px; line-height: 1.6; margin-bottom: 30px; }
        
        .info-item { display: flex; align-items: center; gap: 15px; margin-bottom: 20px; }
        .info-icon { font-size: 24px; background: #fff0f2; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 50px; color: #ff85a2; }
        .info-text h4 { font-size: 14px; color: #333; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-text p { font-size: 14px; color: #666; margin-bottom: 0; }

        .map-container { width: 100%; height: 220px; border-radius: 8px; overflow: hidden; border: 1px solid #ffe3e8; margin-top: 25px; margin-bottom: 25px; }
        .map-container iframe { width: 100%; height: 100%; border: 0; }

        .contact-form { flex: 1.2; background: #fff; padding: 30px; border-radius: 12px; border: 1px solid #ffe3e8; box-shadow: 0 4px 15px rgba(255, 133, 162, 0.05); }
        .contact-form h3 { color: #ff6b8b; font-size: 20px; margin-bottom: 25px; font-weight: 700; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #666; margin-bottom: 8px; text-transform: uppercase; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ffe3e8; background-color: #fff5f6; border-radius: 8px; font-size: 14px; color: #4a4a4a; outline: none; }
        .form-control:focus { border-color: #ff85a2; background-color: #fff; }
        
        textarea.form-control { resize: none; height: 120px; }
        .btn-send { background-color: #ff85a2; color: #fff; border: none; padding: 12px 30px; font-size: 13px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; border-radius: 25px; cursor: pointer; box-shadow: 0 4px 12px rgba(255, 133, 162, 0.2); }
        .btn-send:hover { background-color: #ff4d73; }
        
        .alert-success { background-color: #d4edda; color: #155724; padding: 15px; border-radius: 8px; font-size: 14px; font-weight: 600; margin-bottom: 20px; text-align: center; border: 1px solid #c3e6cb; }

        .login-required-box {
            text-align: center;
            padding: 40px 20px;
            background-color: #fff5f6;
            border: 2px dashed #ffb3c1;
            border-radius: 10px;
        }
        .login-required-box p {
            font-size: 15px;
            color: #ff4d73;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .btn-login-now {
            display: inline-block;
            background-color: #ff85a2;
            color: #fff;
            text-decoration: none;
            padding: 10px 25px;
            font-size: 13px;
            font-weight: 700;
            border-radius: 20px;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(255, 133, 162, 0.2);
        }
        .btn-login-now:hover {
            background-color: #ff4d73;
        }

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
        .footer-col ul {
            list-style: none;
        }
        .footer-col ul li {
            margin-bottom: 12px;
        }
        .footer-col ul li a {
            font-size: 13px;
            color: #555555;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-col ul li a:hover {
            color: #ff85a2;
        }
        
        .social-icons {
            display: flex;
            gap: 22px;
            margin-top: 10px;
        }
        .social-icons a {
            color: #111111;
            font-size: 22px;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .social-icons a:hover {
            opacity: 0.7;
        }

        .footer-bottom-line {
            border: 0;
            border-top: 1px solid #eeeeee;
            margin-top: 40px;
            padding-top: 25px;
            width: 100%;
        }
        .footer-bottom-text {
            font-size: 13px;
            color: #777777;
            text-align: center;
        }

        @media (max-width: 768px) {
            .contact-wrapper { flex-direction: column; gap: 30px; }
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
        <?php if (!empty($msg_status)) { ?>
            <div class="alert-success"><?php echo $msg_status; ?></div>
        <?php } ?>

        <div class="contact-wrapper">
            <div class="contact-info">
                <h2>Get In Touch</h2>
                <p>Have questions about sizes, shipping, or custom orders? Drop us a message or reach out via our phone. We're here to help you shine! ✨</p>
                
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3819.588523588237!2d96.13836057597143!3d16.803491783993358!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1eb44999b72c5%3A0xad1b459a01c2e335!2sPanchan%20Tower!5e0!3m2!1sen!2smm!4v1718640000000!5m2!1sen!2smm" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">📞</div>
                    <div class="info-text">
                        <h4>Call Us Directly</h4>
                        <p>+95 9 123 456 789</p>
                    </div>
                </div>
                
                <div class="info-item">
                    <div class="info-icon">✉️</div>
                    <div class="info-text">
                        <h4>Email Support</h4>
                        <p>hello@hazelclothing.com</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-icon"><i class="fa-solid fa-location-dot"></i></div>
                    <div class="info-text">
                        <h4>Location</h4>
                        <p>Panchan Tower, Bargayar street, SanChaung Township, Yangon, Myanmar</p>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <h3>♥ Send Us A Message ♥</h3>
                
                <?php 
       
                if (isset($_SESSION['username'])) { 
                ?>
                    <form action="contact.php" method="POST">
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" class="form-control" placeholder="How can we help you, gorgeous?" required></textarea>
                        </div>
                        <button type="submit" name="send_message" class="btn-send">Send Message ✉️</button>
                    </form>
                <?php 
                } else { 
                ?>
                    <div class="login-required-box">
                        <p>🔒 Please login first to send a message to our store!</p>
                        <a href="login.php" class="btn-login-now">Login Now 🔑</a>
                    </div>
                <?php 
                } 
                ?>
            </div>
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
                <p class="footer-bottom-text">© 2026 Hazel Clothing. All Rights Reserved. 👗</p>
            </div>
        </div>
    </footer>

</body>
</html>