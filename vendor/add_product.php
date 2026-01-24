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


// Fetch categories
$categories = mysqli_query($con, "SELECT * FROM categories ORDER BY category_title ASC");

if (isset($_POST['add_product'])) {

    $product_name     = mysqli_real_escape_string($con, $_POST['product_name']);
    $category_id      = (int)$_POST['category_id'];
    $product_keyword  = mysqli_real_escape_string($con, $_POST['product_keyword']);
    $product_desc     = mysqli_real_escape_string($con, $_POST['product_desc']);
    $product_price    = (float)$_POST['product_price'];

    // Images
    $image1 = $_FILES['product_image1']['name'];
    $image2 = $_FILES['product_image2']['name'];
    $image3 = $_FILES['product_image3']['name'];

    $tmp1 = $_FILES['product_image1']['tmp_name'];
    $tmp2 = $_FILES['product_image2']['tmp_name'];
    $tmp3 = $_FILES['product_image3']['tmp_name'];

    if ($product_name == '' || $category_id == 0 || $product_keyword == '' || $product_desc == '' || $product_price == '' || $image1 == '' || $image2 == '' || $image3 == '') {
        $error = "All fields are required";
    } else {

        move_uploaded_file($tmp1, "../images/$image1");
        move_uploaded_file($tmp2, "../images/$image2");
        move_uploaded_file($tmp3, "../images/$image3");

        $insert = "INSERT INTO products
            (product_name, category_id, product_keyword, product_desc, product_image1, product_image2, product_image3, product_price, vendor_id, created_at)
            VALUES
            ('$product_name', $category_id, '$product_keyword', '$product_desc', '$image1', '$image2', '$image3', $product_price, $vendor_id, NOW())";

        mysqli_query($con, $insert);

        header("Location: ../vendor/dashboard.php?product_added=1");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product | Vendor Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-8 rounded-lg shadow">

    <h2 class="text-3xl font-bold mb-6">Add New Product</h2>

    <?php if (!empty($error)): ?>
        <div class="bg-red-100 text-red-700 p-3 mb-4 rounded"><?= $error ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div>
            <label class="block mb-1 font-medium">Product Name</label>
            <input type="text" name="product_name" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Category</label>
            <select name="category_id" class="w-full border p-2 rounded" required>
                <option value="">Select category</option>
                <?php while($cat = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?= $cat['category_id'] ?>">
                        <?= htmlspecialchars($cat['category_title']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div>
            <label class="block mb-1 font-medium">Product Keywords</label>
            <input type="text" name="product_keyword" class="w-full border p-2 rounded" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Product Price (৳)</label>
            <input type="number" step="0.01" name="product_price" class="w-full border p-2 rounded" required>
        </div>

        <div class="md:col-span-2">
            <label class="block mb-1 font-medium">Product Description</label>
            <textarea name="product_desc" rows="4" class="w-full border p-2 rounded" required></textarea>
        </div>

        <div>
            <label class="block mb-1 font-medium">Image 1</label>
            <input type="file" name="product_image1" class="w-full" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Image 2</label>
            <input type="file" name="product_image2" class="w-full" required>
        </div>

        <div>
            <label class="block mb-1 font-medium">Image 3</label>
            <input type="file" name="product_image3" class="w-full" required>
        </div>

        <div class="md:col-span-2 flex justify-end gap-4">
            <a href="../vendor/dashboard.php" class="px-6 py-2 border rounded">Cancel</a>
            <button type="submit" name="add_product" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                Add Product
            </button>
        </div>

    </form>

</div>

</body>
</html>
