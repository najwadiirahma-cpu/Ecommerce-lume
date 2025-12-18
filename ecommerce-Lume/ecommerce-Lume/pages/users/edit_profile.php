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

// Handle Update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password']; // Get password input

    if (!empty($password)) {
        // Update with password
        $update = mysqli_prepare($conn, "UPDATE users SET name=?, email=?, phone=?, password=? WHERE id=?");
        mysqli_stmt_bind_param($update, "ssssi", $name, $email, $phone, $password, $user_id);
    } else {
        // Update without password
        $update = mysqli_prepare($conn, "UPDATE users SET name=?, email=?, phone=? WHERE id=?");
        mysqli_stmt_bind_param($update, "sssi", $name, $email, $phone, $user_id);
    }
    
    if (mysqli_stmt_execute($update)) {
        $success = "Profil berhasil diperbarui!";
        // Refresh session val
        $_SESSION['user_name'] = $name;
        
        // Refresh data
        $stmt_refresh = mysqli_prepare($conn, "SELECT name, email, phone FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt_refresh, "i", $user_id);
        mysqli_stmt_execute($stmt_refresh);
        $result_refresh = mysqli_stmt_get_result($stmt_refresh);
        $user = mysqli_fetch_assoc($result_refresh);
    } else {
        $error = "Gagal memperbarui profil: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil</title>
    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">
    <!-- Dashboard CSS -->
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
            <div class="auth-box">

                <h4 class="mb-4 text-center">EDIT PROFIL</h4>

                <?php if(isset($success)): ?>
                    <div class="alert alert-success bg-success text-white border-0 fw-bold text-center mb-4">
                        <i class="bi bi-check-circle me-2"></i><?= $success ?>
                    </div>
                <?php endif; ?>

                <?php if(isset($error)): ?>
                    <div class="alert alert-danger bg-danger text-white border-0 fw-bold text-center mb-4">
                        <i class="bi bi-exclamation-circle me-2"></i><?= $error ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    
                    <div class="form-floating mb-3">
                        <input type="text" name="name" class="form-control" id="floatingName" placeholder="Nama Lengkap" value="<?= htmlspecialchars($user['name']) ?>" required>
                        <label for="floatingName">Nama Lengkap</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="Email" value="<?= htmlspecialchars($user['email']) ?>" required>
                        <label for="floatingEmail">Email</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="text" name="phone" class="form-control" id="floatingPhone" placeholder="No. HP" value="<?= htmlspecialchars($user['phone']) ?>" required>
                        <label for="floatingPhone">No. HP</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password Baru">
                        <label for="floatingPassword">Password Baru (Opsional)</label>
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-save">SIMPAN PERUBAHAN</button>
                        <a href="profile.php" class="btn btn-dark btn-cancel text-center text-uppercase fw-bold text-decoration-none">KEMBALI KE PROFIL</a>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

<?php include '../../includes/footer.php'; ?>
</body>
</html>
