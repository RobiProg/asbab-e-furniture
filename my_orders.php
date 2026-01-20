<?php
session_start();
include("server.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY created_at DESC";
$result = mysqli_query($con, $query);
?>

<?php
include("header.php");
?>

<div class="max-w-5xl mx-auto bg-white p-6 rounded shadow mb-20">
<h1 class="text-2xl font-bold mb-6">My Orders</h1>

<?php if (mysqli_num_rows($result) == 0): ?>
<p>You have no orders yet.</p>
<?php else: ?>

<table class="w-full border-collapse">
<tr class="bg-gray-100">
<th class="p-3 border">Order ID</th>
<th class="p-3 border">Total</th>
<th class="p-3 border">Status</th>
<th class="p-3 border">Date</th>
<th class="p-3 border">Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr>
<td class="p-3 border">#<?= $row['order_id'] ?></td>
<td class="p-3 border">৳ <?= number_format($row['total_amount'],2) ?></td>
<td class="p-3 border"><?= ucfirst($row['status']) ?></td>
<td class="p-3 border"><?= $row['created_at'] ?></td>
<td class="p-3 border">
<a href="order_details.php?order_id=<?= $row['order_id'] ?>" class="text-blue-600">View</a>
</td>
</tr>
<?php endwhile; ?>
</table>

<?php endif; ?>

</div>
<?php
include("footer.php");
?>