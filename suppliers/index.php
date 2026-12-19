
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $address = trim($_POST["address"]);

    $stmt = $conn->prepare("
        INSERT INTO suppliers (name, phone, email, address)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->bind_param("ssss", $name, $phone, $email, $address);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Supplier could not be added!";
    }
}

$suppliers = $conn->query("
    SELECT * FROM suppliers ORDER BY id DESC
");

require_once "../includes/header.php";

?>

<div class="flex flex-1">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

        <main class="flex-1 p-8">

            <h1 class="text-3xl font-bold text-gray-800 mb-6">
                Suppliers Management
            </h1>

            <?php if ($error): ?>
                <p class="text-red-500 mb-4"><?= $error ?></p>
            <?php endif; ?>

            <div class="bg-white p-6 rounded-xl shadow-sm mb-8">

                <h2 class="text-xl font-bold mb-5">
                    Add New Supplier
                </h2>

                <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                    <input type="text" name="name" placeholder="Supplier Name"
                           required class="border p-3 rounded-lg">

                    <input type="text" name="phone" placeholder="Phone"
                           class="border p-3 rounded-lg">

                    <input type="email" name="email" placeholder="Email"
                           class="border p-3 rounded-lg">

                    <input type="text" name="address" placeholder="Address"
                           class="border p-3 rounded-lg">

                    <button type="submit"
                            class="bg-blue-600 text-white p-3 rounded-lg md:col-span-2">
                        Add Supplier
                    </button>

                </form>

            </div>

            <div class="bg-white rounded-xl shadow-sm overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Name</th>
                            <th class="p-4">Phone</th>
                            <th class="p-4">Email</th>
                            <th class="p-4">Address</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($supplier = $suppliers->fetch_assoc()): ?>

                            <tr class="border-t">

                                <td class="p-4"><?= $supplier["id"] ?></td>

                                <td class="p-4">
                                    <?= htmlspecialchars($supplier["name"]) ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($supplier["phone"] ?? "") ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($supplier["email"] ?? "") ?>
                                </td>

                                <td class="p-4">
                                    <?= htmlspecialchars($supplier["address"] ?? "") ?>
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
