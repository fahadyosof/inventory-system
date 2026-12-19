
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

$id = (int) $_GET["id"];
$error = "";

// Get Product
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    die("Product not found!");
}

// Update Product
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $category_id = (int) $_POST["category_id"];
    $price = (float) $_POST["price"];
    $stock = (int) $_POST["stock"];
    $description = trim($_POST["description"]);

    $stmt = $conn->prepare("
        UPDATE products
        SET name = ?, category_id = ?, price = ?, stock = ?, description = ?
        WHERE id = ?
    ");

    $stmt->bind_param(
        "sdiisi",
        $name,
        $category_id,
        $price,
        $stock,
        $description,
        $id
    );

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Product could not be updated!";
    }
}

$categories = $conn->query("SELECT id, name FROM categories");

require_once "../includes/header.php";

?>

<div class="flex flex-1">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

        <main class="flex-1 p-8">

            <h1 class="text-3xl font-bold mb-6">
                Edit Product
            </h1>

            <?php if ($error): ?>
                <p class="text-red-500 mb-4"><?= $error ?></p>
            <?php endif; ?>

            <div class="bg-white p-6 rounded-xl shadow-sm">

                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input
                        type="text"
                        name="name"
                        value="<?= htmlspecialchars($product["name"]) ?>"
                        required
                        class="border p-3 rounded-lg"
                    >

                    <select name="category_id" required class="border p-3 rounded-lg">

                        <?php while ($category = $categories->fetch_assoc()): ?>

                            <option
                                value="<?= $category["id"] ?>"
                                <?= $category["id"] == $product["category_id"] ? "selected" : "" ?>
                            >
                                <?= htmlspecialchars($category["name"]) ?>
                            </option>

                        <?php endwhile; ?>

                    </select>

                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        value="<?= $product["price"] ?>"
                        required
                        class="border p-3 rounded-lg"
                    >

                    <input
                        type="number"
                        name="stock"
                        min="0"
                        value="<?= $product["stock"] ?>"
                        required
                        class="border p-3 rounded-lg"
                    >

                    <textarea
                        name="description"
                        class="border p-3 rounded-lg md:col-span-2"
                    ><?= htmlspecialchars($product["description"] ?? "") ?></textarea>

                    <button
                        type="submit"
                        class="bg-blue-600 text-white p-3 rounded-lg md:col-span-2"
                    >
                        Update Product
                    </button>

                </form>

            </div>

        </main>

        <?php require_once "../includes/footer.php"; ?>

    </div>

</div>
