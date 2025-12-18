<?php include 'includes/header.php'; ?>
<?php include 'assets/css.php'; ?>
<?php
require_once "database/config.php";

// Ambil 1 produk tiap kategori
$query = "
    SELECT p.*
    FROM products p
    JOIN (
        SELECT category, MIN(id) AS first_id
        FROM products
        GROUP BY category
    ) x ON p.id = x.first_id
    ORDER BY FIELD(p.category, 'ring','bracelet','necklace','earring')
";

$featured = $conn->query($query);
?>

<!-- HERO SECTION -->
<section class="container-fluid p-0">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>

        <div class="carousel-inner">

            <!-- SLIDE 1 -->
            <div class="carousel-item active">
                <img src="https://i.pinimg.com/1200x/c3/ab/cb/c3abcbd1eb2eebdc0dbefa6b53f5d1b9.jpg" 
                     class="d-block w-100" alt="Slide 1">

                <div class="carousel-caption d-flex flex-column justify-content-end h-100"
                     style="padding-bottom:130px;">

                    <img src="assets/img/logo.png" alt="Lumē Logo"
                         style="display:block; margin:0 auto 30px auto; width:180px; height:auto; object-fit:contain;">

                    <p class="text-uppercase mt-0">
                        Aksesorimu yang elegan – bersinar dengan gayamu
                    </p>
                    <div class="mt-3">
                        <a href="pages/aboutus.php" class="btn btn-dark px-4">LEARN MORE</a>
                    </div>
                </div>
            </div>

            <!-- SLIDE 2 -->
            <div class="carousel-item">
                <img src="https://i.pinimg.com/1200x/b1/88/af/b188af9804f4c53645a202daa09b3a42.jpg" 
                     class="d-block w-100" alt="Slide 2">

                <div class="carousel-caption d-flex flex-column justify-content-end h-100"
                     style="padding-bottom:130px;">

                    <img src="assets/img/logo.png" alt="Lumē Logo"
                         style="display:block; margin:0 auto 30px auto; width:180px; height:auto; object-fit:contain;">

                    <p class="text-uppercase mt-0">
                        Perhiasan dibuat dengan presisi & keanggunan
                    </p>

                    <div class="mt-3">
                        <a href="pages/aboutus.php" class="btn btn-dark px-4">LEARN MORE</a>
                    </div>
                </div>
            </div>

            <!-- SLIDE 3 -->
            <div class="carousel-item">
                <img src="https://i.pinimg.com/1200x/1b/0d/e1/1b0de13ac5e76759ac7fd05e6cb1372d.jpg" 
                     class="d-block w-100" alt="Slide 3">

                <div class="carousel-caption d-flex flex-column justify-content-end h-100"
                     style="padding-bottom:130px;">

                    <img src="assets/img/logo.png" alt="Lumē Logo"
                         style="display:block; margin:0 auto 30px auto; width:180px; height:auto; object-fit:contain;">

                    <p class="text-uppercase mt-0">
                        Elegan, modern, dan dibuat khusus untukmu
                    </p>

                    <div class="mt-3">
                        <a href="pages/aboutus.php" class="btn btn-dark px-4">LEARN MORE</a>
                    </div>

                </div>
            </div>

        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</section>



<!-- FEATURED PRODUCTS -->
<?php
require_once "database/config.php";

// Ambil 1 produk tiap kategori
$query = "
    SELECT p.*
    FROM products p
    JOIN (
        SELECT category, MIN(id) AS first_id
        FROM products
        GROUP BY category
    ) x ON p.id = x.first_id
    ORDER BY FIELD(p.category, 'ring','bracelet','necklace','earring')
";

$featured = $conn->query($query);

// Mapping kategori ke folder
$category_map = [
    'ring'      => 'rings',
    'bracelet'  => 'bracelets',
    'necklace'  => 'necklaces',
    'earring'   => 'earrings'
];
?>

