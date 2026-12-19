
<nav class="bg-white shadow-sm px-6 py-4 flex items-center justify-between">

    <h2 class="text-xl font-semibold text-gray-800">
        Inventory Dashboard
    </h2>

    <div class="flex items-center gap-4">

        <span class="text-gray-600">
            Welcome, <?= htmlspecialchars($_SESSION["username"]) ?>
        </span>

        <a href="/inventory-system/auth/logout.php"
           class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
            Logout
        </a>

    </div>

</nav>
