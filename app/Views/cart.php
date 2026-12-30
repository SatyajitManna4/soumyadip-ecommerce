<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        body { 
            padding-top: 85px; 
            padding-bottom: 60px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
        }

        .cart-wrapper {
            max-width: 1080px;
            margin: 0 auto;
        }

        .navbar {
            background-color: #111827 !important;
        }

        .cart-card {
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            background: #ffffff;
            overflow: hidden;
        }

        .table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .table tbody td {
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
        }

        .table tfoot td {
            background-color: #f8fafc;
            padding: 1.25rem;
            border-top: 1px solid #e2e8f0;
        }

        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }

        .qty-group {
            width: 118px;
            border-radius: 8px;
            overflow: hidden;
        }

        .qty-group .btn {
            border-color: #cbd5e1;
            color: #334155;
            font-weight: 600;
        }

        .qty-group .btn:hover {
            background-color: #f1f5f9;
            color: #0f172a;
        }

        .qty-group .form-control {
            border-color: #cbd5e1;
            background-color: #ffffff;
            font-weight: 600;
            color: #0f172a;
        }

        .grand-total-amount {
            font-size: 1.35rem;
            font-weight: 700;
            color: #0f172a;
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

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                    <?= esc(session()->getFlashdata('success')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0" role="alert">
                    <?= esc(session()->getFlashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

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
                    <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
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
                                    <tr>
                                        <td class="fw-semibold text-dark"><?= esc($item['product_name']) ?></td>
                                        <td class="text-muted">₹<?= number_format((float) $item['product_price'], 2) ?></td>
                                        <td>
                                            <form action="<?= base_url('cart/update') ?>" method="post" class="qty-form">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="product_id" value="<?= esc($item['product_id']) ?>">
                                                <div class="input-group input-group-sm qty-group">
                                                    <button type="button" class="btn btn-outline-secondary btn-minus">−</button>
                                                    <input type="number" name="quantity" class="form-control text-center qty-input" value="<?= esc($item['quantity']) ?>" min="0" readonly>
                                                    <button type="button" class="btn btn-outline-secondary btn-plus">+</button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="fw-bold text-dark">₹<?= number_format($subtotal, 2) ?></td>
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
    document.querySelectorAll('.qty-form').forEach(form => {
        const input = form.querySelector('.qty-input');
        const btnMinus = form.querySelector('.btn-minus');
        const btnPlus = form.querySelector('.btn-plus');

        btnMinus.addEventListener('click', () => {
            let currentVal = parseInt(input.value) || 1;
            if (currentVal > 0) {
                input.value = currentVal - 1;
                form.submit();
            }
        });

        btnPlus.addEventListener('click', () => {
            let currentVal = parseInt(input.value) || 0;
            input.value = currentVal + 1;
            form.submit();
        });
    });
</script>

</body>
</html>
