<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $description = $_POST["description"];
    $image = $_POST["image"];
    $sizes = $_POST["sizes"];

    $sql = "INSERT INTO products (name, category, price, stock, description, image, sizes)
            VALUES ('$name', '$category', '$price', '$stock', '$description', '$image', '$sizes')";

    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        $message = "Gagal menambah produk!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

    <h2 class="fw-bold mb-3">Tambah Produk</h2>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control mb-3" required>

        <label>Kategori</label>
        <select name="category" class="form-control mb-3" required>
            <option value="ring">Ring</option>
            <option value="bracelet">Bracelet</option>
            <option value="necklace">Necklace</option>
            <option value="earring">Earring</option>
        </select>

        <label>Harga</label>
        <input type="number" name="price" class="form-control mb-3" required>

        <label>Stok</label>
        <input type="number" name="stock" class="form-control mb-3" required>

        <label>Deskripsi</label>
        <textarea name="description" class="form-control mb-3" rows="5" required></textarea>

        <label>Ukuran (Pisahkan dengan koma, contoh: 40cm,45cm atau 6,7,8)</label>
        <input type="text" name="sizes" class="form-control mb-3" placeholder="Opsional">

        <label>Link Gambar</label>
        <input type="text" name="image" class="form-control mb-3">

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>

    </form>

</div>

</body>
</html>
