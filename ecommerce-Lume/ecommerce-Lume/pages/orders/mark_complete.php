<?php
include '../../database/config.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_POST['order_id'];

// Secure update using prepared statement
// Only update if order belongs to user AND status is 'dikirim'
$stmt = $conn->prepare("UPDATE orders SET status = 'selesai' WHERE id = ? AND user_id = ? AND status = 'dikirim'");
if ($stmt) {
    $stmt->bind_param("ii", $order_id, $user_id);
    if ($stmt->execute()) {
        header("Location: index.php?status=selesai");
    } else {
        header("Location: index.php?status=dikirim&error=update_failed");
    }
    $stmt->close();
} else {
    header("Location: index.php?status=dikirim&error=stmt_error");
}
exit;
?>
