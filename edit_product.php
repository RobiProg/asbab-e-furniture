<?php
include("server.php");

if (!isset($_GET['id'])) {
    echo "Invalid product";
    exit();
}

$id = (int)$_GET['id'];

/* Fetch product */
$product_q = mysqli_query($con, "SELECT * FROM products WHERE product_id=$id");
$product = mysqli_fetch_assoc($product_q);

if (!$product) {
    echo "Product not found";
    exit();
}

/* Fetch categories */
$categories = mysqli_query($con, "SELECT * FROM categories");
?>

<h2 class="text-2xl font-bold mb-6">Edit Product</h2>

<form method="post" enctype="multipart/form-data" class="space-y-4 max-w-xl">

    <input type="text" name="name" value="<?= htmlspecialchars($product['product_name']) ?>"
           class="input input-bordered w-full" required>

    <textarea name="desc" class="textarea textarea-bordered w-full" required><?= htmlspecialchars($product['product_desc']) ?></textarea>

    <input type="number" step="0.01" name="price"
           value="<?= $product['product_price'] ?>"
           class="input input-bordered w-full" required>

    <select name="category" class="select select-bordered w-full">
        <?php while($cat = mysqli_fetch_assoc($categories)): ?>
            <option value="<?= $cat['category_id'] ?>"
                <?= ($cat['category_id'] == $product['category_id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['category_title']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <div>
        <p class="mb-1">Current Image:</p>
        <img src="images/<?= $product['product_image1'] ?>" width="120" class="border rounded">
    </div>

    <input type="file" name="image" class="file-input file-input-bordered w-full">

    <button name="update_product" class="btn btn-primary">Update Product</button>

</form>

<?php
if (isset($_POST['update_product'])) {

    $name  = mysqli_real_escape_string($con, $_POST['name']);
    $desc  = mysqli_real_escape_string($con, $_POST['desc']);
    $price = $_POST['price'];
    $cat   = $_POST['category'];

    if (!empty($_FILES['image']['name'])) {

        $img = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/$img");

        $update = "UPDATE products SET
            product_name='$name',
            product_desc='$desc',
            product_price='$price',
            category_id='$cat',
            product_image1='$img'
            WHERE product_id=$id";

    } else {

        $update = "UPDATE products SET
            product_name='$name',
            product_desc='$desc',
            product_price='$price',
            category_id='$cat'
            WHERE product_id=$id";
    }

    mysqli_query($con, $update);

    echo "<script>
            alert('Product updated successfully');
            window.location='admin.php?page=products';
          </script>";
}
?>
