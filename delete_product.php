<?php
include("server.php");

$id = (int)$_GET['id'];

mysqli_query($con, "DELETE FROM products WHERE product_id=$id");

header("Location: admin.php?page=products");
exit;
