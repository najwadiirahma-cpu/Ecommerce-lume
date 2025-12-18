<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

// Cek login admin
if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

// Ambil semua order
$orders = $conn->query("
    SELECT orders.*, users.name AS user_name
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");

require_once "../includes/header.php";
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Order</h1>
</div>

<div class="card shadow-sm border-0 table-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">ID</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Pembayaran</th>
                        <th>Pengiriman</th>
                        <th>Status</th>
                        <th>No. Resi</th>
                        <th>Tanggal</th>
                        <th width="150" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><span class="fw-bold"><?= htmlspecialchars($row['user_name']) ?></span></td>
                        <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                        <td><small class="text-muted"><?= strtoupper($row['payment_method']) ?></small></td>
                        <td><small class="text-muted"><?= strtoupper($row['shipping_method']) ?></small></td>
                        <td>
                            <select class="form-select form-select-sm" onchange="updateStatus(this, <?= $row['id'] ?>)" 
                                style="width: auto; font-size: 0.85rem; font-weight: 500;">
                                <option value="menunggu_pembayaran" <?= $row['status'] == 'menunggu_pembayaran' ? 'selected' : '' ?>>Menunggu Pembayaran</option>
                                <option value="dikemas" <?= $row['status'] == 'dikemas' ? 'selected' : '' ?>>Dikemas</option>
                                <option value="dikirim" <?= $row['status'] == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                <option value="selesai" <?= $row['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            </select>
                        </td>
                        <td>
                            <input type="text" class="form-control form-control-sm" 
                                   value="<?= htmlspecialchars($row['tracking_number'] ?? '') ?>" 
                                   placeholder="Input Resi"
                                   onblur="updateResi(this, <?= $row['id'] ?>)"
                                   style="min-width: 120px;">
                        </td>
                        <td><small><?= date('d M Y H:i', strtotime($row['created_at'])) ?></small></td>
                        <td class="text-end">
                            <a href="order_view.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary" title="Detail"><i class="bi bi-eye"></i></a>
                            <a href="order_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus order ini?')" title="Hapus"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function updateStatus(selectElement, orderId) {
    const newStatus = selectElement.value;
    selectElement.disabled = true;
    
    fetch('update_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'order_id=' + orderId + '&status=' + newStatus
    })
    .then(response => response.text())
    .then(data => {
        if(data.trim() === 'success') {
            selectElement.style.borderColor = '#198754';
        } else {
            alert('Gagal update status: ' + data);
            location.reload();
        }
    })
    .catch(error => { console.error('Error:', error); alert('Error koneksi'); })
    .finally(() => { selectElement.disabled = false; });
}

function updateResi(inputElement, orderId) {
    const resi = inputElement.value;
    const originalBorder = inputElement.style.borderColor;
    inputElement.disabled = true;

    fetch('update_resi.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'order_id=' + orderId + '&tracking_number=' + encodeURIComponent(resi)
    })
    .then(response => response.text())
    .then(data => {
        if(data.trim() === 'success') {
            inputElement.style.borderColor = '#198754';
            setTimeout(() => { inputElement.style.borderColor = originalBorder; }, 2000);
        } else {
            alert('Gagal simpan resi: ' + data);
        }
    })
    .catch(error => { console.error('Error:', error); alert('Error koneksi'); })
    .finally(() => { inputElement.disabled = false; inputElement.focus(); });
}
</script>
            </table>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
