<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
    
        input[type=number]::-webkit-inner-spin-button,
        input[type=number]::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="<?= base_url('/') ?>">MyShop</a>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm">Continue Shopping</a>
            <?php if (session()->get('isLoggedIn')): ?>
                <span class="text-white small mx-2">Hi, <?= esc(session()->get('user_name')) ?></span>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Logout</a>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm">Login</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <?php if (!session()->get('isLoggedIn') && !empty($cartItems)): ?>
        <div class="alert alert-warning d-flex justify-content-between align-items-center">
            <span>You are shopping as a guest. Log in to save these items to your account permanently.</span>
            <a href="<?= base_url('login') ?>" class="btn btn-dark btn-sm">Login to Save Cart</a>
        </div>
    <?php endif; ?>

    <h3 class="mb-3">Shopping Cart</h3>

    <?php if (!empty($cartItems)): ?>
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th style="width: 150px;">Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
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
                                <td><?= esc($item['product_name']) ?></td>
                                <td>₹<?= number_format((float) $item['product_price'], 2) ?></td>
                                <td>
                                    <form action="<?= base_url('cart/update') ?>" method="post" class="qty-form">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($item['product_id']) ?>">
                                        <div class="input-group input-group-sm" style="width: 120px;">
                                            <button type="button" class="btn btn-outline-secondary btn-minus">−</button>
                                            <input type="number" name="quantity" class="form-control text-center qty-input" value="<?= esc($item['quantity']) ?>" min="0" readonly>
                                            <button type="button" class="btn btn-outline-secondary btn-plus">+</button>
                                        </div>
                                    </form>
                                </td>
                                <td class="fw-bold">₹<?= number_format($subtotal, 2) ?></td>
                                <td>
                                    <a href="<?= base_url('cart/remove/' . esc($item['product_id'], 'url')) ?>" class="btn btn-sm btn-danger">
                                        Remove
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Grand Total:</td>
                            <td colspan="2" class="fw-bold fs-5">₹<?= number_format($grandTotal, 2) ?></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="alert alert-info">
            Your cart is empty. <a href="<?= base_url('/') ?>">Browse products</a>.
        </div>
    <?php endif; ?>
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
