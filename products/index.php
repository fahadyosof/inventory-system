
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $category_id = $_POST["category_id"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $description = trim($_POST["description"]);

    $stmt = $conn->prepare("
        INSERT INTO products (name, category_id, price, stock, description)
        VALUES (?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sidis",
        $name,
        $category_id,
        $price,
        $stock,
        $description
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Product could not be added!";
    }
}

$categories = $conn->query("SELECT id, name FROM categories");

$stmt = $conn->prepare("
    SELECT products.*, categories.name AS category_name
    FROM products
    LEFT JOIN categories ON products.category_id = categories.id
    ORDER BY products.id DESC
");

$stmt->execute();

$products = $stmt->get_result();

require_once "../includes/header.php";

?>

<div class="flex flex-1">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

        <main class="flex-1 p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-6">
                Products Management
            </h1>

            <?php if ($error): ?>
                <p class="text-red-500 mb-4"><?= $error ?></p>
            <?php endif; ?>

            <div class="bg-white p-6 rounded-xl shadow-sm mb-8">

                <h2 class="text-xl font-bold mb-5">Add New Product</h2>

                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text" name="name" placeholder="Product Name"
                           required class="border p-3 rounded-lg">

                    <select name="category_id" required class="border p-3 rounded-lg">
                        <option value="">Select Category</option>

                        <?php while ($category = $categories->fetch_assoc()): ?>
                            <option value="<?= $category["id"] ?>">
                                <?= htmlspecialchars($category["name"]) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>

                    <input type="number" step="0.01" name="price"
                           placeholder="Price" required class="border p-3 rounded-lg">

                    <input type="number" name="stock" min="0"
                           placeholder="Stock" required class="border p-3 rounded-lg">

                    <textarea name="description" placeholder="Description"
                              class="border p-3 rounded-lg md:col-span-2"></textarea>

                    <button type="submit"
                            class="bg-blue-600 text-white p-3 rounded-lg md:col-span-2">
                        Add Product
                    </button>

                </form>

            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Product Name</th>
                            <th class="p-4">Category</th>
                            <th class="p-4">Price</th>
                            <th class="p-4">Stock</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($product = $products->fetch_assoc()): ?>

                            <tr class="border-t">
                                <td class="p-4"><?= $product["id"] ?></td>

                                <td class="p-4">
                                    <?= htmlspecialchars($product["name"]) ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($product["category_name"] ?? "No Category") ?>
                                </td>
<td class="p-4">
$<?=number_format($product["price"], 2) ?>
</td>
<td class="p-4"><?= $product["stock"] ?></td>
<td class="p-4 flex gap-3">

    <a href="edit.php?id=<?= $product['id'] ?>"
       class="text-blue-600 hover:underline">
        Edit
    </a>

    <a href="delete.php?id=<?= $product['id'] ?>"
       onclick="return confirm('Are you sure you want to delete this product?')"
       class="text-red-600 hover:underline">
        Delete
    </a>

</td>
</td>
</tr>

                        <?php endwhile; ?>

                    </tbody>

                </table>

            </div>

        </main>

        <?php require_once "../includes/footer.php"; ?>

    </div>

</div>
