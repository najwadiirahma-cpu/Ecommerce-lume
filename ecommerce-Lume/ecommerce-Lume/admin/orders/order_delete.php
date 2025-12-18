<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// hapus item order dahulu
$conn->query("DELETE FROM order_items WHERE order_id='$id'");

// hapus order-nya
$conn->query("DELETE FROM orders WHERE id='$id'");

header("Location: index.php?msg=deleted");
exit;
