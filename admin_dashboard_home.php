<?php
// totals
$total_orders = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM orders"))[0];
$total_products = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM products"))[0];
$total_users = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM users WHERE role='customer'"))[0];
$total_revenue = mysqli_fetch_row(mysqli_query($con, "SELECT IFNULL(SUM(total_amount),0) FROM orders WHERE status='delivered'")
)[0];

?>

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<!-- Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

<div class="bg-white p-5 rounded shadow">
<h2 class="text-gray-500">Orders</h2>
<p class="text-3xl font-bold"><?= $total_orders ?></p>
</div>

<div class="bg-white p-5 rounded shadow">
<h2 class="text-gray-500">Revenue</h2>
<p class="text-3xl font-bold">৳ <?= number_format($total_revenue,2) ?></p>
</div>

<div class="bg-white p-5 rounded shadow">
<h2 class="text-gray-500">Products</h2>
<p class="text-3xl font-bold"><?= $total_products ?></p>
</div>

<div class="bg-white p-5 rounded shadow">
<h2 class="text-gray-500">Customers</h2>
<p class="text-3xl font-bold"><?= $total_users ?></p>
</div>

</div>

<!-- Recent Orders -->
<h2 class="text-xl font-semibold mb-4">Recent Orders</h2>

<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full">
<tr class="bg-gray-100">
<th class="p-3">Order</th>
<th class="p-3">Customer</th>
<th class="p-3">Total</th>
<th class="p-3">Status</th>
</tr>

<?php
$res = mysqli_query($con,"
SELECT orders.order_id, users.name, orders.total_amount, orders.status
FROM orders
JOIN users ON users.user_id = orders.user_id
ORDER BY orders.created_at DESC
LIMIT 5
");

while($row=mysqli_fetch_assoc($res)):
?>
<tr class="border-t">
<td class="p-3">#<?= $row['order_id'] ?></td>
<td class="p-3"><?= htmlspecialchars($row['name']) ?></td>
<td class="p-3">৳ <?= number_format($row['total_amount'],2) ?></td>
<td class="p-3"><?= ucfirst($row['status']) ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>
