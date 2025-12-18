<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

// Cek login admin
if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

// Ambil ID pengembalian
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data pengembalian
$stmt = $conn->prepare("
    SELECT r.*, u.name AS user_name, p.name AS product_name
    FROM returns r
    JOIN users u ON r.user_id = u.id
    JOIN products p ON r.product_id = p.id
    WHERE r.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$return = $result->fetch_assoc();

if (!$return) {
    header("Location: index.php");
    exit;
}

// Jika form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? 'pending';
    $status = in_array($status, ['pending','approved','rejected']) ? $status : 'pending';

    $stmt = $conn->prepare("UPDATE returns SET status=? WHERE id=?");
    $stmt->bind_param("si", $status, $id);
    $stmt->execute();

    header("Location: index.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ubah Status Pengembalian</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <h2 class="fw-bold mb-4">Ubah Status Pengembalian</h2>

    <div class="card p-4">
        <p><strong>User:</strong> <?= htmlspecialchars($return['user_name']) ?></p>
        <p><strong>Produk:</strong> <?= htmlspecialchars($return['product_name']) ?></p>
        <p><strong>Alasan:</strong><br><?= nl2br(htmlspecialchars($return['reason'])) ?></p>

        <?php if (!empty($return['video'])): ?>
        <p><strong>Video Bukti:</strong><br>
            <a href="../../pages/returns/view_video.php?file=<?= urlencode(basename($return['video'])) ?>" target="_blank" class="btn btn-sm btn-outline-primary mt-2">
                <i class="bi bi-play-circle"></i> Lihat Video
            </a>
        </p>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="pending" <?= $return['status']=='pending'?'selected':'' ?>>Pending</option>
                    <option value="approved" <?= $return['status']=='approved'?'selected':'' ?>>Approved</option>
                    <option value="rejected" <?= $return['status']=='rejected'?'selected':'' ?>>Rejected</option>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Simpan</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>
