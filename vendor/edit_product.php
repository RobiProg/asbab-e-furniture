<?php
session_start();
require_once "../server.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$vq = mysqli_query($con, "SELECT vendor_id FROM vendors WHERE user_id=$user_id AND status='approved'");
$vrow = mysqli_fetch_assoc($vq);

if (!$vrow) die("Vendor not approved");

$vendor_id = $vrow['vendor_id'];

if (!isset($_GET['id'])) {
    header("Location: my_products.php");
    exit();
}

$product_id = (int)$_GET['id'];

/* Fetch product */
$product_q = mysqli_query($con, "
    SELECT * FROM products 
    WHERE product_id=$product_id AND vendor_id=$vendor_id
");

$product = mysqli_fetch_assoc($product_q);

if (!$product) {
    die("Product not found or access denied");
}

/* Update logic */
if (isset($_POST['update_product'])) {

    $name = mysqli_real_escape_string($con, $_POST['product_name']);
    $price = $_POST['product_price'];
    $keyword = mysqli_real_escape_string($con, $_POST['product_keyword']);
    $desc = mysqli_real_escape_string($con, $_POST['product_desc']);
    $category = $_POST['category_id'];

    mysqli_query($con, "
        UPDATE products SET
        product_name='$name',
        product_price='$price',
        product_keyword='$keyword',
        product_desc='$desc',
        category_id='$category'
        WHERE product_id=$product_id AND vendor_id=$vendor_id
    ");

    header("Location: my_products.php");
    exit();
}

/* Categories */
$cats = mysqli_query($con, "SELECT * FROM categories");
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Product</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto bg-white p-8 mt-10 rounded shadow">

<h2 class="text-2xl font-bold mb-6">Edit Product</h2>

<form method="post" class="grid grid-cols-1 md:grid-cols-2 gap-4">

<input name="product_name" value="<?= htmlspecialchars($product['product_name']) ?>" class="border p-2 rounded" required>

<input name="product_price" value="<?= $product['product_price'] ?>" class="border p-2 rounded" required>

<input name="product_keyword" value="<?= htmlspecialchars($product['product_keyword']) ?>" class="border p-2 rounded" required>

<select name="category_id" class="border p-2 rounded">
<?php while($c=mysqli_fetch_assoc($cats)): ?>
<option value="<?= $c['category_id'] ?>" <?= $c['category_id']==$product['category_id']?'selected':'' ?>>
<?= htmlspecialchars($c['category_title']) ?>
</option>
<?php endwhile; ?>
</select>

<textarea name="product_desc" class="border p-2 rounded md:col-span-2" rows="4"><?= htmlspecialchars($product['product_desc']) ?></textarea>

<div class="md:col-span-2 flex justify-end gap-4">
<a href="my_products.php" class="px-4 py-2 border rounded">Cancel</a>
<button name="update_product" class="bg-blue-600 text-white px-6 py-2 rounded">Update</button>
</div>

</form>
</div>

</body>
</html>
