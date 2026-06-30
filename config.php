<?php
declare(strict_types=1);

/**
 * NIZALIST - Database Configuration & Security Initialization
 * PHP Version: 8.3
 * 
 * File ini mengatur konfigurasi keamanan global, sesi aman, 
 * koneksi database menggunakan MySQLi (Object-Oriented),
 * serta helper keamanan dasar seperti proteksi XSS dan CSRF.
 */

// =========================================================================
// 1. KEAMANAN SESI (SESSION SECURITY CONFIGURATION)
// =========================================================================
if (session_status() === PHP_SESSION_NONE) {
    // Mencegah session hijacking melalui javascript
    ini_set('session.cookie_httponly', '1');
    // Hanya gunakan cookie untuk session ID
    ini_set('session.cookie_use_only_cookies', '1');
    
    // Aktifkan cookie secure secara otomatis jika menggunakan protokol HTTPS
    $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') 
                || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);
    ini_set('session.cookie_secure', $isSecure ? '1' : '0');
    
    // Jalankan session dengan konfigurasi cookie yang ketat
    session_start([
        'cookie_lifetime' => 0,              // Berakhir ketika browser ditutup
        'cookie_path'     => '/',
        'cookie_domain'   => $_SERVER['HTTP_HOST'] ?? '',
        'cookie_secure'   => $isSecure,
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',       // Perlindungan tambahan dari serangan CSRF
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
// 2. KONFIGURASI DATABASE (DATABASE CONFIGURATION)
// =========================================================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'nizalist');

// =========================================================================
// 3. KONEKSI MYSQLI DENGAN ERROR REPORTING STRICT
// =========================================================================
// Mengatur MySQLi agar melempar exception saat terjadi error (Sangat Aman dibanding warning)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$db = null;
$db_connection_status = false;
$db_connection_error = '';

try {
    // Inisialisasi koneksi MySQLi dengan pendekatan Object-Oriented
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Set charset ke utf8mb4 agar mendukung karakter universal dan aman dari SQL Injection berbasis encoding
    $db->set_charset('utf8mb4');
    
    $db_connection_status = true;
} catch (mysqli_sql_exception $e) {
    // Log error secara internal, JANGAN pernah mengekspos stack trace database ke pengguna
    error_log("Database Connection Error: " . $e->getMessage());
    $db_connection_status = false;
    $db_connection_error = $e->getMessage(); // Disimpan untuk debugging lokal di halaman index
}

// =========================================================================
// 4. GLOBAL SECURITY HELPERS (HELPER KEAMANAN GLOBAL)
// =========================================================================

/**
 * Mencegah serangan Cross-Site Scripting (XSS) dengan meng-escape string HTML.
 * Gunakan fungsi ini setiap kali ingin merender data dari database atau input user ke HTML.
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
