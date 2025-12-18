<?php
session_start();
include '../../database/config.php';

$response = [
    'success' => false,
    'message' => 'Terjadi kesalahan.',
    'cartCount' => 0
];

    // Cek Login
if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'Silakan login terlebih dahulu.';
    $response['redirect'] = $BASE_URL . '/login.php';
    echo json_encode($response);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity   = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $size       = isset($_POST['size']) ? mysqli_real_escape_string($conn, $_POST['size']) : '';

    if ($product_id > 0) {
        // Cek apakah produk valid
        $query_prod = mysqli_query($conn, "SELECT name FROM products WHERE id = '$product_id'");
        $product = mysqli_fetch_assoc($query_prod);

        if ($product) {
            // 2. Cek apakah produk sudah ada di cart user dengan size yang sama
$check = mysqli_query($conn, "SELECT id, quantity FROM cart WHERE user_id='$user_id' AND product_id='$product_id' AND size='$size'");

$cart_id = 0;

if (mysqli_num_rows($check) > 0) {
    // Update quantity
    $row = mysqli_fetch_assoc($check);
    $new_qty = $row['quantity'] + $quantity;
    $cart_id = $row['id'];
    mysqli_query($conn, "UPDATE cart SET quantity='$new_qty' WHERE id='$cart_id'");
} else {
    // Insert baru
    mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity, size) VALUES ('$user_id', '$product_id', '$quantity', '$size')");
    $cart_id = mysqli_insert_id($conn);
}

// Hitung total item di cart
$count_q = mysqli_query($conn, "SELECT SUM(quantity) as total FROM cart WHERE user_id='$user_id'");
$count = mysqli_fetch_assoc($count_q);

$response = [
    'success' => true, 
    'message' => $product['name'] . ' berhasil ditambahkan ke keranjang!',
    'productName' => $product['name'],
    'cartCount' => $count['total'] ?? 0,
    'cart_id' => $cart_id // Return ID for direct checkout
];
        } else {
            $response['message'] = 'Produk tidak ditemukan.';
        }
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['add'])) {
    // Fallback GET (Size not supported in simple GET fallback yet)
    $product_id = (int)$_GET['add'];
    
    if ($product_id > 0) {
        $check = mysqli_query($conn, "SELECT id FROM cart WHERE user_id='$user_id' AND product_id='$product_id' AND size=''");
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id' AND size=''");
        } else {
             mysqli_query($conn, "INSERT INTO cart (user_id, product_id, quantity, size) VALUES ('$user_id', '$product_id', 1, '')");
        }
    }
    
    header("Location: index.php");
    exit;
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>
