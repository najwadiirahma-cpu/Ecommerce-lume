<?php
session_start();
require_once '../../includes/auth.php';
require_once '../../database/config.php';

// Jika belum login → arahkan ke login
if (!isLoggedIn()) {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user
$stmt = mysqli_prepare($conn, "SELECT name, email, phone FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Akun Saya</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Dashboard CSS (Containing styles for .left-section, .auth-box, .btn-save) -->
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>

<body>

<?php include '../../includes/header.php'; ?>

<div class="container-fluid p-0">
    <div class="row g-0">

        <!-- LEFT SECTION -->
        <div class="col-md-6 left-section text-center">
            <img src="../../assets/img/logo.png" alt="Logo" width="350" class="position-relative" style="z-index: 2;">
        </div>

        <!-- RIGHT SECTION -->
        <div class="col-md-6 right-section">
            <div class="auth-box"> <!-- Uses .auth-box from dashboard.css which matches .login-box -->

                <h4 class="mb-4 text-center">INFORMASI AKUN</h4>

                <div class="profile-item">
                    <p class="label-title">Nama Lengkap</p>
                    <p class="profile-value"><?= htmlspecialchars($user['name']) ?></p>
                </div>

                <div class="profile-item">
                    <p class="label-title">Email</p>
                    <p class="profile-value"><?= htmlspecialchars($user['email']) ?></p>
                </div>

                <div class="profile-item">
                    <p class="label-title">No. HP</p>
                    <p class="profile-value"><?= htmlspecialchars($user['phone']) ?></p>
                </div>

                <div class="d-grid gap-3 mt-4">
                    <a href="edit_profile.php" class="btn btn-save text-decoration-none text-center">EDIT PROFIL</a>
                    
                    <a href="../../logout.php" class="btn btn-light btn-cancel text-decoration-none text-center text-danger border-danger">LOG OUT</a>

                    <a href="../../index.php" class="btn btn-dark btn-cancel text-decoration-none text-center">BACK TO HOME</a>
                </div>

            </div>
        </div>

    </div>
</div>

<?php include '../../includes/footer.php'; ?>
</body>
</html>
