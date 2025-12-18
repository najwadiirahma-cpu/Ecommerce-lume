<?php
require_once '../../database/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CEK LOGIN
if (!isset($_SESSION['user_id'])) {
    header("Location: ../../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// =====================
// REMOVE CART ITEM
// =====================
if (isset($_GET['remove'])) {
    $cart_id = $_GET['remove'];
    mysqli_query($conn, "DELETE FROM cart WHERE id='$cart_id' AND user_id='$user_id'");
    header("Location: index.php");
    exit;
}

// =====================
// MINUS (Kurangi quantity)
// =====================
if (isset($_GET['minus'])) {
    $product_id = $_GET['minus'];
    // Cek quantity
    $check = mysqli_query($conn, "SELECT quantity FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
    $item = mysqli_fetch_assoc($check);
    
    if ($item && $item['quantity'] > 1) {
        mysqli_query($conn, "UPDATE cart SET quantity = quantity - 1 WHERE user_id='$user_id' AND product_id='$product_id'");
    } else {
        mysqli_query($conn, "DELETE FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
    }
    header("Location: index.php");
    exit;
}

// =====================
// ADD (Tambah quantity via tombol +)
// =====================
if (isset($_GET['add'])) {
    $product_id = $_GET['add'];
    mysqli_query($conn, "UPDATE cart SET quantity = quantity + 1 WHERE user_id='$user_id' AND product_id='$product_id'");
    header("Location: index.php");
    exit;
}

// Include Header AFTER logic validation and redirects
include '../../includes/header.php';

// =====================
// GET CART ITEMS
// =====================
$cart_query = mysqli_query($conn, "
    SELECT cart.id AS cart_id, cart.quantity, cart.size,
           products.id AS product_id,
           products.name, products.price, products.image
    FROM cart
    JOIN products ON cart.product_id = products.id
    WHERE cart.user_id='$user_id'
");

$items = [];
while ($row = mysqli_fetch_assoc($cart_query)) {
    $items[] = $row;
}
?>

<section class="py-5" style="background:#5b4c66;">
    <div class="container text-center">
        <h2 class="text-light fw-bold text-uppercase">Shopping Cart</h2>
    </div>
</section>

<section class="pb-5" style="background:#5b4c66;">
    <div class="container">

        <?php if (count($items) > 0): ?>
        
        <!-- SELECT ALL -->
        <div class="row bg-dark p-3 align-items-center mb-3 text-light" style="border-radius:10px;">
            <div class="col-auto">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="selectAll" checked style="width: 20px; height: 20px; cursor: pointer;">
                    <label class="form-check-label ms-2 fw-bold" for="selectAll" style="cursor: pointer;">
                        Select All
                    </label>
                </div>
            </div>
            <div class="col text-end">
                <span class="text-muted small">
                    <span id="selectedCount"><?= count($items) ?></span> item(s) selected
                </span>
            </div>
        </div>

        <form id="checkoutForm" action="../checkout/index.php" method="POST">
        
        <?php 
        $grand_total = 0;
        foreach ($items as $item):
            $subtotal = $item['price'] * $item['quantity'];
            $grand_total += $subtotal;
        ?>

        <div class="row bg-light p-3 align-items-center mb-3 text-dark cart-item-row" 
             style="border-radius:10px;"
             data-product-id="<?= $item['product_id'] ?>"
             data-subtotal="<?= $subtotal ?>">

            <!-- CHECKBOX -->
            <div class="col-auto">
                <input class="form-check-input item-checkbox" type="checkbox" 
                       name="selected_items[]" 
                       value="<?= $item['cart_id'] ?>"
                       data-subtotal="<?= $subtotal ?>"
                       checked
                       style="width: 20px; height: 20px; cursor: pointer;">
            </div>

            <!-- IMAGE -->
            <div class="col-2">
                <img src="<?= $item['image'] ?>" class="img-fluid rounded"
                     style="height:70px; width:70px; object-fit:cover;">
            </div>

            <!-- NAME -->
            <div class="col-md-3">
                <h6 class="fw-bold mb-1 text-dark"><?= $item['name'] ?></h6>
                <?php if(!empty($item['size'])): ?>
                    <small class="d-block text-muted">Size: <?= $item['size'] ?></small>
                <?php endif; ?>
                <p class="small mb-0 text-secondary">Rp <?= number_format($item['price'],0,',','.') ?></p>
            </div>

            <!-- SUBTOTAL -->
            <div class="col-md-2">
                <h6 class="fw-bold text-dark">Rp <?= number_format($subtotal,0,',','.') ?></h6>
            </div>

            <!-- QUANTITY -->
            <div class="col-md-2 d-flex gap-2 align-items-center">
                <a href="index.php?minus=<?= $item['product_id'] ?>" 
                   class="btn btn-dark btn-sm">−</a>
                <span class="fw-bold text-dark"><?= $item['quantity'] ?></span>
                <a href="index.php?add=<?= $item['product_id'] ?>" 
                   class="btn btn-dark btn-sm">+</a>
            </div>

            <!-- REMOVE -->
            <div class="col-md-1 text-end">
                <a href="index.php?remove=<?= $item['cart_id'] ?>" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash"></i>
                </a>
            </div>
        </div>

        <?php endforeach; ?>

        <!-- TOTAL -->
        <div class="row bg-light p-3 mb-4 text-dark" style="border-radius:10px;">
            <div class="col-md-6">
                <h6 class="fw-bold mb-0 text-dark">TOTAL SELECTED</h6>
                <small class="text-muted">(<span id="totalItems"><?= count($items) ?></span> items)</small>
            </div>
            <div class="col-md-6 text-end">
                <h4 class="fw-bold mb-0 text-gold" id="totalAmount" data-total="<?= $grand_total ?>">
                    Rp <?= number_format($grand_total,0,',','.') ?>
                </h4>
            </div>
        </div>

        <!-- BUTTONS -->
        <div class="row">
            <div class="col-md-6">
                <a href="../../index.php" class="btn btn-light w-100 py-3 fw-bold" 
                   style="color:black; border-radius:10px;">BACK</a>
            </div>
            <div class="col-md-6">
                <button type="submit" id="checkoutBtn" class="btn btn-primary w-100 py-3 fw-bold" 
                   style="border-radius:10px;">
                    <i class="bi bi-bag-check me-2"></i> CHECKOUT (<span id="checkoutCount"><?= count($items) ?></span>)
                </button>
            </div>
        </div>
        
        </form>

        <?php else: ?>
        
        <!-- EMPTY CART -->
        <div class="text-center py-5">
            <i class="bi bi-cart-x text-light" style="font-size: 5rem; opacity: 0.5;"></i>
            <h4 class="text-light mt-3">Your cart is empty</h4>
            <p class="text-muted">Start shopping to add items to your cart!</p>
            <a href="../../index.php" class="btn btn-primary px-5 py-2 mt-3">
                <i class="bi bi-shop me-2"></i> Browse Products
            </a>
        </div>
        
        <?php endif; ?>

    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const totalAmountEl = document.getElementById('totalAmount');
    const totalItemsEl = document.getElementById('totalItems');
    const selectedCountEl = document.getElementById('selectedCount');
    const checkoutCountEl = document.getElementById('checkoutCount');
    const checkoutBtn = document.getElementById('checkoutBtn');
    const checkoutForm = document.getElementById('checkoutForm');

    // Format number to Indonesian Rupiah
    function formatRupiah(num) {
        return 'Rp ' + num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Calculate and update total
    function updateTotal() {
        let total = 0;
        let count = 0;

        itemCheckboxes.forEach(checkbox => {
            if (checkbox.checked) {
                total += parseInt(checkbox.dataset.subtotal);
                count++;
            }
        });

        totalAmountEl.textContent = formatRupiah(total);
        totalAmountEl.dataset.total = total;
        totalItemsEl.textContent = count;
        selectedCountEl.textContent = count;
        checkoutCountEl.textContent = count;

        if (count === 0) {
            checkoutBtn.disabled = true;
            checkoutBtn.classList.add('btn-secondary');
            checkoutBtn.classList.remove('btn-primary');
        } else {
            checkoutBtn.disabled = false;
            checkoutBtn.classList.remove('btn-secondary');
            checkoutBtn.classList.add('btn-primary');
        }

        const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
        const someChecked = Array.from(itemCheckboxes).some(cb => cb.checked);
        selectAllCheckbox.checked = allChecked;
        selectAllCheckbox.indeterminate = someChecked && !allChecked;
    }

    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
                const row = checkbox.closest('.cart-item-row');
                if (this.checked) {
                    row.style.opacity = '1';
                } else {
                    row.style.opacity = '0.6';
                }
            });
            updateTotal();
        });
    }

    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const row = this.closest('.cart-item-row');
            if (this.checked) {
                row.style.opacity = '1';
            } else {
                row.style.opacity = '0.6';
            }
            updateTotal();
        });
    });

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            const checkedItems = document.querySelectorAll('.item-checkbox:checked');
            if (checkedItems.length === 0) {
                e.preventDefault();
                alert('Please select at least one item to checkout!');
            }
        });
    }

    updateTotal();
});
</script>

<style>
.item-checkbox:checked + .cart-item-row,
.cart-item-row {
    transition: opacity 0.3s ease;
}
.form-check-input:checked {
    background-color: #d6a667;
    border-color: #d6a667;
}
.text-gold {
    color: #d6a667 !important;
}
#checkoutBtn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

<?php include '../../includes/footer.php'; ?>
