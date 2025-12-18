<?php 
session_start();
include '../../includes/header.php'; 
include '../../database/config.php';

// Ambil ID produk dari URL
$id = $_GET['id'] ?? 0;

// Query produk berdasarkan ID
$query = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
$product = mysqli_fetch_assoc($query);

// Jika produk tidak ditemukan
if (!$product) {
    echo "<div class='container text-light py-5'><h3>Produk tidak ditemukan!</h3></div>";
    include '../../includes/footer.php';
    exit;
}
?>

<!-- DETAIL PRODUK -->
<section class="py-5" style="background:#0b0b0b;">
    <div class="container text-light">

        <div class="row g-5">

            <!-- GAMBAR -->
            <div class="col-md-6 text-center">
                <img src="<?= htmlspecialchars($product['image']) ?>" 
                     class="img-fluid rounded"
                     style="max-height:450px; object-fit:cover;">
            </div>

            <!-- DETAIL -->
            <div class="col-md-6">
                <h3 class="fw-bold"><?= htmlspecialchars($product['name']) ?></h3>

                <h5 class="fw-bold text-light">
                    Rp <?= number_format($product['price'], 0, ',', '.') ?>
                </h5>

                <p class="text-white-50 small mb-2">
                    Stok: <?= $product['stock'] ?? 0 ?>
                </p>
                <a href="../../pages/sizeguide.php" class="text-gold small text-decoration-underline mb-4 d-inline-block">
                    <i class="bi bi-ruler-combined me-1"></i> Lihat Size Guide
                </a>

                <!-- Size & Quantity now handled in Quick View Modal -->

                <div class="d-flex gap-2 my-3">
                    <button class="btn btn-light w-50 btn-checkout-now" data-product-id="<?= $product['id'] ?>">
                        CHECKOUT NOW!
                    </button>

                    <button class="btn btn-secondary w-50 btn-add-cart" data-product-id="<?= $product['id'] ?>">
                        <i class="bi bi-cart-plus me-1"></i> ADD TO CART
                    </button>
                </div>

                <h6 class="mt-4 fw-bold">PRODUCT DETAILS</h6>
                <p class="mt-3"><?= nl2br(htmlspecialchars($product['description'])) ?></p>
            </div>

        </div>

        <!-- PRODUK SERUPA -->
        <hr class="my-5 text-light">
        <h5 class="text-center mb-4">PRODUK SERUPA</h5>

        <div class="row g-4">

            <?php 
            $similar = mysqli_query($conn, "
                SELECT * FROM products 
                WHERE category = '{$product['category']}' 
                AND id != '{$product['id']}'
                ORDER BY id DESC
                LIMIT 3
            ");

            while ($p = mysqli_fetch_assoc($similar)) : 
            ?>

                <div class="col-md-4">
                    <a href="products.php?id=<?= $p['id'] ?>" class="text-decoration-none text-white">
                        <div class="card bg-dark border-0">

                            <img src="<?= htmlspecialchars($p['image']) ?>" 
                                 class="card-img-top" 
                                 style="object-fit:cover; height:340px;">

                            <div class="card-body text-white">
                                
                                <h6 class="fw-bold text-white">
                                    <?= htmlspecialchars($p['name']) ?>
                                </h6>

                                <h6 class="fw-bold text-white">
                                    Rp <?= number_format($p['price'], 0, ',', '.') ?>
                                </h6>

                                <button class="btn btn-light w-100 mt-2 btn-add-cart" data-product-id="<?= $p['id'] ?>">
                                    <i class="bi bi-cart-plus me-1"></i> ADD TO CART
                                </button>

                                <a href="products.php?id=<?= $p['id'] ?>" 
                                   class="btn w-100 mt-2 text-light"
                                   style="background:#4b4250;">
                                   SEE DETAIL
                                </a>

                            </div>

                        </div>
                    </a>
                </div>

            <?php endwhile; ?>

        </div>

    </div>
</section>

<?php include '../../includes/footer.php'; ?>
