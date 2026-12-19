
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, username, password FROM users WHERE email = ?"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user["password"])) {

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            header("Location: ../dashboard/index.php");
            exit();

        }
    }

    $error = "Invalid email or password!";
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-xl shadow-md w-full max-w-md">

        <h1 class="text-2xl font-bold text-center mb-6">
            Welcome Back
        </h1>

        <?php if ($error): ?>
            <p class="text-red-500 mb-4">
                <?= $error ?>
            </p>
        <?php endif; ?>

        <form method="POST">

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
                Login
            </button>

        </form>

        <p class="text-center mt-5 text-gray-600">
            Don't have an account?
            <a href="register.php" class="text-blue-600">Register</a>
        </p>

    </div>

</body>
</html>
