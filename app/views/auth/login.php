<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title; ?> - PT Budi Indah Inti Perkasa</title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <style>
        body {
            background-color: #f4f6f9;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
        }

        .login-box {
            width: 100%;
            max-width: 420px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 25px;
        }

        .login-logo .icon-box {
            width: 50px;
            height: 50px;
            background-color: #0d6efd;
            color: #ffffff;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 12px;
        }

        .login-logo h3 {
            font-weight: 700;
            color: #212529;
            font-size: 1.35rem;
            margin-bottom: 2px;
        }

        .login-logo p {
            color: #6c757d;
            font-size: 0.85rem;
            margin: 0;
        }

        .card-login {
            background: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            padding: 30px;
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #495057;
        }

        .form-control {
            border-radius: 4px;
            padding: 10px 12px;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-color: #ced4da;
            color: #6c757d;
        }

        .btn-login {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: #ffffff;
            font-weight: 600;
            padding: 10px;
            border-radius: 4px;
            font-size: 0.95rem;
            width: 100%;
            transition: all 0.2s ease;
        }

        .btn-login:hover {
            background-color: #0b5ed7;
            border-color: #0a58ca;
            color: #ffffff;
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
            color: #6c757d;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <!-- Logo & Judul Sistem -->
        <div class="login-logo text-center">
            <img src="<?= BASEURL; ?>/img/logo_biip.png" alt="Logo PT BIIP" style="max-height: 75px; max-width: 90%; margin-bottom: 12px; object-fit: contain;">
            <p class="text-muted fw-semibold">Sistem Informasi Inventaris Sarana & Prasarana CSR</p>
        </div>

        <!-- Card Form Login -->
        <div class="card-login">
            <h5 class="fw-bold text-dark mb-1">Masuk ke Sistem</h5>
            <p class="text-muted small mb-4">Silakan masukkan username dan password Anda</p>

            <form action="<?= BASEURL; ?>/auth/login" method="POST" autocomplete="off" class="needs-validation" novalidate>
                <input type="hidden" name="csrf_token" value="<?= Helper::csrfToken(); ?>">
                
                <!-- Username -->
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan username" required autofocus>
                    </div>
                    <div class="invalid-feedback text-start" style="font-size: 0.75rem;">
                        Username tidak boleh kosong.
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                            <i class="fa-solid fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback text-start" style="font-size: 0.75rem;">
                        Password tidak boleh kosong.
                    </div>
                </div>

                <!-- Tombol Submit -->
                <button type="submit" class="btn btn-login" id="btnSubmit">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Masuk
                </button>
            </form>
        </div>

        <!-- Footer Hak Cipta -->
        <div class="login-footer">
            &copy; <?= date('Y'); ?> PT Budi Indah Inti Perkasa.<br>Semua Hak Cipta Dilindungi.
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    } else {
                        const btn = document.getElementById('btnSubmit');
                        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Memproses...';
                        btn.disabled = true;
                    }
                    form.classList.add('was-validated')
                }, false)
            })

            // Password Toggle Action
            const togglePassword = document.querySelector('#togglePassword');
            const password = document.querySelector('#password');
            const eyeIcon = document.querySelector('#eyeIcon');

            if (togglePassword && password && eyeIcon) {
                togglePassword.addEventListener('click', function () {
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    
                    if (type === 'text') {
                        eyeIcon.classList.remove('fa-eye');
                        eyeIcon.classList.add('fa-eye-slash');
                    } else {
                        eyeIcon.classList.remove('fa-eye-slash');
                        eyeIcon.classList.add('fa-eye');
                    }
                });
            }
        })();
    </script>
    
    <?php
    $flash = Helper::flash();
    if ($flash):
    ?>
    <script>
        Swal.fire({
            icon: '<?= ($flash['type'] === 'danger' || $flash['type'] === 'error') ? 'error' : (($flash['type'] === 'warning') ? 'warning' : 'success'); ?>',
            title: '<?= ($flash['type'] === 'danger' || $flash['type'] === 'error') ? 'Gagal' : 'Pemberitahuan'; ?>',
            text: '<?= addslashes($flash['message']); ?>',
            confirmButtonColor: '#0d6efd'
        });
    </script>
    <?php endif; ?>
</body>
</html>
