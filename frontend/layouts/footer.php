<?php
declare(strict_types=1);

/**
 * NIZALIST - Layout App Footer
 * PHP Version: 8.3
 * 
 * File ini bertindak sebagai template penutup (Footer dan Javascript scripts).
 */

// Proteksi akses langsung
defined('SECURE_ACCESS') or die('Akses langsung tidak diizinkan.');
?>
    </main>

    <!-- Footer Modern -->
    <footer class="bg-white border-top py-4">
        <div class="container text-center">
            <p class="mb-1 text-dark fw-semibold">
                <i class="bi bi-layers-half text-purple me-1"></i> <?= esc(APP_NAME); ?> &copy; <?= date('Y'); ?>
            </p>
            <p class="mb-0 text-muted small">
                Dikembangkan dengan PHP Native 8.3 & Bootstrap 5
            </p>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
