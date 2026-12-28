<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Shopping Cart</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://jsdelivr.net" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="home.html">My Shop</a>

            <div class="d-flex align-items-center gap-3">
                <a href="home.html" class="btn btn-outline-light btn-sm">Continue Shopping</a>
                <span class="text-white small">Welcome, <strong>Rahul Sharma</strong></span>
                <a href="login.html" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">

        <!-- Alert Banner -->
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Item added to session cart!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>

        <!-- SECTION 1: Session Cart (Temporary before saving to DB) -->
        <div class="card shadow-sm border-0 mb-5">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h4 class="fw-bold mb-0">Current Session Cart <span class="badge bg-warning text-dark fs-6 ms-2">Not
                        Saved Yet</span></h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th style="width: 190px;">Quantity</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td class="fw-semibold">Wireless Bluetooth Headphones</td>
                                <td>₹2,499.00</td>
                                <td>
                                    <form action="#" method="post" class="d-flex">
                                        <input type="number" name="quantity" value="1" min="1"
                                            class="form-control form-control-sm me-2">
                                        <button type="submit" class="btn btn-sm btn-secondary">Update</button>
                                    </form>
                                </td>
                                <td class="fw-semibold">₹2,499.00</td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-danger">Remove</a>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td class="fw-semibold">Mechanical Gaming Keyboard</td>
                                <td>₹3,200.00</td>
                                <td>
                                    <form action="#" method="post" class="d-flex">
                                        <input type="number" name="quantity" value="2" min="1"
                                            class="form-control form-control-sm me-2">
                                        <button type="submit" class="btn btn-sm btn-secondary">Update</button>
                                    </form>
                                </td>
                                <td class="fw-semibold">₹6,400.00</td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-danger">Remove</a>
                                </td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end fs-5">Session Total:</th>
                                <th colspan="2" class="fs-5 text-primary">₹8,899.00</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3 text-end">
                <form action="#" method="post">
                    <button type="submit" class="btn btn-primary px-4">Save Cart to Database</button>
                </form>
            </div>
        </div>

        <!-- SECTION 2: Saved Database Items -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h4 class="fw-bold mb-0">Saved Items in Database <span class="badge bg-success fs-6 ms-2">Saved</span>
                </h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th>#</th>
                                <th>Product Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td class="fw-semibold">USB-C Fast Charging Cable</td>
                                <td>₹499.00</td>
                                <td>2</td>
                                <td class="fw-semibold">₹998.00</td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td class="fw-semibold">Ergonomic Wireless Mouse</td>
                                <td>₹1,150.00</td>
                                <td>1</td>
                                <td class="fw-semibold">₹1,150.00</td>
                            </tr>
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="4" class="text-end">Database Total:</th>
                                <th>₹2,148.00</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://jsdelivr.net"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>