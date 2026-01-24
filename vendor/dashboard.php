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

// Stats
$total_products = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM products WHERE vendor_id=$vendor_id"))[0] ?? 0;
$total_orders   = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM order_items oi JOIN products p ON oi.product_id=p.product_id WHERE p.vendor_id=$vendor_id"))[0] ?? 0;
$total_earnings = mysqli_fetch_row(mysqli_query($con, "SELECT IFNULL(SUM(oi.quantity*oi.price),0) FROM order_items oi JOIN products p ON oi.product_id=p.product_id WHERE p.vendor_id=$vendor_id"))[0] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vendor Dashboard | Asbab</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white p-6">
        <h2 class="text-2xl font-bold mb-8">Vendor Panel</h2>
        <nav class="space-y-3">
            <a href="../vendor/dashboard.php" class="block px-4 py-2 bg-gray-700 rounded">Dashboard</a>
            <a href="add_product.php" class="block px-4 py-2 hover:bg-gray-700 rounded">Add Product</a>
            <a href="my_products.php" class="block px-4 py-2 hover:bg-gray-700 rounded">My Products</a>
            <a href="orders.php" class="block px-4 py-2 hover:bg-gray-700 rounded">Orders</a>
            <a href="../vendor/dashboard.php" class="block px-4 py-2 hover:bg-gray-700 rounded">Earnings</a>
            <a href="../logout.php" class="block px-4 py-2 text-red-400 hover:bg-gray-700 rounded">Logout</a>
        </nav>
    </aside>

    <!-- Main content -->
    <main class="flex-1 p-8">

        <h1 class="text-3xl font-bold mb-6">Welcome, <?= htmlspecialchars($_SESSION['name']) ?></h1>

        <!-- Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
            <div class="bg-white p-6 rounded shadow">
                <p class="text-gray-500">Products</p>
                <h2 class="text-3xl font-bold"><?= $total_products ?></h2>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <p class="text-gray-500">Orders</p>
                <h2 class="text-3xl font-bold"><?= $total_orders ?></h2>
            </div>

            <div class="bg-white p-6 rounded shadow">
                <p class="text-gray-500">Earnings</p>
                <h2 class="text-3xl font-bold">৳ <?= number_format($total_earnings,2) ?></h2>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Recent Orders</h2>

            <table class="w-full border-collapse">
                <tr class="bg-gray-100">
                    <th class="p-2 border">Order ID</th>
                    <th class="p-2 border">Product</th>
                    <th class="p-2 border">Qty</th>
                    <th class="p-2 border">Price</th>
                    <th class="p-2 border">Date</th>
                </tr>

                <?php
                $orders = mysqli_query($con, "
                    SELECT oi.*, p.product_name, o.created_at, o.order_id
                    FROM order_items oi
                    JOIN products p ON oi.product_id = p.product_id
                    JOIN orders o ON oi.order_id = o.order_id
                    WHERE p.vendor_id = $vendor_id
                    ORDER BY o.created_at DESC
                    LIMIT 5
                ");

                while($row = mysqli_fetch_assoc($orders)):
                ?>
                <tr>
                    <td class="p-2 border">#<?= $row['order_id'] ?></td>
                    <td class="p-2 border"><?= htmlspecialchars($row['product_name']) ?></td>
                    <td class="p-2 border"><?= $row['quantity'] ?></td>
                    <td class="p-2 border">৳ <?= number_format($row['price'],2) ?></td>
                    <td class="p-2 border"><?= $row['created_at'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    </main>

</div>

</body>
</html>


