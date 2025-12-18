<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

// Cek login admin
if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");

require_once "../includes/header.php";
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Produk</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="product_add.php" class="btn btn-sm btn-outline-success">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </a>
    </div>
</div>

<div class="card shadow-sm border-0 table-card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">ID</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Gambar</th>
                        <th width="150" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $products->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td class="fw-bold"><?= $row['name'] ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $row['category'] ?></span></td>
                            <td>Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                            <td>
                                <?php if($row['stock'] > 10): ?>
                                    <span class="text-success fw-bold"><?= $row['stock'] ?></span>
                                <?php else: ?>
                                    <span class="text-danger fw-bold"><?= $row['stock'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <img src="<?= $row['image'] ?>" class="rounded" style="width: 40px; height: 40px; object-fit: cover;">
                            </td>
                            <td class="text-end">
                                <a href="product_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="product_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?');" title="Hapus"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
