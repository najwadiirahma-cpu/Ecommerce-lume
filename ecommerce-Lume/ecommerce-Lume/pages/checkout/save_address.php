<?php
include '../../database/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data
$address_id     = $_POST['address_id'] ?? '';
$recipient_name = $_POST['recipient_name'];
$phone          = $_POST['phone'];
$address        = $_POST['address'];
$province       = $_POST['province'];
$regency        = $_POST['regency'];
$district       = $_POST['district'];

// ============================
// JIKA UPDATE ALAMAT
// ============================
if (!empty($address_id)) {

    mysqli_query($conn, "
        UPDATE addresses SET
            recipient_name = '$recipient_name',
            phone = '$phone',
            address = '$address',
            province = '$province',
            regency = '$regency',
            district = '$district'
        WHERE id = '$address_id' AND user_id = '$user_id'
    ");

} else {

    // ============================
    // JIKA TAMBAH ALAMAT BARU
    // ============================

    // Nonaktifkan default lama
    mysqli_query($conn, "
        UPDATE addresses SET is_default=0 WHERE user_id='$user_id'
    ");

    // Insert alamat baru
    mysqli_query($conn, "
        INSERT INTO addresses 
        (user_id, recipient_name, phone, address, province, regency, district, is_default)
        VALUES 
        ('$user_id', '$recipient_name', '$phone', '$address', '$province', '$regency', '$district', 1)
    ");
}

$checkout_mode = $_POST['checkout_mode'] ?? '';
$redirect_url = "index.php";
if ($checkout_mode === 'buy_now') {
    $redirect_url .= "?mode=buy_now";
}

header("Location: " . $redirect_url);
exit;
?>
