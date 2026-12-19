<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

$error = "";

// Save Sale
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $customer_id = (int) $_POST["customer_id"];
    $product_id = (int) $_POST["product_id"];
    $quantity = (int) $_POST["quantity"];

    // Get Product Price and Stock
    $stmt = $conn->prepare(
        "SELECT price, stock FROM products WHERE id = ?"
    );

    $stmt->bind_param("i", $product_id);
    $stmt->execute();

    $product = $stmt->get_result()->fetch_assoc();

    if (!$product) {

        $error = "Product not found!";

    } elseif ($quantity < 1) {

        $error = "Quantity must be at least 1!";

    } elseif ($quantity > $product["stock"]) {

        $error = "Not enough stock available!";

    } else {

        $unit_price = $product["price"];
        $total_amount = $quantity * $unit_price;
        $sale_date = date("Y-m-d");

        $conn->begin_transaction();

        try {

            // Insert Sale
            $stmt = $conn->prepare(
                "INSERT INTO sales (customer_id, sale_date, total_amount)
                 VALUES (?, ?, ?)"
            );

            $stmt->bind_param("isd", $customer_id, $sale_date, $total_amount);
            $stmt->execute();

            $sale_id = $conn->insert_id;

            // Insert Sale Item
            $stmt = $conn->prepare(
                "INSERT INTO sale_items (sale_id, product_id, quantity, unit_price)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param("iiid", $sale_id, $product_id, $quantity, $unit_price);
            $stmt->execute();

            // Reduce Product Stock
            $stmt = $conn->prepare(
                "UPDATE products SET stock = stock - ? WHERE id = ?"
            );

            $stmt->bind_param("ii", $quantity, $product_id);
            $stmt->execute();

            $conn->commit();

            header("Location: index.php");
            exit();

        } catch (Exception $e) {

            $conn->rollback();
            $error = "Sale could not be saved: " . $e->getMessage();

        }
    }
}

// Get Customers
$customers = $conn->query(
    "SELECT id, full_name FROM customers ORDER BY full_name ASC"
);

// Get Products
$products = $conn->query(
    "SELECT id, name, price, stock FROM products ORDER BY name ASC"
);

// Get Sales
$sales = $conn->query(
    "SELECT sales.*,
            customers.full_name AS customer_name,
            products.name AS product_name,
            sale_items.quantity,
            sale_items.unit_price
     FROM sales
     JOIN customers ON sales.customer_id = customers.id
     JOIN sale_items ON sales.id = sale_items.sale_id
     JOIN products ON sale_items.product_id = products.id
     ORDER BY sales.id DESC"
);

?>

<?php include "../includes/header.php"; ?>

<div class="flex flex-1">

    <?php include "../includes/sidebar.php"; ?>

    <main class="flex-1 p-8">

        <?php include "../includes/navbar.php"; ?>

        <h1 class="text-2xl font-bold mb-6">Sales Management</h1>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Sale Form -->
        <div class="bg-white p-6 rounded-lg shadow mb-8">

            <h2 class="text-xl font-semibold mb-4">Add New Sale</h2>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2">Customer</label>

                    <select name="customer_id" required class="w-full border p-2 rounded">
                        <option value="">Select Customer</option>

                        <?php while ($customer = $customers->fetch_assoc()): ?>
                            <option value="<?= $customer['id'] ?>">
                                <?= htmlspecialchars($customer['full_name']) ?>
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
                                - $<?= number_format($product['price'], 2) ?>
                                (Stock: <?= $product['stock'] ?>)
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div>
                    <label class="block mb-2">Quantity</label>

                    <input type="number"
                           name="quantity"
                           min="1"
                           required
                           class="w-full border p-2 rounded">
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Save Sale
                    </button>
                </div>

            </form>

        </div>

        <!-- Sales History -->
        <div class="bg-white p-6 rounded-lg shadow">

            <h2 class="text-xl font-semibold mb-4">Sales History</h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border">ID</th>
                            <th class="p-3 border">Customer</th>
                            <th class="p-3 border">Product</th>
                            <th class="p-3 border">Quantity</th>
                            <th class="p-3 border">Unit Price</th>
                            <th class="p-3 border">Total</th>
                            <th class="p-3 border">Date</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($sale = $sales->fetch_assoc()): ?>

                            <tr>
                                <td class="p-3 border">
                                    <?= $sale['id'] ?>
                                </td>

                                <td class="p-3 border">
                                    <?= htmlspecialchars($sale['customer_name']) ?>
                                </td>

                                <td class="p-3 border">
                                    <?= htmlspecialchars($sale['product_name']) ?>
                                </td>

                                <td class="p-3 border">
                                    <?= $sale['quantity'] ?>
                                </td>

                                <td class="p-3 border">
                                    $<?= number_format($sale['unit_price'], 2) ?>
                                </td>

                                <td class="p-3 border">
                                    $<?= number_format($sale['total_amount'], 2) ?>
                                </td>

                                <td class="p-3 border">
                                    <?= $sale['sale_date'] ?>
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