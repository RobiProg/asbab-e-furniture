<?php

include("./server.php");
?>
 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asbab</title>
    <!-- tailwind -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- daisyUI -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link rel="shortcut icon" href="images/Untitled design.png" type="image/x-icon">
</head>

<body class="pt-20 md:pt-24">

    <header class="">
        <!-- nav -->
     <nav class="fixed top-0 left-0 w-full z-50">
            <div class="navbar bg-base-100 shadow-sm ">
                <div class="navbar-start">
                    <div class="dropdown">
                        <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h8m-8 6h16" />
                            </svg>
                        </div>
                        <ul tabindex="-1"
                            class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
                             <?php
                        $selectCategory = "select * from `categories`";
                        $result_category = mysqli_query($con,$selectCategory);
                        
                        while($row_category = mysqli_fetch_assoc($result_category))
                        {
                            $category_title = $row_category['category_title'];
                            $category_id = $row_category['category_id'];
                            echo "<li><a href ='category.php?category_id=$category_id'>$category_title</a></li>";
                        }

                        ?>
                        </ul>
                    </div>
                    <a href="index.php" class="btn btn-ghost text-2xl bg-red-600 font-extrabold text-white">ASBAB</a>
                </div>
                <div class="navbar-center hidden lg:flex">
                    <ul class="menu menu-horizontal px-1">
                        <?php
                        $selectCategory = "select * from `categories`";
                        $result_category = mysqli_query($con,$selectCategory);
                        
                        while($row_category = mysqli_fetch_assoc($result_category))
                        {
                            $category_title = $row_category['category_title'];
                            $category_id = $row_category['category_id'];
                            echo "<li><a href ='category.php?category_id=$category_id'>$category_title</a></li>";
                        }

                        ?>
                        
                        <!-- <li>
                            <a>BedRoom</a>

                        </li>
                        <li><a>Dinning</a></li>
                        <li><a>Kitchen</a></li>
                        <li><a>KidsRoom</a></li>
                        <li><a>Industrial</a></li>
                        <li><a>Door</a></li>
                        <li><a>Interior</a></li>
                        <li><a>Office</a></li> -->
                    </ul>
                </div>
                <div class="navbar-end">
                    <div class="flex items-center gap-3 flex-wrap md:flex-nowrap">

                        <form action="search.php" method="get" class="flex items-center gap-2">
                                <input type="text"name="q"placeholder="Search products..."class="input input-bordered w-24 sm:w-40 md:w-60"required>

                            <button type="submit" class="btn btn-primary">
                            Search
                            </button>
                        </form>
                        <a href="cart.php" class="btn btn-ghost btn-circle">
    <div class="indicator">
        <svg xmlns="http://www.w3.org/2000/svg" class="btn btn-ghost btn-circle btn-sm md:btn-md"
 fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4
                     M7 13L5.4 5M7 13l-2.293 2.293
                     c-.63.63-.184 1.707.707 1.707H17
                     m0 0a2 2 0 100 4 2 2 0 000-4
                     zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
    </div>
</a>


                    <div class="dropdown dropdown-end">

            <?php if (isset($_SESSION['user_id'])): ?>

            <!-- Avatar button -->
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar">
            <div class="w-10 rounded-full">
                <img alt="User Avatar"
                 src="https://img.daisyui.com/images/stock/photo-1534528741775-53994a69daeb.webp" />
            </div>
        </div>

                <!-- Dropdown -->
            <ul tabindex="-1"
            class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">

            <li class="px-2 py-1 text-sm text-gray-600">
            Hello, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>
            </li>
            <li>
            <a href="my_orders.php">My Orders</a>
            </li>
            <?php if ($_SESSION['role'] == 'customer'): ?>
            <li>
                <a href="vendor_register.php">Apply to become a Vendor</a>
            </li>
            <?php endif; ?>


            <li>
            <a href="profile.php">Profile</a>
            </li>

            <li>
            <a href="settings.php">Settings</a>
            </li>

            <li>
            <a href="logout.php" class="text-red-600">Logout</a>
            </li>
        </ul>

        <?php else: ?>

        <!-- If NOT logged in -->
        <a href="login.php" class="btn btn-primary">
        Login
        </a>

            <?php endif; ?>

                    </div>

                    </div>
                </div>
            </div>
    </nav>  
            
