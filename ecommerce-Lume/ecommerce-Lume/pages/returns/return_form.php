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

$user_id  = $_SESSION['user_id'];
$order_id = intval($_GET['order_id'] ?? 0);

if ($order_id <= 0) {
    die("Order tidak valid");
}

/* ================= AMBIL ITEM ORDER ================= */
$items = mysqli_query($conn, "
    SELECT oi.id AS order_item_id,
           p.name,
           p.image,
           oi.price
    FROM order_items oi
    JOIN products p ON p.id = oi.product_id
    WHERE oi.order_id = '$order_id'
");

/* ================= AMBIL REKENING USER ================= */
$accounts = mysqli_query($conn, "
    SELECT * FROM user_bank_accounts
    WHERE user_id = '$user_id'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ajukan Pengembalian</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #1a1a1a;
            font-family: 'Outfit', sans-serif;
            color: white;
            overflow-x: hidden;
        }

        .return-section {
            background:#5b4c66;
            min-height: 100vh;
            position: relative;
            padding: 40px 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Decorative Background Circle */
        .return-section::before {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(91, 76, 102, 0.3) 0%, rgba(0,0,0,0) 70%); /* #5b4c66 with opacity */
            top: 10%;
            left: 50%;
            transform: translateX(-50%);
            pointer-events: none;
        }

        .order-box {
            background: rgba(30, 30, 30, 0.6); /* Slightly darker to contrast with purple glow */
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            color: #fff;
            max-width: 700px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .page-title {
            font-size: 2rem;
            letter-spacing: 4px;
            color: #d6a667; 
            text-align: center;
            margin-bottom: 2rem;
            font-weight: 700;
            text-transform: uppercase;
            text-shadow: 0 2px 10px rgba(91, 76, 102, 0.5); /* Purple shadow */
        }

        .section-title {
            font-size: 1.1rem;
            color: #d6a667;
            border-bottom: 1px solid rgba(91, 76, 102, 0.5); /* Purple border */
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .form-control, .form-select {
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #fff !important; /* Force white text */
            border-radius: 10px;
            padding: 12px;
        }

        .form-control::placeholder {
            color: #bbb; /* Light gray placeholder */
        }
        
        /* Ensure dropdown options are readable on dark bg */
        .form-select option {
            background-color: #333;
            color: #fff;
        }

        .form-control:focus, .form-select:focus {
            background: rgba(0, 0, 0, 0.6);
            border-color: #5b4c66;
            box-shadow: 0 0 0 0.25rem rgba(91, 76, 102, 0.25);
            color: #fff !important;
        }
        
        /* File Input Styling */
        input[type="file"] {
            color: #bbb; /* File name text color */
        }
        
        input[type="file"]::file-selector-button {
            border: none;
            background: #5b4c66; 
            color: #fff;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            margin-right: 15px;
            transition: all 0.3s;
        }
        
        input[type="file"]::file-selector-button:hover {
            background: #736180;
        }

        .product-item {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .product-item:hover {
            background: rgba(91, 76, 102, 0.2); /* Purple hover */
            border-color: #5b4c66;
        }
        
        /* Custom Checkbox */
        .product-checkbox {
            accent-color: #5b4c66; /* Purple Checkbox */
            transform: scale(1.3);
            cursor: pointer;
        }

        .btn-submit {
            background: linear-gradient(45deg, #d6a667, #b58c57);
            color: #000;
            border: none;
            padding: 14px;
            width: 100%;
            font-weight: bold;
            letter-spacing: 2px;
            border-radius: 50px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(214, 166, 103, 0.3);
            margin-top: 20px;
        }

        .btn-submit:hover {
             transform: translateY(-2px);
             box-shadow: 0 6px 20px rgba(214, 166, 103, 0.5);
             background: linear-gradient(45deg, #e5b374, #cba26c);
             color: #000;
        }

        .label-title {
            font-weight: 600;
            margin-bottom: 8px;
            color: #d8c9e0; /* Light purple text */
            display: block;
        }
        
        .text-muted {
            color: #a090b0 !important; /* Muted purple text */
        }
    </style>
</head>
<body>

<section class="return-section">
    <div class="container">

        <h2 class="page-title">RETUR PRODUK</h2>

        <div class="order-box">

            <form action="submit_return.php" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="order_id" value="<?= $order_id ?>">
                
                <!-- ================= PILIH PRODUK ================= -->
                <h5 class="section-title">PILIH PRODUK <small class="text-muted ms-2 fw-normal" style="font-size: 0.8rem;">(Centang produk yang ingin diretur)</small></h5>
                
                <div class="mb-4">
                    <?php while ($i = mysqli_fetch_assoc($items)): ?>
                    <label class="d-flex align-items-center mb-3 product-item">
                        <input type="checkbox" 
                               name="order_item_id[]" 
                               value="<?= $i['order_item_id'] ?>" 
                               data-price="<?= $i['price'] ?>" 
                               class="me-3 product-checkbox">

                        <img src="<?= $i['image'] ?>" 
                             width="70" height="70" 
                             class="rounded me-3" 
                             style="object-fit:cover;">

                        <div>
                            <div class="fw-bold fs-5"><?= $i['name'] ?></div>
                            <div style="color: #d6a667; font-weight: bold;">
                                Rp <?= number_format($i['price'],0,',','.') ?>
                            </div>
                        </div>
                    </label>
                    <?php endwhile; ?>
                </div>

                <!-- ================= ALASAN ================= -->
                <div class="mb-4">
                    <label class="label-title">Alasan Pengembalian</label>
                    <textarea name="reason" class="form-control" rows="4" placeholder="Jelaskan alasan pengembalian..." required></textarea>
                </div>

                <!-- ================= VIDEO ================= -->
                <div class="mb-4">
                    <label class="label-title">Upload Video Bukti</label>
                    <input type="file" name="video" id="videoInput" class="form-control" accept="video/*" required>
                    <small class="text-muted mt-1 d-block"><i class="bi bi-info-circle me-1"></i> Maksimal ukuran video: 100MB</small>
                </div>

                <!-- ================= REKENING ================= -->
                <div class="mb-4">
                    <label class="label-title">Rekening Tujuan Pengembalian</label>
                    <select name="account_id" id="account_select" class="form-select" required>
                        <option value="">-- Pilih Rekening --</option>
                        <?php while ($a = mysqli_fetch_assoc($accounts)): ?>
                            <option value="<?= $a['id'] ?>">
                                <?= $a['bank_name'] ?> - <?= $a['account_number'] ?> (<?= $a['account_holder'] ?>)
                            </option>
                        <?php endwhile; ?>
                        <option value="new">+ Tambah Rekening Baru</option>
                    </select>
                </div>

                <!-- ================= REKENING BARU ================= -->
                <div id="new_account" class="p-3 mb-4" style="display:none; background:rgba(255,255,255,0.05); border-radius:10px;">
                    <label class="label-title mb-2">Detail Rekening Baru</label>
                    
                    <select name="bank_name" class="form-select mb-3">
                        <option value="">-- Pilih Bank / E-Wallet --</option>
                        <option value="BCA">BCA</option>
                        <option value="BRI">BRI</option>
                        <option value="Mandiri">Mandiri</option>
                        <option value="BNI">BNI</option>
                        <option value="Dana">Dana</option>
                        <option value="OVO">OVO</option>
                        <option value="Gopay">Gopay</option>
                        <option value="ShopeePay">ShopeePay</option>
                    </select>

                    <input name="account_number" class="form-control mb-3" placeholder="Nomor Rekening / ID Akun">
                    <input name="account_holder" class="form-control mb-2" placeholder="Nama Pemilik Rekening">
                </div>

                <!-- ================= JUMLAH REFUND ================= -->
                <div class="mb-4">
                    <label class="label-title">Estimasi Pengembalian Dana</label>
                    <input type="text" id="refund_amount" class="form-control fw-bold fs-5 text-gold" value="Rp 0" readonly style="background: transparent; border:none; padding-left:0; color:#d6a667;">
                </div>

                <!-- ================= SYARAT ================= -->
                <div class="mb-4 p-3" style="background: rgba(91, 76, 102, 0.2); border-radius: 10px; border: 1px solid rgba(91, 76, 102, 0.4);">
                    <h6 class="fw-bold mb-2" style="color: #d6a667;">Syarat & Ketentuan</h6>
                    <ul class="small mb-0 text-white-50 ps-3">
                        <li>Produk harus dikembalikan dalam kondisi asli.</li>
                        <li>Wajib menyertakan video unboxing/bukti kerusakan.</li>
                        <li>Dana akan diproses maks. 3 hari kerja setelah barang diterima.</li>
                    </ul>
                </div>

                <button type="submit" class="btn btn-submit">
                    KIRIM PERMINTAAN RETUR
                </button>

            </form>

        </div>
    </div>
</section>

<script>
/* ================= UPDATE JUMLAH TOTAL ================= */
document.querySelectorAll('.product-checkbox').forEach(checkbox => {
    checkbox.addEventListener('change', calculateTotal);
});

function calculateTotal() {
    let total = 0;
    document.querySelectorAll('.product-checkbox:checked').forEach(box => {
        total += parseInt(box.dataset.price || 0);
    });
    document.getElementById('refund_amount').value = 
        'Rp ' + new Intl.NumberFormat('id-ID').format(total);
}

/* ================= REKENING BARU ================= */
document.getElementById('account_select').addEventListener('change', function(){
    document.getElementById('new_account').style.display =
        (this.value === 'new') ? 'block' : 'none';
});

/* ================= VALIDASI VIDEO 100MB ================= */
document.getElementById('videoInput').addEventListener('change', function() {
    const maxSize = 100 * 1024 * 1024; // 100MB
    if (this.files[0] && this.files[0].size > maxSize) {
        alert('Ukuran video terlalu besar! Maksimal 100MB.');
        this.value = ''; 
    }
});
</script>

</body>
</html>
<?php include '../../includes/footer.php'; ?>
