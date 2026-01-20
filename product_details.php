<?php
include("./server.php");
?>
<?php
include("header.php");
?>
    <?php
    if(isset($_GET['product_id']))
    {
        $product_id = $_GET['product_id'];
        $select_product_details_query = "select * from `products` where product_id = $product_id";
        $result_query = mysqli_query($con,$select_product_details_query);
        $row_product_detail = mysqli_fetch_assoc($result_query);
        $product_image1 = $row_product_detail['product_image1'];
        $product_image2 = $row_product_detail['product_image2'];
        $product_image3 = $row_product_detail['product_image3'];

        $product_name = $row_product_detail['product_name'];
        $product_desc = $row_product_detail['product_desc'];
        $product_price = $row_product_detail['product_price'];
        $category_id = $row_product_detail['category_id'];

        echo "<div class='max-w-7xl mx-auto p-8 bg-white mt-10 rounded shadow'>

    <div class='grid grid-cols-1 md:grid-cols-2 gap-10'>

        <!-- IMAGE GALLERY -->
        <div>

            <!-- MAIN IMAGE -->
            <img id='mainImage'
                 src='images/$product_image1'
                 class='w-full h-96 object-cover rounded mb-4 border'>

            <!-- THUMBNAILS -->
            <div class='flex gap-4'>
                <img src='images/$product_image1'
                     onclick='changeImage(this.src)'
                     class='w-24 h-24 object-cover rounded cursor-pointer border hover:border-blue-500'>

                <img src='images/$product_image2'
                     onclick='changeImage(this.src)'
                     class='w-24 h-24 object-cover rounded cursor-pointer border hover:border-blue-500'>

                <img src='images/$product_image3'
                     onclick='changeImage(this.src)'
                     class='w-24 h-24 object-cover rounded cursor-pointer border hover:border-blue-500'>
            </div>

        </div>

        <!-- PRODUCT DETAILS -->
        <div>
            <h1 class='text-3xl font-bold text-gray-800 mb-4'>
                $product_name
            </h1>

            <p class='text-xl text-green-600 font-semibold mb-4'>
                ৳ $product_price
            </p>

            <p class='text-gray-600 mb-6 leading-relaxed'>
                $product_desc
            </p>

            <!-- ACTION BUTTONS -->
            <div class='flex gap-4'>
                <form method='post' action='add_to_cart.php'>
                    <input type='hidden' name='product_id' value='{$product_id}'>
                    <button type='submit' name='add_to_cart' class='bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 transition'>
                     Add to Cart
                    </button>
                </form>


                <a href='category.php?category_id=$category_id'
                   class='border border-gray-400 px-6 py-3 rounded hover:bg-gray-100 transition'>
                    Back to Products
                </a>
            </div>
        </div>

    </div>

</div>
";
        
    }
    
    ?>


<!-- SIMPLE JS -->
<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}
</script>

<?php
include("footer.php");
?>
