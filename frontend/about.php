<?php
declare(strict_types=1);

/**
 * NIZALIST - About Page (Dummy)
 * PHP Version: 8.3
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

$page_title = "Tentang Aplikasi - Nizalist";

// Muat template layout pembuka
include 'frontend/layouts/app.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <!-- Page Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-1">Tentang Aplikasi</h2>
                    <p class="text-muted mb-0">Informasi teknis dan arsitektur pengembangan proyek Nizalist.</p>
                </div>
                <a href="<?= Router::url('/'); ?>" class="btn btn-outline-purple btn-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                </a>
            </div>

            <!-- About Content Card -->
            <div class="card card-modern p-4 mb-4">
                <div class="card-body">
                    <h5 class="fw-bold text-dark mb-3">
                        <i class="bi bi-gear-fill text-purple me-2"></i> Spesifikasi Teknis
                    </h5>
                    
                    <p class="text-muted">
                        Proyek ini dibangun dari nol (Native) menggunakan standar coding PHP modern untuk memastikan performa yang cepat, aman, dan mudah dikelola di masa mendatang.
                    </p>
                    
                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <div>
                                <h6 class="mb-0 fw-semibold">Bahasa Pemrograman Backend</h6>
                                <span class="text-muted small">Menggunakan tipe data ketat (Strict Types)</span>
                            </div>
                            <span class="badge bg-purple px-3 py-2 rounded-pill">PHP 8.3</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <div>
                                <h6 class="mb-0 fw-semibold">Driver Database</h6>
                                <span class="text-muted small">Paradigma Object-Oriented, aman dari SQL Injection</span>
                            </div>
                            <span class="badge bg-purple px-3 py-2 rounded-pill">MySQLi OOP</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <div>
                                <h6 class="mb-0 fw-semibold">Framework UI & Desain</h6>
                                <span class="text-muted small">Desain responsif mobile-first bertema putih-ungu</span>
                            </div>
                            <span class="badge bg-purple px-3 py-2 rounded-pill">Bootstrap 5.3</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <div>
                                <h6 class="mb-0 fw-semibold">Tipografi & Icon</h6>
                                <span class="text-muted small">Bebas dari emoji, tampak sangat profesional</span>
                            </div>
                            <span class="badge bg-purple px-3 py-2 rounded-pill">Poppins & Bootstrap Icons</span>
                        </li>
                    </ul>

                    <h5 class="fw-bold text-dark mb-3">
                        <i class="bi bi-shield-lock-fill text-purple me-2"></i> Fitur Keamanan Terintegrasi
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-dark"><i class="bi bi-shield-check text-success me-1"></i> XSS Protection</h6>
                                <p class="text-muted small mb-0">Semua data output di-escape secara ketat melalui helper fungsi <code>esc()</code>.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-dark"><i class="bi bi-key-fill text-success me-1"></i> CSRF Defense</h6>
                                <p class="text-muted small mb-0">Tersedia helper token generator dan verifikator untuk mengamankan form submission.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-dark"><i class="bi bi-cookie text-success me-1"></i> Secure Session</h6>
                                <p class="text-muted small mb-0">Konfigurasi cookie sesi dengan parameter HTTPOnly, Secure, dan SameSite=Strict.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="fw-bold text-dark"><i class="bi bi-slash-circle-fill text-success me-1"></i> Access Protection</h6>
                                <p class="text-muted small mb-0">Direktori frontend dilindungi dari browsing langsung oleh file `.htaccess`.</p>
                            </div>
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
