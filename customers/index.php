
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

$error = "";

// Add Customer
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id = (int) $_POST["user_id"];
    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);

    $stmt = $conn->prepare(
        "INSERT INTO customers (user_id, name, phone, address)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("isss", $user_id, $name, $phone, $address);

    if ($stmt->execute()) {

        header("Location: index.php");
        exit();

    } else {

        $error = "Customer could not be added!";

    }
}

// Get Users
$users = $conn->query(
    "SELECT id, username, email FROM users ORDER BY username ASC"
);

// Get Customers
$customers = $conn->query(
    "SELECT customers.*, users.username, users.email
     FROM customers
     JOIN users ON customers.user_id = users.id
     ORDER BY customers.id DESC"
);

?>

<?php include "../includes/header.php"; ?>

<div class="flex flex-1">

    <?php include "../includes/sidebar.php"; ?>

    <main class="flex-1 p-8">

        <?php include "../includes/navbar.php"; ?>

        <h1 class="text-2xl font-bold mb-6">Customers Management</h1>

        <?php if ($error): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <!-- Add Customer -->
        <div class="bg-white p-6 rounded-lg shadow mb-8">

            <h2 class="text-xl font-semibold mb-4">Add New Customer</h2>

            <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-2">User Account</label>

                    <select name="user_id" required class="w-full border p-2 rounded">
                        <option value="">Select User</option>

                        <?php while ($user = $users->fetch_assoc()): ?>
                            <option value="<?= $user['id'] ?>">
                                <?= htmlspecialchars($user['username']) ?>
                                (<?= htmlspecialchars($user['email']) ?>)
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div>
                    <label class="block mb-2">Full Name</label>

                    <input type="text" name="name" required
                           class="w-full border p-2 rounded">
                </div>

                <div>
                    <label class="block mb-2">Phone</label>

                    <input type="text" name="phone"
                           class="w-full border p-2 rounded">
                </div>

                <div>
                    <label class="block mb-2">Address</label>

                    <input type="text" name="address"
                           class="w-full border p-2 rounded">
                </div>

                <div>
                    <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                        Save Customer
                    </button>
                </div>

            </form>

        </div>

        <!-- Customers List -->
        <div class="bg-white p-6 rounded-lg shadow">

            <h2 class="text-xl font-semibold mb-4">Customers List</h2>

            <div class="overflow-x-auto">

                <table class="w-full text-left border-collapse">

                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-3 border">ID</th>
                            <th class="p-3 border">Username</th>
                            <th class="p-3 border">Full Name</th>
                            <th class="p-3 border">Phone</th>
                            <th class="p-3 border">Address</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while ($customer = $customers->fetch_assoc()): ?>

                            <tr>
                                <td class="p-3 border">
                                    <?= $customer['id'] ?>
                                </td>

                                <td class="p-3 border">
                                    <?= htmlspecialchars($customer['username']) ?>
                                </td>

                                <td class="p-3 border">
                                    <?= htmlspecialchars($customer['name']) ?>
                                </td>

                                <td class="p-3 border">
                                    <?= htmlspecialchars($customer['phone'] ?? '') ?>
                                </td>

                                <td class="p-3 border">
                                    <?= htmlspecialchars($customer['address'] ?? '') ?>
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
