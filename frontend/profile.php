<?php
declare(strict_types=1);

/**
 * NIZALIST - User Profile Page
 * PHP Version: 8.3
 *
 * Menampilkan informasi profil user yang sedang login.
 * Data diambil dari session yang dibuat saat login berhasil.
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

// Proteksi: user harus sudah login
require_login();

$page_title = "Profil Pengguna - Nizalist";

// Ambil data user dari session
$user_name     = auth_user('full_name', auth_user('username', 'Pengguna'));
$user_username = auth_user('username', '-');
$user_email    = auth_user('email', '-');
$user_role     = ucfirst(auth_user('role', 'user'));
$user_initials = mb_substr($user_name, 0, 1);

// Muat template layout pembuka
include 'frontend/layouts/app.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Profil Pengguna</h2>
                    <p class="text-muted mb-0">Kelola informasi akun dan pengaturan keamanan Anda.</p>
                </div>
                <a href="<?= Router::url('dashboard'); ?>" class="btn btn-outline-purple btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Profile Info Card -->
            <div class="card card-modern p-4 mb-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <!-- Avatar dengan Initial -->
                        <div class="bg-purple text-white rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-2 shadow-sm mb-3" style="width: 100px; height: 100px;">
                            <?= esc($user_initials); ?>
                        </div>
                        <h4 class="fw-bold text-dark mb-1"><?= esc($user_name); ?></h4>
                        <p class="text-muted small"><?= esc($user_email); ?></p>
                        <span class="badge bg-purple px-3 py-2 rounded-pill"><?= esc($user_role); ?></span>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="fw-bold text-dark mb-3">Detail Informasi</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Username</label>
                            <input type="text" class="form-control" value="<?= esc($user_username); ?>" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" value="<?= esc($user_name); ?>" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Alamat Email</label>
                            <input type="email" class="form-control" value="<?= esc($user_email); ?>" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Grup Hak Akses</label>
                            <input type="text" class="form-control" value="<?= esc($user_role); ?>" readonly>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small mb-0">
                                <i class="bi bi-clock me-1"></i> Login sejak: 
                                <?= isset($_SESSION['login_time']) ? date('d M Y, H:i', $_SESSION['login_time']) : '-'; ?>
                            </p>
                        </div>
                        <a href="<?= Router::url('logout'); ?>" class="btn btn-outline-purple btn-sm">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
// Muat template layout penutup
include 'frontend/layouts/footer.php';
?>
