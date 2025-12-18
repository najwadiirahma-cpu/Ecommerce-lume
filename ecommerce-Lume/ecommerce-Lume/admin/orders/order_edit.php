<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// Ambil order
$order = $conn->query("SELECT * FROM orders WHERE id='$id'")->fetch_assoc();

if (!$order) {
    echo "<div class='container py-5'><h3>Order tidak ditemukan.</h3></div>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $tracking_number = $_POST['tracking_number'];

    $conn->query("
        UPDATE orders 
        SET status='$status', 
            tracking_number='$tracking_number'
        WHERE id='$id'
    ");

    header("Location: index.php?msg=status_updated");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Ubah Status Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">
    <h3 class="fw-bold mb-4">Ubah Status Pesanan #<?= $order['id']; ?></h3>

    <form method="POST" class="card p-4">

    <label class="form-label fw-bold">Status Pesanan</label>
    <select name="status" class="form-select mb-4">
        <option value="dikemas" <?= $order['status']=='dikemas'?'selected':''; ?>>Dikemas</option>
        <option value="dikirim" <?= $order['status']=='dikirim'?'selected':''; ?>>Dikirim</option>
        <option value="selesai" <?= $order['status']=='selesai'?'selected':''; ?>>Selesai</option>
    </select>

    <!-- Tambahan Baru: Input Resi -->
    <label class="form-label fw-bold">Nomor Resi (Tracking)</label>
    <input 
        type="text"
        name="tracking_number"
        class="form-control mb-4"
        placeholder="Masukkan nomor resi"
        value="<?= $order['tracking_number'] ?? '' ?>"
    >

    <button class="btn btn-primary">Simpan Perubahan</button>
    <a href="index.php" class="btn btn-secondary ms-2">Batal</a>
</form>

</div>

</body>
</html>
