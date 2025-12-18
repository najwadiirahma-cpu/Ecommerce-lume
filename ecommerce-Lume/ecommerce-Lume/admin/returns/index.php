<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

// Cek login admin
if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

// Ambil semua pengembalian
$returns = $conn->query("
    SELECT r.*, u.name AS user_name, o.id AS order_id, p.name AS product_name, p.image
    FROM returns r
    JOIN users u ON r.user_id = u.id
    JOIN orders o ON r.order_id = o.id
    JOIN products p ON r.product_id = p.id
    ORDER BY r.id DESC
");

require_once "../includes/header.php";
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Pengembalian</h1>
</div>

<div class="card shadow-sm border-0 table-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">ID</th>
                        <th>User</th>
                        <th>Order</th>
                        <th>Produk</th>
                        <th>Alasan</th>
                        <th>Video Bukti</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th width="150" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($r = $returns->fetch_assoc()): 
                    $statusClass = match($r['status']) {
                        'approved' => 'bg-success',
                        'rejected' => 'bg-danger',
                        'pending'  => 'bg-warning text-dark',
                        default    => 'bg-secondary'
                    };
                ?>
                    <tr>
                        <td>#<?= $r['id'] ?></td>
                        <td><span class="fw-bold"><?= htmlspecialchars($r['user_name']) ?></span></td>
                        <td><a href="../orders/order_view.php?id=<?= $r['order_id'] ?>">#<?= $r['order_id'] ?></a></td>
                        <td><?= htmlspecialchars($r['product_name']) ?></td>
                        <td><small><?= nl2br(htmlspecialchars($r['reason'])) ?></small></td>
                        <td>
                            <?php if ($r['video']): ?>
                                <a href="../../pages/returns/view_video.php?file=<?= urlencode(basename($r['video'])) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-play-circle"></i> Video</a>
                            <?php else: ?>
                                <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <select class="form-select form-select-sm" onchange="updateReturnStatus(this, <?= $r['id'] ?>)" 
                                style="width: auto; font-size: 0.85rem; font-weight: 500;">
                                <option value="pending" <?= $r['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="approved" <?= $r['status'] == 'approved' ? 'selected' : '' ?>>Approved</option>
                                <option value="rejected" <?= $r['status'] == 'rejected' ? 'selected' : '' ?>>Rejected</option>
                            </select>
                        </td>
                        <td><small><?= date('d M Y', strtotime($r['created_at'])) ?></small></td>
                        <td class="text-end">
                            <a href="return_delete.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pengembalian ini?')" title="Hapus"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function updateReturnStatus(selectElement, returnId) {
    const newStatus = selectElement.value;
    selectElement.disabled = true;
    
    fetch('update_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'return_id=' + returnId + '&status=' + newStatus
    })
    .then(response => response.text())
    .then(data => {
        if(data.trim() === 'success') {
            selectElement.style.borderColor = '#198754';
            // Optional: Change border back after a delay
            setTimeout(() => { selectElement.style.borderColor = ''; }, 2000);
        } else {
            alert('Gagal update status: ' + data);
            location.reload();
        }
    })
    .catch(error => { console.error('Error:', error); alert('Error koneksi'); })
    .finally(() => { selectElement.disabled = false; });
}
</script>

<?php require_once "../includes/footer.php"; ?>
