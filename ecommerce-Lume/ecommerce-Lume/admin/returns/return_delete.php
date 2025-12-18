<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

// Cek login admin
if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

// Ambil ID pengembalian dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Hapus data pengembalian
$stmt = $conn->prepare("DELETE FROM returns WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

// Redirect kembali ke index
header("Location: index.php?deleted=1");
exit;
?>
