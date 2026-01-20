<?php
include("./server.php");

?>
<?php
include("header.php");
?>

<div class="max-w-7xl mx-auto my-20">
    <?php 
    if(isset($_GET['category_id']))
{
    $category_id = $_GET['category_id'];
    $selectQuery = "select * from `categories` where category_id = $category_id ";
    $resultQuery = mysqli_query($con,$selectQuery);
    $row = mysqli_fetch_assoc($resultQuery);
    echo  "<h1 class='text-3xl font-bold mb-8 text-gray-800 text-center my-10'>".'Our '.
        $row['category_title'].' Furniture'.
    "</h1>";
    $select_category_product_query = "select * from products where category_id = $category_id";
    $result_elect_category_product_query = mysqli_query($con,$select_category_product_query);
    while($row_product = mysqli_fetch_assoc($result_elect_category_product_query))
    {
        $product_image1 = $row_product['product_image1'];
       $product_name = $row_product['product_name'];
        $product_desc = $row_product['product_desc'];
         $product_price = $row_product['product_price'];
         $product_id = $row_product['product_id'];
       
        echo "<div class='grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6'>

        <!-- PRODUCT CARD -->
        <div class='bg-white rounded-lg shadow hover:shadow-lg transition'>
            <img src='images/$product_image1' alt='Chair'
                 class='w-full h-48 object-cover rounded-t-lg'>

            <div class='p-4'>
                <h2 class='text-lg font-semibold text-gray-800'>
                     $product_name
                </h2>

                <p class='text-sm text-gray-600 mt-2'>
                    $product_desc
                </p>

                <div class='mt-4 flex items-center justify-between'>
                    <span class='text-xl font-bold text-green-600'>
                        ৳ $product_price
                    </span>

                    <a href='product_details.php?product_id=$product_id'>
                        <button class='bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition'>
                         View
                        </button>
                    </a>

                </div>
            </div>
        </div>

        <!-- COPY CARD FOR MORE PRODUCTS -->

    </div>";
    }

}
    ?>

    

    <!-- PRODUCT GRID -->
    
</div>

<?php
include("footer.php");
?>
