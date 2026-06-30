<?php
declare(strict_types=1);

/**
 * NIZALIST - User Profile Page (Dummy)
 * PHP Version: 8.3
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

$page_title = "Profil Pengguna - Nizalist";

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
                <a href="<?= Router::url('/'); ?>" class="btn btn-outline-purple btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>

            <!-- Profile Info Card -->
            <div class="card card-modern p-4 mb-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <!-- Initial Avatar dengan Aksen Ungu -->
                        <div class="bg-purple text-white rounded-circle d-inline-flex align-items-center justify-content-center fw-bold fs-2 shadow-sm mb-3" style="width: 100px; height: 100px;">
                            NZ
                        </div>
                        <h4 class="fw-bold text-dark mb-1">Administrator Nizalist</h4>
                        <p class="text-muted small">admin@nizalist.local</p>
                        <span class="badge bg-purple px-3 py-2 rounded-pill">Developer Mode</span>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h5 class="fw-bold text-dark mb-3">Detail Informasi</h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control" value="Administrator Nizalist" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Alamat Email</label>
                            <input type="email" class="form-control" value="admin@nizalist.local" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Grup Hak Akses</label>
                            <input type="text" class="form-control" value="Super Administrator" readonly>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Status Akun</label>
                            <input type="text" class="form-control text-success fw-semibold" value="Aktif (Active)" readonly>
                        </div>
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
