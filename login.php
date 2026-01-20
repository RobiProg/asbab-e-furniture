<?php
session_start();
include("./server.php");

if (isset($_POST['login'])) {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    // 1. Get user by email
    $query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) === 1) {

        $row = mysqli_fetch_assoc($result);

        // 2. Verify hashed password
        if (password_verify($password, $row['password'])) {

            // 3. Create session
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['name']    = $row['name'];
            $_SESSION['role']    = $row['role'];

            // 4. Redirect
            if ($row['role'] === 'admin') {
                header("Location: admin.php");
            } elseif ($row['role'] === 'vendor') {
                header("Location: vendor/dashboard.php");
            } else {
                header("Location: /asbab/index.php");
            }
            exit();

        } else {
            echo "Wrong password";
        }

    } else {
        echo "Email not found";
    }
}
?>

<?php
include("header.php");

?>
<div class = "bg-gray-100 min-h-screen flex items-center justify-center">
<div class="bg-white w-full max-w-md p-8 rounded-lg shadow ">

    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Login to Your Account
    </h2>

    <form action="login.php" method="post" class="space-y-4">

        <!-- Email -->
        <input type="email" name="email" placeholder="Email Address" required
            class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

        <!-- Password -->
        <input type="password" name="password" placeholder="Password" required
            class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

        <!-- Submit -->
        <button type="submit" name="login"
            class="w-full bg-blue-600 text-white py-3 rounded font-semibold hover:bg-blue-700 transition">
            Login
        </button>

    </form>

    <p class="text-center text-gray-600 mt-6">
        Don’t have an account?
        <a href="signup.php" class="text-blue-600 font-semibold hover:underline">
            Sign Up
        </a>
    </p>

</div>
</div>

<?php
include("footer.php");
?>
