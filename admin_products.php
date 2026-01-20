<?php
$result = mysqli_query($con, "
    SELECT p.product_id, p.product_name, p.product_price, c.category_title
    FROM products p
    JOIN categories c ON p.category_id = c.category_id
    ORDER BY p.product_id DESC
");
?>

<h2 class="text-2xl font-bold mb-6">Manage Products</h2>

<div class="overflow-x-auto bg-white rounded shadow">
<table class="w-full border-collapse">
<tr class="bg-gray-100">
    <th class="p-3 border">ID</th>
    <th class="p-3 border">Name</th>
    <th class="p-3 border">Category</th>
    <th class="p-3 border">Price</th>
    <th class="p-3 border">Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)): ?>
<tr class="hover:bg-gray-50">
    <td class="p-3 border"><?= $row['product_id'] ?></td>
    <td class="p-3 border"><?= htmlspecialchars($row['product_name']) ?></td>
    <td class="p-3 border"><?= htmlspecialchars($row['category_title']) ?></td>
    <td class="p-3 border">৳ <?= number_format($row['product_price'],2) ?></td>
    <td class="p-3 border space-x-2">

        <a href="admin.php?page=edit_product&id=<?= $row['product_id'] ?>"
           class="text-blue-600 hover:underline">Edit</a>

        <a href="delete_product.php?id=<?= $row['product_id'] ?>"
           onclick="return confirm('Delete this product?')"
           class="text-red-600 hover:underline">Delete</a>

    </td>
</tr>
<?php endwhile; ?>
</table>
</div>
