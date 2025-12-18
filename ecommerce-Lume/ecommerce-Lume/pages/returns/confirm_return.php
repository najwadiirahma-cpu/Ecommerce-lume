<?php
include '../../database/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $return_id = $_POST['return_id'] ?? null;
    $amount = $_POST['amount'] ?? null;
    $account_id = $_POST['account_id'] ?? null;
    $note = $_POST['note'] ?? '';

    if (!$return_id || !$amount || !$account_id) {
        $_SESSION['error'] = "Semua field wajib diisi!";
        header("Location: index.php");
        exit;
    }

    // Ambil data rekening
    $acc_q = mysqli_query($conn, "SELECT * FROM user_accounts WHERE id='$account_id' AND user_id='$user_id'");
    if (mysqli_num_rows($acc_q) == 0) {
        $_SESSION['error'] = "Rekening tidak valid!";
        header("Location: index.php");
        exit;
    }
    $acc = mysqli_fetch_assoc($acc_q);

    // Pastikan return milik user dan status approved
    $check = mysqli_query($conn, "SELECT * FROM returns WHERE id='$return_id' AND user_id='$user_id' AND status='approved'");
    if (mysqli_num_rows($check) == 0) {
        $_SESSION['error'] = "Pengembalian tidak ditemukan atau belum disetujui.";
        header("Location: index.php");
        exit;
    }

    // Update return
    $stmt = $conn->prepare("UPDATE returns SET status='completed', amount=?, bank=?, account_number=?, account_name=?, note=?, updated_at=NOW() WHERE id=?");
    $stmt->bind_param("dssssi", $amount, $acc['bank'], $acc['account_number'], $acc['account_name'], $note, $return_id);
    if ($stmt->execute()) {
        $_SESSION['success'] = "Pengembalian berhasil dikonfirmasi.";
    } else {
        $_SESSION['error'] = "Terjadi kesalahan saat menyimpan data.";
    }

    header("Location: index.php");
    exit;
} else {
    header("Location: index.php");
    exit;
}
