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

// Fetch vendor products
$result = mysqli_query($con, "
    SELECT p.product_id, p.product_name, p.product_price, c.category_title, p.product_image1
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    WHERE p.vendor_id = $vendor_id
    ORDER BY p.product_id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Products | Vendor Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto p-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">My Products</h1>
        <a href="add_product.php" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            + Add Product
        </a>
    </div>

    <div class="overflow-x-auto bg-white rounded shadow">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-3 border">Image</th>
                    <th class="p-3 border">Name</th>
                    <th class="p-3 border">Category</th>
                    <th class="p-3 border">Price</th>
                    <th class="p-3 border">Actions</th>
                </tr>
            </thead>
            <tbody>

            <?php if (mysqli_num_rows($result) == 0): ?>
                <tr>
                    <td colspan="5" class="text-center p-6 text-gray-500">No products found.</td>
                </tr>
            <?php endif; ?>

            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr class="hover:bg-gray-50">

                    <td class="p-3 border">
                        <img src="../images/<?= htmlspecialchars($row['product_image1']) ?>" 
                             class="w-16 h-16 object-cover rounded">
                    </td>

                    <td class="p-3 border">
                        <?= htmlspecialchars($row['product_name']) ?>
                    </td>

                    <td class="p-3 border">
                        <?= htmlspecialchars($row['category_title']) ?>
                    </td>

                    <td class="p-3 border">
                        ৳ <?= number_format($row['product_price'], 2) ?>
                    </td>

                    <td class="p-3 border space-x-3">
                        <a href="edit_product.php?id=<?= $row['product_id'] ?>"
                           class="text-blue-600 hover:underline">Edit</a>

                        <a href="delete_product.php?id=<?= $row['product_id'] ?>"
                           onclick="return confirm('Delete this product?')"
                           class="text-red-600 hover:underline">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>
