
<?php

require_once "../includes/auth.php";
requireLogin();

require_once "../config/database.php";

// Dashboard Statistics
$productsResult = $conn->query("SELECT COUNT(*) AS total FROM products");
$totalProducts = $productsResult->fetch_assoc()['total'];

$categoriesResult = $conn->query("SELECT COUNT(*) AS total FROM categories");
$totalCategories = $categoriesResult->fetch_assoc()['total'];

$customersResult = $conn->query("SELECT COUNT(*) AS total FROM customers");
$totalCustomers = $customersResult->fetch_assoc()['total'];

$salesResult = $conn->query("SELECT COUNT(*) AS total FROM sales");
$totalSales = $salesResult->fetch_assoc()['total'];

require_once "../includes/header.php";

?>

<div class="flex flex-col lg:flex-row flex-1 min-h-screen">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 min-w-0 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

       <main class="flex-1 p-4 sm:p-6 lg:p-8 min-w-0">

            
<div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-blue-700 to-indigo-600 p-6 sm:p-8 text-white shadow-lg">

    <div class="relative z-10 max-w-xl">

        <p class="text-blue-100 text-sm font-medium mb-2">
            INVENTORY MANAGEMENT SYSTEM
        </p>

        <h1 class="text-2xl sm:text-3xl font-bold">
            Welcome back, <?= htmlspecialchars($_SESSION["username"]) ?>!
        </h1>

        <p class="mt-3 text-blue-100 text-sm sm:text-base">
            Manage your products, sales, purchases and business performance in one place.
        </p>

        <a href="/inventory-system/reports/index.php"
           class="inline-block mt-6 bg-white text-blue-700 px-5 py-2.5 rounded-lg font-semibold text-sm hover:bg-blue-50 transition">
            View Reports →
        </a>

    </div>

    <div class="absolute -right-10 -bottom-20 w-64 h-64 bg-white/10 rounded-full"></div>
    <div class="absolute right-20 -top-20 w-40 h-40 bg-white/10 rounded-full"></div>

</div>

<p class="text-sm text-gray-500 mt-5">
    Today: <?= date("l, F d, Y") ?>
</p>



<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mt-8">

    <!-- Products -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Products</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-3">
                    <?= $totalProducts ?>
                </h3>
            </div>
            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center text-2xl">
                📦
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-5">Products in your inventory</p>
    </div>

    <!-- Categories -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Categories</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-3">
                    <?= $totalCategories ?>
                </h3>
            </div>
            <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center text-2xl">
                🗂️
                <!-- Sida INNER JOIN laba table isugu xiro. -->
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-5">Available product categories</p>
    </div>

    <!-- Customers -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Customers</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-3">
                    <?= $totalCustomers ?>
                </h3>
            </div>
            <div class="w-12 h-12 bg-green-100 text-green-600 rounded-xl flex items-center justify-center text-2xl">
                👥
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-5">Registered customers</p>
    </div>

    <!-- Sales -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Sales</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-3">
                    <?= $totalSales ?>
                </h3>
            </div>
            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center text-2xl">
                💰
            </div>
        </div>
        <p class="text-xs text-gray-400 mt-5">Completed sales transactions</p>
    </div>

</div>


<?php
$recentSales = $conn->query("
    SELECT 
        sales.id,
        sales.sale_date,
        sales.total_amount,
        customers.name AS customer_name
    FROM sales
    INNER JOIN customers ON sales.customer_id = customers.id
    ORDER BY sales.id DESC
    LIMIT 5
");
?>

<div class="bg-white rounded-2xl shadow-sm border border-gray-100 mt-8 p-6">

    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-bold text-gray-800">Recent Sales</h2>
            <p class="text-sm text-gray-500">Your latest sales transactions</p>
        </div>

        <a href="/inventory-system/sales/index.php"
           class="text-sm text-blue-600 font-semibold hover:text-blue-800">
            View All →
        </a>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left min-w-[500px]">

            <thead>
                <tr class="text-sm text-gray-500 border-b">
                    <th class="py-3">Sale ID</th>
                    <th class="py-3">Customer</th>
                    <th class="py-3">Date</th>
                    <th class="py-3">Amount</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recentSales && $recentSales->num_rows > 0): ?>

                    <?php while ($sale = $recentSales->fetch_assoc()): ?>

                        <tr class="border-b last:border-0 text-sm">

                            <td class="py-4 font-medium text-gray-700">
                                #<?= $sale['id'] ?>
                            </td>

                            <td class="py-4 text-gray-700">
                                <?= htmlspecialchars($sale['customer_name']) ?>
                            </td>

                            <td class="py-4 text-gray-500">
                                <?= htmlspecialchars($sale['sale_date']) ?>
                            </td>

                            <td class="py-4 font-semibold text-gray-800">
                                $<?= number_format($sale['total_amount'], 2) ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="py-6 text-center text-gray-400">
                            No sales found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

        </main>

        <?php require_once "../includes/footer.php"; ?>

    </div>

</div>
    