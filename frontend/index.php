<?php
declare(strict_types=1);

/**
 * NIZALIST - Home Page View
 * PHP Version: 8.3
 * 
 * Halaman utama aplikasi yang menampilkan status konfigurasi koneksi database
 * dan navigasi uji coba rute menggunakan tombol modern.
 * Menampilkan tombol Login atau Dashboard tergantung status session.
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

$page_title = "Beranda - Nizalist";

// Muat template layout pembuka (Header dan Navbar)
include 'frontend/layouts/app.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">
            
            <!-- Hero Section -->
            <div class="text-center mb-5">
                <span class="badge bg-purple bg-opacity-10 text-purple px-3 py-2 rounded-pill mb-3 fw-bold">
                    <i class="bi bi-patch-check-fill me-1"></i> PHP Native 8.3 Project
                </span>
                <h1 class="display-5 fw-bold text-dark mb-3">Selamat Datang di <span class="text-purple"><?= esc(APP_NAME); ?></span></h1>
                <p class="lead text-muted">
                    Sistem dasar PHP Native modern dengan arsitektur Front Controller, routing tanpa ekstensi, standar keamanan tinggi, dan sistem autentikasi lengkap.
                </p>

                <?php if (is_logged_in()): ?>
                    <div class="mt-4">
                        <a href="<?= Router::url('dashboard'); ?>" class="btn btn-purple btn-lg me-2">
                            <i class="bi bi-speedometer2 me-2"></i> Buka Dashboard
                        </a>
                        <?php if (auth_user('role') === 'admin'): ?>
                            <a href="<?= Router::url('admin'); ?>" class="btn btn-outline-purple btn-lg">
                                <i class="bi bi-gear me-2"></i> Admin Panel
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="mt-4">
                        <a href="<?= Router::url('login'); ?>" class="btn btn-purple btn-lg me-2">
                            <i class="bi bi-box-arrow-in-right me-2"></i> Login
                        </a>
                        <a href="<?= Router::url('about'); ?>" class="btn btn-outline-purple btn-lg">
                            <i class="bi bi-info-circle me-2"></i> Tentang
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Database Configuration Status (Modern Card) -->
            <div class="card card-modern p-4 mb-5 border-start border-4 <?= $db_connection_status ? 'border-success' : 'border-danger'; ?>">
                <div class="card-body p-2">
                    <div class="d-flex align-items-center gap-4">
                        <div class="flex-shrink-0">
                            <?php if ($db_connection_status): ?>
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                    <i class="bi bi-database-fill-check fs-1"></i>
                                </div>
                            <?php else: ?>
                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 70px; height: 70px;">
                                    <i class="bi bi-database-fill-exclamation fs-1"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="flex-grow-1">
                            <h4 class="fw-bold mb-1 <?= $db_connection_status ? 'text-success' : 'text-danger'; ?>">
                                <?= $db_connection_status ? 'Koneksi Database Berhasil!' : 'Koneksi Database Gagal!'; ?>
                            </h4>
                            <p class="text-muted mb-0">
                                <?php if ($db_connection_status): ?>
                                    Konfigurasi database <strong><?= esc(DB_NAME); ?></strong> pada host <strong><?= esc(DB_HOST); ?></strong> berhasil terhubung secara aman menggunakan driver <strong>MySQLi Object-Oriented</strong>.
                                <?php else: ?>
                                    Gagal terhubung ke database. Sistem mendeteksi error berikut:<br>
                                    <code class="bg-light p-1 rounded text-danger small"><?= esc($db_connection_error); ?></code>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Feature Cards Section -->
            <div class="card card-modern p-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3 text-dark">
                        <i class="bi bi-stars text-purple me-2"></i> Fitur Aplikasi
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center bg-light h-100">
                                <i class="bi bi-shield-lock text-purple fs-2 mb-2"></i>
                                <h6 class="fw-semibold">Autentikasi Aman</h6>
                                <p class="text-muted small mb-0">
                                    Login dengan bcrypt, CSRF protection, dan session management yang ketat.
                                </p>
                            </div>
                        </div>
                        
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center bg-light h-100">
                                <i class="bi bi-bezier2 text-purple fs-2 mb-2"></i>
                                <h6 class="fw-semibold">Custom Router</h6>
                                <p class="text-muted small mb-0">
                                    Sistem routing Laravel-style tanpa framework, URL bersih tanpa .php.
                                </p>
                            </div>
                        </div>
                        
                        <div class="col-sm-4">
                            <div class="border rounded p-3 text-center bg-light h-100">
                                <i class="bi bi-palette text-purple fs-2 mb-2"></i>
                                <h6 class="fw-semibold">UI Modern</h6>
                                <p class="text-muted small mb-0">
                                    Desain responsif Bootstrap 5 dengan tema ungu-putih dan font Poppins.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
// Muat template layout penutup (Footer dan scripts)
include 'frontend/layouts/footer.php';
?>
