
<?php

require_once __DIR__ . "/../config/database.php";

$userId = $_SESSION["user_id"] ?? 0;

$stmt = $conn->prepare("
    SELECT username, full_name, profile_image
    FROM users
    WHERE id = ?
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$profile = $stmt->get_result()->fetch_assoc();

$username = htmlspecialchars($profile["username"] ?? "User");
$fullName = htmlspecialchars($profile["full_name"] ?: $username);
$initial = strtoupper(substr($profile["username"] ?? "U", 0, 1));

?>

<nav class="bg-white border-b border-gray-200 px-4 sm:px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">

    <!-- Page Title -->
    <div>
        <h2 class="text-xl font-bold text-gray-800">
            Inventory Dashboard
        </h2>

        <p class="text-sm text-gray-500">
            Manage your business efficiently
        </p>
    </div>

    <!-- Right Side -->
    <div class="flex items-center gap-4 w-full sm:w-auto">

        <!-- Search -->
        <div class="relative flex-1 sm:w-64">
            <span class="absolute left-3 top-2.5 text-gray-400">
                🔍
            </span>

            <input
                type="text"
                placeholder="Search..."
                class="w-full pl-10 pr-4 py-2 bg-gray-100 border border-gray-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
        </div>

        <!-- User Profile -->
        <a
            href="/inventory-system/profile/index.php"
            class="flex items-center gap-3 shrink-0 p-2 rounded-xl hover:bg-gray-100 transition"
        >

            <?php if (!empty($profile["profile_image"])): ?>

                <img
                    src="/inventory-system/uploads/profiles/<?= htmlspecialchars($profile["profile_image"]) ?>"
                    alt="Profile"
                    class="w-10 h-10 rounded-full object-cover"
                >

            <?php else: ?>

                <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                    <?= htmlspecialchars($initial) ?>
                </div>

            <?php endif; ?>

            <div class="hidden sm:block">
                <p class="text-sm font-semibold text-gray-800">
                    <?= $fullName ?>
                </p>

                <p class="text-xs text-blue-600">
                    My Profile
                </p>
            </div>

        </a>

    </div>

</nav>
