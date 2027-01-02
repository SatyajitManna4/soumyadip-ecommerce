<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <title>MyShop - Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        :root {
            --brand-primary: #059669;
            --brand-primary-hover: #047857;
            --brand-accent: #f43f5e;
            --surface-bg: #f4f7f6;
            --nav-gradient: linear-gradient(135deg, #111827 0%, #064e3b 100%);
        }

        body {
            padding-top: 88px;
            padding-bottom: 60px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: var(--surface-bg);
            color: #1f2937;
        }

        .cart-wrapper {
            max-width: 1080px;
            margin: 0 auto;
        }

        
        .navbar {
            background: var(--nav-gradient) !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .navbar-brand {
            letter-spacing: 0.02em;
            font-size: 1.35rem;
        }

        .brand-icon-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: linear-gradient(135deg, #10b981, #0d9488);
            color: #ffffff;
        }

        
        .cart-card {
            border: 1px solid rgba(5, 150, 105, 0.14);
            border-radius: 18px;
            background: #ffffff;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(5, 150, 105, 0.06);
        }

        .table thead th {
            background-color: #ecfdf5;
            color: #064e3b;
            font-weight: 700;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #d1fae5;
        }

        .table tbody td {
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tfoot td {
            background-color: #f9fafb;
            padding: 1.25rem;
            border-top: 1px solid #d1fae5;
        }

        
        .cart-img-box {
            width: 60px;
            height: 60px;
            padding: 6px;
            border-radius: 12px;
            background: radial-gradient(circle at center, #ffffff 40%, #ecfdf5 100%);
            border: 1px solid #d1fae5;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .cart-img-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type="number"] {
            -moz-appearance: textfield;
        }

        .qty-control-box {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            background-color: #ecfdf5;
            border-radius: 11px;
            padding: 4px;
            height: 40px;
            border: 1px solid #d1fae5;
        }

        .qty-btn {
            width: 32px;
            height: 30px;
            border: none;
            border-radius: 8px;
            background-color: #ffffff;
            color: #064e3b;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: all 0.15s ease;
        }

        .qty-btn:hover {
            background-color: var(--brand-primary);
            color: #ffffff;
        }

        .qty-input {
            width: 38px;
            border: none;
            background: transparent;
            font-weight: 700;
            font-size: 0.95rem;
            color: #064e3b;
            text-align: center;
            padding: 0;
        }

        .qty-input:focus {
            outline: none;
        }

        
        .btn-brand {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border: none;
            color: #ffffff;
            border-radius: 11px;
            font-weight: 600;
            padding: 0.55rem 1.1rem;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-brand:hover {
            color: #ffffff;
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        }

        .btn-remove-item {
            color: var(--brand-accent);
            background-color: #fff1f2;
            border: 1px solid #fecdd3;
            border-radius: 9px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-remove-item:hover {
            background-color: var(--brand-accent);
            border-color: var(--brand-accent);
            color: #ffffff;
        }

        .count-badge {
            background-color: #ecfdf5;
            color: #064e3b;
            border: 1px solid #a7f3d0;
            font-weight: 600;
        }

        .grand-total-amount {
            font-size: 1.4rem;
            font-weight: 800;
            color: var(--brand-primary);
            letter-spacing: -0.02em;
        }

        .guest-banner {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #064e3b;
            border-radius: 14px;
        }
        
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">MyShop</a>

            <div class="d-flex align-items-center gap-3">
                <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm px-3 py-2 rounded-3">
                    Continue Shopping
                </a>

                <?php if (session()->get('isLoggedIn')): ?>
                    <span class="text-light small d-none d-sm-inline">
                        Hi, <strong><?= esc(session()->get('user_name')) ?></strong>
                    </span>
                    <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm px-3 py-2 rounded-3">Logout</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm px-3 py-2 rounded-3">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container px-4 px-md-5">
        <div class="cart-wrapper">

                                                    
            <?php session()->getFlashdata('success') ?>
            <?php session()->getFlashdata('error') ?>
            

            <?php if (!session()->get('isLoggedIn') && !empty($cartItems)): ?>
                <div class="alert alert-warning rounded-3 shadow-sm border-0 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                    <span class="small mb-0">You are shopping as a guest. Log in to save these items to your account permanently.</span>
                    <a href="<?= base_url('login') ?>" class="btn btn-dark btn-sm px-3 py-2 rounded-3 text-nowrap">Login to Save Cart</a>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-end mb-4 pb-2 border-bottom">
                <div>
                    <h2 class="fw-bold mb-1">Shopping Cart</h2>
                    <p class="text-muted small mb-0">Review and update the items in your bag</p>
                </div>
                <?php if (!empty($cartItems)): ?>
                    <span id="cart-item-badge" class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
                    <?= count($cartItems) ?> <?= count($cartItems) === 1 ? 'Product' : 'Products' ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if (!empty($cartItems)): ?>
                <div class="card cart-card shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th style="width: 160px;">Quantity</th>
                                    <th>Subtotal</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $grandTotal = 0; ?>
                                <?php foreach ($cartItems as $item): ?>
                                    <?php 
                                        $subtotal = (float) $item['product_price'] * (int) $item['quantity']; 
                                        $grandTotal += $subtotal; 
                                    ?>
                                    <tr data-price="<?= esc($item['product_price']) ?>">
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <?php 
                                                $img = $item['product_image'] ?? '';
                                                $imgSrc = str_starts_with($img, 'http') 
                                                ? $img 
                                                : base_url('uploads/' . ($img ?: 'default.png'));
                                                ?>
                                                <img src="<?= esc($imgSrc) ?>" 
                                                alt="<?= esc($item['product_name']) ?>" 
                                                class="rounded-3 border object-fit-cover" 
                                                style="width: 56px; height: 56px;">
                                                <span class="fw-semibold text-dark"><?= esc($item['product_name']) ?></span>
                                            </div>
                                        </td>

                                        <td class="text-muted">₹<?= number_format((float) $item['product_price'], 2) ?></td>
                                        <td>
                                            <form action="<?= base_url('cart/update') ?>" method="post" class="qty-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="product_id" value="<?= esc($item['product_id']) ?>">
                                                <div class="input-group input-group-sm qty-group">
                                                    <button type="button" class="btn btn-outline-secondary btn-minus">−</button>
                                                    <input type="number" name="quantity" class="form-control text-center qty-input" value="<?= esc($item['quantity']) ?>" min="0" >
                                                    <button type="button" class="btn btn-outline-secondary btn-plus">+</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="fw-bold text-dark item-subtotal">₹<?= number_format($subtotal, 2) ?></td>
                                        <td class="text-end">
                                            <a href="<?= base_url('cart/remove/' . esc($item['product_id'], 'url')) ?>" class="btn btn-sm btn-outline-danger rounded-3 px-3">
                                                Remove
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end text-muted fw-semibold">Grand Total</td>
                                    <td colspan="2" class="grand-total-amount">₹<?= number_format($grandTotal, 2) ?></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                    <h5 class="fw-semibold text-dark mb-1">Your cart is empty</h5>
                    <p class="text-muted small mb-3">Looks like you haven't added anything to your cart yet.</p>
                    <div>
                        <a href="<?= base_url('/') ?>" class="btn btn-primary px-4 py-2 rounded-3">Browse Products</a>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>

<script>
const formatINR = (amount) => {
    return '₹' + Number(amount).toLocaleString('en-IN', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
};

const recalculateTotals = () => {
    let grandTotal = 0;
    const rows = document.querySelectorAll('tbody tr[data-price]');

    if (rows.length === 0) {
        location.reload();
        return;
    }

    rows.forEach(row => {
        const qtyInput = row.querySelector('.qty-input');
        const subtotalEl = row.querySelector('.item-subtotal');
        if (!qtyInput || !subtotalEl) return;

        const price = parseFloat(row.dataset.price) || 0;
        const qty = parseInt(qtyInput.value) || 0;
        const subtotal = price * qty;

        subtotalEl.textContent = formatINR(subtotal);
        grandTotal += subtotal;
    });

    const grandTotalEl = document.querySelector('.grand-total-amount');
    if (grandTotalEl) {
        grandTotalEl.textContent = formatINR(grandTotal);
    }

    const badge = document.getElementById('cart-item-badge');
    if (badge) {
        badge.textContent = `${rows.length} ${rows.length === 1 ? 'Product' : 'Products'}`;
    }
};

const syncCartQuantity = async (form) => {
    const row = form.closest('tr');
    const qty = parseInt(form.querySelector('.qty-input').value) || 0;
    const formData = new FormData(form);

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: formData
        });

        const rawText = await response.text();
        let result;
        try {
            result = JSON.parse(rawText);
        } catch (e) {
            console.error('Non-JSON response:', response.status, rawText);
            Swal.fire({
                icon: 'error',
                title: `Server Error (${response.status})`,
                text: response.status === 403
                    ? 'CSRF Token Mismatch (403). Reload the page and try again.'
                    : `Server returned HTML instead of JSON (HTTP ${response.status}). Check Console.`
            });
            return;
        }

        
        const newHash = result.csrf_hash || response.headers.get('X-CSRF-TOKEN');
        const tokenName = result.csrf_token || '<?= csrf_token() ?>';
        if (newHash) {
            document.querySelectorAll(`input[name="${tokenName}"]`).forEach(el => {
                el.value = newHash;
            });
        }

        if (response.ok && result.status === 'success') {
            if (qty <= 0) {
                row.remove();
            }
            recalculateTotals();
        } else {
            Swal.fire({ icon: 'error', title: 'Oops...', text: result.message || 'Update failed.' });
        }
    } catch (error) {
        console.error('Fetch failed:', error);
        Swal.fire({ icon: 'error', title: 'Error', text: error.message });
    }
};

document.querySelectorAll('.qty-form').forEach(form => {
    const input = form.querySelector('.qty-input');
    const btnMinus = form.querySelector('.btn-minus');
    const btnPlus = form.querySelector('.btn-plus');

    btnMinus.addEventListener('click', () => {
        let currentVal = parseInt(input.value) || 1;
        if (currentVal > 0) {
            input.value = currentVal - 1;
            syncCartQuantity(form);
        }
    });

    btnPlus.addEventListener('click', () => {
        let currentVal = parseInt(input.value) || 0;
        input.value = currentVal + 1;
        syncCartQuantity(form);
    });

    input.addEventListener('change', () => {
        if ((parseInt(input.value) || 0) < 0) input.value = 0;
        syncCartQuantity(form);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        const Toast = Swal.mixin({
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        customClass: {
            popup: 'myshop-toast'
        },
        didOpen: (toast) => {
            toast.onmouseenter = Swal.stopTimer;
            toast.onmouseleave = Swal.resumeTimer;
        }
    });

    <?php if ($successMsg = session()->getFlashdata('success')): ?>
        Toast.fire({
            icon: 'success',
            title: '<?= esc($successMsg, 'js') ?>',
            iconColor: '#059669'
        });
    <?php endif; ?>

    <?php if ($errorMsg = session()->getFlashdata('error')): ?>
        Toast.fire({
            icon: 'error',
            title: '<?= esc($errorMsg, 'js') ?>',
            iconColor: '#f43f5e',
            timer: 4000
        });
    <?php endif; ?>
    </script>

</body>
</html>
