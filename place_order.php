<?php
session_start();
require_once "server.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$cart_sql = "SELECT cart_id FROM cart WHERE user_id = $user_id";
$cart_res = mysqli_query($con, $cart_sql);

if (mysqli_num_rows($cart_res) == 0) {
    die("Cart empty");
}

$cart = mysqli_fetch_assoc($cart_res);
$cart_id = $cart['cart_id'];

$items_sql = "SELECT * FROM cart_items WHERE cart_id = $cart_id";
$items_res = mysqli_query($con, $items_sql);

$total = 0;
$items = [];

while ($row = mysqli_fetch_assoc($items_res)) {
    $product_id = $row['product_id'];
    $qty = $row['quantity'];

    $price_res = mysqli_query($con, "SELECT product_price FROM products WHERE product_id = $product_id");
    $price_row = mysqli_fetch_assoc($price_res);

    $price = $price_row['product_price'];
    $total += $price * $qty;

    $items[] = [
        'product_id' => $product_id,
        'qty' => $qty,
        'price' => $price
    ];
}

// Create order
$payment_method = $_POST['payment_method'];
$payment_status = ($payment_method == 'cod') ? 'pending' : 'pending';

mysqli_query($con, "INSERT INTO orders (user_id, total_amount, payment_method, payment_status)
VALUES ($user_id, $total, '$payment_method', '$payment_status')");

$order_id = mysqli_insert_id($con);

// Insert order items
foreach ($items as $item) {
    mysqli_query($con, "
        INSERT INTO order_items (order_id, product_id, quantity, price)
        VALUES ($order_id, {$item['product_id']}, {$item['qty']}, {$item['price']})
    ");
}

// Clear cart
mysqli_query($con, "DELETE FROM cart_items WHERE cart_id = $cart_id");

header("Location: order_success.php");
exit();