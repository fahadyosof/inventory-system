
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

$error = "";

// Login protection settings
$maxAttempts = 5;
$lockoutTime = 15 * 60;

// Initialize login attempts
if (!isset($_SESSION["login_attempts"])) {
    $_SESSION["login_attempts"] = 0;
}

if (!isset($_SESSION["lockout_until"])) {
    $_SESSION["lockout_until"] = 0;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    // Check if account is locked
    if (time() < $_SESSION["lockout_until"]) {

        $remaining = $_SESSION["lockout_until"] - time();

        $minutes = ceil($remaining / 60);

        $error = "Too many failed attempts. Try again in " . $minutes . " minutes.";

    } else {

        // Reset expired lockout
        if ($_SESSION["lockout_until"] > 0) {
            $_SESSION["login_attempts"] = 0;
            $_SESSION["lockout_until"] = 0;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {

            $error = "Please enter a valid email and password.";

        } else {

            $stmt = $conn->prepare(
                "SELECT id, username, password FROM users WHERE email = ?"
            );

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $user = $result->fetch_assoc();

                if (password_verify($password, $user["password"])) {

                    // Regenerate session ID
                    session_regenerate_id(true);

                    // Reset failed attempts
                    $_SESSION["login_attempts"] = 0;
                    $_SESSION["lockout_until"] = 0;

                    // Save user session
                    $_SESSION["user_id"] = $user["id"];
                    $_SESSION["username"] = $user["username"];

                    header("Location: ../dashboard/index.php");
                    exit();

                }
            }

            // Failed login
            $_SESSION["login_attempts"]++;

            if ($_SESSION["login_attempts"] >= $maxAttempts) {

                $_SESSION["lockout_until"] = time() + $lockoutTime;

                $error = "Too many failed attempts. Login is blocked for 15 minutes.";

            } else {

                $remainingAttempts = $maxAttempts - $_SESSION["login_attempts"];

                $error = "Invalid email or password! "
                    . $remainingAttempts
                    . " attempts remaining.";

            }
        }
    }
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
                <?= htmlspecialchars($error) ?>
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
