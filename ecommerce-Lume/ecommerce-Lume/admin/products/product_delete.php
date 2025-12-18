<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET["id"];

// Hapus produk
$conn->query("DELETE FROM products WHERE id = $id");

header("Location: index.php");
exit;
