<?php
session_start();
require_once "server.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$cart_sql = "SELECT cart_id FROM cart WHERE user_id = $user_id";
$cart_res = mysqli_query($con, $cart_sql);

if (mysqli_num_rows($cart_res) == 0) {
    die("Cart is empty");
}

$cart = mysqli_fetch_assoc($cart_res);
$cart_id = $cart['cart_id'];

$items_sql = "
SELECT products.product_name, products.product_price, cart_items.quantity
FROM cart_items
JOIN products ON products.product_id = cart_items.product_id
WHERE cart_items.cart_id = $cart_id
";

$items_res = mysqli_query($con, $items_sql);

$total = 0;
$items = [];

while ($row = mysqli_fetch_assoc($items_res)) {
    $subtotal = $row['product_price'] * $row['quantity'];
    $total += $subtotal;
    $items[] = $row;
}
?>

<?php
include("header.php");
?>

<div class="max-w-3xl mx-auto bg-white p-8 mt-10 rounded shadow mb-20">
<h1 class="text-2xl font-bold mb-6">Checkout</h1>

<table class="w-full mb-6">
<tr class="border-b"><th class="text-left">Product</th><th>Qty</th><th>Price</th></tr>
<?php foreach($items as $item): ?>
<tr class="border-b">
<td><?= htmlspecialchars($item['product_name']) ?></td>
<td class="text-center"><?= $item['quantity'] ?></td>
<td class="text-right">৳ <?= number_format($item['product_price'],2) ?></td>
</tr>
<?php endforeach; ?>
</table>

<p class="text-xl font-bold mb-6">Total: ৳ <?= number_format($total,2) ?></p>

<form method="post" action="place_order.php">

<label class="block mb-2">Payment Method</label>
<select name="payment_method" class="border p-2 mb-4">
<option value="cod">Cash on Delivery</option>
<option value="online">Online Payment (Coming soon)</option>
</select>

<button class="bg-green-600 text-white px-6 py-3 rounded">Place Order</button>
</form>

</div>
<?php
include("footer.php");
?>