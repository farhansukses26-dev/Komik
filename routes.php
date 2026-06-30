<?php
declare(strict_types=1);

/**
 * NIZALIST - Custom Router System
 * PHP Version: 8.3
 * 
 * File ini mendefinisikan class Router untuk mendaftarkan rute,
 * mencocokkan request URL (dispatch), serta helper pembuatan URL absolut.
 */

// Proteksi akses langsung (security check)
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

class Router 
{
    // Menyimpan daftar rute terdaftar berdasarkan HTTP Method
    private static array $routes = [];

    // Menyimpan daftar rute yang memerlukan autentikasi (login)
    private static array $protected = [];

    /**
     * Daftarkan rute dengan HTTP Method GET
     * 
     * @param string $uri Path URL (contoh: 'dashboard', 'profile')
     * @param string $file Path file view/handler (contoh: 'frontend/dashboard.php')
     */
    public static function get(string $uri, string $file): void 
    {
        $uri = trim($uri, '/');
        $uri = ($uri === '') ? '/' : $uri;
        self::$routes['GET'][$uri] = $file;
    }

    /**
     * Daftarkan rute dengan HTTP Method POST
     * 
     * @param string $uri Path URL
     * @param string $file Path file handler
     */
    public static function post(string $uri, string $file): void 
    {
        $uri = trim($uri, '/');
        $uri = ($uri === '') ? '/' : $uri;
        self::$routes['POST'][$uri] = $file;
    }

    /**
     * Tandai rute sebagai terlindungi (harus login).
     * 
     * @param string $uri Path URL yang dilindungi
     */
    public static function protect(string $uri): void
    {
        $uri = trim($uri, '/');
        $uri = ($uri === '') ? '/' : $uri;
        self::$protected[] = $uri;
    }

    /**
     * Cek apakah rute saat ini memerlukan autentikasi.
     * 
     * @param string $uri Path URL
     * @return bool
     */
    public static function isProtected(string $uri): bool
    {
        return in_array($uri, self::$protected, true);
    }

    /**
     * Menjalankan router berdasarkan path URL dan HTTP method yang dikirim
     * 
     * @param string $routePath Path yang didapat dari query parameter (.htaccess)
     * @return string|null Mengembalikan file handler jika cocok, null jika 404
     */
    public static function dispatch(string $routePath): ?string 
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri = trim($routePath, '/');
        $uri = ($uri === '') ? '/' : $uri;

        // Cek apakah rute terlindungi dan user belum login
        if (self::isProtected($uri) && !is_logged_in()) {
            set_flash('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
            header('Location: ' . self::url('login'));
            exit;
        }

        if (isset(self::$routes[$method][$uri])) {
            return self::$routes[$method][$uri];
        }

        return null; // Rute tidak terdaftar (404)
    }

    /**
     * Helper URL Absolut (seperti route() / url() di Laravel)
     * Berfungsi menghasilkan URL yang aman dan dinamis dari root aplikasi,
     * sehingga pemanggilan href tidak mengalami error path rusak.
     * 
     * @param string $path Path tujuan (contoh: 'dashboard', 'profile')
     * @return string URL absolut lengkap
     */
    public static function url(string $path): string 
    {
        // Deteksi protokol HTTP atau HTTPS secara dinamis
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
                    || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ? "https" : "http";
        
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        
        // Deteksi folder proyek saat ini (misal /Komik)
        $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
        $scriptDir = str_replace('\\', '/', $scriptDir);
        $basePath = rtrim($scriptDir, '/');
        
        // Gabungkan semuanya menjadi URL absolut
        return $protocol . "://" . $host . $basePath . '/' . ltrim($path, '/');
    }
}

// =========================================================================
// REGISTRASI RUTE APLIKASI (APPLICATION ROUTES REGISTRATION)
// =========================================================================

// -------------------------------------------------------------------------
// Rute Publik (Tanpa Login)
// -------------------------------------------------------------------------

// Halaman utama (Home)
Router::get('/', 'frontend/index.php');

// Halaman Tentang
Router::get('about', 'frontend/about.php');

// -------------------------------------------------------------------------
// Rute Autentikasi (Login & Logout)
// -------------------------------------------------------------------------

// GET  /login  -> Tampilkan form login (via authcontroller)
// POST /login  -> Proses submit login  (via authcontroller)
Router::get('login', 'controllers/authcontroller.php');
Router::post('login', 'controllers/authcontroller.php');

// GET /logout  -> Proses logout (via authcontroller)
Router::get('logout', 'controllers/authcontroller.php');

// -------------------------------------------------------------------------
// Rute Terlindungi (Harus Login)
// -------------------------------------------------------------------------

// Dashboard pengguna
Router::get('dashboard', 'frontend/dashboard.php');
Router::protect('dashboard');

// Profil pengguna
Router::get('profile', 'frontend/profile.php');
Router::protect('profile');

// Halaman Admin
Router::get('admin', 'backend/index.php');
Router::protect('admin');
