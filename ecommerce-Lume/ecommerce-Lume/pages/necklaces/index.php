<?php 
include '../../includes/header.php';
include '../../database/config.php';

// Ambil 1 produk necklace paling atas
$query = "SELECT * FROM products WHERE category = 'necklace' ORDER BY id ASC LIMIT 1";
$result = mysqli_query($conn, $query);
$product = mysqli_fetch_assoc($result);

// Ambil semua produk kategori necklace
$necklaceProducts = mysqli_query($conn, "SELECT * FROM products WHERE category='necklace' ORDER BY id DESC");
?>

<!-- HERO SECTION -->
<section class="container-fluid p-0" style="background:#4b4250;">
    <div class="row g-0">

        <!-- TEXT -->
        <div class="col-md-6 d-flex align-items-center p-5">
            <div class="text-light">
                <h2 class="fw-bold text-uppercase">
                    <?= $product['name']; ?>
                </h2>

                <p class="small text-uppercase mb-1">
                    <?= $product['category']; ?>’s Collection
                </p>

                <h4 class="fw-bold">
                    Rp. <?= number_format($product['price'], 0, ',', '.'); ?>
                </h4>

                <div class="mt-4">
                    <a href="products.php?id=<?= $product['id']; ?>" class="btn btn-light px-4 me-2">SHOP NOW</a>
                    <button class="btn btn-dark px-4 btn-add-cart" data-product-id="<?= $product['id']; ?>">
                        <i class="bi bi-cart-plus me-1"></i> ADD TO CART
                    </button>
                </div>
            </div>
        </div>

        <!-- IMAGE -->
        <div class="col-md-6 d-flex justify-content-center align-items-center p-5">
            <div class="rounded-4 overflow-hidden shadow" style="width: 85%; height: 350px;">
                <img src="<?= htmlspecialchars($product['image']) ?>"
                     class="img-fluid"
                     style="width:100%; height:100%; object-fit:cover;">
            </div>
        </div>

    </div>
</section>

<!-- SHOP BY CATEGORY -->
<section class="py-5" style="background:black;">
    <div class="container text-center text-light">

        <h6 class="text-uppercase small">Shop by Category</h6>
        <h3 class="fw-bold mb-4">Find the perfect piece for any occasion</h3>

        <div class="row g-4">
            
            <div class="col-md-3">
                <div class="p-4 bg-light text-dark rounded text-center">
                    <img src="../../assets/img/ring.png" height="80">
                    <h5 class="mt-3">Rings</h5>
                    <a href="../rings/index.php" class="text-decoration-none small text-uppercase">Explore Collection</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-light text-dark rounded text-center">
                    <img src="../../assets/img/necklace.png" height="80">
                    <h5 class="mt-3">Necklaces</h5>
                    <a href="../necklaces/index.php" class="text-decoration-none small text-uppercase">Explore Collection</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-light text-dark rounded text-center">
                    <img src="../../assets/img/earrings.png" height="80">
                    <h5 class="mt-3">Earrings</h5>
                    <a href="../earrings/index.php" class="text-decoration-none small text-uppercase">Explore Collection</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-light text-dark rounded text-center">
                    <img src="../../assets/img/bracelet.png" height="80">
                    <h5 class="mt-3">Bracelets</h5>
                    <a href="../bracelets/index.php" class="text-decoration-none small text-uppercase">Explore Collection</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- NECKLACE PRODUCTS LIST -->
<section class="py-5" style="background:#4b4250;">
    <div class="container">

        <div class="row g-4">

            <?php while ($row = mysqli_fetch_assoc($necklaceProducts)): ?>

                <div class="col-md-4">
                    <div class="card bg-dark text-white border-0" style="border-radius:10px;">

                        <!-- IMAGE -->
                        <img src="<?= htmlspecialchars($row['image']) ?>"
                             class="card-img-top"
                             style="object-fit:cover; height:340px;">

                        <div class="card-body">
                            <h6 class="fw-bold"><?= htmlspecialchars($row['name']) ?></h6>

                            <h6 class="fw-bold">
                                Rp <?= number_format($row['price'], 0, ',', '.') ?>
                            </h6>

                            <button class="btn btn-light w-100 mt-2 btn-add-cart" data-product-id="<?= $row['id'] ?>">
                                <i class="bi bi-cart-plus me-1"></i> ADD TO CART
                            </button>

                            <a href="products.php?id=<?= $row['id'] ?>" 
                               class="btn w-100 mt-2 text-light"
                               style="background:#4b4250;">
                                SEE DETAIL
                            </a>

                        </div>

                    </div>
                </div>

            <?php endwhile; ?>

        </div>

    </div>
</section>

<?php include '../../includes/footer.php'; ?>
