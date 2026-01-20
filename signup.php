<?php
include("./server.php");
if(isset($_POST['signup']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = 'customer';
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    if($name==''|| $email==''|| $phone=='' || $password=='')
    {
        echo"<script>alert('please,fill all the feild')</script>";
    }
    {
        $insert_query = "insert into users(name,email,phone,password,role,created_at)
                        values('$name','$email','$phone','$password','$role',NOW())";
        $result_insert_query = mysqli_query($con,$insert_query);
        if($result_insert_query)
        {
            echo"<script>alert('signup successful')</script>";
            header("Location: login.php");
            exit();
        }
    }

}

?>
<?php
include("header.php");

?>
<div class = "bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white w-full max-w-md p-8 rounded-lg shadow">

    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
        Create Your Account
    </h2>

    <form action="signup.php" method="post" class="space-y-4">

        <!-- Name -->
        <input type="text" name="name" placeholder="Full Name" required
            class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

        <!-- Email -->
        <input type="email" name="email" placeholder="Email Address" required
            class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

        <!-- Phone -->
        <input type="text" name="phone" placeholder="Phone Number" required
            class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

        <!-- Password -->
        <input type="password" name="password" placeholder="Password" required
            class="w-full p-3 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">

        <!-- Submit -->
        <button type="submit" name="signup"
            class="w-full bg-blue-600 text-white py-3 rounded font-semibold hover:bg-blue-700 transition">
            Sign Up
        </button>

    </form>

    <p class="text-center text-gray-600 mt-6">
        Already have an account?
        <a href="login.php" class="text-blue-600 font-semibold hover:underline">
            Login
        </a>
    </p>

</div>
</div>

<?php
include("footer.php");
?>
