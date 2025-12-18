<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// Ambil data order + alamat
$order = $conn->query("
    SELECT 
        orders.*, 
        users.name AS user_name, 
        users.email,
        addresses.recipient_name,
        addresses.phone,
        addresses.address,
        addresses.district,
        addresses.regency,
        addresses.province,
        addresses.postal_code
    FROM orders
    JOIN users ON orders.user_id = users.id
    LEFT JOIN addresses ON orders.address_id = addresses.id
    WHERE orders.id = '$id'
")->fetch_assoc();

if (!$order) {
    echo "<div class='container py-5'><h3>Order tidak ditemukan.</h3></div>";
    exit;
}

// Ambil item order
$items = $conn->query("
    SELECT order_items.*, products.name AS product_name
    FROM order_items
    JOIN products ON order_items.product_id = products.id
    WHERE order_items.order_id = '$id'
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Detail Order</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">
    <h3 class="fw-bold mb-3">Detail Order #<?= $order['id']; ?></h3>

    <!-- INFORMASI USER -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">Informasi User</div>
        <div class="card-body">
            <p><strong>Nama:</strong> <?= $order['user_name']; ?></p>
            <p><strong>Email:</strong> <?= $order['email']; ?></p>
        </div>
    </div>

    <!-- INFORMASI PENGIRIMAN -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">Informasi Pengiriman</div>
        <div class="card-body">
            <p><strong>Penerima:</strong> <?= $order['recipient_name'] ?: '-' ?></p>
            <p><strong>No. HP:</strong> <?= $order['phone'] ?: '-' ?></p>

            <p><strong>Alamat Lengkap:</strong><br>
                <?= nl2br($order['address'] ?: '-') ?><br>
                <?= $order['district'] ?: '-' ?><br>
                <?= $order['regency'] ?: '-' ?><br>
                <?= $order['province'] ?: '-' ?><br>
                <?= $order['postal_code'] ?: '-' ?>
            </p>

            <p><strong>Metode Pengiriman:</strong> <?= strtoupper($order['shipping_method']); ?></p>
        </div>
    </div>

    <!-- PEMBAYARAN -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">Informasi Pembayaran</div>
        <div class="card-body">
            <p><strong>Metode Pembayaran:</strong> <?= strtoupper($order['payment_method']); ?></p>
            <p><strong>Total Pembayaran:</strong> Rp <?= number_format($order['total'], 0, ',', '.'); ?></p>
            <p><strong>Status:</strong> 
                <span class="badge bg-primary"><?= ucfirst($order['status']); ?></span>
            </p>
        </div>
    </div>

    <!-- ITEM ORDER -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">Item Pesanan</div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-secondary">
                    <tr>
                        <th>Produk</th>
                        <th width="80">Qty</th>
                        <th width="150">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($i = $items->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i['product_name']; ?></td>
                        <td><?= $i['quantity']; ?></td>
                        <td>Rp <?= number_format($i['price'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

    <a href="index.php" class="btn btn-secondary">Kembali</a>
</div>

</body>
</html>
