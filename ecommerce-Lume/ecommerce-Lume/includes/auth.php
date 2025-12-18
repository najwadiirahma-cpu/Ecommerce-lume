<?php
// Mulai session jika belum berjalan
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include koneksi database
require_once __DIR__ . '/../database/config.php';


// ===============================
// USER AUTHENTICATION
// ===============================

// Cek apakah user sudah login
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Login user
function loginUser($id, $name, $email) {
    $_SESSION['user_id'] = $id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
}

// Logout user
function logoutUser() {
    session_unset();
    session_destroy();
}


// ===============================
// ADMIN AUTHENTICATION
// (Jika kamu ingin admin panel terpisah)
// ===============================

function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

function loginAdmin($id, $username) {
    $_SESSION['admin_id'] = $id;
    $_SESSION['admin_username'] = $username;
}

function logoutAdmin() {
    session_unset();
    session_destroy();
}

?>
