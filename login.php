<?php
declare(strict_types=1);

/**
 * NIZALIST - Login Page View
 * PHP Version: 8.3
 *
 * Menampilkan form login dengan desain modern bertema ungu-putih.
 * File ini di-include oleh authcontroller.php saat method GET.
 *
 * Variabel yang tersedia:
 *  - $page_title : Judul halaman (dari authcontroller)
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

// Ambil flash messages
$flash_success = get_flash('success');
$flash_error   = get_flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title ?? 'Login - Nizalist'); ?></title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #6f42c1 0%, #9b6dd7 50%, #f8f9fa 100%);
            padding: 2rem 1rem;
        }

        .login-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(111, 66, 193, 0.2);
            overflow: hidden;
        }

        .login-header {
            background-color: #6f42c1;
            color: #ffffff;
            padding: 2rem;
            text-align: center;
        }

        .login-header h2 {
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .login-header p {
            opacity: 0.85;
            margin-bottom: 0;
        }

        .login-body {
            padding: 2rem;
            background-color: #ffffff;
        }

        .form-control:focus {
            border-color: #6f42c1;
            box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.15);
        }

        .btn-purple {
            background-color: #6f42c1;
            color: #ffffff;
            font-weight: 600;
            border: none;
            padding: 0.7rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-purple:hover {
            background-color: #5936a2;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.25);
        }

        .form-label {
            font-weight: 500;
            color: #495057;
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-right: none;
            color: #6f42c1;
        }

        .input-group .form-control {
            border-left: none;
        }

        .alert {
            border-radius: 10px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">

                <div class="card login-card">

                    <!-- Header Ungu -->
                    <div class="login-header">
                        <i class="bi bi-layers-half fs-1 d-block mb-2"></i>
                        <h2>NIZALIST</h2>
                        <p class="small">Masuk ke akun Anda</p>
                    </div>

                    <!-- Body Form -->
                    <div class="login-body">

                        <!-- Flash Messages -->
                        <?php if ($flash_success): ?>
                            <div class="alert alert-success d-flex align-items-center" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                <span><?= esc($flash_success); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php if ($flash_error): ?>
                            <div class="alert alert-danger d-flex align-items-center" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <span><?= esc($flash_error); ?></span>
                            </div>
                        <?php endif; ?>

                        <!-- Form Login -->
                        <form method="POST" action="<?= Router::url('login'); ?>" novalidate>
                            <!-- CSRF Token -->
                            <input type="hidden" name="csrf_token" value="<?= esc(csrf_token()); ?>">

                            <!-- Field: Username / Email -->
                            <div class="mb-3">
                                <label for="identity" class="form-label">
                                    <i class="bi bi-person me-1"></i> Username atau Email
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                    <input
                                        type="text"
                                        class="form-control"
                                        id="identity"
                                        name="identity"
                                        placeholder="Masukkan username atau email"
                                        autocomplete="username"
                                        required
                                        autofocus
                                    >
                                </div>
                            </div>

                            <!-- Field: Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock me-1"></i> Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input
                                        type="password"
                                        class="form-control"
                                        id="password"
                                        name="password"
                                        placeholder="Masukkan password"
                                        autocomplete="current-password"
                                        required
                                    >
                                </div>
                            </div>

                            <!-- Tombol Login -->
                            <button type="submit" class="btn btn-purple w-100 py-2 mb-3">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                            </button>
                        </form>

                        <!-- Info Akun Default -->
                        <div class="text-center">
                            <hr class="mb-3">
                            <p class="text-muted small mb-1">Akun default untuk pengujian:</p>
                            <p class="text-muted small mb-0">
                                <code>admin</code> / <code>admin123</code>
                            </p>
                        </div>

                    </div>
                </div>

                <!-- Link Kembali -->
                <div class="text-center mt-3">
                    <a href="<?= Router::url('/'); ?>" class="text-white text-decoration-none small">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
