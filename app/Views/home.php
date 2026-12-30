<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Store - Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body { padding-top: 75px; }
    </style>
</head>
<body class="bg-light">

    <?php
    $cartCount = 0;

    if (session()->get('isLoggedIn')) {
        $cartModel = new \App\Models\CartItemModel();
        $result = $cartModel->selectSum('quantity')
                            ->where('user_id', (int) session()->get('user_id'))
                            ->first();

        $qty = is_array($result) ? ($result['quantity'] ?? 0) : ($result->quantity ?? 0);
        $cartCount = (int) $qty;
    } else {
        $cart = session()->get('cart') ?? [];
        foreach ($cart as $item) {
            $cartCount += (int) ($item['quantity'] ?? 1);
        }
    }
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4 fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/') ?>">MyShop</a>
            <div class="d-flex align-items-center gap-2">
                
                <!-- Cart Button with Dynamic Badge -->
                <a href="<?= base_url('cart') ?>" class="btn btn-outline-light btn-sm position-relative me-2">
                    Cart
                    <?php if ($cartCount > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            <?= esc($cartCount) ?>
                            <span class="visually-hidden">items in cart</span>
                        </span>
                    <?php endif; ?>
                </a>

                <?php if (session()->get('isLoggedIn')): ?>
                    <span class="text-white small mx-2">Hi, <?= esc(session()->get('user_name')) ?></span>
                    <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm">Logout</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm">Login</a>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline-info btn-sm">Register</a>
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

        <h3 class="mb-4">Products</h3>
        <div class="row g-4">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card h-100 shadow-sm">
                            <?php if (!empty($product['product_image'])): ?>
                                <img src="<?= esc($product['product_image']) ?>" class="card-img-top object-fit-cover" alt="<?= esc($product['product_name']) ?>" style="height: 180px;">
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title"><?= esc($product['product_name']) ?></h5>
                                <?php if (!empty($product['product_description'])): ?>
                                    <p class="card-text small text-secondary mb-2">
                                        <?= esc($product['product_description']) ?>
                                    </p>
                                <?php endif; ?>
                                <p class="card-text text-dark fw-bold mb-3">
                                    ₹<?= number_format((float) $product['product_price'], 2) ?>
                                </p>
                                <form action="<?= base_url('cart/add') ?>" method="post" class="mt-auto">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= esc($product['product_id']) ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary w-100">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="alert alert-info">No products found in the database.</div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
