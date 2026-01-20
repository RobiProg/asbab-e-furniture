<?php
session_start();
include("server.php");


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_id = (int)$_GET['order_id'];

$order_sql = "SELECT * FROM orders WHERE order_id=$order_id AND user_id=$user_id";
$order_res = mysqli_query($con, $order_sql);

if (mysqli_num_rows($order_res) == 0) {
    die("Order not found");
}

$order = mysqli_fetch_assoc($order_res);

$items_sql = "SELECT order_items.*, products.product_name
FROM order_items
JOIN products ON products.product_id = order_items.product_id
WHERE order_items.order_id = $order_id";

$items_res = mysqli_query($con, $items_sql);
?>

<?php
include("header.php");
?>

<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow mb-20 mt-10">

<h2 class="text-xl font-bold mb-4">Order #<?= $order_id ?></h2>
<p>Status: <strong><?= ucfirst($order['status']) ?></strong></p>
<p>Total: ৳ <?= number_format($order['total_amount'],2) ?></p>

<table class="w-full mt-4 border">
<tr class="bg-gray-100">
<th class="p-2 border">Product</th>
<th class="p-2 border">Qty</th>
<th class="p-2 border">Price</th>
</tr>

<?php while($item = mysqli_fetch_assoc($items_res)): ?>
<tr>
<td class="p-2 border"><?= htmlspecialchars($item['product_name']) ?></td>
<td class="p-2 border"><?= $item['quantity'] ?></td>
<td class="p-2 border">৳ <?= number_format($item['price'],2) ?></td>
</tr>
<?php endwhile; ?>
</table>

<a href="my_orders.php" class="inline-block mt-4 text-blue-600">← Back to My Orders</a>

</div>
<?php
include("footer.php");
?>