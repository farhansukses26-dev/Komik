<?php
declare(strict_types=1);

/**
 * NIZALIST - Front Controller
 * PHP Version: 8.3
 * 
 * Titik masuk utama (Single Entry Point) untuk seluruh request aplikasi.
 * File ini mengontrol inisialisasi konfigurasi, pencocokan rute via Router,
 * memuat file handler yang sesuai, dan menyediakan penanganan error 404.
 */

// Jika menggunakan PHP built-in server, layani file statis secara langsung
if (php_sapi_name() === 'cli-server') {
    $filePath = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($filePath)) {
        return false; // Biarkan server melayani file statis (CSS, JS, Gambar, dll.)
    }
}

// Menetapkan konstanta keamanan global agar file frontend tidak dapat diakses langsung
define('SECURE_ACCESS', true);

// 1. Muat konfigurasi dasar, keamanan, dan koneksi database
require_once __DIR__ . '/config.php';

// 2. Muat class Router dan daftar rute yang didefinisikan
require_once __DIR__ . '/routes.php';

// 3. Ambil path rute (secara dinamis mendukung Apache .htaccess maupun PHP Built-in Server)
$routePath = $_GET['route'] ?? null;

if ($routePath === null) {
    // Jika tidak didapat dari parameter 'route', bersihkan REQUEST_URI secara manual
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    
    // Cari subfolder proyek dari script name (misal: /nizalist/index.php -> /nizalist)
    $scriptDir = dirname($scriptName);
    $scriptDir = str_replace('\\', '/', $scriptDir);
    $basePath = rtrim($scriptDir, '/');
    
    // Hapus subfolder proyek dari URL agar menyisakan path rute saja
    if ($basePath !== '' && strpos($uri, $basePath) === 0) {
        $uri = substr($uri, strlen($basePath));
    }
    
    // Pisahkan query string (?foo=bar) agar route path tetap bersih
    $routePath = parse_url($uri, PHP_URL_PATH) ?: '/';
}

// 4. Cari file handler berdasarkan rute yang diminta
$handlerFile = Router::dispatch($routePath);

if ($handlerFile !== null) {
    $absolutePath = __DIR__ . '/' . $handlerFile;
    // Pastikan file view/handler secara fisik ada di server
    if (file_exists($absolutePath)) {
        include $absolutePath;
        exit;
    }
}

// =========================================================================
// RENDER HALAMAN ERROR 404 (JIKA RUTE TIDAK DITEMUKAN)
// =========================================================================
$page_title = "404 - Halaman Tidak Ditemukan";
http_response_code(404);

// Sertakan layout navbar pembuka
include __DIR__ . '/frontend/layouts/app.php';
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6 text-center py-4">
            <div class="card card-modern p-5">
                <div class="bg-purple bg-opacity-10 text-purple rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="width: 100px; height: 100px;">
                    <i class="bi bi-exclamation-triangle-fill fs-1"></i>
                </div>
                <h1 class="display-4 fw-bold text-dark mb-2">404</h1>
                <h4 class="fw-bold text-muted mb-4">Halaman Tidak Ditemukan</h4>
                <p class="text-muted mb-4">
                    Maaf, alamat URL yang Anda tuju tidak terdaftar di sistem kami atau file view telah dipindahkan.
                </p>
                <a href="<?= Router::url('/'); ?>" class="btn btn-purple">
                    <i class="bi bi-house-door-fill me-2"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

<?php
// Sertakan layout footer penutup
include __DIR__ . '/frontend/layouts/footer.php';
?>
