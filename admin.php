<?php
include("./server.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Asbab Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-gray-900 text-white min-h-screen">
        <h1 class="text-2xl font-bold text-center py-6 border-b border-gray-700">
            ASBAB ADMIN
        </h1>

        <ul class="mt-6 space-y-2 px-4">
            <li>
                <a href="admin.php"
                   class="block px-4 py-2 rounded hover:bg-gray-700">
                    Dashboard
                </a>
            </li>
            

            <li>
                <a href="admin.php?page=insert_product"
                   class="block px-4 py-2 rounded hover:bg-gray-700">
                    Insert Product
                </a>
            </li>
            <li>
                <a href="admin.php?page=orders"
                    class="block px-4 py-2 rounded hover:bg-gray-700">
                        Orders
                </a>
            </li>
            <li>
                <a href="admin.php?page=products"
                    class="block px-4 py-2 rounded hover:bg-gray-700">
                 Manage Products
                </a>
            </li>

            <li>
                <a href="logout.php"
                    class="block px-4 py-2 rounded text-red-400 hover:bg-gray-700 hover:text-red-500">
                    Logout
                </a>
            </li>
            <li>
                <a href="admin.php?page=vendors" class="block px-4 py-2 rounded text-red-400 hover:bg-gray-700 hover:text-red-500">Vendors</a>

            </li>


        </ul>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-8">
        <?php
        if (isset($_GET['page'])) {
            $page = $_GET['page'];

            if ($page == "insert_product") {
                include("insert_product.php");
        } elseif ($page == "orders") {
            include("admin_orders.php");
        }
        elseif ($page == "products") {
            include("admin_products.php");
        }
        elseif ($page == "edit_product") {
            include("edit_product.php");
        }
        elseif ($page=="vendors") include("admin_vendors.php");



        } else {
            include("admin_dashboard_home.php");
        }
        ?>
    </main>

</body>
</html>
