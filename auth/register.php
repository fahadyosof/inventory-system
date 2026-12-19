
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../config/database.php";
require_once "../config/database.php";
require_once "../includes/auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "INSERT INTO users (username, email, password) VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $username, $email, $password);

    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Registration failed!";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">

        <h1 class="text-2xl font-bold text-center mb-6">
           system manegement
        </h1>
      <p>Create Account</p>
        <?php if ($error): ?>
            <p class="text-red-500 mb-4">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <input
                type="text"
                name="username"
                placeholder="Username"
                required
                class="w-full border p-3 rounded-lg mb-4"
            >

            <input
                type="email"
                name="email"
                placeholder="Email"
                required
                class="w-full border p-3 rounded-lg mb-4"
            >

            <input
                type="password"
                name="password"
                placeholder="Password"
                required
                class="w-full border p-3 rounded-lg mb-4"
            >

            <button
                type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700"
            >
                Register
            </button>

        </form>

        <p class="text-center mt-5 text-gray-600">
            Already have an account?
            <a href="login.php" class="text-blue-600">Login</a>
        </p>

    </div>

</body>
</html>
