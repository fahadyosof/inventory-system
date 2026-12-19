
<?php
require_once '../config/db.php';
include '../includes/header.php';
include '../includes/sidebar.php';

// Sales total
$sales = $conn->query("SELECT SUM(total_amount) AS total FROM sales");
$salesTotal = $sales ? ($sales->fetch_assoc()['total'] ?? 0) : 0;

// Purchases total
$purchases = $conn->query("SELECT SUM(total_amount) AS total FROM purchases");
$purchasesTotal = $purchases ? ($purchases->fetch_assoc()['total'] ?? 0) : 0;

// Products count
$products = $conn->query("SELECT COUNT(*) AS total FROM products");
$productsTotal = $products ? ($products->fetch_assoc()['total'] ?? 0) : 0;

// Profit
$profit = $salesTotal - $purchasesTotal;
?>

<div class="container-fluid p-4">
    <h2 class="mb-4">Reports</h2>
    <p class="text-muted">Inventory Management Reports</p>

    <div class="row g-3">

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6>Total Sales</h6>
                <h3 class="text-success">
                    $<?= number_format($salesTotal, 2) ?>
                </h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6>Total Purchases</h6>
                <h3 class="text-primary">
                    $<?= number_format($purchasesTotal, 2) ?>
                </h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6>Total Products</h6>
                <h3 class="text-info">
                    <?= number_format($productsTotal) ?>
                </h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm p-3">
                <h6>Profit / Loss</h6>
                <h3 class="<?= $profit >= 0 ? 'text-success' : 'text-danger' ?>">
                    $<?= number_format($profit, 2) ?>
                </h3>
            </div>
        </div>

    </div>

    <div class="card shadow-sm mt-4 p-4">
        <h5>Generate Reports</h5>
        <p>View and print your inventory reports.</p>

        <button onclick="window.print()" class="btn btn-primary">
            Print Report
        </button>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
