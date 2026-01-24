<?php
session_start();
include("server.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* Check if already applied */
$check = mysqli_query($con, "SELECT * FROM vendors WHERE user_id=$user_id");
$existing = mysqli_fetch_assoc($check);

if (isset($_POST['apply'])) {

    $shop = mysqli_real_escape_string($con, $_POST['shop_name']);
    $phone = mysqli_real_escape_string($con, $_POST['phone']);
    $address = mysqli_real_escape_string($con, $_POST['address']);

    mysqli_query($con, "
        INSERT INTO vendors (user_id, shop_name, phone, address)
        VALUES ($user_id, '$shop', '$phone', '$address')
    ");

    header("Location: index.php?vendor_applied=1");
exit();

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Become a Vendor | ASBAB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet">
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-lg p-8 rounded-xl shadow-lg">

    <h2 class="text-3xl font-bold text-center mb-2 text-gray-800">Become a Vendor</h2>
    <p class="text-center text-gray-500 mb-6">Start selling your products on ASBAB</p>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success mb-4">
            Application submitted successfully! Please wait for admin approval.
        </div>
    <?php endif; ?>

    <?php if ($existing): ?>

        <div class="alert alert-info">
            Your application status: <strong><?= ucfirst($existing['status']) ?></strong>
        </div>

    <?php else: ?>

    <form method="post" class="space-y-4">

        <div>
            <label class="block mb-1 font-medium">Shop Name</label>
            <input type="text" name="shop_name" required
                   class="input input-bordered w-full"
                   placeholder="Enter your shop name">
        </div>

        <div>
            <label class="block mb-1 font-medium">Phone Number</label>
            <input type="text" name="phone" required
                   class="input input-bordered w-full"
                   placeholder="Enter phone number">
        </div>

        <div>
            <label class="block mb-1 font-medium">Shop Address</label>
            <textarea name="address" required
                      class="textarea textarea-bordered w-full"
                      placeholder="Enter shop address"></textarea>
        </div>

        <button type="submit" name="apply"
                class="btn btn-primary w-full text-lg">
            Apply Now
        </button>

    </form>

    <?php endif; ?>

</div>

</body>
</html>
