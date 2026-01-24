<?php
session_start();
include("./server.php");

$categories = [];

$result = mysqli_query($con, "
    SELECT category_id, category_title, category_image
    FROM categories
    ORDER BY category_id ASC
");

while($row = mysqli_fetch_assoc($result)){
    $categories[] = $row;

}
$bannerCats = array_slice($categories, 0, 3);




if(isset($_POST['cart']))
    {
        header("location:cart.php");
    }
    

?>
<?php if (isset($_GET['vendor_applied'])): ?>
<div class="alert alert-success max-w-xl mx-auto mt-1">
    Vendor application submitted successfully. Please wait for admin approval.
</div>
<?php endif; ?>
<?php


include("header.php");
?>
    
    <!-- HeroSection -->
        <div class="carousel w-full h-[300px] md:h-[450px] lg:h-[700px] overflow-hidden pt-5">
            <div id="slide1" class="carousel-item relative w-full h-[300px] md:h-[450px] lg:h-[700px]"
>
                <img src="./images/bannar_image1.jpg" class="w-full h-1/2 lg:w-full lg:h-full lg:object-cover" alt="" />

                <div class="absolute inset-0 bg-black/40"></div>

                <!-- Text content -->
                <div class="absolute inset-0 flex items-center">
                    <div class="max-w-xl px-6 md:px-16 text-white space-y-4">
                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            COMPLEMENT YOUR LIFE STYLE
                        </h1>
                        <p class="text-sm md:text-lg opacity-90">
                            the expression of rest----
                        </p>
                        <a href="all_product.php">   
                            <button class="btn btn-primary mt-4">
                            Explore Now
                            </button>
                        </a>
                     
                    </div>
                </div>

                <div class="absolute left-5 right-5 top-1/2 -translate-y-1/2 flex justify-between">
                    <a href="#slide4" class="btn btn-circle">❮</a>
                    <a href="#slide2" class="btn btn-circle">❯</a>
                </div>
            </div>

            <div id="slide2" class="carousel-item relative w-full h-[300px] md:h-[450px] lg:h-[700px]">
 
                <img src="./images/banar_image2.jpg" class="w-full h-1/2 lg:w-full lg:h-full lg:object-cover" alt="" />
                <div class="absolute inset-0 bg-black/40"></div>

                <!-- Text content -->
                <div class="absolute inset-0 flex items-center">
                    <div class="max-w-xl px-6 md:px-16 text-white space-y-4">
                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            Sets You As a Trend
                        </h1>
                        <p class="text-sm md:text-lg opacity-90">
                            Asthetically stylish setter
                        </p>
                       <a href="all_product.php">   
                            <button class="btn btn-primary mt-4">
                            Explore Now
                            </button>
                        </a>
                    </div>
                </div>

                <div class="absolute left-5 right-5 top-1/2 -translate-y-1/2 flex justify-between">
                    <a href="#slide1" class="btn btn-circle">❮</a>
                    <a href="#slide3" class="btn btn-circle">❯</a>
                </div>
            </div>
            <div id="slide3" class="carousel-item relative w-full h-[300px] md:h-[450px] lg:h-[700px]">
                <img src="./images/banar_image3.jpg" class="w-full h-1/2 lg:w-full lg:h-full lg:object-cover" alt="" />
                <div class="absolute inset-0 bg-black/40"></div>

                <!-- Text content -->
                <div class="absolute inset-0 flex items-center">
                    <div class="max-w-xl px-6 md:px-16 text-white space-y-4">
                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            Made For Creating Beautiful Memories
                        </h1>
                        <p class="text-sm md:text-lg opacity-90">
                            Bundle of satisfiction
                        </p>
                        <a href="all_product.php">   
                            <button class="btn btn-primary mt-4">
                            Explore Now
                            </button>
                        </a>
                    </div>
                </div>

                <div class="absolute left-5 right-5 top-1/2 -translate-y-1/2 flex justify-between">
                    <a href="#slide2" class="btn btn-circle">❮</a>
                    <a href="#slide4" class="btn btn-circle">❯</a>
                </div>
            </div>
            <div id="slide4" class="carousel-item relative w-full h-[300px] md:h-[450px] lg:h-[700px]">
                <img src="./images/banar_image4.jpg" class="w-full h-1/2 lg:w-full lg:h-full lg:object-cover" alt="" />
                <div class="absolute inset-0 bg-black/40"></div>

                <!-- Text content -->
                <div class="absolute inset-0 flex items-center">
                    <div class="max-w-xl px-6 md:px-16 text-white space-y-4">
                        <h1 class="text-3xl md:text-5xl font-bold leading-tight">
                            Design Your <br />Dream Space
                        </h1>
                        <p class="text-sm md:text-lg opacity-90">
                            Beautiful furniture crafted for modern living.
                        </p>
                        <a href="all_product.php">   
                            <button class="btn btn-primary mt-4">
                            Explore Now
                            </button>
                        </a>
                    </div>
                </div>

                <div class="absolute left-5 right-5 top-1/2 -translate-y-1/2 flex justify-between">
                    <a href="#slide1" class="btn btn-circle">❮</a>
                    <a href="#slide3" class="btn btn-circle">❯</a>
                </div>
            </div>
        </div>

    </header>
    <main>
<section class="second-section grid grid-cols-1 md:grid-cols-6 gap-6 py-10 px-4 md:px-10">

    <div class="md:col-span-2 text-center md:text-end flex flex-col justify-center md:pr-10 items-center md:items-end space-y-3">
    <h1 class="text-3xl font-bold">Creation With <br>Purpose</h1>
    <p>Many choice based on your space</p>
    </div>

    <div class="md:col-span-4">
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">

    <?php foreach($categories as $cat): ?>
        
    <a href="category.php?category_id=<?= $cat['category_id'] ?>"
   class="relative group overflow-hidden rounded-lg">

    <img src="images/<?= htmlspecialchars(trim($cat['category_image'])) ?>"
    


    class="w-full h-48 object-cover transition-transform duration-500 group-hover:scale-110">

   <!-- Dark overlay -->
<div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

<!-- Title -->
<div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
    <h3 class="text-white text-lg md:text-xl font-semibold border border-white p-6 md:p-14">
        <?= htmlspecialchars($cat['category_title']) ?>
    </h3>
</div>

    </a>
    <?php endforeach; ?>

    </div>
    </div>
</section>
    <section class="third-section py-5">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div class="w-full relative">
                    <img src="images/chiar.webp" alt="" class="w-full h-[250px] md:h-[400px] object-cover"
>
                    <div class="absolute inset-0 bg-black/40"></div>

                    <!-- Text content -->
                    <div class="absolute inset-0 flex items-center justify-center md:justify-start">

                        <div class="max-w-xl px-4 md:px-16 text-white space-y-3 md:space-y-4 text-center md:text-left">

                            <h1 class="text-xl md:text-3xl font-bold leading-tight">
                                Designed to enhance your
                                <br />personification
                            </h1>

                            <a href="all_product.php">   
                            <button class="btn btn-primary mt-4">
                            Explore Now
                            </button>
                        </a>
                        </div>
                    </div>

                </div>
                <div class="w-full relative">
                    <img src="images/Belgrade-101.jpg" alt="" class="w-full h-[250px] md:h-[400px] object-cover">
                    <div class="absolute inset-0 bg-black/40"></div>

                    <!-- Text content -->
                    <div class="absolute inset-0 flex items-center justify-center md:justify-start">

                        <div class="max-w-xl px-4 md:px-16 text-white space-y-3 md:space-y-4 text-center md:text-left">

                            <h1 class="text-xl md:text-3xl font-bold leading-tight">
                                Innovative enough to stylize according to

                                <br />convenience
                            </h1>

                           <a href="all_product.php">   
                            <button class="btn btn-primary mt-4">
                            Explore Now
                            </button>
                        </a>
                        </div>
                    </div>

                </div>
                <div class="relative md:col-span-2">

                    <img src="images/Catagory_Office.png" alt="" class="w-full h-[250px] md:h-[400px] object-cover">
                   <div class="absolute inset-0 flex items-center justify-center md:justify-start">


                    <!-- Text content -->
                    <div class="absolute inset-0 flex items-center">
                       <div class="max-w-xl px-4 md:px-16 text-white space-y-3 md:space-y-4 text-center md:text-left">

                            <h1 class="text-xl md:text-3xl font-bold leading-tight">
                                Flagship furniture
                            </h1>

                           <a href="all_product.php">   
                            <button class="btn btn-primary mt-4">
                            Explore Now
                            </button>
                        </a>
                        </div>
                    </div>

                </div>

            </div>

    </section>
        <section class="popular-furniture py-5">
<h1 class="text-2xl px-4 md:px-10">Popular Categories →</h1>

<div class="flex gap-4 px-4 md:px-16 py-4 overflow-x-auto md:overflow-visible">

<?php foreach($categories as $cat): ?>
<a href="category.php?category_id=<?= $cat['category_id'] ?>"
   class="group overflow-hidden flex flex-col justify-center items-center min-w-[120px] sm:min-w-[150px] md:min-w-0">

<img src="images/<?= htmlspecialchars($cat['category_image']) ?>"
     class="w-24 sm:w-32 md:w-40 transition-transform duration-500 group-hover:scale-110">

<p class="text-center pt-3">
<?= htmlspecialchars($cat['category_title']) ?>
</p>
</a>
<?php endforeach; ?>

</div>
</section>
    </main>

<?php
include("footer.php");
?>