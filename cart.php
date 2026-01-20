<?php
session_start();
require_once "server.php";

/* 1. Check login */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* 2. Get user's cart */
$cart_query = "SELECT cart_id FROM cart WHERE user_id = $user_id";
$cart_result = mysqli_query($con, $cart_query);

if (mysqli_num_rows($cart_result) === 0) {
    $cart_id = null;
} else {
    $cart_row = mysqli_fetch_assoc($cart_result);
    $cart_id  = $cart_row['cart_id'];
}

/* 3. Get cart items */
$items = [];
$total_price = 0;

if ($cart_id) {
    $items_query = "
        SELECT 
            products.product_id,
            products.product_name,
            products.product_price,
            products.product_image1,
            cart_items.quantity
        FROM cart_items
        JOIN products ON products.product_id = cart_items.product_id
        WHERE cart_items.cart_id = $cart_id
    ";

    $items_result = mysqli_query($con, $items_query);

    while ($row = mysqli_fetch_assoc($items_result)) {
        $row['subtotal'] = $row['product_price'] * $row['quantity'];
        $total_price += $row['subtotal'];
        $items[] = $row;
    }
}
?>
<?php
include("header.php");
?>

<div class="max-w-6xl mx-auto p-8 bg-white mt-10 rounded shadow my-16">

    <h1 class="text-3xl font-bold mb-6">Your Cart</h1>

    <?php if (empty($items)): ?>

        <!-- EMPTY CART -->
        <p class="text-gray-600 mb-6">Your cart is empty.</p>
        <a href="index.php"
           class="inline-block bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
            Continue Shopping
        </a>

    <?php else: ?>

        <!-- CART TABLE -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b">
                        <th class="p-3">Product</th>
                        <th class="p-3">Price</th>
                        <th class="p-3">Quantity</th>
                        <th class="p-3">Subtotal</th>
                    </tr>
                </thead>
                <tbody>

                <?php foreach ($items as $item): ?>
                    <tr class="border-b">
                        <td class="p-3 flex items-center gap-4">
                            <img src="images/<?php echo $item['product_image1']; ?>"
                                 class="w-20 h-20 object-cover rounded">

                            <span class="font-medium">
                                <?php echo htmlspecialchars($item['product_name']); ?>
                            </span>
                        </td>

                        <td class="p-3">
                            ৳ <?php echo number_format($item['product_price'], 2); ?>
                        </td>

                        <td class="p-3">
    <div class="flex items-center gap-2">

        <!-- DECREASE -->
        <form method="post" action="update_cart.php">
            <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
            <input type="hidden" name="action" value="decrease">
            <button class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">−</button>
        </form>

        <span class="px-3"><?php echo $item['quantity']; ?></span>

        <!-- INCREASE -->
        <form method="post" action="update_cart.php">
            <input type="hidden" name="cart_id" value="<?php echo $cart_id; ?>">
            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
            <input type="hidden" name="action" value="increase">
            <button class="px-3 py-1 bg-gray-300 rounded hover:bg-gray-400">+</button>
        </form>

    </div>
</td>


                        <td class="p-3 font-semibold">
                            ৳ <?php echo number_format($item['subtotal'], 2); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                </tbody>
            </table>
        </div>

        <!-- CART SUMMARY -->
        <div class="mt-6 flex justify-between items-center">
            <h2 class="text-xl font-bold">
                Total: ৳ <?php echo number_format($total_price, 2); ?>
            </h2>

            <a href="checkout.php"
               class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700">
                Proceed to Checkout
            </a>
        </div>

    <?php endif; ?>

</div>

<?php
include("footer.php");
?>
