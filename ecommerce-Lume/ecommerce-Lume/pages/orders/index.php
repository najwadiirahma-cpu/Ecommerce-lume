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
$status = $_GET['status'] ?? 'menunggu_pembayaran'; // Default new status

// Map helper for Tabs
$tabs = [
    'menunggu_pembayaran' => 'Belum Bayar',
    'dikemas' => 'Dikemas',
    'dikirim' => 'Dikirim',
    'selesai' => 'Selesai'
];

// Ambil data order_id yang sudah pernah diretur (untuk handle tombol)
$res_ret = mysqli_query($conn, "SELECT DISTINCT order_id FROM returns WHERE user_id='$user_id'");
$returned_orders = [];
while($row_r = mysqli_fetch_assoc($res_ret)) {
   $returned_orders[] = $row_r['order_id'];
}

// Ambil order berdasarkan status
$orders = mysqli_query($conn, "
    SELECT * FROM orders 
    WHERE user_id='$user_id' AND status='$status'
    ORDER BY created_at DESC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Saya</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <style>
        body { font-family: 'Outfit', sans-serif; }
    </style>
</head>
<body>

<section class="dashboard-section">
<div class="container">
    <div class="dashboard-container">

    <h3 class="page-title">PESANAN SAYA</h3>

    <!-- Tabs Navigation -->
    <div class="d-flex justify-content-center mb-4 overflow-auto pb-2">
        <div class="rounded-pill p-1 d-inline-flex shadow-sm tab-nav-container">
            <?php foreach ($tabs as $key => $label): ?>
            <a class="nav-link rounded-pill px-3 py-1 small fw-bold text-white <?= $status==$key ? 'active-tab' : '' ?>" 
               href="?status=<?= $key ?>">
                <?= $label ?>
            </a>
            <?php endforeach; ?>
            <a class="nav-link rounded-pill px-3 py-1 small fw-bold text-white" href="../returns/index.php">Pengembalian</a>
        </div>
    </div>

    <!-- Empty State -->
    <?php if (mysqli_num_rows($orders) == 0): ?>
        <div class="text-center text-light py-5">
            <i class="bi bi-box-seam fs-1 d-block mb-3 opacity-50 text-gold"></i>
            <p class="fs-5">Belum ada pesanan di status "<?= $tabs[$status] ?? $status ?>"</p>
            <a href="../../index.php" class="btn btn-outline-light mt-3 btn-gold-outline">Belanja Sekarang</a>
        </div>
    <?php endif; ?>

    <!-- Order List -->
    <?php while ($order = mysqli_fetch_assoc($orders)): 
        // Helper: Logic to show Payment Info
        $showPayment = ($order['status'] == 'menunggu_pembayaran');
    ?>

    <div class="order-card mb-4">
        <!-- Header -->
        <div class="order-header p-3 d-flex justify-content-between align-items-center">
            <div>
                <!-- Reverted to show order ID if desired, or keep as is. User wanted it like 'returns' which hides ID.
                     Checking returns/index.php, it hides ID. So we keep it hidden but match style. -->
                <span class="text-white fw-bold"><i class="bi bi-calendar3 me-2 text-gold"></i><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span>
            </div>
            <div class="text-end">
                <span class="badge bg-warning text-dark text-uppercase shadow-sm"><?= str_replace('_', ' ', $order['status']) ?></span>
                <small class="d-block text-white-50 mt-1 order-payment-method"><?= $order['payment_method'] ?></small>
            </div>
        </div>

        <!-- Items -->
        <div class="order-body p-3">
            <?php
            $items_q = mysqli_query($conn, "
                SELECT order_items.quantity, order_items.price,
                       products.name, products.image
                FROM order_items
                JOIN products ON order_items.product_id = products.id
                WHERE order_items.order_id='{$order['id']}'
            ");
            while ($i = mysqli_fetch_assoc($items_q)):
            ?>
            <div class="d-flex mb-3 align-items-center p-2 rounded order-item-row">
                <img src="<?= $i['image'] ?>" class="product-thumb me-3 rounded">
                <div class="flex-grow-1">
                    <h6 class="fw-bold mb-1 text-light"><?= $i['name'] ?></h6>
                    <small class="text-white-50"><?= $i['quantity'] ?> x Rp <?= number_format($i['price'],0,',','.') ?></small>
                </div>
                <div class="text-end fw-bold text-gold">
                    Rp <?= number_format($i['quantity'] * $i['price'], 0, ',','.') ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Footer Actions -->
        <div class="order-footer p-3 d-flex justify-content-between align-items-center">
            <div>
                <small class="text-white-50">Total Pesanan</small>
                <h5 class="fw-bold mb-0 text-white">Rp <?= number_format($order['total'],0,',','.') ?></h5>
            </div>
            
            <div class="d-flex gap-2">
                <?php if ($showPayment): ?>
                    <button class="btn btn-outline-warning btn-sm fw-bold" 
                            onclick="showPaymentInfo('<?= $order['payment_method'] ?>', '<?= $order['total'] ?>')">
                        <i class="bi bi-info-circle me-1"></i> Cara Bayar
                    </button>
                    <form method="POST" action="confirm_payment.php">
                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                        <button type="submit" class="btn btn-success btn-sm fw-bold text-white shadow-sm">
                            <i class="bi bi-check-lg me-1"></i> Sudah Bayar
                        </button>
                    </form>
                <?php endif; ?>

                <?php if ($order['status'] == 'dikirim'): ?>
                    <?php if (!empty($order['tracking_number'])): ?>
                    <a href="https://cekresi.com/?noresi=<?= $order['tracking_number'] ?>" 
                       target="_blank" class="btn btn-dark btn-sm border-secondary">Lacak Paket</a>
                    <?php endif; ?>
                    
                    <form method="POST" action="mark_complete.php" class="d-inline">
                        <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                        <button type="submit" class="btn btn-success btn-sm text-white fw-bold shadow-sm">Pesanan Diterima</button>
                    </form>
                <?php endif; ?>
                
                <?php if ($order['status'] == 'selesai'): ?>
                     <?php if (in_array($order['id'], $returned_orders)): ?>
                        <a href="../returns/index.php" class="btn btn-outline-secondary btn-sm">Lihat Status Retur</a>
                     <?php else: ?>
                        <a href="../returns/return_form.php?order_id=<?= $order['id'] ?>" class="btn btn-outline-danger btn-sm">Ajukan Retur</a>
                     <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endwhile; ?>

    </div> <!-- End .dashboard-container -->
</div>
</section>

<!-- Payment Instruction Modal -->
<div id="paymentModal" class="popup-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; justify-content:center; align-items:center;">
    <div class="bg-white rounded p-4 text-center" style="width: 350px; max-width: 90%;">
        <h5 class="fw-bold mb-3" id="payModalTitle">Instruksi Pembayaran</h5>
        
        <!-- Area for QR or VA -->
        <div id="payModalContent" class="mb-3"></div>
        
        <p class="small text-muted mb-4">Total: <strong class="text-danger" id="payModalTotal"></strong></p>
        
        <button class="btn btn-secondary w-100" onclick="document.getElementById('paymentModal').style.display='none'">Tutup</button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
<script>
function showPaymentInfo(method, total) {
    const modal = document.getElementById('paymentModal');
    const content = document.getElementById('payModalContent');
    const title = document.getElementById('payModalTitle');
    const totalDisplay = document.getElementById('payModalTotal');
    
    modal.style.display = 'flex';
    title.innerText = method;
    totalDisplay.innerText = "Rp " + parseInt(total).toLocaleString('id-ID');
    content.innerHTML = ''; // Reset

    // Logic Display
    if (['Dana','OVO','Gopay','ShopeePay'].includes(method)) {
        // Show QR
        let canvas = document.createElement('canvas');
        new QRious({
            element: canvas,
            value: "PAYMENT-" + method + "-" + Math.random(),
            size: 200
        });
        content.appendChild(canvas);
        content.innerHTML += '<p class="mt-2 text-muted small">Scan QR untuk membayar</p>';
    
    } else if (['BCA','BRI','Mandiri','BNI'].includes(method)) {
        // Show VA
        let va = "8800" + Math.floor(10000000 + Math.random() * 90000000);
        content.innerHTML = `
            <div class="bg-light p-3 rounded border">
                <small class="d-block text-muted">Nomor Virtual Account</small>
                <h3 class="fw-bold text-dark my-2 tracking-wide">${va}</h3>
                <button class="btn btn-sm btn-outline-primary" onclick="navigator.clipboard.writeText('${va}');alert('Disalin!')">Salin</button>
            </div>
            <p class="mt-2 small text-muted">Transfer ke nomor VA di atas sesuai nominal.</p>
        `;
    } else {
        // COD or Others
        content.innerHTML = '<div class="alert alert-info">Silakan siapkan uang tunai pas saat kurir datang.</div>';
    }
}
</script>

<?php include '../../includes/footer.php'; ?>
</body>
</html>
