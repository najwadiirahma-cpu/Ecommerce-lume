<?php
include '../../database/config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    die("Unauthorized");
}

$user_id = $_SESSION['user_id'];

/* ================= HANDLER MULTIPLE ITEMS ================= */
$order_item_ids = $_POST['order_item_id'] ?? []; // Array
$reason         = trim($_POST['reason'] ?? '');
$account_id     = $_POST['account_id'] ?? '';
$video          = $_FILES['video'] ?? null;

// Validasi dasar
if (empty($order_item_ids) || !is_array($order_item_ids) || $reason === '' || !$video || $account_id === '') {
    die("Data tidak lengkap. Harap pilih minimal satu produk.");
}

/* ================= HANDLE NEW BANK ACCOUNT ================= */
if ($account_id === 'new') {
    $bank_name      = mysqli_real_escape_string($conn, $_POST['bank_name'] ?? '');
    $account_number = mysqli_real_escape_string($conn, $_POST['account_number'] ?? '');
    $account_holder = mysqli_real_escape_string($conn, $_POST['account_holder'] ?? '');

    if (empty($bank_name) || empty($account_number) || empty($account_holder)) {
        die("Data rekening baru tidak lengkap.");
    }

    $q_acc = "INSERT INTO user_bank_accounts (user_id, bank_name, account_number, account_holder) 
              VALUES ('$user_id', '$bank_name', '$account_number', '$account_holder')";
    
    if (mysqli_query($conn, $q_acc)) {
        $account_id = mysqli_insert_id($conn);
    } else {
        die("Gagal menyimpan rekening baru: " . mysqli_error($conn));
    }
}

/* ================= UPLOAD VIDEO (EXTERNAL SECURE STORAGE) ================= */
$upload_dir = 'C:/xampp/lume_secure_uploads/videos/';
if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

$video_name = time() . '_' . basename($video['name']);
$target_file = $upload_dir . $video_name;

if (!move_uploaded_file($video['tmp_name'], $target_file)) {
    die("Upload video gagal");
}

$video_path_db = $video_name; // Store ONLY the filename for the new system

/* ================= LOOP INSERT ITEMS ================= */
foreach ($order_item_ids as $item_id) {
    $item_id = intval($item_id);
    if ($item_id <= 0) continue;

    // Ambil data produk per item
    $q = mysqli_query($conn, "
        SELECT order_id, product_id, price
        FROM order_items
        WHERE id = $item_id
        LIMIT 1
    ");

    if ($q && mysqli_num_rows($q) > 0) {
        $data = mysqli_fetch_assoc($q);
        $order_id   = $data['order_id'];
        $product_id = $data['product_id'];
        $amount     = $data['price'];

        // Insert ke tabel returns
        $sql = "
            INSERT INTO returns
            (order_id, user_id, order_item_id, product_id, reason, video, amount, account_id, status)
            VALUES
            ('$order_id', '$user_id', '$item_id', '$product_id',
             '$reason', '$video_path_db', '$amount', '$account_id', 'pending')
        ";
        
        if (!mysqli_query($conn, $sql)) {
            // Jika error, kita catat tapi lanjut loop (atau die, tergantung kebijakan)
            // Disini kita biarkan lanjut agar item lain tetap masuk
            error_log("Gagal insert return item $item_id: " . mysqli_error($conn));
        }
    }
}

header("Location: index.php");
exit;
