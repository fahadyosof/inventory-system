
<?php

require_once "../config/database.php";
require_once "../includes/auth.php";

requireLogin();

$id = (int) $_GET["id"];

$stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: index.php");
    exit();
} else {
    die("Product could not be deleted!");
}

?>
    