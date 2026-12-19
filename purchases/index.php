
<?php
$conn = new mysqli("localhost", "root", "", "inventory_system");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$message = "";
$error = "";

// Get suppliers
$suppliers = $conn->query("SELECT id, name FROM suppliers ORDER BY name");

// Get products
$products = $conn->query(
    "SELECT id, name, price, stock FROM products ORDER BY name"
);

// Save Purchase
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $supplier_id = (int)($_POST['supplier_id'] ?? 0);
    $product_ids = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];
    $unit_costs = $_POST['unit_cost'] ?? [];

    $items = [];
    $total_amount = 0;

    try {
        if ($supplier_id <= 0) {
            throw new Exception("Please select a supplier.");
        }

        // Validate supplier
        $stmt = $conn->prepare(
            "SELECT id FROM suppliers WHERE id = ?"
        );
        $stmt->bind_param("i", $supplier_id);
        $stmt->execute();

        if (!$stmt->get_result()->fetch_assoc()) {
            throw new Exception("Supplier not found.");
        }

        // Validate purchase items
        foreach ($product_ids as $i => $id) {

            $product_id = (int)$id;
            $quantity = (int)($quantities[$i] ?? 0);
            $unit_cost = (float)($unit_costs[$i] ?? 0);

            if ($product_id <= 0 || $quantity <= 0 || $unit_cost < 0) {
                throw new Exception("Please enter valid product details.");
            }

            $items[] = [
                'product_id' => $product_id,
                'quantity' => $quantity,
                'unit_cost' => $unit_cost
            ];

            $total_amount += $quantity * $unit_cost;
        }

        if (empty($items)) {
            throw new Exception("Please add at least one product.");
        }

        // Start transaction
        $conn->begin_transaction();

        // Insert purchase
        $stmt = $conn->prepare("
            INSERT INTO purchases
            (supplier_id, total_amount)
            VALUES (?, ?)
        ");

        $stmt->bind_param("id", $supplier_id, $total_amount);
        $stmt->execute();

        $purchase_id = $conn->insert_id;

        foreach ($items as $item) {

            $product_id = $item['product_id'];
            $quantity = $item['quantity'];
            $unit_cost = $item['unit_cost'];

            // Check product
            $check = $conn->prepare(
                "SELECT id FROM products WHERE id = ? FOR UPDATE"
            );

            $check->bind_param("i", $product_id);
            $check->execute();

            if (!$check->get_result()->fetch_assoc()) {
                throw new Exception("Product not found.");
            }

            // Insert purchase item
            $insert = $conn->prepare("
                INSERT INTO purchase_items
                (purchase_id, product_id, quantity, unit_cost)
                VALUES (?, ?, ?, ?)
            ");

            $insert->bind_param(
                "iiid",
                $purchase_id,
                $product_id,
                $quantity,
                $unit_cost
            );

            $insert->execute();

            // Update product stock
            $update = $conn->prepare("
                UPDATE products
                SET stock = stock + ?
                WHERE id = ?
            ");

            $update->bind_param("ii", $quantity, $product_id);
            $update->execute();
        }

        $conn->commit();

        header("Location: purchases.php?success=1");
        exit();

    } catch (Throwable $e) {

        if ($conn->errno || $conn->connect_errno === 0) {
            try {
                $conn->rollback();
            } catch (Throwable $ignored) {
            }
        }

        $error = $e->getMessage();
    }
}

if (isset($_GET['success'])) {
    $message = "Purchase saved successfully! Stock updated.";
}

// Refresh data
$suppliers = $conn->query("SELECT id, name FROM suppliers ORDER BY name");

$products = $conn->query(
    "SELECT id, name, price, stock FROM products ORDER BY name"
);

// Purchase history
$history = $conn->query("
    SELECT
        p.id,
        p.supplier_id,
        p.purchase_date,
        p.total_amount,
        s.name AS supplier_name,
        COUNT(pi.id) AS total_items
    FROM purchases p
    LEFT JOIN suppliers s ON p.supplier_id = s.id
    LEFT JOIN purchase_items pi ON p.id = pi.purchase_id
    GROUP BY p.id
    ORDER BY p.id DESC
");

// Summary
$totalPurchases = $conn->query(
    "SELECT COUNT(*) AS total FROM purchases"
)->fetch_assoc()['total'];

$totalAmount = $conn->query(
    "SELECT COALESCE(SUM(total_amount), 0) AS total FROM purchases"
)->fetch_assoc()['total'];

$totalItems = $conn->query(
    "SELECT COALESCE(SUM(quantity), 0) AS total FROM purchase_items"
)->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Purchases Management</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-center mb-8 gap-4">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Purchases
            </h1>

            <p class="text-gray-500 mt-1">
                Manage your purchases and stock
            </p>
        </div>

        <button
            onclick="document.getElementById('addPurchase').scrollIntoView({behavior:'smooth'})"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
            + Add Purchase
        </button>

    </div>

    <!-- Messages -->
    <?php if ($message): ?>
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-5">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500 text-sm">Total Purchases</p>
            <h2 class="text-3xl font-bold mt-2 text-gray-800">
                <?= $totalPurchases ?>
            </h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500 text-sm">Total Items</p>
            <h2 class="text-3xl font-bold mt-2 text-blue-600">
                <?= $totalItems ?>
            </h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-gray-500 text-sm">Total Amount</p>
            <h2 class="text-3xl font-bold mt-2 text-green-600">
                $<?= number_format($totalAmount, 2) ?>
            </h2>
        </div>

    </div>

    <!-- Add Purchase -->
    <div id="addPurchase" class="bg-white rounded-xl shadow-sm p-6 mb-8">

        <h2 class="text-xl font-bold text-gray-800 mb-6">
            Add New Purchase
        </h2>

        <form method="POST">

            <!-- Supplier -->
            <div class="mb-6">

                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Select Supplier
                </label>

                <select
                    name="supplier_id"
                    required
                    class="w-full border border-gray-300 rounded-lg px-4 py-3">

                    <option value="">Choose Supplier</option>

                    <?php while ($supplier = $suppliers->fetch_assoc()): ?>

                        <option value="<?= $supplier['id'] ?>">
                            <?= htmlspecialchars($supplier['name']) ?>
                        </option>

                    <?php endwhile; ?>

                </select>

            </div>

            <!-- Products -->
            <div class="flex justify-between items-center mb-4">

                <h3 class="font-semibold text-gray-800">
                    Purchase Items
                </h3>

                <button
                    type="button"
                    onclick="addRow()"
                    class="text-blue-600 font-medium hover:text-blue-800">
                    + Add Product
                </button>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-50 text-gray-600 text-sm">

                        <tr>
                            <th class="p-3">Product</th>
                            <th class="p-3">Quantity</th>
                            <th class="p-3">Unit Cost</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Action</th>
                        </tr>

                    </thead>

                    <tbody id="items">

                        <?php for ($i = 0; $i < 3; $i++): ?>

                        <tr class="border-b purchase-row">

                            <td class="p-3">

                                <select
                                    name="product_id[]"
                                    required
                                    onchange="calculateRow(this)"
                                    class="product-select w-full min-w-32 border rounded-lg p-2">

                                    <option value="">Select Product</option>

                                    <?php
                                    $products->data_seek(0);

                                    $defaults = ['Laptop', 'Mouse', 'Mobile'];

                                    while ($product = $products->fetch_assoc()):
                                    ?>

                                        <option
                                            value="<?= $product['id'] ?>"
                                            data-price="<?= $product['price'] ?>"
                                            <?= strcasecmp($product['name'], $defaults[$i]) === 0 ? 'selected' : '' ?>>

                                            <?= htmlspecialchars($product['name']) ?>

                                        </option>

                                    <?php endwhile; ?>

                                </select>

                            </td>

                            <td class="p-3">

                                <input
                                    type="number"
                                    name="quantity[]"
                                    value="10"
                                    min="1"
                                    required
                                    oninput="calculateRow(this)"
                                    class="w-24 border rounded-lg p-2">

                            </td>

                            <td class="p-3">

                                <input
                                    type="number"
                                    name="unit_cost[]"
                                    value="0"
                                    min="0"
                                    step="0.01"
                                    required
                                    oninput="calculateRow(this)"
                                    class="w-28 border rounded-lg p-2">

                            </td>

                            <td class="p-3 font-semibold row-total">
                                $0.00
                            </td>

                            <td class="p-3">

                                <button
                                    type="button"
                                    onclick="removeRow(this)"
                                    class="text-red-600 hover:text-red-800">
                                    Remove
                                </button>

                            </td>

                        </tr>

                        <?php endfor; ?>

                    </tbody>

                </table>

            </div>

            <!-- Total -->
            <div class="flex justify-end mt-6">

                <div class="bg-gray-50 rounded-lg p-5 min-w-64">

                    <p class="text-gray-500 text-sm">
                        Grand Total
                    </p>

                    <h2 id="grandTotal" class="text-3xl font-bold text-blue-600 mt-2">
                        $0.00
                    </h2>

                </div>

            </div>

            <!-- Submit -->
            <div class="flex justify-end mt-6">

                <button
                    type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold">

                    Save Purchase

                </button>

            </div>

        </form>

    </div>

    <!-- Purchase History -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <div class="p-6 border-b">

            <h2 class="text-xl font-bold text-gray-800">
                Purchase History
            </h2>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-left">

                <thead class="bg-gray-50 text-gray-600 text-sm">

                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Supplier</th>
                        <th class="p-4">Items</th>
                        <th class="p-4">Purchase Date</th>
                        <th class="p-4">Total Amount</th>
                    </tr>

                </thead>

                <tbody class="divide-y">

                    <?php while ($row = $history->fetch_assoc()): ?>

                    <tr class="hover:bg-gray-50">

                        <td class="p-4">
                            <?= $row['id'] ?>
                        </td>

                        <td class="p-4 font-medium">
                            <?= htmlspecialchars($row['supplier_name'] ?? 'Unknown') ?>
                        </td>

                        <td class="p-4">
                            <?= $row['total_items'] ?>
                        </td>

                        <td class="p-4 text-gray-500">
                            <?= $row['purchase_date'] ?>
                        </td>

                        <td class="p-4 font-semibold text-green-600">
                            $<?= number_format($row['total_amount'], 2) ?>
                        </td>

                    </tr>

                    <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>

function calculateRow(element) {

    const row = element.closest('.purchase-row');

    const quantity = parseFloat(
        row.querySelector('[name="quantity[]"]').value
    ) || 0;

    const cost = parseFloat(
        row.querySelector('[name="unit_cost[]"]').value
    ) || 0;

    const total = quantity * cost;

    row.querySelector('.row-total').textContent =
        '$' + total.toFixed(2);

    calculateGrandTotal();
}

function calculateGrandTotal() {

    let grandTotal = 0;

    document.querySelectorAll('.purchase-row').forEach(row => {

        const quantity = parseFloat(
            row.querySelector('[name="quantity[]"]').value
        ) || 0;

        const cost = parseFloat(
            row.querySelector('[name="unit_cost[]"]').value
        ) || 0;

        grandTotal += quantity * cost;

    });

    document.getElementById('grandTotal').textContent =
        '$' + grandTotal.toFixed(2);
}

function addRow() {

    const tbody = document.getElementById('items');

    const original = tbody.querySelector('.purchase-row');

    const newRow = original.cloneNode(true);

    newRow.querySelector('.product-select').value = '';
    newRow.querySelector('[name="quantity[]"]').value = 1;
    newRow.querySelector('[name="unit_cost[]"]').value = 0;

    newRow.querySelector('.row-total').textContent = '$0.00';

    tbody.appendChild(newRow);

    calculateGrandTotal();
}

function removeRow(button) {

    const rows = document.querySelectorAll('.purchase-row');

    if (rows.length <= 1) {
        alert('At least one product is required.');
        return;
    }

    button.closest('.purchase-row').remove();

    calculateGrandTotal();
}

document.querySelectorAll('.purchase-row').forEach(row => {
    calculateRow(row);
});

document.querySelectorAll('.product-select').forEach(select => {

    select.addEventListener('change', function() {

        const option = this.options[this.selectedIndex];

        if (option.dataset.price !== undefined) {

            const row = this.closest('.purchase-row');

            row.querySelector('[name="unit_cost[]"]').value =
                option.dataset.price;

            calculateRow(this);
        }

    });

});

</script>

</body>
</html>
