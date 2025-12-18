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
    $tracking_number = $_POST['tracking_number'];

    $stmt = $conn->prepare("UPDATE orders SET tracking_number = ? WHERE id = ?");
    $stmt->bind_param("si", $tracking_number, $order_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
