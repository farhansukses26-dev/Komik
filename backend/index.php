<?php
declare(strict_types=1);

/**
 * NIZALIST - Admin Dashboard Page
 * PHP Version: 8.3
 *
 * Halaman utama panel admin yang menampilkan statistik ringkas,
 * informasi user yang login, dan status sistem.
 *
 * Variabel yang tersedia dari config.php:
 *  - $db                  : Koneksi MySQLi
 *  - $db_connection_status: Status koneksi database
 *  - auth_user()          : Data user yang sedang login
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

// Pastikan user sudah login
require_login();

$page_title = "Dashboard Admin - Nizalist";

// -------------------------------------------------------------------------
// Ambil data statistik dari database
// -------------------------------------------------------------------------
$total_users = 0;
$active_users = 0;

if ($db_connection_status) {
    // Hitung total user
    $result = $db->query('SELECT COUNT(*) AS total FROM users');
    if ($result) {
        $row = $result->fetch_assoc();
        $total_users = (int) ($row['total'] ?? 0);
    }

    // Hitung user aktif
    $result = $db->query('SELECT COUNT(*) AS total FROM users WHERE is_active = 1');
    if ($result) {
        $row = $result->fetch_assoc();
        $active_users = (int) ($row['total'] ?? 0);
    }
}

// Muat template layout pembuka (Sidebar & Header Admin)
include __DIR__ . '/layouts/app.php';
?>

<!-- Statistik Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3 bg-white">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-purple bg-opacity-10 text-purple rounded p-3">
                    <i class="bi bi-people-fill fs-2"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Total Pengguna</h6>
                    <h3 class="fw-bold mb-0"><?= number_format($total_users); ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3 bg-white">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success rounded p-3">
                    <i class="bi bi-person-check-fill fs-2"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Pengguna Aktif</h6>
                    <h3 class="fw-bold mb-0"><?= number_format($active_users); ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3 bg-white">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="bg-info bg-opacity-10 text-info rounded p-3">
                    <i class="bi bi-database-fill fs-2"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1 small">Status Database</h6>
                    <h3 class="fw-bold mb-0 <?= $db_connection_status ? 'text-success' : 'text-danger'; ?>">
                        <?= $db_connection_status ? 'Terhubung' : 'Gagal'; ?>
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Informasi User Login -->
<div class="card stat-card p-4 bg-white mb-4">
    <div class="card-body">
        <h5 class="fw-bold text-dark mb-4">
            <i class="bi bi-person-badge text-purple me-2"></i> Informasi Akun Anda
        </h5>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-muted small fw-semibold">Username</label>
                <input type="text" class="form-control" value="<?= esc(auth_user('username')); ?>" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted small fw-semibold">Email</label>
                <input type="email" class="form-control" value="<?= esc(auth_user('email')); ?>" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted small fw-semibold">Nama Lengkap</label>
                <input type="text" class="form-control" value="<?= esc(auth_user('full_name')); ?>" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted small fw-semibold">Role / Hak Akses</label>
                <input type="text" class="form-control" value="<?= esc(ucfirst(auth_user('role', 'user'))); ?>" readonly>
            </div>
        </div>
    </div>
</div>

<!-- Info Sistem -->
<div class="card stat-card p-4 bg-white">
    <div class="card-body">
        <h5 class="fw-bold text-dark mb-4">
            <i class="bi bi-gear-fill text-purple me-2"></i> Informasi Sistem
        </h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <tbody>
                    <tr>
                        <td class="fw-semibold" style="width: 200px;">PHP Version</td>
                        <td><span class="badge bg-purple px-3 py-2 rounded-pill"><?= esc(PHP_VERSION); ?></span></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Database</td>
                        <td>
                            <span class="badge <?= $db_connection_status ? 'bg-success' : 'bg-danger'; ?> px-3 py-2 rounded-pill">
                                MySQLi - <?= esc(DB_NAME); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Application Name</td>
                        <td><?= esc(APP_NAME); ?></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Environment</td>
                        <td>
                            <span class="badge bg-<?= APP_ENV === 'production' ? 'danger' : 'warning'; ?> px-3 py-2 rounded-pill">
                                <?= esc(APP_ENV); ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-semibold">Debug Mode</td>
                        <td>
                            <span class="badge bg-<?= APP_DEBUG ? 'warning text-dark' : 'success'; ?> px-3 py-2 rounded-pill">
                                <?= APP_DEBUG ? 'Aktif' : 'Nonaktif'; ?>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
// Muat template layout penutup
include __DIR__ . '/layouts/footer.php';
?>
