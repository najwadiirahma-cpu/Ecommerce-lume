<?php
session_start();
include '../../database/config.php';

$response = [
    'success' => false,
    'message' => 'Terjadi kesalahan.',
    'redirect' => ''
];

// Cek Login
if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'Silakan login terlebih dahulu.';
    $response['redirect'] = $BASE_URL . '/login.php';
    echo json_encode($response);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity   = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $size       = isset($_POST['size']) ? mysqli_real_escape_string($conn, $_POST['size']) : '';

    if ($product_id > 0) {
        // Cek Produk & Stock Valdation
        $query_prod = mysqli_query($conn, "SELECT id, name, price, image, stock FROM products WHERE id = '$product_id'");
        $product = mysqli_fetch_assoc($query_prod);

        if ($product) {
            // Check stock
            if ($product['stock'] < $quantity) {
                $response['message'] = 'Stok tidak mencukupi.';
                echo json_encode($response);
                exit;
            }

            // Simpan ke Session (Direct Buy)
            $_SESSION['direct_buy'] = [
                'product_id' => $product_id,
                'quantity'   => $quantity,
                'size'       => $size,
                'timestamp'  => time()
            ];

            $response['success'] = true;
            $response['redirect'] = $BASE_URL . '/pages/checkout/index.php?mode=buy_now';
        } else {
            $response['message'] = 'Produk tidak ditemukan.';
        }
    }
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
