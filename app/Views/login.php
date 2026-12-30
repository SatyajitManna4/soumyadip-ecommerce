<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light d-flex align-items-center min-vh-100">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-8 col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <h4 class="card-title text-center fw-bold mb-4">Login</h4>

                        
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= esc(session()->getFlashdata('error')) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= esc(session()->getFlashdata('success')) ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                        <form action="<?= base_url('login/authenticate') ?>" method="post" novalidate>
                            <?= csrf_field() ?>

                            
                            <div class="mb-3">
                                <label for="user_email" class="form-label">Email address</label>
                                <input type="email" id="user_email" name="user_email"
                                    class="form-control <?= isset($errors['user_email']) ? 'is-invalid' : '' ?>"
                                    placeholder="name@example.com" value="<?= old('user_email') ?>" required autofocus>
                                <?php if (isset($errors['user_email'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['user_email']) ?></div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="mb-4">
                                <label for="user_password" class="form-label">Password</label>
                                <input type="password" id="user_password" name="user_password"
                                    class="form-control <?= isset($errors['user_password']) ? 'is-invalid' : '' ?>"
                                    placeholder="Enter your password" required>
                                <?php if (isset($errors['user_password'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['user_password']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="<?= base_url('/') ?>"
                                    class="btn btn-outline-secondary btn-lg fs-6 w-50">Back</a>
                                <button type="submit" class="btn btn-primary btn-lg fs-6 w-50">Login</button>
                            </div>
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
