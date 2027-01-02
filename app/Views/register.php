<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="card-title text-center mb-4">Create Account</h4>

                        
                        <?php session()->getFlashdata('error') ?>                                        
                        <?php session()->getFlashdata('success') ?>

                        <?php $errors = session()->getFlashdata('errors') ?? []; ?>

                        <form id="registerForm" action="<?= base_url('register') ?>" method="post" novalidate>
                            <?= csrf_field() ?>

                        
                            <div class="mb-3">
                                <label for="user_name" class="form-label">Full Name</label>
                                <input type="text" id="user_name" name="user_name" value="<?= old('user_name') ?>"
                                    class="form-control <?= isset($errors['user_name']) ? 'is-invalid' : '' ?>"
                                    required>
                                <?php if (isset($errors['user_name'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['user_name']) ?></div>
                                <?php endif; ?>
                            </div>


                            <div class="mb-3">
                                <label for="user_email" class="form-label">Email Address</label>
                                <input type="email" id="user_email" name="user_email" value="<?= old('user_email') ?>"
                                    class="form-control <?= isset($errors['user_email']) ? 'is-invalid' : '' ?>"
                                    required>
                                <?php if (isset($errors['user_email'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['user_email']) ?></div>
                                <?php endif; ?>
                            </div>


                            <div class="mb-3">
                                <label for="user_password" class="form-label">Password</label>
                                <input type="password" id="user_password" name="user_password"
                                    class="form-control <?= isset($errors['user_password']) ? 'is-invalid' : '' ?>"
                                    required>
                                <?php if (isset($errors['user_password'])): ?>
                                    <div class="invalid-feedback"><?= esc($errors['user_password']) ?></div>
                                <?php endif; ?>
                            </div>

 
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password"
                                    class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                    required>
                                <div class="invalid-feedback">
                                    <?= isset($errors['confirm_password']) ? esc($errors['confirm_password']) : 'Passwords do not match.' ?>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Register</button>
                        </form>

                        <div class="text-center mt-3">
                            <small>Already have an account? <a href="<?= base_url('login') ?>">Login
                                    here</a></small><br>
                            <small><a href="<?= base_url('/') ?>">Back to Store</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('registerForm');
        const password = document.getElementById('user_password');
        const confirmPassword = document.getElementById('confirm_password');

        function validatePasswords() {
            if (confirmPassword.value === '') {
                confirmPassword.classList.remove('is-invalid', 'is-valid');
                return;
            }

            if (password.value !== confirmPassword.value) {
                confirmPassword.classList.add('is-invalid');
                confirmPassword.classList.remove('is-valid');
            } else {
                confirmPassword.classList.remove('is-invalid');
                confirmPassword.classList.add('is-valid');
            }
        }

        password.addEventListener('input', validatePasswords);
        confirmPassword.addEventListener('input', validatePasswords);

        form.addEventListener('submit', function (event) {
            if (password.value !== confirmPassword.value) {
                event.preventDefault();
                event.stopPropagation();
                confirmPassword.classList.add('is-invalid');
            }
        });
    </script>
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