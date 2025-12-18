<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

// Cek apakah admin login
if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

// Ambil semua user
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");

require_once "../includes/header.php";
?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Pengguna</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="user_add.php" class="btn btn-sm btn-outline-success">
            <i class="bi bi-person-plus"></i> Tambah User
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
                        <th>Email</th>
                        <th>Role</th>
                        <th width="150" class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $users->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $row['id'] ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width:32px; height:32px;">
                                        <i class="bi bi-person text-secondary"></i>
                                    </div>
                                    <span class="fw-bold"><?= htmlspecialchars($row['name'] ?? 'No Name') ?></span>
                                </div>
                            </td>
                            <td><?= htmlspecialchars($row['email'] ?? '-') ?></td>
                            <td><span class="badge bg-secondary">User</span></td>
                            <td class="text-end">
                                <a href="user_edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning text-white" title="Edit"><i class="bi bi-pencil"></i></a>
                                <a href="user_delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus user ini?');" title="Hapus"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>
