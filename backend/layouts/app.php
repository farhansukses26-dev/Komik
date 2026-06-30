<?php
declare(strict_types=1);

/**
 * NIZALIST - Backend Layout (Admin Panel Header & Sidebar)
 * PHP Version: 8.3
 *
 * Template pembuka untuk seluruh halaman admin/backend.
 * Menampilkan sidebar navigasi dan header dengan info user yang login.
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

// Ambil flash messages
$flash_success = get_flash('success');
$flash_error   = get_flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title ?? 'Admin Panel - Nizalist'); ?></title>

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            color: #212529;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #6f42c1 0%, #5a32a3 100%);
            color: #ffffff;
            z-index: 1000;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand h4 {
            font-weight: 700;
            margin: 0;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
            border-left-color: #ffffff;
        }

        .sidebar-menu a i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
        }

        /* Top Navbar */
        .top-navbar {
            background-color: #ffffff;
            padding: 1rem 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: #6f42c1;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            transition: transform 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
        }

        .btn-purple {
            background-color: #6f42c1;
            color: #ffffff;
            font-weight: 600;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-purple:hover {
            background-color: #5936a2;
            color: #ffffff;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }

        .alert {
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <h4><i class="bi bi-layers-half me-2"></i> NIZALIST</h4>
            <small class="opacity-75">Admin Panel</small>
        </div>

        <nav class="sidebar-menu">
            <a href="<?= Router::url('admin'); ?>" class="<?= (($routePath ?? '') === 'admin') ? 'active' : ''; ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a href="<?= Router::url('/'); ?>" target="_blank">
                <i class="bi bi-house-door"></i> Lihat Website
            </a>
            <a href="<?= Router::url('profile'); ?>" class="<?= (($routePath ?? '') === 'profile') ? 'active' : ''; ?>">
                <i class="bi bi-person-circle"></i> Profil Saya
            </a>

            <hr class="mx-3 my-3 opacity-25">

            <a href="<?= Router::url('logout'); ?>" class="text-warning">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="main-content">

        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-2">
                <!-- Toggle Sidebar (Mobile) -->
                <button class="btn btn-sm btn-outline-secondary d-md-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark"><?= esc($page_title ?? 'Dashboard'); ?></h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <p class="mb-0 fw-semibold small"><?= esc(auth_user('full_name', 'Admin')); ?></p>
                    <p class="mb-0 text-muted" style="font-size: 0.75rem;">
                        <span class="badge bg-purple px-2 py-1 rounded-pill"><?= esc(ucfirst(auth_user('role', 'user'))); ?></span>
                    </p>
                </div>
                <div class="user-avatar">
                    <?= esc(mb_substr(auth_user('full_name', 'A'), 0, 1)); ?>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="p-4">

            <!-- Flash Messages -->
            <?php if ($flash_success): ?>
                <div class="alert alert-success d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <span><?= esc($flash_success); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($flash_error): ?>
                <div class="alert alert-danger d-flex align-items-center" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <span><?= esc($flash_error); ?></span>
                </div>
            <?php endif; ?>
