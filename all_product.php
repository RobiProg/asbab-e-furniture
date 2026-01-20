<?php
include("./server.php");
include("header.php"); // if you use common header
?>

<div class="max-w-7xl mx-auto pt-24 px-4">

    <h1 class="text-3xl font-bold mb-8">All Products</h1>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

    <?php
    $query = "
        SELECT p.*, c.category_title
        FROM products p
        JOIN categories c ON p.category_id = c.category_id
        ORDER BY p.product_id DESC
    ";

    $result = mysqli_query($con, $query);

    while($row = mysqli_fetch_assoc($result)):
    ?>

        <div class="bg-white rounded shadow hover:shadow-lg transition">

            <a href="product.php?product_id=<?= $row['product_id'] ?>">
                <img src="images/<?= htmlspecialchars($row['product_image1']) ?>"
                     class="w-full h-48 object-cover rounded-t">
            </a>

            <div class="p-4">
                <h2 class="font-semibold text-lg">
                    <?= htmlspecialchars($row['product_name']) ?>
                </h2>

                <p class="text-sm text-gray-500">
                    <?= htmlspecialchars($row['category_title']) ?>
                </p>

                <p class="text-green-600 font-bold mt-2">
                    ৳ <?= number_format($row['product_price'], 2) ?>
                </p>

                <a href="product_details.php?product_id=<?= $row['product_id'] ?>"
                   class="inline-block mt-3 text-blue-600 hover:underline">
                    View Details →
                </a>
            </div>

        </div>

    <?php endwhile; ?>

    </div>

</div>

<?php include("footer.php"); ?>
