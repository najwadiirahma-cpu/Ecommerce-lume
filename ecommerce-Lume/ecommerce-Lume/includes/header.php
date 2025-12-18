<?php
require_once __DIR__ . '/auth.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// $BASE_URL is now defined in config.php (via auth.php)
$current_page = $_SERVER['REQUEST_URI'];
function isActive($path, $current_page) {
    return strpos($current_page, $path) !== false ? 'active' : '';
}
?>

<!-- Bootstrap CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<!-- Modern Theme CSS -->
<link rel="stylesheet" href="<?= $BASE_URL ?>/assets/css/style.css">
<style>
.navbar .nav-link.active {
    color: #d6a667 !important;
    border-bottom: 2px solid #d6a667;
    font-weight: 600;
}
.dropdown-toggle.no-arrow::after {
    display: none;
}
</style>
<script>
    const SITE_URL = "<?= $BASE_URL ?>";
    const IS_LOGGED_IN = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
</script>


<nav class="navbar navbar-expand-lg navbar-dark bg-black py-3">
    <div class="container">

        <!-- LOGO -->
        <a class="navbar-brand" href="index.php">
            <img src="<?= $BASE_URL ?>/assets/img/logo.png" alt="Logo" height="30">
        </a>

        <!-- MOBILE TOGGLE -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- NAV MENU -->
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mx-auto">

                <li class="nav-item">
                    <a class="nav-link <?= ($current_page == '/ecommerce-Lume/' || $current_page == '/ecommerce-Lume/index.php') ? 'active' : '' ?>" 
                       href="<?= $BASE_URL ?>/index.php">BERANDA</a>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= (strpos($current_page, '/pages/rings/') !== false || strpos($current_page, '/pages/necklaces/') !== false || strpos($current_page, '/pages/bracelets/') !== false || strpos($current_page, '/pages/earrings/') !== false) ? 'active' : '' ?>" 
                       href="#" role="button" data-bs-toggle="dropdown">PRODUK</a>
                    <ul class="dropdown-menu bg-dark border-secondary">
                        <li><a class="dropdown-item text-light" href="<?= $BASE_URL ?>/pages/necklaces/index.php">Kalung (Necklaces)</a></li>
                        <li><a class="dropdown-item text-light" href="<?= $BASE_URL ?>/pages/earrings/index.php">Anting (Earrings)</a></li>
                        <li><a class="dropdown-item text-light" href="<?= $BASE_URL ?>/pages/bracelets/index.php">Gelang (Bracelets)</a></li>
                        <li><a class="dropdown-item text-light" href="<?= $BASE_URL ?>/pages/rings/index.php">Cincin (Rings)</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= (strpos($current_page, '/pages/aboutus.php') !== false) ? 'active' : '' ?>" 
                       href="<?= $BASE_URL ?>/pages/aboutus.php">TENTANG KAMI</a>
                </li>

            </ul>

            <!-- RIGHT ICONS -->
            <div class="d-flex align-items-center gap-3">

                <?php if (isLoggedIn()): ?>
                    <div class="dropdown">
                        <a href="#" class="text-light fs-5 dropdown-toggle d-flex align-items-center gap-2 text-decoration-none" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle text-gold"></i>
                            <span class="fs-6 text-white ms-1">Hi, <?= isset($_SESSION['user_name']) ? htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]) : 'User' ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary shadow-lg">
                            <li><h6 class="dropdown-header text-white-50">Akun Saya</h6></li>
                            <li><a class="dropdown-item text-light" href="<?= $BASE_URL ?>/pages/users/profile.php"><i class="bi bi-person me-2"></i> Profil</a></li>
                            <li><a class="dropdown-item text-light" href="<?= $BASE_URL ?>/pages/orders/index.php"><i class="bi bi-bag me-2"></i> Pesanan Saya</a></li>
                            <li><a class="dropdown-item text-light" href="<?= $BASE_URL ?>/pages/returns/index.php"><i class="bi bi-arrow-return-left me-2"></i> Pengembalian</a></li>
                            <li><hr class="dropdown-divider bg-secondary"></li>
                            <li><a class="dropdown-item text-danger" href="<?= $BASE_URL ?>/logout.php"><i class="bi bi-box-arrow-right me-2"></i> Logout</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="<?= $BASE_URL ?>/login.php" class="text-light fs-5">
                        <i class="bi bi-person"></i>
                    </a>
                <?php endif; ?>


                <a href="<?= $BASE_URL ?>/pages/cart/index.php" class="text-light fs-5 position-relative">
                    <i class="bi bi-cart"></i>
                    <?php 
                    $cart_count = 0;
                    if (isset($_SESSION['user_id'])) {
                        $uid = $_SESSION['user_id'];
                        $q_cart = mysqli_query($conn, "SELECT count(*) as total FROM cart WHERE user_id='$uid'");
                        if ($q_cart) {
                            $row_cart = mysqli_fetch_assoc($q_cart);
                            $cart_count = $row_cart['total'];
                        }
                    }
                    
                    if ($cart_count > 0): 
                    ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                          id="cart-badge" 
                          style="font-size: 0.6rem; padding: 0.25em 0.4em;">
                        <?= $cart_count ?>
                    </span>
                    <?php endif; ?>
                </a>

            </div>
        </div>

    </div>
</nav>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
