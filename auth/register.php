
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $plainPassword = $_POST["password"] ?? "";

    // Required fields
    if ($username === "" || $email === "" || $plainPassword === "") {

        $error = "All fields are required.";

    } elseif (!preg_match('/^(?=.*[a-zA-Z])[a-zA-Z0-9_]{3,30}$/', $username)) {

        $error = "Username must be 3-30 characters, contain at least one letter, and may include numbers or underscores.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } elseif (strlen($plainPassword) < 8) {

        $error = "Password must be at least 8 characters.";

    } elseif (
        !preg_match('/[A-Z]/', $plainPassword) ||
        !preg_match('/[a-z]/', $plainPassword) ||
        !preg_match('/[0-9]/', $plainPassword) ||
        !preg_match('/[^A-Za-z0-9]/', $plainPassword)
    ) {

        $error = "Password must contain uppercase, lowercase, number and symbol.";

    } else {

        // Check existing username or email
        $check = $conn->prepare("
            SELECT id FROM users
            WHERE username = ? OR email = ?
        ");

        $check->bind_param("ss", $username, $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $error = "Username or email already exists.";

        } else {

            // Hash password
            $password = password_hash(
                $plainPassword,
                PASSWORD_DEFAULT
            );

            // Insert new user
            $stmt = $conn->prepare("
                INSERT INTO users (username, email, password)
                VALUES (?, ?, ?)
            ");

            $stmt->bind_param("sss", $username, $email, $password);

            if ($stmt->execute()) {

                header("Location: login.php");
                exit();

            } else {

                $error = "Registration failed. Please try again.";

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
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>


<form method="POST">

    <!-- Username -->
    <input
        type="text"
        name="username"
        placeholder="Username"
        minlength="3"
        maxlength="30"
        required
        value="<?= htmlspecialchars($_POST["username"] ?? "") ?>"
        class="w-full border p-3 rounded-lg mb-4"
    >

    <!-- Email -->
    <input
        type="email"
        name="email"
        placeholder="Email"
        required
        value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
        class="w-full border p-3 rounded-lg mb-4"
    >

    <!-- Password -->

<!-- Password -->
<div class="relative mb-4">

    <input
        type="password"
        name="password"
        id="registerPassword"
        placeholder="Password"
        minlength="8"
        required
        class="w-full border p-3 pr-20 rounded-lg"
    >

    <button
        type="button"
        id="passwordToggleButton"
        class="absolute right-3 top-3 text-blue-600 font-medium text-sm"
    >
        Show
    </button>

</div>

<script>
document.getElementById("passwordToggleButton").addEventListener("click", function () {

    const password = document.getElementById("registerPassword");

    if (password.type === "password") {
        password.type = "text";
        this.textContent = "Hide";
    } else {
        password.type = "password";
        this.textContent = "Show";
    }

});
</script>

            <!-- <button
                type="submit"
                class="w-full bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700"
            >
                Register
            </button>

        </form> -->

        <p class="text-center mt-5 text-gray-600">
            Already have an account?
            <a href="login.php" class="text-blue-600">Login</a>
        </p>

    </div>

</body>
</html>
