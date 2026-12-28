<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light">


    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">My Shop</a>
            <div class="d-flex align-items-center gap-3">

                <a href="#" class="btn btn-outline-light btn-sm position-relative">
                    View Cart
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        2
                    </span>
                </a>
                <span class="text-white small">Welcome, <strong>John Doe</strong></span>
                <a href="#" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>


    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Available Products</h2>
            <span class="text-muted">10 items available</span>
        </div>


        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Product added to cart successfully!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>


        <div class="row row-cols-1 row-cols-md-3 g-4">

            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">Wireless Mouse</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹599.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="1">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">Mechanical Keyboard</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹2,499.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="2">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">USB-C Hub Adapter</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹1,199.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="3">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">Bluetooth Headphones</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹1,899.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="4">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">Laptop Stand</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹799.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="5">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">1080p HD Webcam</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹1,549.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="6">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">Portable SSD 500GB</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹4,299.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="7">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">Desk Lamp with USB</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹949.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="8">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">Extended Mouse Pad</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹399.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="9">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title fw-semibold">20000mAh Power Bank</h5>
                        <p class="fs-5 fw-bold text-primary mt-auto mb-3">₹1,699.00</p>
                        <form action="#" method="post">
                            <input type="hidden" name="product_id" value="10">
                            <button type="submit" class="btn btn-success w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>