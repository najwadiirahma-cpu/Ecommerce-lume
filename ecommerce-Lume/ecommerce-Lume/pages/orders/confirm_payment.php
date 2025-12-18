<?php
include '../../database/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_POST['order_id'];

// Secure update
// Verify ownership and status first using prepared statement
$stmt = $conn->prepare("SELECT id FROM orders WHERE id = ? AND user_id = ? AND status = 'menunggu_pembayaran'");
if ($stmt) {
    $stmt->bind_param("ii", $order_id, $user_id);
    $stmt->execute();
    $stmt->store_result();
    
    if ($stmt->num_rows > 0) {
        $stmt->close();
        
        // Update to 'dikemas'
        $update_stmt = $conn->prepare("UPDATE orders SET status='dikemas' WHERE id = ?");
        if ($update_stmt) {
            $update_stmt->bind_param("i", $order_id);
            $update_stmt->execute();
            $update_stmt->close();
        }
    } else {
        $stmt->close();
    }
}

header("Location: index.php?status=dikemas");
exit;
?>
