<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - My Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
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

        .products-wrapper {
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

        
        .product-card {
            border: 1px solid rgba(5, 150, 105, 0.14);
            border-radius: 18px;
            background: #ffffff;
            overflow: hidden;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
        }

        .product-card:hover {
            transform: translateY(-6px);
            border-color: rgba(5, 150, 105, 0.45);
            box-shadow: 0 16px 32px rgba(5, 150, 105, 0.12) !important;
        }

        .product-img-wrapper {
            height: 225px;
            padding: 18px;
            background: radial-gradient(circle at center, #ffffff 40%, #ecfdf5 100%);
            border-bottom: 1px solid #d1fae5;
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
            transform: scale(1.07);
        }

        
        .btn-remove-float {
            position: absolute;
            top: 12px;
            right: 12px;
            z-index: 2;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(0, 0, 0, 0.06);
            color: var(--brand-accent);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
            text-decoration: none;
        }

        .btn-remove-float:hover {
            transform: scale(1.12);
            background-color: var(--brand-accent);
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(244, 63, 94, 0.25);
        }

        .no-image-placeholder {
            width: 100%;
            height: 100%;
            background-color: #f9fafb;
            border: 1px dashed #d1d5db;
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .product-desc {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: 2.6em;
        }

        .price-tag {
            font-size: 1.3rem;
            font-weight: 800;
            color: var(--brand-primary);
            letter-spacing: -0.02em;
        }

        
        .btn-brand {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border: none;
            color: #ffffff;
            border-radius: 11px;
            font-weight: 600;
            padding: 0.65rem 1rem;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease, filter 0.2s ease;
        }

        .btn-brand:hover {
            color: #ffffff;
            filter: brightness(1.06);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        }

        .btn-add-initial {
            background-color: #111827;
            border-color: #111827;
            color: #ffffff;
            border-radius: 11px;
            font-weight: 600;
            padding: 0.65rem 1rem;
            transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.15s ease;
        }

        .btn-add-initial:hover {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }

        .count-badge {
            background-color: #ecfdf5;
            color: #064e3b;
            border: 1px solid #a7f3d0;
            font-weight: 600;
        }

        .empty-state-card {
            border: 1px solid rgba(5, 150, 105, 0.14);
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 10px 25px rgba(5, 150, 105, 0.06);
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
}
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= base_url('/') ?>">MyShop</a>
        <div class="d-flex align-items-center gap-3">
            <a href="<?= base_url('/') ?>" class="btn btn-outline-light btn-sm px-3 py-2 rounded-3">
                Shop
            </a>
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
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container px-4 px-md-5">
    <div class="products-wrapper">

        <?php session()->getFlashdata('error') ?>                                        
        <?php session()->getFlashdata('success') ?>

        <div class="d-flex justify-content-between align-items-end mb-4 pb-2 border-bottom">
            <div>
                <h2 class="fw-bold mb-1">My Wishlist</h2>
                <p class="text-muted small mb-0">Products you saved for later</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <?php if (!empty($wishlistItems)): ?>
                    <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm">
                        <?= count($wishlistItems) ?> <?= count($wishlistItems) === 1 ? 'Item' : 'Items' ?>
                    </span>
                <?php endif; ?>
                <a href="<?= base_url('/') ?>" class="btn btn-outline-secondary btn-sm rounded-3">
                    &larr; Continue Shopping
                </a>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php if (!empty($wishlistItems)): ?>
                <?php foreach ($wishlistItems as $item): ?>
                    <div class="col">
                        <div class="card h-100 product-card shadow-sm">
                            <div class="product-img-wrapper">
                                <a href="<?= base_url('wishlist/toggle/' . esc($item['product_id'], 'url')) ?>" 
                                   class="btn-remove-float" 
                                   title="Remove from Wishlist">
                                    <i class="bi bi-trash text-danger"></i>
                                </a>

                                <?php if (!empty($item['product_image'])): ?>
                                    <img src="<?= esc($item['product_image']) ?>" 
                                         alt="<?= esc($item['product_name']) ?>" 
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="no-image-placeholder">
                                        No Image Available
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title fw-semibold text-dark mb-2">
                                    <?= esc($item['product_name']) ?>
                                </h5>
                                <p class="card-text small text-muted product-desc mb-3">
                                    <?= !empty($item['product_description']) ? esc($item['product_description']) : 'Quality product available now.' ?>
                                </p>
                                
                                <div class="mt-auto pt-3 border-top">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-muted small">Price</span>
                                        <span class="price-tag">₹<?= number_format((float) $item['product_price'], 2) ?></span>
                                    </div>

                                    <form action="<?= base_url('cart/add') ?>" method="post">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="product_id" value="<?= esc($item['product_id']) ?>">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-dark w-100 py-2 rounded-3 fw-medium">
                                            <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php else: ?>
                    <div class="col-12">
                        <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                            <div class="mb-3">
                                <i class="bi bi-heart text-muted" style="font-size: 2.5rem;"></i>
                            </div>
                            <h5 class="fw-semibold text-dark mb-1">Your wishlist is empty</h5>
                            <p class="text-muted small mb-4">Tap the heart icon on any product to save it here.</p>
                            <div>
                                <a href="<?= base_url('/') ?>" class="btn btn-primary px-4 py-2 rounded-3"> Explore Products </a>
                            </div>
                        </div>

                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

        <?php if(session()->getFlashdata('success')) : ?>
            Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '<?= esc(session()->getFlashdata('success'), 'js') ?>',
            timer: 2500,
            showConfirmButton: false
        });

        <?php endif;?>

        <?php if (session()->getFlashdata('error')): ?>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: '<?= esc(session()->getFlashdata('error'), 'js') ?>'
        });
    <?php endif; ?>
    </script>
</body>
</html>
