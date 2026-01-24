<?php
include("server.php");

$id = $_GET['id'];
$action = $_GET['action'];

$status = ($action=='approve') ? 'approved' : 'rejected';

mysqli_query($con, "UPDATE vendors SET status='$status' WHERE vendor_id=$id");

if ($action=='approve') {
    mysqli_query($con, "
    UPDATE users u
    JOIN vendors v ON u.user_id=v.user_id
    SET u.role='vendor'
    WHERE v.vendor_id=$id
    ");
}

header("Location: admin.php?page=vendors");
