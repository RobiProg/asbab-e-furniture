<?php
session_start();
require_once "../server.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: my_products.php");
    exit();
}

$product_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

/* Get vendor_id */
$vq = mysqli_query($con, "SELECT vendor_id FROM vendors WHERE user_id=$user_id AND status='approved'");
$vrow = mysqli_fetch_assoc($vq);

if (!$vrow) {
    die("Vendor not approved");
}

$vendor_id = $vrow['vendor_id'];

/* Delete only vendor's product */
mysqli_query($con, "
    DELETE FROM products 
    WHERE product_id=$product_id AND vendor_id=$vendor_id
");

header("Location: my_products.php");
exit();
