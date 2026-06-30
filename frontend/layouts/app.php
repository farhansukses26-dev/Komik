<?php
declare(strict_types=1);

/**
 * NIZALIST - Layout App Header & Navbar
 * PHP Version: 8.3
 * 
 * File ini bertindak sebagai template pembuka (Header dan Navigation Bar)
 * dengan tema warna ungu-putih, tipografi Poppins, dan icon Bootstrap.
 * 
 * Navbar otomatis menampilkan tombol Login/Logout sesuai status session.
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');

// Ambil flash messages (jika ada)
$flash_success = get_flash('success');
$flash_error   = get_flash('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title ?? 'Nizalist - Proyek Native Modern'); ?></title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5.3 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Bootstrap Icons (CDN) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Custom Style Sheet sesuai DESIGN.md -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #212529;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Tema Ungu Custom */
        .bg-purple {
            background-color: #6f42c1 !important;
        }
        
        .text-purple {
            color: #6f42c1 !important;
        }
        
        /* Navigasi */
        .navbar {
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
        }
        
        .nav-link.active {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
        }
        
        /* Desain Card & Komponen */
        .card-modern {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            background-color: #ffffff;
        }
        
        .card-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(111, 66, 193, 0.08);
        }
        
        /* Tombol Modern */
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
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.25);
        }
        
        .btn-outline-purple {
            color: #6f42c1;
            border: 2px solid #6f42c1;
            font-weight: 600;
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .btn-outline-purple:hover {
            background-color: #6f42c1;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(111, 66, 193, 0.15);
        }

        .btn-outline-white {
            color: #ffffff;
            border: 2px solid rgba(255, 255, 255, 0.5);
            font-weight: 600;
            padding: 0.4rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }

        .btn-outline-white:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-color: #ffffff;
        }

        /* User avatar di navbar */
        .navbar-user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.2);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.8rem;
            margin-right: 0.5rem;
        }

        /* Alert flash */
        .alert {
            border-radius: 10px;
        }
        
        /* Footer Wrapper */
        footer {
            margin-top: auto;
        }
    </style>
</head>
<body>

    <!-- Navbar Modern Bertema Ungu-Putih -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-purple py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= Router::url('/'); ?>">
                <i class="bi bi-layers-half me-2"></i> <?= esc(APP_NAME); ?>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-1 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link <?= (($routePath ?? '') === '/' || ($routePath ?? '') === '') ? 'active' : ''; ?>" href="<?= Router::url('/'); ?>">
                            <i class="bi bi-house-door me-1"></i> Beranda
                        </a>
                    </li>

                    <?php if (is_logged_in()): ?>
                        <!-- Menu untuk User yang Sudah Login -->
                        <li class="nav-item">
                            <a class="nav-link <?= (($routePath ?? '') === 'dashboard') ? 'active' : ''; ?>" href="<?= Router::url('dashboard'); ?>">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (($routePath ?? '') === 'profile') ? 'active' : ''; ?>" href="<?= Router::url('profile'); ?>">
                                <i class="bi bi-person-circle me-1"></i> Profil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (($routePath ?? '') === 'about') ? 'active' : ''; ?>" href="<?= Router::url('about'); ?>">
                                <i class="bi bi-info-circle me-1"></i> Tentang
                            </a>
                        </li>

                        <?php if (auth_user('role') === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= Router::url('admin'); ?>">
                                    <i class="bi bi-gear me-1"></i> Admin
                                </a>
                            </li>
                        <?php endif; ?>

                        <!-- User Info & Logout -->
                        <li class="nav-item ms-lg-2">
                            <span class="navbar-user-avatar">
                                <?= esc(mb_substr(auth_user('full_name', auth_user('username', 'U')), 0, 1)); ?>
                            </span>
                        </li>
                        <li class="nav-item">
                            <a href="<?= Router::url('logout'); ?>" class="btn btn-outline-white">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <!-- Menu untuk Guest (Belum Login) -->
                        <li class="nav-item">
                            <a class="nav-link <?= (($routePath ?? '') === 'about') ? 'active' : ''; ?>" href="<?= Router::url('about'); ?>">
                                <i class="bi bi-info-circle me-1"></i> Tentang
                            </a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a href="<?= Router::url('login'); ?>" class="btn btn-outline-white">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages (Global) -->
    <?php if ($flash_success): ?>
        <div class="container mt-3">
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <span><?= esc($flash_success); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($flash_error): ?>
        <div class="container mt-3">
            <div class="alert alert-danger d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <span><?= esc($flash_error); ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Konten Utama Aplikasi -->
    <main class="py-5">
