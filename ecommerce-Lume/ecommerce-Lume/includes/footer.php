<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<footer class="text-light pt-5 pb-3" style="background:#0b0b0b;">
    <div class="container">
        <div class="row">

            <!-- LOGO + TEXT + SOCIAL -->
            <div class="col-md-3 mb-4">
                <img src="<?= $BASE_URL ?>/assets/img/logo.png" alt="Logo" height="50" class="mb-3">
                <p class="small text-uppercase" style="letter-spacing:1px;">
                    Luxury jewelry crafted with precision and passion.
                </p>

                <div class="d-flex gap-3 mt-3">
                    <a href="https://www.facebook.com/" target="_blank" class="text-decoration-none">
                        <i class="bi bi-facebook fs-4 text-white"></i>
                    </a>
                    <a href="https://twitter.com" target="_blank" class="text-decoration-none">
                        <i class="bi bi-twitter fs-4 text-white"></i>
                    </a>
                    <a href="https://www.instagram.com/" target="_blank" class="text-decoration-none">
                        <i class="bi bi-instagram fs-4 text-white"></i>
                    </a>
                    <a href="https://wa.me/" target="_blank" class="text-decoration-none">
                        <i class="bi bi-whatsapp fs-4 text-white"></i>
                    </a>
                </div>
            </div>

            <!-- CATEGORY -->
            <div class="col-md-3 mb-4">
                <ul class="list-unstyled text-uppercase small">
                    <li class="mb-2"><a href="product.php?category=cincin" class="footer-link">Rings</a></li>
                    <li class="mb-2"><a href="product.php?category=kalung" class="footer-link">Necklaces</a></li>
                    <li class="mb-2"><a href="product.php?category=anting" class="footer-link">Earrings</a></li>
                    <li class="mb-2"><a href="product.php?category=gelang" class="footer-link">Bracelets</a></li>
                </ul>
            </div>

            <!-- HELP LINKS -->
            <div class="col-md-3 mb-4">
                <ul class="list-unstyled text-uppercase small">
                    <li class="mb-2"><a href="<?= $BASE_URL ?>/pages/sizeguide.php" class="footer-link">Size Guide</a></li>
                    <li class="mb-2"><a href="<?= $BASE_URL ?>/pages/careinstruction.php" class="footer-link">Care Instructions</a></li>
                    <li class="mb-2"><a href="<?= $BASE_URL ?>/pages/returns/index.php" class="footer-link">Returns</a></li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div class="col-md-3 mb-4">
                <ul class="list-unstyled small">
                    <li class="mb-2"><i class="bi bi-telephone me-2"></i> +6285123-4567</li>
                    <li class="mb-2"><i class="bi bi-envelope me-2"></i> www.lume.co.id</li>
                    <li class="mb-2"><i class="bi bi-geo-alt me-2"></i> 123 Jewelry St, JKT</li>
                </ul>
            </div>

        </div>

        <hr style="border-color:#333;">

        <!-- BOTTOM FOOTER -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center text-uppercase small mt-3">

            <div class="mb-2">© 2025 Jewelry Store. All rights reserved.</div>

        </div>
    </div>
</footer>

<style>
    .footer-link {
        color: #e0e0e0;
        text-decoration: none;
        letter-spacing: 1px;
    }
    .footer-link:hover {
        color: white;
        text-decoration: underline;
    }
</style>

<!-- Cart JavaScript -->
<script src="<?= $BASE_URL ?>/assets/js/cart.js"></script>
