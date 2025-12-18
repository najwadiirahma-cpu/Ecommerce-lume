<?php
include '../../includes/header.php';
include '../../database/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$returns = mysqli_query($conn, "
    SELECT r.*, 
           o.created_at AS order_date,
           p.name AS product_name,
           p.image
    FROM returns r
    JOIN order_items oi ON oi.id = r.order_item_id
    JOIN products p ON p.id = oi.product_id
    JOIN orders o ON o.id = r.order_id
    WHERE r.user_id = '$user_id'
    ORDER BY r.created_at DESC
");

// Helper tabs for navigation consistency
$tabs = [
    'menunggu_pembayaran' => 'Belum Bayar',
    'dikemas' => 'Dikemas',
    'dikirim' => 'Dikirim',
    'selesai' => 'Selesai'
];
?>

<link rel="stylesheet" href="../../assets/css/dashboard.css">

<section class="dashboard-section">
<div class="container">
    <div class="dashboard-container">

    <h3 class="page-title text-center text-white fw-bold">RIWAYAT PENGEMBALIAN</h3>

    <!-- Tabs Navigation -->
    <div class="d-flex justify-content-center mb-5 overflow-auto pb-2">
        <div class="rounded-pill p-1 d-inline-flex shadow-sm" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1);">
            <?php foreach ($tabs as $key => $label): ?>
            <a class="nav-link rounded-pill px-3 py-1 small fw-bold text-white-50" 
               href="../orders/index.php?status=<?= $key ?>" style="transition:all 0.3s;">
                <?= $label ?>
            </a>
            <?php endforeach; ?>
            <a class="nav-link rounded-pill px-4 py-1 small fw-bold text-white active" href="#">PENGEMBALIAN</a>
        </div>
    </div>

    <!-- Empty State -->
    <?php if (mysqli_num_rows($returns) == 0): ?>
        <div class="text-center text-light py-5">
            <div class="mb-3">
                <i class="bi bi-arrow-return-left fs-1 opacity-50" style="color: #5b4c66;"></i>
            </div>
            <p class="fs-5 text-white-50">Belum ada pengajuan pengembalian.</p>
        </div>
    <?php endif; ?>

    <!-- Returns List -->
    <?php while ($r = mysqli_fetch_assoc($returns)): ?>

    <div class="return-card">
        <!-- Header -->
        <div class="return-header">
            <div>
                <!-- ID Hidden as requested, showing date only -->
                <span class="text-white-50 small"><i class="bi bi-calendar3 me-2 text-gold"></i>Tanggal Pengajuan:</span>
                <span class="text-white fw-bold ms-1"><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></span>
            </div>
            <div class="text-end">
                <span class="status-badge shadow-sm 
                    <?php
                    echo match($r['status']) {
                        'pending'   => 'bg-warning text-dark',
                        'approved'  => 'bg-success text-white',
                        'completed' => 'bg-success text-white',
                        'rejected'  => 'bg-danger text-white',
                        default     => 'bg-secondary text-white'
                    };
                    ?>">
                    <?= ucfirst($r['status']) ?>
                </span>
            </div>
        </div>

        <!-- Body -->
        <div class="return-body">
            <div class="d-flex mb-4 align-items-center p-3 rounded" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">
                <img src="<?= $r['image'] ?>" class="product-thumb me-3">
                <div class="flex-grow-1">
                    <span class="d-block fw-bold text-light fs-5 mb-1"><?= $r['product_name'] ?></span>
                    <span class="text-gold fw-bold">Rp <?= number_format($r['amount'],0,',','.') ?></span>
                </div>
            </div>

            <div class="p-3 rounded" style="background: rgba(91, 76, 102, 0.1); border-left: 3px solid #5b4c66;">
                <small class="fw-bold text-gold d-block mb-2 text-uppercase" style="font-size: 0.75rem; letter-spacing: 1px;">Alasan Pengembalian</small>
                <p class="mb-0 text-light" style="font-size: 0.95rem; line-height: 1.6;"><?= nl2br($r['reason']) ?></p>
            </div>

            <?php if (!empty($r['video'])): ?>
                <a href="view_video.php?file=<?= urlencode(basename($r['video'])) ?>" target="_blank" class="btn btn-outline-light btn-sm w-100 mt-3 py-2" style="border-color: rgba(255,255,255,0.2); color: #ccc;">
                    <i class="bi bi-play-circle me-2 text-gold"></i> Lihat Video Bukti
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php endwhile; ?>

    </div> <!-- End .dashboard-container -->
</div>
</section>

<?php include '../../includes/footer.php'; ?>
