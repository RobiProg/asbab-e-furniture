<?php
session_start();
include("server.php");


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
header("Location: login.php");
exit();
}


$order_id = (int)$_POST['order_id'];
$status = $_POST['status'];


mysqli_query($con, "UPDATE orders SET status='$status' WHERE order_id=$order_id");


header("Location: admin_order_details.php?order_id=$order_id");
exit();