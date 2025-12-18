<?php
require_once "../database/config.php";
require_once "../includes/auth.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $password = $_POST["password"];

    // Ambil admin berdasarkan name
    $sql = "SELECT * FROM admins WHERE name='$name'";
    $result = mysqli_query($conn, $sql);

    if ($row = mysqli_fetch_assoc($result)) {

        // Password tanpa hash (simple)
        if ($password == $row["password"]) {

            // Set session
            loginAdmin($row["id"], $row["name"]);
            header("Location: index.php");
            exit;
        }
    }

    $message = "Nama atau password salah.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container p-5">
  <div class="row justify-content-center">
    <div class="col-md-4">

      <h3 class="text-center mb-4">Login Admin</h3>

      <?php if($message): ?>
        <div class='alert alert-danger'><?= $message ?></div>
      <?php endif; ?>

      <form method="POST">
        <input type="text" name="name" placeholder="Username" class="form-control mb-3" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>

        <button type="submit" class="btn btn-primary w-100">Login</button>
        <a href="../index.php" class="btn btn-secondary mt-2 w-100">Kembali ke Home User</a>
      </form>

    </div>
  </div>
</div>

</body>
</html>
