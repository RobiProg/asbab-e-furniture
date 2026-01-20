<?php
session_start();
include("server.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$order_id = (int)$_GET['order_id'];

$order_sql = "SELECT orders.*, users.name, users.email
              FROM orders
              JOIN users ON orders.user_id = users.user_id
              WHERE orders.order_id = $order_id";

$order_res = mysqli_query($con, $order_sql);
$order = mysqli_fetch_assoc($order_res);

$items_sql = "SELECT order_items.*, products.product_name
              FROM order_items
              JOIN products ON order_items.product_id = products.product_id
              WHERE order_items.order_id = $order_id";

$items_res = mysqli_query($con, $items_sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Order Details</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

<h2 class="text-2xl font-bold mb-4">Order #<?= $order_id ?></h2>

<p><strong>Customer:</strong> <?= htmlspecialchars($order['name']) ?> (<?= $order['email'] ?>)</p>
<p><strong>Total:</strong> ৳ <?= number_format($order['total_amount'],2) ?></p>
<p><strong>Status:</strong> <?= ucfirst($order['status']) ?></p>

<hr class="my-4">

<h3 class="font-bold mb-2">Products</h3>

<table class="w-full border mb-4">
<tr class="bg-gray-100">
<th class="border p-2">Product</th>
<th class="border p-2">Qty</th>
<th class="border p-2">Price</th>
</tr>

<?php while($item = mysqli_fetch_assoc($items_res)): ?>
<tr>
<td class="border p-2"><?= htmlspecialchars($item['product_name']) ?></td>
<td class="border p-2"><?= $item['quantity'] ?></td>
<td class="border p-2">৳ <?= number_format($item['price'],2) ?></td>
</tr>
<?php endwhile; ?>
</table>

<form method="post" action="update_order_status.php" class="flex gap-4 items-center">
<input type="hidden" name="order_id" value="<?= $order_id ?>">

<select name="status" class="border p-2 rounded">
<option value="pending">Pending</option>
<option value="processing">Processing</option>
<option value="shipped">Shipped</option>
<option value="delivered">Delivered</option>
<option value="cancelled">Cancelled</option>
</select>

<button class="bg-blue-600 text-white px-4 py-2 rounded">Update Status</button>
</form>

<a href="admin.php?page=orders" class="inline-block mt-4 text-blue-600">← Back to Orders</a>

</div>
</body>
</html>