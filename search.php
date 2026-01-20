<?php
session_start();
include("server.php");

if (!isset($_GET['q'])) {
    header("Location: index.php");
    exit();
}

$search = mysqli_real_escape_string($con, $_GET['q']);

$query = "
    SELECT * FROM products
    WHERE product_name LIKE '%$search%'
       OR product_keyword LIKE '%$search%'
";

$result = mysqli_query($con, $query);
?>

<?php include "header.php"; ?>

<div class="max-w-7xl mx-auto p-6">

    <h2 class="text-2xl font-bold mb-6">
        Search results for: "<?php echo htmlspecialchars($search); ?>"
    </h2>

    <?php if (mysqli_num_rows($result) == 0): ?>

        <p class="text-gray-600">No products found.</p>

    <?php else: ?>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        <?php while ($row = mysqli_fetch_assoc($result)): ?>

            <div class="bg-white rounded shadow p-4">

                <img src="images/<?php echo $row['product_image1']; ?>"
                     class="w-full h-48 object-cover rounded mb-3">

                <h3 class="font-semibold text-lg">
                    <?php echo htmlspecialchars($row['product_name']); ?>
                </h3>

                <p class="text-green-600 font-bold mb-2">
                    ৳ <?php echo number_format($row['product_price'], 2); ?>
                </p>

                <a href="product_details.php?product_id=<?php echo $row['product_id']; ?>"
                   class="inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    View
                </a>

            </div>

        <?php endwhile; ?>

        </div>

    <?php endif; ?>

</div>

<?php include "footer.php"; ?>
