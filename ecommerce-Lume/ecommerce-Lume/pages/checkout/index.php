<?php
include '../../includes/header.php';
include '../../database/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ==========================
// PROSES ORDER SAAT DIKIRIM (DATABASE VERSION)
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {

    $address_id      = $_POST['address_id'];
    $shipping_method = $_POST['shipping_method'];
    $payment_method  = $_POST['payment_method'];
    $shipping_cost   = (int)$_POST['shipping_price'];
    
    // items are cart_ids coming from the form (IGNORED IF DIRECT BUY)
    $is_direct_buy = isset($_POST['checkout_mode']) && $_POST['checkout_mode'] === 'buy_now';
    $selected_cart_ids = isset($_POST['checkout_items']) ? explode(',', $_POST['checkout_items']) : [];

    $order_items_data = [];
    $calculated_subtotal = 0;

    // A. DIRECT BUY PROCESSING
    if ($is_direct_buy && isset($_SESSION['direct_buy'])) {
        $sess = $_SESSION['direct_buy'];
        $pid = $sess['product_id'];
        
        // Re-Fetch price for security
        $q_p = mysqli_query($conn, "SELECT price FROM products WHERE id='$pid'");
        $p_data = mysqli_fetch_assoc($q_p);

        if ($p_data) {
             $price = $p_data['price'];
             $qty = $sess['quantity'];
             
             $calculated_subtotal = $price * $qty;
             $order_items_data[] = [
                 'product_id' => $pid,
                 'price' => $price,
                 'quantity' => $qty,
                 'size' => $sess['size']
             ];
        }

    } 
    // B. CART PROCESSING
    else {
        if (empty($selected_cart_ids)) {
            header("Location: ../cart/index.php");
            exit;
        }
        
        $cart_ids_str = implode(',', array_map('intval', $selected_cart_ids));
        
        $items_query = mysqli_query($conn, "
            SELECT cart.id AS cart_id, cart.quantity, cart.size, products.id AS product_id, products.price
            FROM cart
            JOIN products ON cart.product_id = products.id
            WHERE cart.id IN ($cart_ids_str) AND cart.user_id='$user_id'
        ");

        while ($i = mysqli_fetch_assoc($items_query)) {
            $calculated_subtotal += ($i['price'] * $i['quantity']);
            $order_items_data[] = $i;
        }
    }

    // 2. Calculate Final Total
    $final_total = $calculated_subtotal + $shipping_cost;

    // determine status
    $initial_status = ($payment_method === 'COD') ? 'dikemas' : 'menunggu_pembayaran';

    // 3. Insert Order
    mysqli_query($conn, "
        INSERT INTO orders (user_id, address_id, total, payment_method, shipping_method, status)
        VALUES ('$user_id', '$address_id', '$final_total', '$payment_method', '$shipping_method', '$initial_status')
    ");

    $order_id = mysqli_insert_id($conn);
    $_SESSION['last_order_id'] = $order_id;

    // 4. Insert Order Items & Deduct Stock
    foreach ($order_items_data as $i) {
        $size = $i['size'] ?? '';
        mysqli_query($conn, "
            INSERT INTO order_items (order_id, product_id, price, quantity, size)
            VALUES ('$order_id', '{$i['product_id']}', '{$i['price']}', '{$i['quantity']}', '$size')
        ");

        // Deduct Stock
        mysqli_query($conn, "UPDATE products SET stock = stock - {$i['quantity']} WHERE id = '{$i['product_id']}'");
    }

    // 5. Delete Ordered Items from Cart (ONLY IF NOT DIRECT BUY)
    if (!$is_direct_buy && !empty($selected_cart_ids)) {
        $cart_ids_str = implode(',', array_map('intval', $selected_cart_ids));
        mysqli_query($conn, "DELETE FROM cart WHERE id IN ($cart_ids_str) AND user_id='$user_id'");
    }

    // Clear session checkout items
    unset($_SESSION['checkout_items']);
    // Clear direct buy session
    if($is_direct_buy) unset($_SESSION['direct_buy']);

    echo "<script>
        document.addEventListener('DOMContentLoaded', function(){
            document.getElementById('orderSuccessPopup').style.display = 'flex';
        });
    </script>";
}

// ==========================
// AMBIL DATA ALAMAT
// ==========================
$alamat_q = mysqli_query($conn, "
    SELECT * FROM addresses 
    WHERE user_id='$user_id' AND is_default=1
    LIMIT 1
");

$alamat = mysqli_fetch_assoc($alamat_q);
$alamat_kosong = !$alamat;

// ==========================
// AMBIL DATA CART (Selected items dari POST atau session)
// ==========================
$selected_items = [];
$grand_total = 0;

// Logic to determine which cart items are selected
$target_cart_ids = [];
$is_direct_buy_mode = isset($_GET['mode']) && $_GET['mode'] === 'buy_now';

// ==========================
// 1. DIRECT BUY MODE (SESSION)
// ==========================
if ($is_direct_buy_mode && isset($_SESSION['direct_buy'])) {
    
    $sess = $_SESSION['direct_buy'];
    $pid = $sess['product_id'];
    
    // Fetch product fresh from DB
    $q_prod = mysqli_query($conn, "SELECT id, name, price, image FROM products WHERE id='$pid'");
    $prod = mysqli_fetch_assoc($q_prod);
    
    if ($prod) {
        $selected_items[] = [
            'cart_id' => 0, // Fake ID
            'quantity' => $sess['quantity'],
            'product_id' => $prod['id'],
            'name' => $prod['name'],
            'price' => $prod['price'],
            'image' => $prod['image'],
            'size' => $sess['size']
        ];
    }

} 
// ==========================
// 2. NORMAL CART MODE
// ==========================
else {
    // Form Submit from Cart (POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['selected_items'])) {
        $target_cart_ids = $_POST['selected_items'];
        $_SESSION['checkout_items'] = $target_cart_ids; // Store for refresh consistency
    } 
    // Existing Session (if user returns to page)
    elseif (isset($_SESSION['checkout_items']) && !empty($_SESSION['checkout_items'])) {
        $target_cart_ids = $_SESSION['checkout_items'];
    } 
    // Fallback? Only if not direct buy
    else {
         // Optionally fetch all? Or leave empty? Let's leave empty to force cart selection or redirect.
         // But logic before was "fallback fetch all". Stick to it if no other signal.
         $q = mysqli_query($conn, "SELECT id FROM cart WHERE user_id='$user_id'");
         while($row = mysqli_fetch_assoc($q)) {
             $target_cart_ids[] = $row['id'];
         }
         $_SESSION['checkout_items'] = $target_cart_ids;
    }

    if (!empty($target_cart_ids)) {
        $ids_str = implode(',', array_map('intval', $target_cart_ids));
        $cart_items_q = mysqli_query($conn, "
            SELECT cart.id AS cart_id, cart.quantity, cart.size,
                   products.id AS product_id, products.name,
                   products.price, products.image
            FROM cart 
            JOIN products ON cart.product_id = products.id
            WHERE cart.id IN ($ids_str) AND cart.user_id='$user_id'
        ");
        
        while ($row = mysqli_fetch_assoc($cart_items_q)) {
            $selected_items[] = $row;
        }
    }
}

// Redirect if no items found
if (empty($selected_items) && !isset($_POST['place_order'])) {
    header("Location: ../cart/index.php");
    exit;
}

// DATA OPSI PENGIRIMAN & PEMBAYARAN
$shipping_options = [
    ['code' => 'JNE', 'service' => '2-3 Hari', 'price' => 15000, 'color' => '00539f', 'text' => 'JNE'],
    ['code' => 'JNT', 'service' => '2 Hari', 'price' => 14000, 'color' => 'e01a22', 'text' => 'J&T'],
    ['code' => 'Sicepat', 'service' => '1-2 Hari', 'price' => 16000, 'color' => 'd51d23', 'text' => 'SiCepat'],
    ['code' => 'Anteraja', 'service' => '3 Hari', 'price' => 12000, 'color' => '5e2a84', 'text' => 'AnterAja'],
];

$payment_methods = [
    'Transfer Bank' => [
        ['code' => 'BCA', 'label' => 'BCA', 'color' => '00539f'],
        ['code' => 'BRI', 'label' => 'BRI', 'color' => '00529c'],
        ['code' => 'Mandiri', 'label' => 'Mandiri', 'color' => '003d79'],
        ['code' => 'BNI', 'label' => 'BNI', 'color' => 'f15a23']
    ],
    'E-Wallet' => [
        ['code' => 'Dana', 'label' => 'Dana', 'color' => '118eea'],
        ['code' => 'OVO', 'label' => 'OVO', 'color' => '4c3494'],
        ['code' => 'Gopay', 'label' => 'Gopay', 'color' => '00aeb6'],
        ['code' => 'ShopeePay', 'label' => 'ShopeePay', 'color' => 'ee4d2d']
    ],
    'COD' => [
        ['code' => 'COD', 'label' => 'Cash On Delivery', 'color' => '333333']
    ]
];
?>

<style>
.checkout-box { 
    background: white; 
    border-radius: 12px; 
    padding: 24px;
    color: #212529 !important;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

.checkout-box h5 {
    font-weight: 700;
    color: #111;
    font-size: 1.1rem;
    margin-bottom: 1.5rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.option-card {
    border: 2px solid #f0f0f0;
    border-radius: 10px;
    padding: 15px;
    cursor: pointer;
    transition: all 0.2s ease;
    height: 100%;
    position: relative;
    background: #fff;
}

.option-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-color: #ddd;
}

.option-card.active {
    border-color: #d6a667;
    background: #fffdf5;
    box-shadow: 0 0 0 1px #d6a667;
}

.option-card .check-icon {
    position: absolute;
    top: -10px;
    right: -10px;
    width: 24px;
    height: 24px;
    background: #d6a667;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    opacity: 0;
    transform: scale(0);
    transition: all 0.2s;
}

.option-card.active .check-icon {
    opacity: 1;
    transform: scale(1);
}

.logo-placeholder {
    height: 40px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 0.9rem;
    margin-bottom: 10px;
    width: 100%;
}

.text-dark-fixed { color: #212529 !important; }

/* Modal Styles */
.popup-overlay { position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.7); display:flex; justify-content:center; align-items:center; z-index:99999; }
.popup-content { width:350px; background:#fff; padding:20px; border-radius:10px; color: #212529; }
</style>

<section class="py-5" style="background:#5b4c66; min-height: 100vh;">
<div class="container pb-5">

<h2 class="text-center text-light fw-bold text-uppercase mb-5">Checkout</h2>

<div class="row g-4">
    <div class="col-lg-8">
        <!-- ADDRESS -->
        <div class="checkout-box mb-4">
            <h5 class="border-bottom pb-3"><i class="bi bi-geo-alt-fill text-danger"></i> Shipping Address</h5>
            <?php if ($alamat_kosong): ?>
                <div class="text-center py-3">
                    <p class="text-muted mb-3">Belum ada alamat yang tersimpan</p>
                    <button class="btn btn-outline-dark" onclick="document.getElementById('modalAlamat').style.display='flex'">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Alamat
                    </button>
                </div>
            <?php else: ?>
                <div class="d-flex justify-content-between align-items-start">
                    <div class="text-dark-fixed">
                        <strong class="fs-5 d-block mb-1"><?= $alamat['recipient_name'] ?></strong>
                        <span class="text-muted small mb-2 d-block"><i class="bi bi-telephone me-1"></i> <?= $alamat['phone'] ?></span>
                        <p class="mb-0 text-secondary" style="line-height: 1.5;">
                            <?= $alamat['address'] ?><br>
                            <?= $alamat['district'] ?>, <?= $alamat['regency'] ?>, <?= $alamat['province'] ?>
                        </p>
                    </div>
                    <a href="#" class="btn btn-sm btn-light border" onclick="document.getElementById('modalAlamat').style.display='flex'">Change</a>
                </div>
            <?php endif; ?>
        </div>

        <!-- PRODUCT LIST -->
        <div class="checkout-box mb-4">
            <h5 class="border-bottom pb-3"><i class="bi bi-bag-fill text-primary"></i> Product Ordered (<?= count($selected_items) ?>)</h5>
            <?php foreach ($selected_items as $item):
                $subtotal = $item['quantity'] * $item['price'];
                $grand_total += $subtotal;
            ?>
            <div class="d-flex align-items-center border-bottom py-3 last-no-border">
                <img src="<?= $item['image'] ?>" style="height:64px;width:64px;object-fit:cover;border-radius:8px; border: 1px solid #eee;">
                <div class="ms-3 flex-grow-1">
                    <h6 class="fw-bold text-dark-fixed mb-1"><?= $item['name'] ?></h6>
                    <small class="text-muted d-block">
                        <?= $item['quantity'] ?> x Rp <?= number_format($item['price'],0,',','.') ?>
                    </small>
                    <?php if(!empty($item['size'])): ?>
                        <small class="text-muted d-block">Size: <span class="fw-bold"><?= $item['size'] ?></span></small>
                    <?php endif; ?>
                </div>
                <div class="text-end fw-bold text-dark-fixed">
                    Rp <?= number_format($subtotal,0,',','.') ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- SHIPPING METHOD -->
        <div class="checkout-box mb-4">
            <h5 class="border-bottom pb-3"><i class="bi bi-truck text-success"></i> Shipping Method</h5>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($shipping_options as $ship): ?>
                <div class="option-card-wide shipping-option p-3 border rounded d-flex align-items-center justify-content-between" 
                     onclick="selectShipping(this, '<?= $ship['code'] ?>', <?= $ship['price'] ?>, '<?= $ship['service'] ?>')"
                     style="cursor:pointer; transition:all 0.2s;">
                    
                    <div class="d-flex align-items-center">
                        <div class="logo-box rounded me-3 d-flex align-items-center justify-content-center text-white fw-bold" 
                             style="width: 80px; height: 50px; background-color: #<?= $ship['color'] ?>;">
                            <?= $ship['text'] ?>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark-fixed mb-0 text-uppercase"><?= $ship['code'] ?> Regular</h6>
                            <small class="text-muted">Estimasi <?= $ship['service'] ?> Kerja</small>
                        </div>
                    </div>
                    
                    <div class="text-end">
                        <span class="fw-bold text-danger fs-5">Rp <?= number_format($ship['price'],0,',','.') ?></span>
                    </div>

                    <!-- Hidden Check Icon for Logic -->
                    <div class="check-indicator ms-3 text-gold" style="display:none;">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- PAYMENT METHOD -->
        <div class="checkout-box mb-4">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="bg-dark text-white rounded p-2 d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                    <i class="bi bi-credit-card-2-front-fill fs-5"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark-fixed text-uppercase">Metode Pembayaran</h5>
                    <small class="text-muted">Pilih cara pembayaran yang anda inginkan</small>
                </div>
            </div>
            
            <div class="accordion d-flex flex-column gap-3" id="paymentAccordion">
                <?php 
                $icons = [
                    'Transfer Bank' => 'bi-bank',
                    'E-Wallet' => 'bi-wallet2',
                    'COD' => 'bi-cash-coin'
                ];
                $descs = [
                    'Transfer Bank' => 'Pilih bank untuk transfer manual',
                    'E-Wallet' => 'Bayar dengan saldo digital anda',
                    'COD' => 'Bayar tunai di tempat saat barang sampai'
                ];
                
                $i = 0;
                foreach ($payment_methods as $category => $methods): 
                    $collapseId = "collapsePayment" . $i;
                    $headerId = "headingPayment" . $i;
                    $icon = $icons[$category] ?? 'bi-credit-card';
                    $desc = $descs[$category] ?? 'Metode pembayaran lainnya';
                    $i++;

                    // IF COD -> Render Standalone Card
                    if ($category === 'COD'):
                ?>
                <div class="payment-card-selectable border rounded-3 p-4 bg-white d-flex align-items-center justify-content-between shadow-sm"
                     onclick="selectPayment(this, 'COD')"
                     style="cursor: pointer; transition: all 0.2s;">
                    <div class="d-flex align-items-center">
                        <div class="icon-box me-3 bg-light rounded d-flex align-items-center justify-content-center text-dark" 
                             style="width: 50px; height: 50px;">
                            <i class="bi <?= $icon ?> fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1 text-uppercase text-dark-fixed"><?= $category ?></h6>
                            <small class="text-muted"><?= $desc ?></small>
                        </div>
                    </div>
                    <div class="check-indicator text-gold" style="display:none;">
                        <i class="bi bi-check-circle-fill fs-4"></i>
                    </div>
                </div>

                <?php else: // ELSE -> Render Accordion ?>

                <div class="accordion-item border rounded-3 overflow-hidden shadow-sm">
                    <h2 class="accordion-header" id="<?= $headerId ?>">
                        <button class="accordion-button collapsed p-4 bg-white text-dark-fixed" type="button" 
                                data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>" 
                                aria-expanded="false" aria-controls="<?= $collapseId ?>"
                                style="box-shadow: none;">
                            <div class="d-flex align-items-center w-100">
                                <div class="icon-box me-3 bg-light rounded d-flex align-items-center justify-content-center text-dark" 
                                     style="width: 50px; height: 50px;">
                                    <i class="bi <?= $icon ?> fs-4"></i>
                                </div>
                                <div class="text-start">
                                    <h6 class="fw-bold mb-1 text-uppercase"><?= $category ?></h6>
                                    <small class="text-muted"><?= $desc ?></small>
                                </div>
                            </div>
                        </button>
                    </h2>
                    <div id="<?= $collapseId ?>" class="accordion-collapse collapse" 
                         aria-labelledby="<?= $headerId ?>" data-bs-parent="#paymentAccordion">
                        <div class="accordion-body bg-white border-top">
                            <div class="row g-3">
                                <?php foreach ($methods as $pay): ?>
                                <div class="col-6 col-md-4">
                                    <div class="option-card payment-card-selectable payment-option" 
                                         onclick="selectPayment(this, '<?= $pay['code'] ?>')">
                                        <div class="check-icon"><i class="bi bi-check"></i></div>
                                        <div class="logo-placeholder" style="background-color: #<?= $pay['color'] ?>;">
                                            <?= $pay['code'] ?>
                                        </div>
                                        <div class="text-center">
                                            <small class="text-dark-fixed fw-bold" style="font-size:0.8rem;"><?= $pay['label'] ?></small>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; endforeach; ?>
            </div>

            <button type="button" id="btn-payment-detail" class="btn btn-outline-primary w-100 mt-3" style="display:none;">
                <i class="bi bi-qr-code-scan me-2"></i> Lihat QR / Detail Pembayaran
            </button>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- ORDER SUMMARY -->
        <div class="checkout-box sticky-top" style="top: 100px;">
            <h5 class="border-bottom pb-3 mb-3">Order Summary</h5>
            
            <div class="d-flex justify-content-between mb-2 text-dark-fixed">
                <span class="text-muted">Subtotal</span>
                <span class="fw-bold">Rp <?= number_format($grand_total) ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2 text-dark-fixed">
                <span class="text-muted">Shipping</span>
                <span id="shipping_cost" class="fw-bold">-</span>
            </div>
            
            <div class="d-flex justify-content-between mb-3 pt-2 border-top mt-2">
                <span class="fs-5 fw-bold text-dark-fixed">Total</span>
                <span id="grand_total_display" class="fs-5 fw-bold text-gold" style="color: #d6a667 !important;">
                    Rp <?= number_format($grand_total) ?>
                </span>
            </div>

            <form method="POST" id="checkoutForm" onsubmit="return validateCheckout()">
                <input type="hidden" name="place_order" value="1">
                <input type="hidden" name="checkout_mode" value="<?= $is_direct_buy_mode ? 'buy_now' : 'cart' ?>">
                <input type="hidden" name="checkout_items" value="<?= implode(',', $_SESSION['checkout_items'] ?? []) ?>">
                <input type="hidden" name="address_id" value="<?= $alamat['id'] ?? '' ?>">
                <input type="hidden" id="shipping_price" name="shipping_price" value="0">
                <input type="hidden" id="grand_total_final" name="grand_total_final" value="<?= $grand_total ?>">
                <input type="hidden" id="shipping_method_input" name="shipping_method">
                <input type="hidden" id="payment_method_input" name="payment_method">

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm" style="border-radius:10px;">
                    <i class="bi bi-bag-check me-2"></i> PLACE ORDER
                </button>
                <a href="../cart/index.php" class="btn btn-link w-100 mt-2 text-muted text-decoration-none">Back to Cart</a>
            </form>
        </div>
    </div>
</div>

</div>
</section>

<!-- ==========================
     POPUPS (Keep existing logic)
========================== -->
<!-- ... (Same Modals as before) ... -->
<div id="orderSuccessPopup" class="popup-overlay" style="display:none;">
    <div class="popup-content bg-dark text-light p-4 rounded text-center">
        <h4 class="fw-bold mb-3 text-light">Pesanan Berhasil Dibuat!</h4>
        <p class="text-light">ID Pesanan: <strong>#<?= $_SESSION['last_order_id'] ?? '' ?></strong></p>
        <p class="text-muted">Terima kasih! Pesanan Anda sedang diproses.</p>
        <a href="../orders/index.php" class="btn btn-danger w-100 mt-3 fw-bold">Lihat Pesanan Saya</a>
        <button class="btn btn-secondary w-100 mt-2" onclick="document.getElementById('orderSuccessPopup').style.display='none';">Tutup</button>
    </div>
</div>

<div id="modalAlamat" class="popup-overlay" style="display:none;">
    <div class="popup-content">
        <h5 class="fw-bold mb-3">Tambah / Ubah Alamat</h5>
        <form method="POST" action="save_address.php">
            <input type="hidden" name="address_id" value="<?= $alamat['id'] ?? '' ?>">
            <input type="hidden" name="checkout_mode" value="<?= $is_direct_buy_mode ? 'buy_now' : '' ?>">
            <div class="mb-2"><label>Nama Penerima</label><input type="text" name="recipient_name" class="form-control" value="<?= $alamat['recipient_name'] ?? '' ?>" required></div>
            <div class="mb-2"><label>Nomor HP</label><input type="text" name="phone" class="form-control" value="<?= $alamat['phone'] ?? '' ?>" required></div>
            <div class="mb-2"><label>Alamat</label><textarea name="address" class="form-control" required><?= $alamat['address'] ?? '' ?></textarea></div>
            <!-- Hidden Inputs for Form Submission -->
            <input type="hidden" name="district" id="inputDistrict" value="<?= $alamat['district'] ?? '' ?>">
            <input type="hidden" name="regency" id="inputRegency" value="<?= $alamat['regency'] ?? '' ?>">
            <input type="hidden" name="province" id="inputProvince" value="<?= $alamat['province'] ?? '' ?>">

            <div class="mb-2">
                <label>Provinsi</label>
                <select id="selectProvince" class="form-control" required>
                    <option value="">-- Pilih Provinsi --</option>
                </select>
            </div>
            
            <div class="mb-2">
                <label>Kabupaten/Kota</label>
                <select id="selectRegency" class="form-control" disabled required>
                    <option value="">-- Pilih Kota/Kab --</option>
                </select>
            </div>

            <div class="mb-2">
                <label>Kecamatan</label>
                <select id="selectDistrict" class="form-control" disabled required>
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
            </div>

            <script>
            document.addEventListener('DOMContentLoaded', function(){
                const apiBase = 'https://www.emsifa.com/api-wilayah-indonesia/api';

                const selProv = document.getElementById('selectProvince');
                const selReg  = document.getElementById('selectRegency');
                const selDist = document.getElementById('selectDistrict');

                const inpProv = document.getElementById('inputProvince');
                const inpReg  = document.getElementById('inputRegency');
                const inpDist = document.getElementById('inputDistrict');

                // 1. Fetch Provinces
                fetch(`${apiBase}/provinces.json`)
                .then(response => response.json())
                .then(provinces => {
                    provinces.forEach(prov => {
                        const opt = document.createElement('option');
                        opt.value = prov.id;
                        opt.text  = prov.name;
                        selProv.appendChild(opt);

                        // If editing, auto-select if matches name?
                        // Simple match by name might be tricky if IDs are needed, but for now we only stored Names.
                        // We can't easily map back from Name to ID without iterating. 
                        // UX: If adding new, easy. If editing, maybe user re-selects or we just show placeholders.
                        // Given user just wants dropdowns, let's keep it simple.
                    });
                });

                // 2. Select Province Change
                selProv.addEventListener('change', function(){
                    const provId = this.value;
                    const provName = this.options[this.selectedIndex].text;
                    
                    inpProv.value = provName; // Set Text for Backend

                    // Reset sub-levels
                    selReg.innerHTML = '<option value="">-- Pilih Kota/Kab --</option>';
                    selReg.disabled = true;
                    selDist.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                    selDist.disabled = true;
                    
                    if(provId) {
                        fetch(`${apiBase}/regencies/${provId}.json`)
                        .then(response => response.json())
                        .then(regencies => {
                            regencies.forEach(reg => {
                                const opt = document.createElement('option');
                                opt.value = reg.id;
                                opt.text  = reg.name;
                                selReg.appendChild(opt);
                            });
                            selReg.disabled = false;
                        });
                    }
                });

                // 3. Select Regency Change
                selReg.addEventListener('change', function(){
                    const regId = this.value;
                    const regName = this.options[this.selectedIndex].text;

                    inpReg.value = regName; // Set Text for Backend

                    selDist.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
                    selDist.disabled = true;

                    if(regId) {
                        fetch(`${apiBase}/districts/${regId}.json`)
                        .then(response => response.json())
                        .then(districts => {
                            districts.forEach(dist => {
                                const opt = document.createElement('option');
                                opt.value = dist.id;
                                opt.text  = dist.name;
                                selDist.appendChild(opt);
                            });
                            selDist.disabled = false;
                        });
                    }
                });

                // 4. Select District Change
                selDist.addEventListener('change', function(){
                    const distName = this.options[this.selectedIndex].text;
                    inpDist.value = distName; // Set Text to Backend
                });
            });
            </script>
            <button type="submit" class="btn btn-primary w-100 mt-2">Simpan Alamat</button>
            <button type="button" class="btn btn-secondary w-100 mt-2" onclick="document.getElementById('modalAlamat').style.display='none';">Tutup</button>
        </form>
    </div>
</div>

<div id="paymentPopup" class="popup-overlay" style="display:none;">
    <div class="popup-content text-center">
        <h5 id="popup_title" class="fw-bold mb-3">Payment</h5>
        <canvas id="qrCanvas"></canvas>
        <p>Nomor VA / QR: <input type="text" id="popup_number" readonly class="form-control text-center mt-2"></p>
        <div class="d-flex gap-2 mt-2">
            <button type="button" class="btn btn-primary w-50" onclick="copyNumber()">Salin Nomor</button>
            <button type="button" class="btn btn-success w-50" onclick="downloadQR()">Download QR</button>
        </div>
        <button type="button" class="btn btn-secondary w-100 mt-2" onclick="document.getElementById('paymentPopup').style.display='none';">Tutup</button>
    </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
<script>
let baseTotal = <?= $grand_total ?>;

// Select Shipping
function selectShipping(element, code, price, service) {
    // UI Update
    document.querySelectorAll('.shipping-option').forEach(el => {
        el.classList.remove('active', 'border-primary', 'bg-light');
        el.querySelector('.check-indicator').style.display = 'none';
        el.style.borderColor = '#dee2e6';
    });
    
    element.classList.add('active');
    element.style.borderColor = '#d6a667';
    element.style.backgroundColor = '#fffdf5';
    element.querySelector('.check-indicator').style.display = 'block';

    // Values Update
    document.getElementById("shipping_cost").innerText = "Rp " + price.toLocaleString("id-ID");
    let finalTotal = baseTotal + price;
    document.getElementById("grand_total_display").innerText = "Rp " + finalTotal.toLocaleString("id-ID");
    
    // Form Inputs
    document.getElementById("shipping_price").value = price;
    document.getElementById("grand_total_final").value = finalTotal;
    document.getElementById("shipping_method_input").value = code + "|" + service + "|" + price;
}

// Select Payment
function selectPayment(element, code) {
    // UI Update (Grid items AND Standalone Cards)
    document.querySelectorAll('.payment-card-selectable').forEach(el => {
        el.classList.remove('active');
        el.style.borderColor = '#e9ecef'; // Reset custom border if any
        if(el.classList.contains('bg-white')) el.style.backgroundColor = '#fff';
        
        // Hide check indicator if present (for standalone card)
        let indicator = el.querySelector('.check-indicator');
        if(indicator) indicator.style.display = 'none';
    });

    // Active State
    element.classList.add('active');
    
    // Custom Active Styling
    element.style.borderColor = '#d6a667'; 
    
    // Show check indicator for Standalone Card
    let indicator = element.querySelector('.check-indicator');
    if(indicator) indicator.style.display = 'block';

    // Values Update
    document.getElementById("payment_method_input").value = code;

    // Show Detail Button logic
    let btn = document.getElementById("btn-payment-detail");
    btn.style.display = (code === "COD") ? "none" : "block";
}

function validateCheckout() {
    const shipping = document.getElementById("shipping_method_input").value;
    const payment = document.getElementById("payment_method_input").value;
    
    if (!shipping) {
        alert("Silakan pilih metode pengiriman!");
        return false;
    }
    if (!payment) {
        alert("Silakan pilih metode pembayaran!");
        return false;
    }
    return true;
}

// Keep existing QR logic
let qr;
document.getElementById("btn-payment-detail").addEventListener("click", function () {
    let method = document.getElementById("payment_method_input").value;
    if(!method) return;
    
    let number = Math.floor(100000000000 + Math.random() * 900000000000);
    document.getElementById("popup_title").innerText = method + " Payment";
    document.getElementById("popup_number").value = number;
    
    qr = new QRious({
        element: document.getElementById("qrCanvas"),
        value: number,
        size: 180
    });

    document.getElementById("paymentPopup").style.display = "flex";
});

function copyNumber() {
    let numberField = document.getElementById("popup_number");
    numberField.select();
    numberField.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(numberField.value);
    alert("Nomor berhasil disalin!");
}

function downloadQR() {
    let canvas = document.getElementById("qrCanvas");
    let link = document.createElement("a");
    link.href = canvas.toDataURL("image/png");
    link.download = "qr_payment.png";
    link.click();
}
</script>

<?php include '../../includes/footer.php'; ?>
