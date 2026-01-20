<?php
 echo "ADMIN ORDERS PAGE LOADED";

include("./server.php");
$query = "SELECT orders.*, users.name, users.email
          FROM orders
          JOIN users ON orders.user_id = users.user_id
          ORDER BY orders.created_at DESC";

$result = mysqli_query($con, $query);
?>

<h2 class="text-2xl font-bold mb-6">All Orders</h2>

<div class="overflow-x-auto bg-white rounded shadow">
<table class="w-full border-collapse">
<thead>
<tr class="bg-gray-100">
    <th class="p-3 border">Order ID</th>
    <th class="p-3 border">Customer</th>
    <th class="p-3 border">Total</th>
    <th class="p-3 border">Status</th>
    <th class="p-3 border">Date</th>
    <th class="p-3 border">Action</th>
</tr>
</thead>
<tbody>

<?php while ($row = mysqli_fetch_assoc($result)): ?>
<tr class="hover:bg-gray-50">
    <td class="p-3 border">#<?= $row['order_id'] ?></td>
    <td class="p-3 border">
        <?= htmlspecialchars($row['name']) ?><br>
        <small class="text-gray-500"><?= $row['email'] ?></small>
    </td>
    <td class="p-3 border">৳ <?= number_format($row['total_amount'],2) ?></td>
    <td class="p-3 border">
        <span class="px-2 py-1 rounded text-sm bg-blue-100 text-blue-700">
            <?= ucfirst($row['status']) ?>
        </span>
    </td>
    <td class="p-3 border"><?= $row['created_at'] ?></td>
    <td class="p-3 border">
        <a href="admin_order_details.php?order_id=<?= $row['order_id'] ?>"
           class="text-blue-600 hover:underline">View</a>
    </td>
</tr>
<?php endwhile; ?>

</tbody>
</table>
</div>