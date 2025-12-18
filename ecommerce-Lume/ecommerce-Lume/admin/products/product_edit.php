<?php
require_once "../../includes/auth.php";
require_once "../../database/config.php";

if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET["id"];
$result = $conn->query("SELECT * FROM products WHERE id = $id");
$product = $result->fetch_assoc();

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $stock = $_POST["stock"];
    $description = $_POST["description"];
    $image = $_POST["image"];
    $sizes = $_POST["sizes"];

    $sql = "UPDATE products SET 
                name='$name',
                category='$category',
                price='$price',
                stock='$stock',
                description='$description',
                image='$image',
                sizes='$sizes'
            WHERE id=$id";

    if ($conn->query($sql)) {
        header("Location: index.php");
        exit;
    } else {
        $message = "Gagal mengupdate produk!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

    <h2 class="fw-bold mb-3">Edit Produk</h2>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Produk</label>
        <input type="text" name="name" class="form-control mb-3" value="<?= $product['name'] ?>" required>

        <label>Kategori</label>
        <select name="category" class="form-control mb-3" required>
            <option value="ring" <?= $product['category']=='ring'?'selected':'' ?>>Ring</option>
            <option value="bracelet" <?= $product['category']=='bracelet'?'selected':'' ?>>Bracelet</option>
            <option value="necklace" <?= $product['category']=='necklace'?'selected':'' ?>>Necklace</option>
            <option value="earring" <?= $product['category']=='earring'?'selected':'' ?>>Earring</option>
        </select>

        <label>Harga</label>
        <input type="number" name="price" class="form-control mb-3" value="<?= $product['price'] ?>" required>

        <label>Stok</label>
        <input type="number" name="stock" class="form-control mb-3" value="<?= $product['stock'] ?>" required>

        <label>Ukuran (Pisahkan dengan koma, contoh: 40cm,45cm atau 6,7,8)</label>
        <input type="text" name="sizes" class="form-control mb-3" value="<?= $product['sizes'] ?? '' ?>" placeholder="Opsional">

        <label>Deskripsi</label>
        <textarea name="description" class="form-control mb-3" rows="5" required><?= $product['description'] ?></textarea>

        <label>Link Gambar</label>
        <input type="text" name="image" class="form-control mb-3" value="<?= $product['image'] ?>">

        <button type="submit" class="btn btn-warning">Update</button>
        <a href="index.php" class="btn btn-secondary">Kembali</a>

    </form>

</div>

</body>
</html>