<section class="container my-5">
    <h5 class="text-center text-uppercase small text-muted mb-1">Featured Products</h5>
    <h3 class="text-center fw-bold mb-4">Discover our most popular jewelry pieces</h3>

    <div class="row g-4">

        <?php while ($p = $featured->fetch_assoc()) { ?>

            <?php 
                // Tentukan folder sesuai kategori di database
                $folder = $category_map[$p['category']] ?? '';
            ?>

            <div class="col-md-3">
                <div class="card shadow-sm border-0">
                    
                    <img src="<?= $p['image']; ?>" 
                         class="card-img-top" 
                         style="height:260px; object-fit:contain; background-color: #333;">

                    <div class="card-body">

                        <h6 class="fw-bold mb-1 text-white"><?= $p['name']; ?></h6>

                        <p class="text-gold fw-bold mb-3">
                            Rp <?= number_format($p['price'], 0, ',', '.'); ?>
                        </p>

                        <a href="pages/<?= $folder; ?>/products.php?id=<?= $p['id']; ?>" 
                           class="btn btn-outline-light w-100 btn-sm mb-2">
                            View Product
                        </a>
                        
                        <button class="btn btn-primary w-100 btn-sm btn-add-cart" data-product-id="<?= $p['id']; ?>">
                            <i class="bi bi-cart-plus me-1"></i> Add to Cart
                        </button>

                    </div>
                </div>
            </div>

        <?php } ?>

    </div>
</section>


<!-- SHOP BY CATEGORY -->
<section class="py-5" style="background:#5b4c66;">
    <div class="container text-center text-light">

        <h6 class="text-uppercase small">Shop by Category</h6>
        <h3 class="fw-bold mb-4">Find the perfect piece for any occasion</h3>

        <div class="row g-4">
            
            <div class="col-md-3">
                <div class="p-4 bg-light text-dark rounded text-center">
                    <img src="assets/img/ring.png" height="80">
                    <h5 class="mt-3">Rings</h5>
                    <a href="pages/rings/index.php" class="text-decoration-none small text-uppercase">Explore Collection</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-light text-dark rounded text-center">
                    <img src="assets/img/necklace.png" height="80">
                    <h5 class="mt-3">Necklaces</h5>
                    <a href="pages/necklaces/index.php" class="text-decoration-none small text-uppercase">Explore Collection</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-light text-dark rounded text-center">
                    <img src="assets/img/earrings.png" height="80">
                    <h5 class="mt-3">Earrings</h5>
                    <a href="pages/earrings/index.php" class="text-decoration-none small text-uppercase">Explore Collection</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-light text-dark rounded text-center">
                    <img src="assets/img/bracelet.png" height="80">
                    <h5 class="mt-3">Bracelets</h5>
                    <a href="pages/bracelets/index.php" class="text-decoration-none small text-uppercase">Explore Collection</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="py-5" style="background:#0b0b0b;">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-md-6 text-light">
                <button class="btn btn-outline-light btn-sm mb-3">Our Story</button>

                <h3 class="fw-bold mb-3">Craftsmanship Since 1985</h3>

                <p class="small" style="line-height:1.7;">
                    Di Lumē, setiap perhiasan dibuat dengan ketelitian tinggi dan detail artistik.
                    Dari desain hingga proses finishing, semuanya dilakukan dengan tangan oleh artisan
                    terbaik untuk menghasilkan koleksi yang memancarkan keanggunan.
                </p>

                <a href="pages/aboutus.php" class="btn btn-light mt-3">Learn More</a>
            </div>

            <div class="col-md-6">
    <img src="https://i.pinimg.com/736x/26/74/89/26748936fd4d4ffb452d0a718c78da16.jpg" 
         class="img-fluid rounded"
         style="height:360px; width:100%; object-fit:contain; object-position:center;">
</div>


        </div>
    </div>
</section>

<!-- NEWSLETTER -->
<section class="py-5" style="background:#5b4c66;">
    <div class="container text-center text-light">

        <h5 class="fw-bold mb-2">Stay Connected</h5>
        <p class="small">Subscribe to our newsletter for exclusive offers and the latest jewelry trends.</p>

        <div class="d-flex justify-content-center mt-3">
            <input type="email" class="form-control w-25 me-2" placeholder="Enter your email">
            <button class="btn btn-dark px-4">Subscribe</button>
        </div>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
