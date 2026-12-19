
<?php

require_once "../includes/auth.php";

requireLogin();

require_once "../includes/header.php";

?>

<div class="flex flex-1">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

       
<main class="flex-1 p-8">

    <h1 class="text-3xl font-bold text-gray-900">
        Welcome to Dashboard!
    </h1>

    <p class="mt-2 text-gray-600">
        Hello, <?= htmlspecialchars($_SESSION["username"]) ?>
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500">Total Products</h3>
            <p class="text-3xl font-bold mt-2">0</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500">Total Categories</h3>
            <p class="text-3xl font-bold mt-2">0</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500">Total Customers</h3>
            <p class="text-3xl font-bold mt-2">0</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-gray-500">Total Sales</h3>
            <p class="text-3xl font-bold mt-2">0</p>
        </div>

    </div>

</main>


        <?php require_once "../includes/footer.php"; ?>

    </div>

</div>
