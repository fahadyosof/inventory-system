
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

// Total Sales
$sales = $conn->query(
    "SELECT SUM(total_amount) AS total FROM sales"
);
$salesTotal = $sales->fetch_assoc()['total'] ?? 0;

// Total Purchases
$purchases = $conn->query(
    "SELECT SUM(total_amount) AS total FROM purchases"
);
$purchasesTotal = $purch    ases->fetch_assoc()['total'] ?? 0;

// Total Products
$products = $conn->query(
    "SELECT COUNT(*) AS total FROM products"
);
$productsTotal = $products->fetch_assoc()['total'] ?? 0;

// Total Customers
$customers = $conn->query(
    "SELECT COUNT(*) AS total FROM customers"
);
$customersTotal = $customers->fetch_assoc()['total'] ?? 0;

// Total Suppliers
$suppliers = $conn->query(
    "SELECT COUNT(*) AS total FROM suppliers"
);
$suppliersTotal = $suppliers->fetch_assoc()['total'] ?? 0;

// Sales and Purchases Difference
$profit = $salesTotal - $purchasesTotal;

?>

<?php include "../includes/header.php"; ?>

<div class="flex flex-1">

    <?php include "../includes/sidebar.php"; ?>

    <main class="flex-1 p-8">

        <?php include "../includes/navbar.php"; ?>

        <h1 class="text-2xl font-bold mb-2">Reports</h1>

        <p class="text-gray-500 mb-8">
            Inventory Management Reports
        </p>

        <!-- Report Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500">Total Sales</h3>
                <p class="text-2xl font-bold text-green-600 mt-2">
                    $<?= number_format($salesTotal, 2) ?>
                </p>
            </div>
    
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500">Total Purchases</h3>
                <p class="text-2xl font-bold text-blue-600 mt-2">
                    $<?= number_format($purchasesTotal, 2) ?>
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500">Total Products</h3>
                <p class="text-2xl font-bold text-indigo-600 mt-2">
                    <?= number_format($productsTotal) ?>
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500">Total Customers</h3>
                <p class="text-2xl fo
            nt-bold text-purple-600 mt-2">
                    <?= number_format($customersTotal) ?>
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500">Total Suppliers</h3>
                <p class="text-2xl font-bold text-orange-600 mt-2">
                    <?= number_format($suppliersTotal) ?>
                </p>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-gray-500">Sales - Purchases</h3>
                <p class="text-2xl font-bold <?= $profit >= 0 ? 'text-green-600' : 'text-red-600' ?> mt-2">
                    $<?= number_format($profit, 2) ?>
                </p>
            </div>

        </div>

        <!-- Generate Report -->
        <div class="bg-white p-6 rounded-lg shadow mt-8">

            <h2 class="text-xl font-semibold mb-3">
                Generate Reports
            </h2>

            <p class="text-gray-500 mb-4">
                View and print your inventory reports.
            </p>

            <button onclick="window.print()"
                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Print Report
            </button>

        </div>

    </main>

</div>

<?php include "../includes/footer.php"; ?>
