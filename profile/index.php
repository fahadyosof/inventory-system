
<?php

require_once "../includes/auth.php";
requireLogin();

require_once "../config/database.php";

$userId = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT username, full_name, email, phone, profile_image, created_at
    FROM users
    WHERE id = ?
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

require_once "../includes/header.php";

?>

<div class="flex flex-col lg:flex-row flex-1 min-h-screen">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 min-w-0 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">

            <h1 class="text-2xl font-bold text-gray-800">
                My Profile
            </h1>

            <p class="text-gray-500 mt-1">
                Manage your personal account information.
            </p>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8 max-w-3xl">

                <div class="flex flex-col sm:flex-row items-center gap-5 border-b pb-6">

                    <div class="w-24 h-24 rounded-full bg-blue-100 flex items-center justify-center text-4xl text-blue-600 overflow-hidden">

                        <?php if (!empty($user["profile_image"])): ?>

                            <img
                                src="/inventory-system/uploads/profiles/<?= htmlspecialchars($user["profile_image"]) ?>"
                                class="w-full h-full object-cover"
                                alt="Profile Picture"
                            >

                        <?php else: ?>

                            <?= strtoupper(substr($user["username"], 0, 1)) ?>

                        <?php endif; ?>

                    </div>

                    <div class="text-center sm:text-left">

                        <h2 class="text-xl font-bold text-gray-800">
                            <?= htmlspecialchars($user["full_name"] ?: $user["username"]) ?>
                        </h2>

                        <p class="text-gray-500">
                            <?= htmlspecialchars($user["email"]) ?>
                        </p>

                        <p class="text-sm text-gray-400 mt-1">
                            Member since <?= date("F Y", strtotime($user["created_at"])) ?>
                        </p>

                    </div>

                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6">

                    <div>
                        <p class="text-sm text-gray-500">Full Name</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            <?= htmlspecialchars($user["full_name"] ?? "") ?: "Not added" ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Username</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            <?= htmlspecialchars($user["username"]) ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email Address</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            <?= htmlspecialchars($user["email"]) ?>
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Phone Number</p>
                        <p class="font-semibold text-gray-800 mt-1">
                            <?= htmlspecialchars($user["phone"] ?? "") ?: "Not added" ?>
                        </p>
                    </div>

                </div>

                <div class="flex flex-wrap gap-3 mt-8">

                    <a href="/inventory-system/profile/edit.php"
                       class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700">
                        Edit Profile
                    </a>

                    <a href="/inventory-system/profile/change-password.php"
                       class="bg-gray-100 text-gray-700 px-5 py-2.5 rounded-lg hover:bg-gray-200">
                        Change Password
                    </a>

                </div>

            </div>

        </main>

        <?php require_once "../includes/footer.php"; ?>

    </div>

</div>
