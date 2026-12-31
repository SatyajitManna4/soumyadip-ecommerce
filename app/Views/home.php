<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyShop - Products</title>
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
            letter-spacing: -0.02em;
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
        
        .btn-wishlist-float {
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
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.08);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
            text-decoration: none;
        }
        .btn-wishlist-float:hover {
            transform: scale(1.12);
            background: #ffffff;
            box-shadow: 0 6px 16px rgba(244, 63, 94, 0.2);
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
            transition: background-color 0.2s ease, transform 0.15s ease;
        }
        .btn-add-initial:hover {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            color: #ffffff;
        }
        
        .qty-control-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #ecfdf5;
            
            border-radius: 11px;
            padding: 4px;
            height: 42px;
        }
        .qty-btn {
            width: 36px;
            height: 32px;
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
        .qty-value {
            font-weight: 700;
            font-size: 1rem;
            color: #064e3b;
            min-width: 36px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
        $cartCount = 0;
        $wishlistCount = 0;
        $wishlistedIds = [];
        $cartQuantities = [];

        if (session()->get('isLoggedIn')) {
            $userId = (int) session()->get('user_id');
            $cartModel = new \App\Models\CartItemModel();
            $userCartItems = $cartModel->where('user_id', $userId)->findAll();

            foreach ($userCartItems as $item) {
                $pid = is_array($item) ? (int) $item['product_id'] : (int) $item->product_id;
                $q   = is_array($item) ? (int) $item['quantity'] : (int) $item->quantity;
                $cartQuantities[$pid] = $q;
                $cartCount += $q;
            }

            $wishlistModel = new \App\Models\WishlistModel();
            $wishlistedIds = $wishlistModel->getWishlistedProductIds($userId);
            $wishlistCount = count($wishlistedIds);
        } else {
            $cart = session()->get('cart') ?? [];
            foreach ($cart as $pid => $item) {
                $q = (int) ($item['quantity'] ?? 1);
                $cartQuantities[(int) $pid] = $q;
                $cartCount += $q;
            }
        }
    ?>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
                <span class="brand-icon-box">
                    <i class="bi bi-bag-heart-fill fs-6"></i>
                </span>
                <span>MyShop</span>
            </a>

            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <?php if (session()->get('isLoggedIn')): ?>
                    <a href="<?= base_url('wishlist') ?>" class="btn btn-outline-light btn-sm position-relative px-3 py-2 rounded-3">
                        <i class="bi bi-heart-fill text-danger me-1"></i>
                        <span class="d-none d-md-inline">Wishlist</span>
                        <?php if ($wishlistCount > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                <?= esc($wishlistCount) ?>
                                <span class="visually-hidden">items in wishlist</span>
                            </span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>

                <a href="<?= base_url('cart') ?>" class="btn btn-outline-light btn-sm position-relative px-3 py-2 rounded-3">
                    <i class="bi bi-cart3 text-info me-1"></i>
                    <span class="d-none d-md-inline">Cart</span>
                    <span id="navbarCartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark fw-bold <?= $cartCount > 0 ? '' : 'd-none' ?>">
                        <?= esc($cartCount) ?>
                        <span class="visually-hidden">items in cart</span>
                    </span>
                </a>

                <?php if (session()->get('isLoggedIn')): ?>
                    <span class="text-light small d-none d-lg-inline-flex align-items-center gap-1 bg-white bg-opacity-10 px-3 py-1 rounded-pill">
                        <i class="bi bi-person-circle text-info"></i> Hi, <strong><?= esc(session()->get('user_name')) ?></strong>
                    </span>
                    <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm px-3 py-2 rounded-3">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout

                </a>
                           <?php else: ?>
                    <a href="<?= base_url('login') ?>" class="btn btn-brand btn-sm px-3 py-2 rounded-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                    <a href="<?= base_url('register') ?>" class="btn btn-outline-info btn-sm px-3 py-2 rounded-3">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container px-4 px-md-5">
        <div class="products-wrapper">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                    <div><?= esc(session()->getFlashdata('success')) ?></div>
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
                        <?php
                            $pid = (int) $product['product_id'];
                            $isWishlisted = in_array($pid, $wishlistedIds);
                            $currentQty = $cartQuantities[$pid] ?? 0;
                        ?>
                        <div class="col">
                            <div class="card h-100 product-card shadow-sm">
                                <div class="product-img-wrapper">
                                    <a href="<?= base_url('wishlist/toggle/' . esc($pid, 'url')) ?>" class="btn-wishlist-float" title="<?= $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' ?>">
                                        <?php if ($isWishlisted): ?>
                                            <i class="bi bi-heart-fill text-danger fs-5"></i>
                                        <?php else: ?>
                                            <i class="bi bi-heart text-secondary fs-5"></i>
                                        <?php endif; ?>
                                    </a>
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

                                        <div class="cart-action-wrapper" data-product-id="<?= esc($pid) ?>">
                                            
                                            <button type="button" class="btn btn-dark w-100 py-2 rounded-3 fw-medium btn-add-initial <?= $currentQty > 0 ? 'd-none' : '' ?>">
                                                <i class="bi bi-cart-plus me-1"></i> Add to Cart
                                            </button>

                                            
                                            <div class="qty-control-box <?= $currentQty > 0 ? '' : 'd-none' ?>">
                                                <button type="button" class="qty-btn btn-qty-minus" aria-label="Decrease quantity">
                                                    <i class="bi bi-dash-lg"></i>
                                                </button>
                                                <span class="qty-value"><?= $currentQty > 0 ? esc($currentQty) : 1 ?></span>
                                                <button type="button" class="qty-btn btn-qty-plus" aria-label="Increase quantity">
                                                    <i class="bi bi-plus-lg"></i>
                                                </button>
                                            </div>
                                        </div>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
     integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const csrfName = '<?= csrf_token() ?>';
            let csrfHash = '<?= csrf_hash() ?>';
            const cartBadge = document.getElementById('navbarCartBadge');

            function updateNavbarBadge(delta) {
                if (!cartBadge) return;
                let currentTotal = parseInt(cartBadge.textContent.trim(), 10) || 0;
                currentTotal = Math.max(0, currentTotal + delta);

                if (currentTotal > 0) {
                    cartBadge.innerHTML = `${currentTotal} <span class="visually-hidden">items in cart</span>`;
                    cartBadge.classList.remove('d-none');
                } else {
                    cartBadge.textContent = '0';
                    cartBadge.classList.add('d-none');
                }
            }

            async function syncCartWithServer(url, productId, quantity) {
                const formData = new FormData();
                formData.append('product_id', productId);
                formData.append('quantity', quantity);
                formData.append(csrfName, csrfHash);

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    const newCsrf = response.headers.get('X-CSRF-TOKEN');
                    if (newCsrf) csrfHash = newCsrf;
                } catch (err) {
                    console.error('Cart sync failed:', err);
                }
            }

            document.querySelectorAll('.cart-action-wrapper').forEach(wrapper => {
                const productId = wrapper.dataset.productId;
                const addBtn = wrapper.querySelector('.btn-add-initial');
                const qtyBox = wrapper.querySelector('.qty-control-box');
                const minusBtn = wrapper.querySelector('.btn-qty-minus');
                const plusBtn = wrapper.querySelector('.btn-qty-plus');
                const qtyDisplay = wrapper.querySelector('.qty-value');

                
                addBtn.addEventListener('click', () => {
                    addBtn.classList.add('d-none');
                    qtyBox.classList.remove('d-none');
                    qtyDisplay.textContent = '1';
                    updateNavbarBadge(1);
                    syncCartWithServer('', productId, 1);
                });
                
                plusBtn.addEventListener('click', () => {
                let qty = parseInt(qtyDisplay.textContent, 10) || 1;
                qty += 1;
                qtyDisplay.textContent = qty;
                updateNavbarBadge(1);
                syncCartWithServer('', productId, qty);
                });
                
                minusBtn.addEventListener('click', () => {
                let qty = parseInt(qtyDisplay.textContent, 10) || 1;
                qty -= 1;
                updateNavbarBadge(-1);
                if (qty <= 0) {
                qtyBox.classList.add('d-none');
                addBtn.classList.remove('d-none');
                qtyDisplay.textContent = '1';
                syncCartWithServer('', productId, 0);
                } else {
                qtyDisplay.textContent = qty;
                syncCartWithServer('', productId, qty);
                }
                });
                });
                });
    </script>

 </body>
</html>
