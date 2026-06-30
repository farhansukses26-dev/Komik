<?php
declare(strict_types=1);

/**
 * NIZALIST - Authentication Controller
 * PHP Version: 8.3
 *
 * Menangani proses login (autentikasi) dan logout user.
 * File ini di-include oleh Router saat rute POST /login atau GET /logout diakses.
 *
 * Keamanan:
 *  - Password di-hash dengan bcrypt (password_hash / password_verify)
 *  - Prepared statement mencegah SQL Injection
 *  - CSRF token mencegah Cross-Site Request Forgery
 *  - Session regeneration setelah login berhasil mencegah Session Fixation
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

// =========================================================================
// PROSES LOGOUT
// =========================================================================
// Rute: GET /logout
// Menghapus seluruh data session dan redirect ke halaman login.
// =========================================================================
if ($routePath === 'logout') {
    // Hapus semua data session
    $_SESSION = [];

    // Hapus cookie session dari browser
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    // Hancurkan session di server
    session_destroy();

    // Mulai session baru untuk flash message
    session_start();
    set_flash('success', 'Anda telah berhasil logout. Sampai jumpa kembali!');

    header('Location: ' . Router::url('login'));
    exit;
}

// =========================================================================
// PROSES LOGIN (POST)
// =========================================================================
// Rute: POST /login
// Menerima data username/email dan password dari form, memverifikasi
// kecocokan dengan database, lalu membuat session jika valid.
// =========================================================================
if ($routePath === 'login' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {

    // ----- 1. Verifikasi CSRF Token -----
    $token = $_POST['csrf_token'] ?? null;
    if (!csrf_verify($token)) {
        set_flash('error', 'Token keamanan tidak valid. Silakan coba lagi.');
        header('Location: ' . Router::url('login'));
        exit;
    }

    // ----- 2. Ambil dan bersihkan input user -----
    $identity = trim($_POST['identity'] ?? '');   // Bisa username atau email
    $password = $_POST['password'] ?? '';

    // Validasi input kosong
    if ($identity === '' || $password === '') {
        set_flash('error', 'Username/email dan password wajib diisi.');
        header('Location: ' . Router::url('login'));
        exit;
    }

    // ----- 3. Cek koneksi database -----
    if (!$db_connection_status) {
        set_flash('error', 'Sistem tidak dapat terhubung ke database. Hubungi administrator.');
        header('Location: ' . Router::url('login'));
        exit;
    }

    // ----- 4. Query user dari database dengan Prepared Statement -----
    // Cari berdasarkan username ATAU email (case-insensitive untuk email)
    $stmt = $db->prepare(
        'SELECT id, username, email, password, full_name, role, is_active
         FROM users
         WHERE username = ? OR email = ?
         LIMIT 1'
    );
    $stmt->bind_param('ss', $identity, $identity);
    $stmt->execute();
    $result = $stmt->get_result();

    // ----- 5. Verifikasi keberadaan user dan password -----
    if ($result->num_rows === 0) {
        // User tidak ditemukan — pesan umum agar tidak membocorkan info
        set_flash('error', 'Username/email atau password salah.');
        header('Location: ' . Router::url('login'));
        exit;
    }

    $user = $result->fetch_assoc();
    $stmt->close();

    // Verifikasi password dengan bcrypt
    if (!password_verify($password, $user['password'])) {
        // Password salah — pesan sama agar aman dari user enumeration
        set_flash('error', 'Username/email atau password salah.');
        header('Location: ' . Router::url('login'));
        exit;
    }

    // ----- 6. Cek status akun aktif -----
    if (!$user['is_active']) {
        set_flash('error', 'Akun Anda telah dinonaktifkan. Hubungi administrator.');
        header('Location: ' . Router::url('login'));
        exit;
    }

    // ----- 7. Login berhasil — Regenerasi Session ID -----
    // Mencegah serangan Session Fixation
    session_regenerate_id(true);

    // Simpan data user ke session
    $_SESSION['user_id']        = (int) $user['id'];
    $_SESSION['user_username']  = $user['username'];
    $_SESSION['user_email']     = $user['email'];
    $_SESSION['user_full_name'] = $user['full_name'];
    $_SESSION['user_role']      = $user['role'];
    $_SESSION['login_time']     = time();

    // Hapus CSRF token lama agar session baru mendapat token baru
    unset($_SESSION['csrf_token']);

    // Log aktivitas login (ke error_log / file log server)
    error_log(sprintf(
        '[NIZALIST LOGIN] User: %s (ID: %d) | IP: %s | Time: %s',
        $user['username'],
        $user['id'],
        $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        date('Y-m-d H:i:s')
    ));

    set_flash('success', 'Selamat datang kembali, ' . $user['full_name'] . '!');

    // ----- 8. Redirect berdasarkan role -----
    if ($user['role'] === 'admin') {
        header('Location: ' . Router::url('admin'));
    } else {
        header('Location: ' . Router::url('dashboard'));
    }
    exit;
}

// =========================================================================
// TAMPILKAN HALAMAN LOGIN (GET)
// =========================================================================
// Jika method bukan POST, tampilkan form login.
// require_guest() sudah dipanggil di routes, jadi user yang sudah login
// tidak bisa mengakses halaman ini.
// =========================================================================

$page_title = "Login - Nizalist";

// Muat tampilan login
include __DIR__ . '/../login.php';
