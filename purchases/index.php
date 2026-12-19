<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

$error = "";

// Save Purchase
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $supplier_id = (int) $_POST["supplier_id"];
    $product_id = (int) $_POST["product_id"];
    $quantity = (int) $_POST["quantity"];
    $unit_cost = (float) $_POST["unit_cost"];
    $purchase_date = $_POST["purchase_date"];

    $total_amount = $quantity * $unit_cost;

    $conn->begin_transaction();

    try {

        // Insert Purchase
        $stmt = $conn->prepare(
            "INSERT INTO purchases (supplier_id, purchase_date, total_amount)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("isd", $supplier_id, $purchase_date, $total_amount);
        $stmt->execute();

        $purchase_id = $conn->insert_id;

        // Insert Purchase Item
        $stmt = $conn->prepare(
            "INSERT INTO purchase_items (purchase_id, product_id, quantity, unit_cost)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("iiid", $purchase_id, $product_id, $quantity, $unit_cost);
        $stmt->execute();

        // Increase Product Stock
        $stmt = $conn->prepare(
            "UPDATE products SET stock = stock + ? WHERE id = ?"
        );

        $stmt->bind_param("ii", $quantity, $product_id);
        $stmt->execute();

        $conn->commit();

        header("Location: index.php");
        exit();

    } catch (Exception $e) {

        $conn->rollback();
        $error = "Purchase could not be saved: " . $e->getMessage();

    }
}

// Get Suppliers
$suppliers = $conn->query(
    "SELECT id, name FROM suppliers ORDER BY name ASC"
);

// Get Products
$products = $conn->query(
    "SELECT id, name FROM products ORDER BY name ASC"
);

// Get Purchases
$purchases = $conn->query(
    "SELECT purchases.*, 
            suppliers.name AS supplier_name,
            products.name AS product_name,
            purchase_items.quantity,
            purchase_items.unit_cost
     FROM purchases
     JOIN suppliers ON purchases.supplier_id = suppliers.id
     JOIN purchase_items ON purchases.id = purchase_items.purchase_id
     JOIN products ON purchase_items.product_id = products.id
     ORDER BY purchases.id DESC"
);

?>

<?php include "../includes/header.php"; ?>

<div class="flex flex-1">

    <?php include "../includes/sidebar.php"; ?>

    <main class="flex-1 p-8">

        <?php include "../includes/navbar.php"; ?>

        <h1 class="text-2xl font-bold mb-6">Purchases Management</h1>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Purchase Form -->
        <div class="bg-white p-6 rounded-lg shadow mb-8">

            <h2 class="text-xl font-semibold mb-4">Add New Purchase</h2>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2">Supplier</label>

                    <select name="supplier_id" required class="w-full border p-2 rounded">
                        <option value="">Select Supplier</option>

                        <?php while ($supplier = $suppliers->fetch_assoc()): ?>
                            <option value="<?= $supplier['id'] ?>">
                                <?= htmlspecialchars($supplier['name']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div>
                    <label class="block mb-2">Product</label>

                    <select name="product_id" required class="w-full border p-2 rounded">
                        <option value="">Select Product</option>

                        <?php while ($product = $products->fetch_assoc()): ?>
                            <option value="<?= $product['id'] ?>">
                                <?= htmlspecialchars($product['name']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div>
                    <label class="block mb-2">Quantity</label>
                    <input type="number" name="quantity" min="1" required
                           class="w-full border p-2 rounded">
                </div>

                <div>
                    <label class="block mb-2">Unit Cost</label>
                    <input type="number" name="unit_cost" min="0.01" step="0.01" required
                           class="w-full border p-2 rounded">
                </div>

                <div>
                    <label class="block mb-2">Purchase Date</label>
                    <input type="date" name="purchase_date" required
                           value="<?= date('Y-m-d') ?>"
                           class="w-full border p-2 rounded">
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Save Purchase
                    </button>
                </div>

            </form>

        </div>

        <!-- Purchases Table -->
        <div class="bg-white p-6 rounded-lg shadow">

            <h2 class="text-xl font-semibold mb-4">Purchase History</h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border">ID</th>
                            <th class="p-3 border">Supplier</th>
                            <th class="p-3 border">Product</th>
                            <th class="p-3 border">Quantity</th>
                            <th class="p-3 border">Unit Cost</th>
                            <th class="p-3 border">Total</th>
                            <th class="p-3 border">Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($purchase = $purchases->fetch_assoc()): ?>

                            <tr>
                                <td class="p-3 border">
                                    <?= $purchase['id'] ?>
                                </td>

                                <td class="p-3 border">
                                    <?= htmlspecialchars($purchase['supplier_name']) ?>
                                </td>

                                <td class="p-3 border">
                                    <?= htmlspecialchars($purchase['product_name']) ?>
                                </td>

                                <td class="p-3 border">
                                    <?= $purchase['quantity'] ?>
                                </td>

                                <td class="p-3 border">
                                    $<?= number_format($purchase['unit_cost'], 2) ?>
                                </td>

                                <td class="p-3 border">
                                    $<?= number_format($purchase['total_amount'], 2) ?>
                                </td>

                                <td class="p-3 border">
                                    <?= $purchase['purchase_date'] ?>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

<?php include "../includes/footer.php"; ?>