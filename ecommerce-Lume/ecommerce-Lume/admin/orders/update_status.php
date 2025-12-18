<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

// Check authentication
if (!isAdminLoggedIn()) {
    http_response_code(403);
    echo "Unauthorized";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = intval($_POST['order_id']);
    $status = $_POST['status'];

    // Allowed statuses for security
    $allowed_statuses = ['menunggu_pembayaran', 'dikemas', 'dikirim', 'selesai', 'dibatalkan'];
    
    if (!in_array($status, $allowed_statuses)) {
        echo "Invalid status";
        exit;
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
