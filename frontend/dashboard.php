<?php
declare(strict_types=1);

/**
 * NIZALIST - Dashboard Page
 * PHP Version: 8.3
 *
 * Halaman dashboard untuk pengguna yang sudah login.
 * Menampilkan ringkasan informasi akun dan statistik dummy.
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

// Proteksi: user harus sudah login (defense in depth, Router sudah protect juga)
require_login();

$page_title = "Dashboard - Nizalist";

// Ambil data user dari session
$user_name  = auth_user('full_name', auth_user('username', 'Pengguna'));
$user_role  = ucfirst(auth_user('role', 'user'));
$user_email = auth_user('email', '-');

// Muat template layout pembuka
include 'frontend/layouts/app.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <!-- Page Header dengan Sapaan -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Dashboard</h2>
                    <p class="text-muted mb-0">
                        Selamat datang kembali, <strong class="text-purple"><?= esc($user_name); ?></strong>!
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <?php if (auth_user('role') === 'admin'): ?>
                        <a href="<?= Router::url('admin'); ?>" class="btn btn-purple btn-sm">
                            <i class="bi bi-gear me-1"></i> Admin Panel
                        </a>
                    <?php endif; ?>
                    <a href="<?= Router::url('logout'); ?>" class="btn btn-outline-purple btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </a>
                </div>
            </div>

            <!-- Alert Info Akun -->
            <div class="alert alert-purple bg-purple bg-opacity-10 border-0 d-flex align-items-center gap-3 mb-4">
                <div class="bg-purple text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                    <i class="bi bi-person-fill fs-5"></i>
                </div>
                <div>
                    <p class="mb-0 fw-semibold text-dark">Login sebagai: <?= esc($user_name); ?></p>
                    <small class="text-muted"><?= esc($user_email); ?> &middot; Role: <span class="badge bg-purple px-2 py-1 rounded-pill"><?= esc($user_role); ?></span></small>
                </div>
            </div>

            <!-- Stats Row -->
            <div class="row g-4 mb-4">
                <div class="col-md-4">
                    <div class="card card-modern p-3">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="bg-purple bg-opacity-10 text-purple rounded p-3">
                                <i class="bi bi-people-fill fs-2"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">Total Pengguna</h6>
                                <h3 class="fw-bold mb-0">1,248</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-modern p-3">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="bg-success bg-opacity-10 text-success rounded p-3">
                                <i class="bi bi-wallet2 fs-2"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">Pendapatan</h6>
                                <h3 class="fw-bold mb-0">Rp 12.4M</h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card card-modern p-3">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="bg-info bg-opacity-10 text-info rounded p-3">
                                <i class="bi bi-activity fs-2"></i>
                            </div>
                            <div>
                                <h6 class="text-muted mb-1">Aktivitas Sesi</h6>
                                <h3 class="fw-bold mb-0">98.2%</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Dashboard Content -->
            <div class="card card-modern p-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-4">
                        <i class="bi bi-clipboard-data text-purple me-2"></i> Ringkasan Proyek
                    </h5>
                    
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Tugas</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Progres</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-semibold">Setup Config & MySQLi</td>
                                    <td>Database</td>
                                    <td><span class="badge bg-success text-white">Selesai</span></td>
                                    <td>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Sistem Login & Autentikasi</td>
                                    <td>Keamanan</td>
                                    <td><span class="badge bg-success text-white">Selesai</span></td>
                                    <td>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 100%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Desain UI/UX Putih-Ungu</td>
                                    <td>Frontend</td>
                                    <td><span class="badge bg-purple text-white">Proses</span></td>
                                    <td>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-purple" role="progressbar" style="width: 85%"></div>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Panel Admin Backend</td>
                                    <td>Backend</td>
                                    <td><span class="badge bg-purple text-white">Proses</span></td>
                                    <td>
                                        <div class="progress" style="height: 6px;">
                                            <div class="progress-bar bg-purple" role="progressbar" style="width: 70%"></div>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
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
