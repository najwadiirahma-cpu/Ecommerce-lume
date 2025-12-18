<?php
session_start();
require_once 'includes/auth.php';
require_once 'database/config.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, name, email, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    // ❗ tanpa hash
    if ($user && $password === $user['password']) {

        loginUser($user['id'], $user['name'], $user['email']);
        header("Location: index.php");
        exit;

    } else {
        $error = "Email atau password salah.";
    }
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700&display=swap" rel="stylesheet">

    <!-- Custom Style -->
    <style>
        body {
            background-color: #1a1a1a;
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
        }

        .left-section {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            height: calc(100vh - 80px);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        /* Premium decorative circle */
        .left-section::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(214,166,103,0.1) 0%, rgba(0,0,0,0) 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .right-section {
            background-color: #5b4c66;
            height: calc(100vh - 80px);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-box {
            background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
            backdrop-filter: blur(10px);
            padding: 40px;
            width: 400px;
            max-width: 90%;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .login-box h4 {
            font-size: 1.5rem;
            letter-spacing: 4px;
            color: #d6a667; /* Gold */
            text-align: center;
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .form-floating .form-control {
            background: rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 10px;
        }
        
        .form-floating .form-control:focus {
            background: rgba(0, 0, 0, 0.6);
            border-color: #d6a667;
            box-shadow: none;
            color: #fff;
        }

        .form-floating label {
            color: #aaa;
        }
        
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
             color: #d6a667;
        }

        .btn-login {
            background: linear-gradient(45deg, #d6a667, #b58c57);
            border: none;
            padding: 12px;
            width: 100%;
            letter-spacing: 2px;
            font-weight: bold;
            color: #000;
            border-radius: 50px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(214, 166, 103, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(214, 166, 103, 0.5);
            background: linear-gradient(45deg, #e5b374, #cba26c);
            color: #000;
        }
        
        .btn-back {
            background: transparent;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 12px;
            width: 100%;
            letter-spacing: 2px;
            font-weight: bold;
            color: #fff;
            border-radius: 50px;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }
        
        .btn-back:hover {
            border-color: #fff;
            background: rgba(255,255,255,0.05);
            color: #fff;
        }

        .register-link {
            font-size: 14px;
            margin-top: 20px;
            text-align: center;
            color: #aaa;
        }
        
        .register-link a {
            color: #d6a667;
            text-decoration: none;
            font-weight: bold;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }

        .login-header-text {
            font-size: 20px;
            letter-spacing: 3px;
            color: #d6a667 !important;
            font-weight: bold;
        }
        
        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            border: 1px solid rgba(220, 53, 69, 0.3);
            color: #ff6b6b;
            border-radius: 10px;
            font-size: 0.9rem;
        }
    </style>

</head>

<body>

<!-- ========================= HEADER LOGIN ========================= -->

<nav class="navbar navbar-dark bg-black py-2 border-bottom border-dark">
    <div class="container d-flex align-items-center justify-content-between">

        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="index.php">
            <img src="assets/img/logo.png" alt="Logo" height="40">
        </a>

        <span class="login-header-text">LOG IN</span>
    </div>
</nav>

<!-- ========================= CONTENT ========================= -->

<div class="container-fluid">
    <div class="row">

        <!-- LEFT SECTION -->
        <div class="col-md-6 left-section text-center">
            <img src="assets/img/logo.png" alt="Logo" width="350" class="position-relative" style="z-index: 2;">
        </div>

        <!-- RIGHT SECTION -->
        <div class="col-md-6 right-section">

            <div class="login-box">

                <h4>WELCOME BACK</h4>

                <?php if ($error): ?>
                    <div class="alert alert-danger py-2 text-center mb-4"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
                <?php endif; ?>

                <form method="POST">
                    
                    <div class="form-floating mb-3">
                        <input type="email" name="email" class="form-control" id="floatingEmail" placeholder="name@example.com" required>
                        <label for="floatingEmail">Email Address</label>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" name="password" class="form-control" id="floatingPassword" placeholder="Password" required>
                        <label for="floatingPassword">Password</label>
                    </div>

                    <button type="submit" class="btn btn-login mb-3">LOG IN</button>

                    <!-- Tombol Kembali ke Home -->
                    <a href="index.php" class="btn btn-back d-block text-decoration-none text-center">
                        BACK TO HOME
                    </a>

                </form>

                <p class="register-link">
                    New to Lume? <a href="register.php">Create Account</a>
                </p>

            </div>

        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
