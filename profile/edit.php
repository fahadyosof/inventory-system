
<?php

require_once "../includes/auth.php";
requireLogin();

require_once "../config/database.php";

$userId = $_SESSION["user_id"];
$error = "";

$stmt = $conn->prepare("
    SELECT username, full_name, email, phone, profile_image
    FROM users
    WHERE id = ?
");

$stmt->bind_param("i", $userId);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    die("User not found.");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullName = trim($_POST["full_name"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    $profileImage = $user["profile_image"];
    $newImagePath = null;

    // Required fields
    if ($fullName === "" || $username === "" || $email === "") {

        $error = "Full name, username and email are required.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = "Please enter a valid email address.";

    } else {

        // Check duplicate username and email
        $check = $conn->prepare("
            SELECT id FROM users
            WHERE (username = ? OR email = ?) AND id != ?
        ");

        $check->bind_param("ssi", $username, $email, $userId);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {

            $error = "Username or email already exists.";

        } else {

            // Upload profile picture
            if (isset($_FILES["profile_image"]) &&
                $_FILES["profile_image"]["error"] !== UPLOAD_ERR_NO_FILE) {

                $file = $_FILES["profile_image"];

                if ($file["error"] !== UPLOAD_ERR_OK) {

                    $error = "Image upload failed.";

                } elseif ($file["size"] > 2 * 1024 * 1024) {

                    $error = "Image must be less than 2MB.";

                } else {

                    $imageInfo = getimagesize($file["tmp_name"]);

                    $allowedTypes = [
                        "image/jpeg" => "jpg",
                        "image/png" => "png",
                        "image/webp" => "webp"
                    ];

                    if (!$imageInfo ||
                        !isset($allowedTypes[$imageInfo["mime"]])) {

                        $error = "Only JPG, PNG and WEBP images are allowed.";

                    } else {

                        $extension = $allowedTypes[$imageInfo["mime"]];

                        $uploadDir = "../uploads/profiles/";

                        if (!is_dir($uploadDir)) {
                            mkdir($uploadDir, 0755, true);
                        }

                        $newImageName = bin2hex(random_bytes(16)) . "." . $extension;

                        $newImagePath = $uploadDir . $newImageName;

                        if (move_uploaded_file($file["tmp_name"], $newImagePath)) {

                            $profileImage = $newImageName;

                        } else {

                            $error = "Unable to save profile picture.";

                        }
                    }
                }
            }

            // Update user information
            if ($error === "") {

                $stmt = $conn->prepare("
                    UPDATE users
                    SET full_name = ?,
                        username = ?,
                        email = ?,
                        phone = ?,
                        profile_image = ?
                    WHERE id = ?
                ");

                $stmt->bind_param(
                    "sssssi",
                    $fullName,
                    $username,
                    $email,
                    $phone,
                    $profileImage,
                    $userId
                );

                if ($stmt->execute()) {

                    // Delete previous image after successful update
                    if (
                        $newImagePath &&
                        !empty($user["profile_image"])
                    ) {
                        $oldImage = "../uploads/profiles/" . basename($user["profile_image"]);

                        if (is_file($oldImage)) {
                            unlink($oldImage);
                        }
                    }

                    $_SESSION["username"] = $username;

                    header("Location: index.php");
                    exit();

                } else {

                    // Remove newly uploaded image if update fails
                    if ($newImagePath && is_file($newImagePath)) {
                        unlink($newImagePath);
                    }

                    $error = "Unable to update profile.";

                }
            }
        }
    }
}

require_once "../includes/header.php";

?>

<div class="flex flex-col lg:flex-row flex-1 min-h-screen">

    <?php require_once "../includes/sidebar.php"; ?>

    <div class="flex-1 min-w-0 flex flex-col">

        <?php require_once "../includes/navbar.php"; ?>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">

            <h1 class="text-2xl font-bold text-gray-800">
                Edit Profile
            </h1>

            <p class="text-gray-500 mt-1">
                Update your personal information.
            </p>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mt-8 max-w-2xl">

                <?php if ($error): ?>

                    <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-5">
                        <?= htmlspecialchars($error) ?>
                    </div>

                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data" class="space-y-5">

                    <!-- Profile Picture -->
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Profile Picture
                        </label>

                        <?php if (!empty($user["profile_image"])): ?>

                            <img
                                src="/inventory-system/uploads/profiles/<?= htmlspecialchars($user["profile_image"]) ?>"
                                alt="Profile Picture"
                                class="w-20 h-20 rounded-full object-cover mb-3"
                            >

                        <?php endif; ?>

                        <input
                            type="file"
                            name="profile_image"
                            accept=".jpg,.jpeg,.png,.webp"
                            class="w-full border rounded-lg px-4 py-3"
                        >

                        <p class="text-xs text-gray-500 mt-1">
                            JPG, PNG or WEBP. Maximum 2MB.
                        </p>
                    </div>

                    <!-- Full Name -->
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="full_name"
                            value="<?= htmlspecialchars($user["full_name"] ?? "") ?>"
                            required
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        >
                    </div>

                    <!-- Username -->
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Username
                        </label>

                        <input
                            type="text"
                            name="username"
                            value="<?= htmlspecialchars($user["username"]) ?>"
                            required
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        >
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="<?= htmlspecialchars($user["email"]) ?>"
                            required
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        >
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            value="<?= htmlspecialchars($user["phone"] ?? "") ?>"
                            class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                        >
                    </div>

                    <!-- Buttons -->
                    <div class="flex flex-wrap gap-3 pt-3">

                        <button
                            type="submit"
                            class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700"
                        >
                            Save Changes
                        </button>

                        <a
                            href="index.php"
                            class="bg-gray-100 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-200"
                        >
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

        </main>

        <?php require_once "../includes/footer.php"; ?>

    </div>

</div>
