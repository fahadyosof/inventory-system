
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);

    $stmt = $conn->prepare("
        INSERT INTO categories (name, description)
        VALUES (?, ?)
    ");

    $stmt->bind_param("ss", $name, $description);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Category could not be added!";
    }
}

$categories = $conn->query("
    SELECT * FROM categories ORDER BY id DESC
");

require_once "../includes/header.php";

?>

<div class="flex flex-1">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

        <main class="flex-1 p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-6">
                Categories Management
            </h1>

            <?php if ($error): ?>
                <p class="text-red-500 mb-4"><?= $error ?></p>
            <?php endif; ?>

            <div class="bg-white p-6 rounded-xl shadow-sm mb-8">

                <h2 class="text-xl font-bold mb-5">
                    Add New Category
                </h2>

                <form method="POST" class="space-y-4">

                    <input
                        type="text"
                        name="name"
                        placeholder="Category Name"
                        required
                        class="w-full border p-3 rounded-lg"
                    >

                    <textarea
                        name="description"
                        placeholder="Category Description"
                        class="w-full border p-3 rounded-lg"
                    ></textarea>

                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700"
                    >
                        Add Category
                    </button>

                </form>

            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Category Name</th>
                            <th class="p-4">Description</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($category = $categories->fetch_assoc()): ?>

                            <tr class="border-t">

                                <td class="p-4">
                                    <?= $category["id"] ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($category["name"]) ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($category["description"] ?? "") ?>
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
                                