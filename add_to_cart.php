<?php
session_start();
require_once "server.php";
if (!isset($_POST['product_id']) || (int)$_POST['product_id'] <= 0) {
    die("Invalid product");
}


/* 1. Check login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['add_to_cart'])) {

    $user_id    = $_SESSION['user_id'];
    $product_id = (int) $_POST['product_id'];

    /* 2. Check if user already has a cart */
    $cart_query = "SELECT cart_id FROM cart WHERE user_id = $user_id";
    $cart_result = mysqli_query($con, $cart_query);

    if (mysqli_num_rows($cart_result) > 0) {
        $cart_row = mysqli_fetch_assoc($cart_result);
        $cart_id  = $cart_row['cart_id'];
    } else {
        /* 3. Create cart */
        $create_cart = "INSERT INTO cart (user_id) VALUES ($user_id)";
        mysqli_query($con, $create_cart);
        $cart_id = mysqli_insert_id($con);
    }

    /* 4. Check if product already in cart */
    $item_query = "
        SELECT cart_item_id, quantity 
        FROM cart_items 
        WHERE cart_id = $cart_id AND product_id = $product_id
    ";
    $item_result = mysqli_query($con, $item_query);

    if (mysqli_num_rows($item_result) > 0) {

        /* 5. Increase quantity */
        $item_row = mysqli_fetch_assoc($item_result);
        $new_qty  = $item_row['quantity'] + 1;

        $update_qty = "
            UPDATE cart_items 
            SET quantity = $new_qty 
            WHERE cart_item_id = {$item_row['cart_item_id']}
        ";
        mysqli_query($con, $update_qty);

    } else {

        /* 6. Insert new cart item */
        $insert_item = "
            INSERT INTO cart_items (cart_id, product_id, quantity)
            VALUES ($cart_id, $product_id, 1)
        ";
        mysqli_query($con, $insert_item);
    }

    /* 7. Redirect back */
    header("Location: cart.php");
    exit();
}
