<?php
declare(strict_types=1);

/**
 * NIZALIST - Database Configuration & Security Initialization
 * PHP Version: 8.3
 * 
 * File ini mengatur konfigurasi keamanan global, sesi aman, 
 * koneksi database menggunakan MySQLi (Object-Oriented),
 * serta helper keamanan dasar seperti proteksi XSS dan CSRF.
 * 
 * Konfigurasi dibaca dari file .env untuk memisahkan credential
 * dari source code (best practice keamanan).
 */

// =========================================================================
// 0. ENVIRONMENT LOADER (PEMBACA FILE .env)
// =========================================================================

/**
 * Membaca file .env dan memuat variabel ke $_ENV dan $_SERVER.
 * Mendukung format: KEY=value, KEY="value with spaces", baris kosong, dan komentar (#).
 *
 * @param string $path Path ke file .env
 * @return array<string, string> Array key-value dari variabel environment
 */
function loadEnv(string $path): array
{
    $env = [];

    if (!file_exists($path)) {
        throw new RuntimeException("File .env tidak ditemukan di: {$path}");
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        // Lewati komentar dan baris kosong
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        // Pisahkan KEY=VALUE (hanya split pada tanda = pertama)
        if (!str_contains($line, '=')) {
            continue;
        }

        [$key, $value] = explode('=', $line, 2);

        $key   = trim($key);
        $value = trim($value);

        // Hapus kutip ganda atau tunggal di sekitar value
        if (strlen($value) >= 2) {
            $firstChar = $value[0];
            $lastChar  = $value[-1];
            if (($firstChar === '"' && $lastChar === '"') || ($firstChar === "'" && $lastChar === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        // Simpan ke array dan superglobal
        $env[$key]          = $value;
        $_ENV[$key]         = $value;
        $_SERVER[$key]      = $value;
    }

    return $env;
}

// Muat file .env dari root proyek
$env = loadEnv(__DIR__ . '/.env');

/**
 * Helper untuk mengambil nilai environment dengan fallback default.
 *
 * @param string $key     Nama variabel
 * @param string $default Nilai default jika tidak ditemukan
 * @return string
 */
function env(string $key, string $default = ''): string
{
    return $_ENV[$key] ?? $_SERVER[$key] ?? $default;
}

// =========================================================================
// 1. KONFIGURASI APLIKASI (APPLICATION SETTINGS)
// =========================================================================
define('APP_NAME',  env('APP_NAME', 'NIZALIST'));
define('APP_ENV',   env('APP_ENV', 'production'));
define('APP_DEBUG', filter_var(env('APP_DEBUG', 'false'), FILTER_VALIDATE_BOOLEAN));
define('APP_URL',   env('APP_URL', 'http://localhost'));

// Atur error reporting berdasarkan APP_DEBUG
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// =========================================================================
// 2. KEAMANAN SESI (SESSION SECURITY CONFIGURATION)
// =========================================================================
if (session_status() === PHP_SESSION_NONE) {
    // Mencegah session hijacking melalui javascript
    ini_set('session.cookie_httponly', '1');
    // Hanya gunakan cookie untuk session ID
    ini_set('session.cookie_use_only_cookies', '1');

    // Baca konfigurasi session dari .env
    $isSecure       = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                    || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    $sessionLifetime = (int) env('SESSION_LIFETIME', '0');
    $secureCookie    = filter_var(env('SESSION_SECURE_COOKIE', $isSecure ? 'true' : 'false'), FILTER_VALIDATE_BOOLEAN);

    // Jalankan session dengan konfigurasi cookie yang ketat
    session_start([
        'cookie_lifetime' => $sessionLifetime,
        'cookie_path'     => '/',
        'cookie_domain'   => $_SERVER['HTTP_HOST'] ?? '',
        'cookie_secure'   => $secureCookie,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
    ]);
}

// Regenerasi ID sesi secara berkala (setiap 30 menit) untuk mencegah Session Fixation
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} elseif (time() - $_SESSION['last_regeneration'] > 1800) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}

// =========================================================================
// 3. KONFIGURASI DATABASE (DATABASE CONFIGURATION - FROM .env)
// =========================================================================
define('DB_HOST',    env('DB_HOST', 'localhost'));
define('DB_USER',    env('DB_USER', 'root'));
define('DB_PASS',    env('DB_PASS', ''));
define('DB_NAME',    env('DB_NAME', 'nizalist'));
define('DB_CHARSET', env('DB_CHARSET', 'utf8mb4'));

// =========================================================================
// 4. KONEKSI MYSQLI DENGAN ERROR REPORTING STRICT
// =========================================================================
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db = null;
$db_connection_status = false;
$db_connection_error = '';

try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $db->set_charset(DB_CHARSET);
    $db_connection_status = true;
} catch (mysqli_sql_exception $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    $db_connection_status = false;
    $db_connection_error  = APP_DEBUG ? $e->getMessage() : 'Koneksi database gagal.';
}

// =========================================================================
// 5. GLOBAL SECURITY HELPERS (HELPER KEAMANAN GLOBAL)
// =========================================================================

/**
 * Mencegah serangan Cross-Site Scripting (XSS) dengan meng-escape string HTML.
 *
 * @param string|null $string Teks mentah yang akan di-escape
 * @return string Teks aman siap render
 */
function esc(?string $string): string
{
    if ($string === null) {
        return '';
    }
    return htmlspecialchars($string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Membuat token CSRF baru jika belum ada di sesi aktif.
 *
 * @return string Token CSRF
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Memverifikasi token CSRF yang dikirimkan oleh form submission.
 *
 * @param string|null $token Token dari form
 * @return bool True jika token cocok dan valid
 */
function csrf_verify(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

// =========================================================================
// 6. AUTHENTICATION HELPERS (HELPER AUTENTIKASI)
// =========================================================================

/**
 * Memeriksa apakah user sedang login (ada data user di session).
 *
 * @return bool
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] > 0;
}

/**
 * Mengharuskan user sudah login. Jika belum, redirect ke halaman login.
 * Gunakan di bagian atas file halaman yang dilindungi.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        $_SESSION['flash_error'] = 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.';
        header('Location: ' . Router::url('login'));
        exit;
    }
}

/**
 * Mencegah user yang sudah login mengakses halaman login lagi.
 * Redirect ke dashboard jika sudah login.
 */
function require_guest(): void
{
    if (is_logged_in()) {
        header('Location: ' . Router::url('dashboard'));
        exit;
    }
}

/**
 * Mengambil data user yang sedang login dari session.
 *
 * @param string $key     Nama field (id, username, email, full_name, role)
 * @param string $default Nilai default jika key tidak ada
 * @return string
 */
function auth_user(string $key, string $default = ''): string
{
    return (string) ($_SESSION['user_' . $key] ?? $default);
}

/**
 * Menyimpan flash message (pesan sekali tampil) ke session.
 *
 * @param string $type    Tipe pesan: success, error, warning, info
 * @param string $message Isi pesan
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash_' . $type] = $message;
}

/**
 * Mengambil dan menghapus flash message dari session.
 *
 * @param string $type Tipe pesan
 * @return string|null Pesan jika ada, null jika tidak
 */
function get_flash(string $type): ?string
{
    $key = 'flash_' . $type;
    if (isset($_SESSION[$key])) {
        $message = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $message;
    }
    return null;
}
