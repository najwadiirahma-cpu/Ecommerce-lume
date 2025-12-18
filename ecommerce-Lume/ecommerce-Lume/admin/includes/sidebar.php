<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; min-height: 100vh;">
    <a href="<?= $BASE_URL ?>/admin/index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="bi bi-gem fs-2 me-2" style="color:#d6a667;"></i>
        <span class="fs-4 fw-bold">Admin Panel</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="<?= $BASE_URL ?>/admin/index.php" class="nav-link text-white <?php echo (basename(dirname($_SERVER['PHP_SELF'])) == 'admin') ? 'active bg-primary' : ''; ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="<?= $BASE_URL ?>/admin/products/index.php" class="nav-link text-white <?php echo (strpos($_SERVER['PHP_SELF'], '/products/') !== false) ? 'active bg-primary' : ''; ?>">
                <i class="bi bi-box-seam me-2"></i> Products
            </a>
        </li>
        <li>
            <a href="<?= $BASE_URL ?>/admin/orders/index.php" class="nav-link text-white <?php echo (strpos($_SERVER['PHP_SELF'], '/orders/') !== false) ? 'active bg-primary' : ''; ?>">
                <i class="bi bi-cart3 me-2"></i> Orders
            </a>
        </li>
        <li>
            <a href="<?= $BASE_URL ?>/admin/users/index.php" class="nav-link text-white <?php echo (strpos($_SERVER['PHP_SELF'], '/users/') !== false) ? 'active bg-primary' : ''; ?>">
                <i class="bi bi-people me-2"></i> Users
            </a>
        </li>
        <li>
            <a href="<?= $BASE_URL ?>/admin/returns/index.php" class="nav-link text-white <?php echo (strpos($_SERVER['PHP_SELF'], '/returns/') !== false) ? 'active bg-primary' : ''; ?>">
                <i class="bi bi-arrow-return-left me-2"></i> Returns
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center me-2" style="width:32px; height:32px;">
                <i class="bi bi-person-fill"></i>
            </div>
            <strong>Admin</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>/index.php" target="_blank">View Site</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= $BASE_URL ?>/admin/logout.php">Sign out</a></li>
        </ul>
    </div>
</div>
