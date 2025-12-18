/**
 * LUME - Cart JavaScript Module
 * Modern AJAX-based cart functionality
 */

const LumeCart = {
    // Configuration
    config: {
        addToCartUrl: (typeof SITE_URL !== 'undefined' ? SITE_URL : '') + '/pages/cart/add-to-cart.php',
        productDataUrl: (typeof SITE_URL !== 'undefined' ? SITE_URL : '') + '/pages/products/get_modal_data.php',
        checkoutRedirect: (typeof SITE_URL !== 'undefined' ? SITE_URL : '') + '/login.php',
        toastDuration: 3000
    },

    // Initialize cart functionality
    init() {
        this.bindAddToCartButtons();
        this.bindCheckoutLinks();
        this.createToastContainer();
        this.createQuickAddModal();
    },

    // Bind click events to all add-to-cart buttons and checkout buttons on detail pages
    bindAddToCartButtons() {
        document.addEventListener('click', (e) => {
            const btn = e.target.closest('.btn-add-cart, [data-add-cart], .btn-checkout-now');
            if (btn) {
                e.preventDefault();

                // Determine mode (cart or checkout)
                const isCheckout = btn.classList.contains('btn-checkout-now');
                const productId = btn.dataset.productId || btn.dataset.addCart;

                // Check if options are present (in product detail page - LEGACY/FALLBACK)
                const quantityInput = document.querySelector('input[name="quantity"]');
                const sizeSelect = document.querySelector('select[name="size"]');

                // If inputs exist nearby ONLY use them if we are NOT forcing modal (but user requested modal for all)
                // The user request "do the same for each detail produk" implies REPLACING inputs with modal.
                // So we will prioritize Modal unless it's a simple 'add' and inputs are clearly there? 
                // Actually, let's strictly follow "make them in pop up". 
                // But to be safe, if we remove inputs from PHP, this JS check naturally fails and opens Modal.

                if (quantityInput || sizeSelect) {
                    // This block will be effectively skipped once we remove inputs from HTML
                    const quantity = quantityInput ? parseInt(quantityInput.value) : 1;
                    const size = sizeSelect ? sizeSelect.value : '';

                    if (sizeSelect && size === '') {
                        alert('Harap pilih ukuran terlebih dahulu!');
                        return;
                    }

                    this.addToCart(productId, quantity, btn, size, isCheckout);
                } else {
                    // Options missing -> Open Quick Modal
                    this.openQuickAddModal(productId, isCheckout ? 'checkout' : 'cart');
                }
            }
        });
    },

    // Bind click events to checkout links (Header/Cart specific, unrelated to product page "Checkout Now")
    bindCheckoutLinks() {
        document.addEventListener('click', (e) => {
            // Only target generic checkout links that are NOT the product page "Checkout Now" button we handle above
            const link = e.target.closest('a[href*="checkout"]');
            if (link && !link.classList.contains('btn-checkout-now')) {
                if (typeof IS_LOGGED_IN !== 'undefined' && !IS_LOGGED_IN) {
                    e.preventDefault();
                    this.showToast('warning', 'Silakan login terlebih dahulu untuk melanjutkan checkout.');

                    setTimeout(() => {
                        window.location.href = this.config.checkoutRedirect;
                    }, 1500);
                }
            }
        });
    },

    // Create Modal HTML injected into DOM
    createQuickAddModal() {
        if (!document.getElementById('quickAddModal')) {
            const modal = document.createElement('div');
            modal.id = 'quickAddModal';
            modal.className = 'modal fade';
            modal.tabIndex = -1;
            modal.setAttribute('aria-hidden', 'true');
            modal.innerHTML = `
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content bg-dark text-light border-0 shadow-lg">
                        <div class="modal-header border-bottom border-secondary">
                            <h5 class="modal-title fw-bold" id="qaTitle">Quick Add to Cart</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4 text-center">
                            <div id="quickAddLoader" class="py-5">
                                <div class="spinner-border text-light" role="status"></div>
                            </div>
                            <div id="quickAddContent" style="display:none;">
                                <img id="qaImage" src="" class="img-fluid rounded mb-3" style="max-height: 200px; object-fit: contain;">
                                <h5 id="qaName" class="fw-bold mb-1"></h5>
                                <p id="qaPrice" class="text-gold mb-3 fw-bold"></p>
                                
                                <form id="qaForm">
                                    <input type="hidden" id="qaId">
                                    <input type="hidden" id="qaMode" value="cart">
                                    
                                    <!-- Size Selection -->
                                    <div class="mb-3" id="qaSizeContainer">
                                        <label class="form-label small text-uppercase fw-bold text-light">Select Size</label>
                                        <select id="qaSize" class="form-select bg-dark text-light border-secondary">
                                            <option value="">- Pilih Ukuran -</option>
                                        </select>
                                    </div>

                                    <!-- Quantity -->
                                    <div class="mb-3">
                                        <label class="form-label small text-uppercase fw-bold text-light">Quantity</label>
                                        <input type="number" id="qaQty" class="form-control bg-dark text-light border-secondary text-center" value="1" min="1">
                                    </div>

                                    <div class="d-flex gap-2 mt-4">
                                        <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" id="qaAddBtn" class="btn btn-primary w-50">
                                            <i class="bi bi-cart-plus me-1"></i> <span>Add to Cart</span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);

            // Handle Add Button inside Modal
            document.getElementById('qaAddBtn').addEventListener('click', () => {
                const id = document.getElementById('qaId').value;
                const qty = document.getElementById('qaQty').value;
                const sizeSelect = document.getElementById('qaSize');
                const size = sizeSelect.value;
                const container = document.getElementById('qaSizeContainer');
                const mode = document.getElementById('qaMode').value; // 'cart' or 'checkout'

                // Validate Size if visible
                if (container.style.display !== 'none' && size === '') {
                    alert('Harap pilih ukuran terlebih dahulu!');
                    return;
                }

                // Add to Cart
                const btn = document.getElementById('qaAddBtn');
                this.addToCart(id, qty, btn, size, mode === 'checkout');

                // Close Modal after small delay (only if not checking out, otherwise redirect handles it)
                if (mode !== 'checkout') {
                    setTimeout(() => {
                        const modalEl = document.getElementById('quickAddModal');
                        const modalInstance = bootstrap.Modal.getInstance(modalEl);
                        if (modalInstance) modalInstance.hide();
                    }, 1000);
                }
            });
        }
    },

    // Open Modal and Fetch Data
    async openQuickAddModal(productId, mode = 'cart') {
        // Init Bootstrap Modal
        const modalEl = document.getElementById('quickAddModal');
        let modal = bootstrap.Modal.getInstance(modalEl);
        if (!modal) {
            modal = new bootstrap.Modal(modalEl);
        }

        // Reset Logic
        document.getElementById('quickAddLoader').style.display = 'block';
        document.getElementById('quickAddContent').style.display = 'none';
        document.getElementById('qaMode').value = mode;

        // Update Title/Button based on mode
        const title = document.getElementById('qaTitle');
        const btnFn = document.getElementById('qaAddBtn').querySelector('span');
        const btnIcon = document.getElementById('qaAddBtn').querySelector('i');

        if (mode === 'checkout') {
            title.textContent = 'Buy Now';
            btnFn.textContent = 'Checkout Now';
            btnIcon.className = 'bi bi-bag-check-fill me-1';
        } else {
            title.textContent = 'Quick Add to Cart';
            btnFn.textContent = 'Add to Cart';
            btnIcon.className = 'bi bi-cart-plus me-1';
        }

        modal.show();

        try {
            const response = await fetch(`${this.config.productDataUrl}?id=${productId}`);
            const data = await response.json();

            if (data.success) {
                // Populate Logic
                document.getElementById('qaId').value = data.id;
                document.getElementById('qaName').textContent = data.name;
                document.getElementById('qaPrice').textContent = 'Rp ' + parseInt(data.price).toLocaleString('id-ID');
                document.getElementById('qaImage').src = data.image;

                // Size Logic
                const sizeSelect = document.getElementById('qaSize');
                const sizeContainer = document.getElementById('qaSizeContainer');
                const sizeLabel = document.querySelector('#qaSizeContainer label');

                sizeSelect.innerHTML = '<option value="">- Pilih Ukuran -</option>';

                if (data.sizes && data.sizes.length > 0 && data.sizes[0] !== "") {
                    sizeContainer.style.display = 'block';

                    // Set specific label based on category
                    if (data.category === 'ring') {
                        sizeLabel.innerHTML = 'UKURAN CINCIN (HK/Asia Standard) <a href="' + (typeof SITE_URL !== 'undefined' ? SITE_URL : '/ecommerce-Lume') + '/pages/sizeguide.php" target="_blank" style="font-size:0.8em; color:#d6a667; display:block; margin-top:2px; text-decoration:underline;">(Lihat Size Guide)</a>';
                    } else if (data.category === 'necklace') {
                        sizeLabel.innerHTML = 'LENGTH (cm) <a href="' + (typeof SITE_URL !== 'undefined' ? SITE_URL : '/ecommerce-Lume') + '/pages/sizeguide.php" target="_blank" style="font-size:0.8em; color:#d6a667; display:block; margin-top:2px; text-decoration:underline;">(Lihat Size Guide)</a>';
                    } else {
                        sizeLabel.innerHTML = 'SELECT SIZE';
                    }

                    data.sizes.forEach(s => {
                        const opt = document.createElement('option');
                        opt.value = s;
                        opt.textContent = s;
                        sizeSelect.appendChild(opt);
                    });
                } else {
                    sizeContainer.style.display = 'none';
                }

                document.getElementById('quickAddLoader').style.display = 'none';
                document.getElementById('quickAddContent').style.display = 'block';

            } else {
                alert('Gagal mengambil data produk: ' + data.message);
                modal.hide();
            }

        } catch (error) {
            console.error(error);
            alert('Terjadi kesalahan koneksi.');
            modal.hide();
        }
    },

    // Add product to cart via AJAX
    async addToCart(productId, quantity = 1, button = null, size = '', isCheckout = false) {
        if (!productId) return;

        // Show loading state
        if (button) {
            button.classList.add('loading');
            button.disabled = true;
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Processing...';

            // Store original text for later
            button.dataset.originalText = originalText;
        }

        try {
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('quantity', quantity);
            if (size) formData.append('size', size);

            // Determine Endpoint
            let url = this.config.addToCartUrl;
            if (isCheckout) {
                // If checking out directly, use the session-based endpoint (NO DB CART)
                url = (typeof SITE_URL !== 'undefined' ? SITE_URL : '') + '/pages/checkout/set_direct_buy.php';
            }

            const response = await fetch(url, {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            if (data.success) {
                // If isCheckout, redirect immediately
                if (isCheckout) {
                    if (data.redirect) {
                        window.location.href = data.redirect;
                    }
                    return; // Stop here
                }

                // Show success toast (Normal Cart Mode)
                this.showToast('success', data.message, data.productName);

                // Update cart badge
                this.updateCartBadge(data.cartCount);

                // Animate button
                if (button) {
                    button.innerHTML = '<i class="bi bi-check-lg"></i> Added!';
                    button.classList.add('btn-success');

                    setTimeout(() => {
                        button.innerHTML = button.dataset.originalText || 'ADD TO CART';
                        button.classList.remove('btn-success', 'loading');
                        button.disabled = false;
                    }, 1500);
                }
            } else {
                // Handle Login Redirect or Error
                if (data.redirect) {
                    this.showToast('warning', data.message);
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 1000);
                } else {
                    this.showToast('error', data.message);
                }

                // Reset button
                if (button) {
                    button.innerHTML = button.dataset.originalText || 'ADD TO CART';
                    button.classList.remove('loading');
                    button.disabled = false;
                }
            }
        } catch (error) {
            console.error('Add to cart error:', error);
            this.showToast('error', 'Terjadi kesalahan. Silakan coba lagi.');

            if (button) {
                button.innerHTML = button.dataset.originalText || 'ADD TO CART';
                button.classList.remove('loading');
                button.disabled = false;
            }
        }
    },

    // Update cart badge count
    updateCartBadge(count) {
        let badge = document.getElementById('cart-badge');
        const cartIcon = document.querySelector('a[href*="cart"] .bi-cart');
        const cartLink = document.querySelector('a[href*="cart"]');

        if (count > 0) {
            if (!badge && cartLink) {
                badge = document.createElement('span');
                badge.id = 'cart-badge';
                badge.className = 'position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger';
                badge.style.fontSize = '0.6rem';
                badge.style.padding = '0.25em 0.4em';
                cartLink.appendChild(badge);
            }
            if (badge) {
                badge.textContent = count > 99 ? '99+' : count;
                // Add pulse animation class
                badge.classList.add('pulse');
                setTimeout(() => badge.classList.remove('pulse'), 300);
            }
        } else if (badge) {
            badge.remove();
        }
    },

    // Create toast notification container
    createToastContainer() {
        if (!document.getElementById('toast-container')) {
            const container = document.createElement('div');
            container.id = 'toast-container';
            container.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                z-index: 9999;
                display: flex;
                flex-direction: column;
                gap: 10px;
            `;
            document.body.appendChild(container);
        }
    },

    // Show toast notification
    showToast(type, message, productName = '') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const icons = {
            success: 'bi-check-circle-fill',
            error: 'bi-x-circle-fill',
            warning: 'bi-exclamation-triangle-fill',
            info: 'bi-info-circle-fill'
        };

        const colors = {
            success: '#10b981',
            error: '#ef4444',
            warning: '#f59e0b',
            info: '#3b82f6'
        };

        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.innerHTML = `
            <i class="bi ${icons[type] || icons.info}" style="color: ${colors[type] || colors.info}; font-size: 1.5rem;"></i>
            <div>
                ${productName ? `<strong style="display: block; margin-bottom: 2px;">${productName}</strong>` : ''}
                <span>${message}</span>
            </div>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: #888; cursor: pointer; margin-left: auto;">
                <i class="bi bi-x-lg"></i>
            </button>
        `;

        container.appendChild(toast);

        // Animate in
        requestAnimationFrame(() => {
            toast.classList.add('show');
        });

        // Auto remove
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, this.config.toastDuration);
    }
};

// Additional CSS for cart functionality (injected)
const cartStyles = document.createElement('style');
cartStyles.textContent = `
    .cart-badge {
        position: absolute;
        top: -8px;
        right: -8px;
        background: linear-gradient(135deg, #d6a667, #b8894f);
        color: #0b0b0b;
        font-size: 0.7rem;
        font-weight: 600;
        min-width: 18px;
        height: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
    }

    .cart-badge.pulse {
        animation: badgePulse 0.3s ease;
    }

    @keyframes badgePulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.3); }
    }

    .btn-add-cart.loading {
        pointer-events: none;
        opacity: 0.8;
    }

    .spin {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .toast-notification {
        background: #1a1a1a;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1rem 1.25rem;
        color: #f8f9fa;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.15);
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 300px;
        max-width: 400px;
        transform: translateX(400px);
        transition: transform 0.3s ease;
    }

    .toast-notification.show {
        transform: translateX(0);
    }
`;
document.head.appendChild(cartStyles);

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    LumeCart.init();
});
