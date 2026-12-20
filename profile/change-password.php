
<?php

require_once "../includes/auth.php";
requireLogin();

require_once "../config/database.php";

$userId = $_SESSION["user_id"];
$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $oldPassword = $_POST["old_password"] ?? "";
    $newPassword = $_POST["new_password"] ?? "";
    $confirmPassword = $_POST["confirm_password"] ?? "";

    // Get current password
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $user = $stmt->get_result()->fetch_assoc();

    // Verify old password
    if (!password_verify($oldPassword, $user["password"])) {

        $error = "Current password is incorrect.";

    } elseif (strlen($newPassword) < 8) {

        $error = "New password must be at least 8 characters.";

    } elseif (
        !preg_match('/[A-Z]/', $newPassword) ||
        !preg_match('/[a-z]/', $newPassword) ||
        !preg_match('/[0-9]/', $newPassword) ||
        !preg_match('/[^A-Za-z0-9]/', $newPassword)
    ) {

        $error = "Password must contain uppercase, lowercase, number and symbol.";

    } elseif ($newPassword !== $confirmPassword) {

        $error = "New password and confirmation do not match.";

    } elseif ($newPassword === $oldPassword) {

        $error = "New password must be different from current password.";

    } else {

        // Hash new password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update database
        $update = $conn->prepare("
            UPDATE users
            SET password = ?
            WHERE id = ?
        ");

        $update->bind_param("si", $hashedPassword, $userId);

        if ($update->execute()) {

            $success = "Password changed successfully.";

        } else {

            $error = "Unable to change password.";

        }
    }
}

require_once "../includes/header.php";

?>

<div class="flex flex-col lg:flex-row flex-1 min-h-screen">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 min-w-0 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">

            <h1 class="text-2xl font-bold text-gray-800">
                Change Password
            </h1>

            <p class="text-gray-500 mt-1">
                Update your account password securely.
            </p>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8 max-w-2xl">

                <?php if ($error): ?>
                    <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-5">
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Current Password
                        </label>

                        <input
                            type="password"
                            name="old_password"
                            required
                            autocomplete="current-password"
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        >
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            New Password
                        </label>

                        <input
                            type="password"
                            name="new_password"
                            required
                            autocomplete="new-password"
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        >

                        <p class="text-xs text-gray-500 mt-2">
                            At least 8 characters, uppercase, lowercase, number and symbol.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Confirm New Password
                        </label>

                        <input
                            type="password"
                            name="confirm_password"
                            required
                            autocomplete="new-password"
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        >
                    </div>

                    <div class="flex flex-wrap gap-3 pt-3">

                        <button
                            type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700"
                        >
                            Update Password
                        </button>

                        <a
                            href="index.php"
                            class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </main>

        <?php require_once "../includes/footer.php"; ?>

    </div>

</div>
