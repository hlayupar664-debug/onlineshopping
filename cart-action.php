<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';

if (isset($_POST['add_to_cart'])) {
    $pd_id = (int)$_POST['pd_id'];
    $qty = (int)$_POST['qty'];
    $size = isset($_POST['selected_size']) ? trim($_POST['selected_size']) : 'None';

    $query = "SELECT * FROM tbl_product WHERE pd_id = $pd_id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
    
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $cart_item_key = $pd_id . '_' . $size;

        if (isset($_SESSION['cart'][$cart_item_key])) {
            $new_qty = $_SESSION['cart'][$cart_item_key]['qty'] + $qty;
            if ($new_qty <= $product['pd_qty']) {
                $_SESSION['cart'][$cart_item_key]['qty'] = $new_qty;
            } else {
                $_SESSION['cart'][$cart_item_key]['qty'] = $product['pd_qty']; 
            }
        } else {
            $_SESSION['cart'][$cart_item_key] = [
                'pd_id' => $product['pd_id'],
                'name' => $product['pd_name'],
                'price' => $product['pd_price'],
                'image' => $product['pd_image'],
                'size' => $size,
                'qty' => $qty
            ];
        }
    }

    header("Location: cart.php");
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'remove') {
    $key = $_GET['key'];
    if (isset($_SESSION['cart'][$key])) {
        unset($_SESSION['cart'][$key]);
    }
    header("Location: cart.php");
    exit();
}
?>