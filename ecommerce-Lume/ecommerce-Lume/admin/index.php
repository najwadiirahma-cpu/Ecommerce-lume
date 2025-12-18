<?php
require_once "../includes/auth.php";
require_once "../database/config.php";

// Cek admin login
if (!isAdminLoggedIn()) {
    header("Location: login.php");
    exit;
}

// Statistics Queries
$totalUsers = $conn->query("SELECT COUNT(*) AS total FROM users")->fetch_assoc()['total'];
$totalProducts = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];
$totalOrders = $conn->query("SELECT COUNT(*) AS total FROM orders")->fetch_assoc()['total'];
$totalRevenue = $conn->query("SELECT SUM(total) AS total FROM orders WHERE status = 'selesai'")->fetch_assoc()['total'];
$totalReturns = $conn->query("SELECT COUNT(*) AS total FROM returns")->fetch_assoc()['total'];

require_once "includes/header.php"; 
?>

<div class="row g-4 mb-5">
    <!-- Users Card -->
    <div class="col-md-3">
        <div class="card stat-card bg-primary text-white p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75">Total Users</p>
                    <h3 class="fw-bold mb-0"><?= number_format($totalUsers) ?></h3>
                </div>
                <div class="bg-white bg-opacity-25 rounded p-2">
                    <i class="bi bi-people fs-3"></i>
                </div>
            </div>
            <a href="users/index.php" class="text-white small mt-3 d-block text-decoration-none stretched-link">View Details &rarr;</a>
        </div>
    </div>

    <!-- Products Card -->
    <div class="col-md-3">
        <div class="card stat-card bg-success text-white p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75">Total Products</p>
                    <h3 class="fw-bold mb-0"><?= number_format($totalProducts) ?></h3>
                </div>
                <div class="bg-white bg-opacity-25 rounded p-2">
                    <i class="bi bi-box-seam fs-3"></i>
                </div>
            </div>
            <a href="products/index.php" class="text-white small mt-3 d-block text-decoration-none stretched-link">Manage Products &rarr;</a>
        </div>
    </div>

    <!-- Orders Card -->
    <div class="col-md-3">
        <div class="card stat-card bg-warning text-dark p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75">Total Orders</p>
                    <h3 class="fw-bold mb-0"><?= number_format($totalOrders) ?></h3>
                </div>
                <div class="bg-white bg-opacity-25 rounded p-2">
                    <i class="bi bi-cart fs-3"></i>
                </div>
            </div>
            <a href="orders/index.php" class="text-dark small mt-3 d-block text-decoration-none stretched-link">View Orders &rarr;</a>
        </div>
    </div>

    <!-- Revenue Card -->
    <div class="col-md-3">
        <div class="card stat-card bg-danger text-white p-3 h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="mb-1 opacity-75">Total Revenue</p>
                    <h3 class="fw-bold mb-0">Rp <?= number_format($totalRevenue ?? 0, 0, ',', '.') ?></h3>
                </div>
                <div class="bg-white bg-opacity-25 rounded p-2">
                    <i class="bi bi-cash-coin fs-3"></i>
                </div>
            </div>
            <span class="small mt-3 d-block opacity-75">Lifetime Earnings</span>
        </div>
    </div>
</div>

<!-- Recent Orders Section -->
<div class="card table-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0">Recent Orders</h5>
        <a href="orders/index.php" class="btn btn-sm btn-outline-primary">View All</a>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recentOrders = $conn->query("
                    SELECT o.*, u.name 
                    FROM orders o 
                    JOIN users u ON o.user_id = u.id 
                    ORDER BY o.created_at DESC 
                    LIMIT 5
                ");
                while ($row = $recentOrders->fetch_assoc()):
                    $statusClass = match($row['status']) {
                        'selesai' => 'bg-success',
                        'dikemas' => 'bg-warning text-dark',
                        'dikirim' => 'bg-info text-dark',
                        'menunggu_pembayaran' => 'bg-secondary',
                        default => 'bg-light text-dark border'
                    };
                ?>
                <tr>
                    <td>#<?= $row['id'] ?></td>
                    <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                    <td><span class="fw-bold"><?= htmlspecialchars($row['name']) ?></span></td>
                    <td>Rp <?= number_format($row['total'], 0, ',', '.') ?></td>
                    <td><span class="badge rounded-pill <?= $statusClass ?>"><?= ucfirst(str_replace('_', ' ', $row['status'])) ?></span></td>
                    <td><a href="orders/index.php" class="btn btn-sm btn-light">Manage</a></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "includes/footer.php"; ?>
