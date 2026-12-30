<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            padding-top: 85px;
            padding-bottom: 60px;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background-color: #f4f6f9;
            color: #1e293b;
        }
        .products-wrapper {
            max-width: 1080px;
            margin: 0 auto;
        }
        .navbar {
            background-color: #111827 !important;
        }
        .product-card {
            border: 1px solid rgba(0, 0, 0, 0.06);
            border-radius: 16px;
            background: #ffffff;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 28px rgba(15, 23, 42, 0.09) !important;
        }
        .product-img-wrapper {
            height: 220px;
            padding: 16px;
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }
        .product-img-wrapper img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            transition: transform 0.4s ease;
        }
        .product-card:hover .product-img-wrapper img {
            transform: scale(1.06);
        }
        .no-image-placeholder {
            width: 100%;
            height: 100%;
            background-color: #f8fafc;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 500;
            letter-spacing: 0.02em;
        }
        .product-desc {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.6em;
        }
        .price-tag {
            font-size: 1.25rem;
            font-weight: 700;
            color: #0f172a;
        }
        .btn-add-cart {
            border-radius: 10px;
            font-weight: 500;
            padding: 0.6rem 1rem;
            transition: transform 0.2s ease;
        }
        .btn-add-cart:hover {
            transform: scale(1.01);
        }
    </style>
</head>
<body>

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

<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">MyShop</a>
        <div class="d-flex align-items-center gap-3">
            <a href="<?= base_url('cart') ?>" class="btn btn-outline-light btn-sm position-relative px-3 py-2 rounded-3">
                Cart
                <?php if ($cartCount > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        <?= esc($cartCount) ?>
                        <span class="visually-hidden">items in cart</span>
                    </span>
                <?php endif; ?>
            </a>

            <?php if (session()->get('isLoggedIn')): ?>
                <span class="text-light small d-none d-sm-inline">
                    Hi, <strong><?= esc(session()->get('user_name')) ?></strong>
                </span>
                <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm px-3 py-2 rounded-3">Logout</a>
            <?php else: ?>
                <a href="<?= base_url('login') ?>" class="btn btn-primary btn-sm px-3 py-2 rounded-3">Login</a>
                <a href="<?= base_url('register') ?>" class="btn btn-outline-info btn-sm px-3 py-2 rounded-3">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container px-4 px-md-5">
    <div class="products-wrapper">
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

        <div class="d-flex justify-content-between align-items-end mb-4 pb-2 border-bottom">
            <div>
                <h2 class="fw-bold mb-1">Featured Products</h2>
                <p class="text-muted small mb-0">Explore our latest collection curated for you</p>
            </div>
            <?php if (!empty($products)): ?>
                <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
                    <?= count($products) ?> <?= count($products) === 1 ? 'Item' : 'Items' ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class="col">
                        <div class="card h-100 product-card shadow-sm">
                            <div class="product-img-wrapper">
                                <?php if (!empty($product['product_image'])): ?>
                                    <img src="<?= esc($product['product_image']) ?>" alt="<?= esc($product['product_name']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="no-image-placeholder">
                                        No Image Available
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title fw-semibold text-dark mb-2">
                                    <?= esc($product['product_name']) ?>
                                </h5>
                                <p class="card-text small text-muted product-desc mb-3">
                                    <?= !empty($product['product_description']) ? esc($product['product_description']) : 'Quality product available now.' ?>
                                </p>
                                <div class="mt-auto pt-3 border-top">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-muted small">Price</span>
                                        <span class="price-tag">₹<?= number_format((float) $product['product_price'], 2) ?></span>
                                    </div>
                                    <form action="<?= base_url('cart/add') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($product['product_id']) ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary w-100 btn-add-cart">Add to Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                        <h5 class="fw-semibold text-dark mb-1">No products available</h5>
                        <p class="text-muted small mb-0">Check back later for new arrivals in our store.</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
