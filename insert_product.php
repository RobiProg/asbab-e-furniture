<?php
include("./server.php");
if(isset($_POST['insert_product']))
{
    $product_name = $_POST['product_name'];
    $product_category = $_POST['product_category'];
    $product_keyword = $_POST['product_keyword'];
    $product_desc = $_POST['product_desc'];
    $product_price = $_POST['product_price'];
    // Accessing Image
    $product_image1 = $_FILES['product_image1']['name'];
    $product_image2 = $_FILES['product_image2']['name'];
    $product_image3 = $_FILES['product_image3']['name'];

     $tmp_image1 = $_FILES['product_image1']['tmp_name'];
     $tmp_image2 = $_FILES['product_image2']['tmp_name'];
     $tmp_image3 = $_FILES['product_image3']['tmp_name'];

     if($product_name=='' || $product_category=='' || $product_keyword=='' || $product_desc=='' || $product_price=='' || $product_image1=='' || $product_image2=='' || $product_image3=='')
     {

        echo "<script>alert('please fill all the feild')</script>";
        exit();
     }
     else{
        move_uploaded_file( $tmp_image1,"./images/$product_image1");
        move_uploaded_file( $tmp_image2,"./images/$product_image2");
        move_uploaded_file( $tmp_image3,"./images/$product_image3");

        // insert Query 
        $insertQuery = "insert into `products`(product_name,category_id,product_keyword,product_desc,product_image1,product_image2,product_image3,product_price,created_at) values('$product_name','$product_category','$product_keyword','$product_desc','$product_image1','$product_image2','$product_image3','$product_price',NOW())";
        $result_Query = mysqli_query($con,$insertQuery);

        if($result_Query)
        {
             echo "<script>alert('products inserted successfully')</script>";

        }

     }




    
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- DaisyUI -->
     <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<form 
    action="insert_product.php" 
    method="post" 
    enctype="multipart/form-data"
    class="bg-white p-8 rounded-lg shadow-lg w-full max-w-xl"
>
    <h2 class="text-2xl font-bold mb-6 text-center text-gray-700">
        Add New Product
    </h2>

    <!-- Product Name -->
    <input type="text" name="product_name" placeholder="Product Name"
        class="w-full mb-4 p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>

    <!-- Product Category -->
    <select name="product_category"
        class="w-full mb-4 p-3 border rounded bg-white focus:outline-none focus:ring-2 focus:ring-blue-400" required>
         <option value="">Select Category</option>
        <?php
                        $selectCategory = "select * from `categories`";
                        $result_category = mysqli_query($con,$selectCategory);
                        
                        while($row_category = mysqli_fetch_assoc($result_category))
                        {
                            $category_title = $row_category['category_title'];
                            $category_id = $row_category['category_id'];
                            echo "<option value='$category_id '>$category_title</option>";
                        }
        ?>
    </select>

    <!-- Product Keyword -->
    <input type="text" name="product_keyword" placeholder="Product Keywords"
        class="w-full mb-4 p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400">

    <!-- Product Description -->
    <textarea name="product_desc" placeholder="Product Description"
        class="w-full mb-4 p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
        rows="4" required></textarea>

    <!-- Product Images -->
    <input type="file" name="product_image1"
        class="w-full mb-4 p-2 border rounded" required>

    <input type="file" name="product_image2"
        class="w-full mb-4 p-2 border rounded">

    <input type="file" name="product_image3"
        class="w-full mb-4 p-2 border rounded">

    <!-- Product Price -->
    <input type="number" name="product_price" placeholder="Product Price"
        class="w-full mb-4 p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-400" required>



    <!-- Submit Button -->
    <button type="submit" name="insert_product"
        class="w-full bg-blue-600 text-white py-3 rounded font-semibold hover:bg-blue-700 transition">
        Insert Product
    </button>

</form>
    
</body>
</html>