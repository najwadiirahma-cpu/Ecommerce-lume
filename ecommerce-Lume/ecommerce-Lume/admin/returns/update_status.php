<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

if (!isAdminLoggedIn()) {
    echo "Unauthorized";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $return_id = $_POST['return_id'] ?? 0;
    $status = $_POST['status'] ?? '';

    $allowed_statuses = ['pending', 'approved', 'rejected'];

    if (!in_array($status, $allowed_statuses)) {
        echo "Invalid status";
        exit;
    }

    $stmt = $conn->prepare("UPDATE returns SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $return_id);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "Error updating status: " . $conn->error;
    }
}
?>
