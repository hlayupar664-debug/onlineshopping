<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You | Hazel Clothing</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: #fff5f6; display: flex; justify-content: center; align-items: center; height: 100vh; text-align: center; }
        .thankyou-card { background: #fff; padding: 40px; border-radius: 16px; border: 1px solid #ffe3e8; box-shadow: 0 4px 20px rgba(255, 133, 162, 0.15); max-width: 450px; width: 90%; }
        .icon { font-size: 50px; color: #ff6b8b; margin-bottom: 15px; }
        h2 { color: #ff6b8b; margin-bottom: 10px; font-size: 24px; }
        p { color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 25px; }
        

        .coupon-box { background: dashed 2px #ff85a2; background-color: #fff0f2; padding: 15px; border-radius: 8px; margin-bottom: 25px; }
        .coupon-title { font-size: 12px; font-weight: 700; color: #ff4d73; text-transform: uppercase; letter-spacing: 1px; }
        .coupon-code { font-size: 22px; font-weight: 800; color: #333; margin: 8px 0; letter-spacing: 2px; }
        .coupon-desc { font-size: 11px; color: #888; }
        
        .btn-home { display: inline-block; background-color: #ff85a2; color: #fff; text-decoration: none; padding: 12px 30px; border-radius: 25px; font-size: 13px; font-weight: 700; text-transform: uppercase; transition: background 0.2s; }
        .btn-home:hover { background-color: #ff4d73; }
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

    <div class="thankyou-card">
        <div class="icon">🎉</div>
        <h2>Thank You For Your Order!</h2>
        <p> SEE YOU AGAIN <p>
        <a href="index.php" class="btn-home">Back To Shop</a>
    </div>

</body>
</html>