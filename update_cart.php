<?php
session_start();
require_once "server.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cart_id    = (int) $_POST['cart_id'];
$product_id = (int) $_POST['product_id'];
$action     = $_POST['action'];

/* Get current quantity */
$query = "
    SELECT cart_item_id, quantity
    FROM cart_items
    WHERE cart_id = $cart_id AND product_id = $product_id
";
$result = mysqli_query($con, $query);

if (mysqli_num_rows($result) !== 1) {
    header("Location: cart.php");
    exit();
}

$item = mysqli_fetch_assoc($result);

if ($action === 'increase') {

    $new_qty = $item['quantity'] + 1;
    mysqli_query(
        $con,
        "UPDATE cart_items SET quantity = $new_qty
         WHERE cart_item_id = {$item['cart_item_id']}"
    );

} elseif ($action === 'decrease') {

    $new_qty = $item['quantity'] - 1;

    if ($new_qty <= 0) {
        mysqli_query(
            $con,
            "DELETE FROM cart_items
             WHERE cart_item_id = {$item['cart_item_id']}"
        );
    } else {
        mysqli_query(
            $con,
            "UPDATE cart_items SET quantity = $new_qty
             WHERE cart_item_id = {$item['cart_item_id']}"
        );
    }
}

header("Location: cart.php");
exit();
