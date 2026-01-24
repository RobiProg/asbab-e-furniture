<?php
session_start();
require_once "../server.php";

// Protect vendor area
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'vendor') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$vendor_q = mysqli_query($con, "SELECT vendor_id FROM vendors WHERE user_id = $user_id AND status='approved'");
$vendor_row = mysqli_fetch_assoc($vendor_q);

if (!$vendor_row) {
    die("Vendor account not approved.");
}

$vendor_id = $vendor_row['vendor_id'];

// Fetch orders related to vendor products
$query = "
SELECT 
    o.order_id,
    o.created_at,
    u.name AS customer_name,
    p.product_name,
    oi.quantity,
    oi.price,
    (oi.quantity * oi.price) AS subtotal
FROM order_items oi
JOIN products p ON oi.product_id = p.product_id
JOIN orders o ON oi.order_id = o.order_id
JOIN users u ON o.user_id = u.user_id
WHERE p.vendor_id = $vendor_id
ORDER BY o.created_at DESC
";

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Orders | Vendor Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto p-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">My Orders</h1>
        <a href="dashboard.php" class="border px-4 py-2 rounded hover:bg-gray-100">Back to Dashboard</a>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-3 border">Order ID</th>
                    <th class="p-3 border">Date</th>
                    <th class="p-3 border">Customer</th>
                    <th class="p-3 border">Product</th>
                    <th class="p-3 border">Qty</th>
                    <th class="p-3 border">Price</th>
                    <th class="p-3 border">Subtotal</th>
                </tr>
            </thead>
            <tbody>

            <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="7" class="text-center p-6 text-gray-500">No orders yet.</td>
                </tr>
            <?php endif; ?>

            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="hover:bg-gray-50">
                    <td class="p-3 border">#<?= $row['order_id'] ?></td>
                    <td class="p-3 border"><?= $row['created_at'] ?></td>
                    <td class="p-3 border"><?= htmlspecialchars($row['customer_name']) ?></td>
                    <td class="p-3 border"><?= htmlspecialchars($row['product_name']) ?></td>
                    <td class="p-3 border text-center"><?= $row['quantity'] ?></td>
                    <td class="p-3 border">৳ <?= number_format($row['price'],2) ?></td>
                    <td class="p-3 border font-semibold">৳ <?= number_format($row['subtotal'],2) ?></td>
                </tr>
            <?php endwhile; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
