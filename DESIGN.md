# NIZALIST Design System & UI/UX Guidelines

Dokumen ini berisi panduan desain UI/UX untuk memastikan konsistensi visual dan pengalaman pengguna di seluruh aplikasi Nizalist.

---

## 1. Tema Warna (Color Palette)

Aplikasi Nizalist menggunakan tema **White-Purple (Putih-Ungu)** dengan aksen gelap untuk teks guna memastikan kontras yang tinggi (aksesibilitas WCAG).

| Peran Warna | Kode HEX | Variabel CSS / Bootstrap | Penggunaan |
| :--- | :--- | :--- | :--- |
| **Primary (Purple)** | `#6f42c1` | `--primary-purple` / `.bg-purple` | Brand, Navbar, Tombol Utama, Aksen Aktif |
| **Primary Hover** | `#5936a2` | `--primary-purple-hover` | Efek hover pada tombol utama |
| **Secondary (Soft Purple)**| `#f3e8ff` | `--secondary-purple` | Background card, badge, hover state halus |
| **Background (Light)** | `#f8f9fa` | `.bg-light` | Latar belakang halaman utama |
| **Text Dark** | `#212529` | `.text-dark` | Heading, teks utama, keterbacaan tinggi |
| **Text Muted** | `#6c757d` | `.text-muted` | Sub-heading, deskripsi tambahan |
| **White** | `#ffffff` | `.bg-white` | Latar belakang Card, form, navbar item |

---

## 2. Tipografi (Typography)

* **Font Utama**: **Poppins** (diambil melalui Google Fonts).
* **Font Fallback**: `sans-serif` (system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto).
* **Ukuran Font & Bobot (Weight)**:
  * **Heading 1 (`<h1>`)**: `2.5rem` (40px) | Bold (700)
  * **Heading 2 (`<h2>`)**: `2rem` (32px) | Semi-Bold (600)
  * **Heading 3 (`<h3>`)**: `1.5rem` (24px) | Medium (500)
  * **Body Text (`p`, `span`)**: `1rem` (16px) | Regular (400)
  * **Small Text (`small`)**: `0.875rem` (14px) | Regular (400)

---

## 3. Margin & Padding Konsisten

Untuk menjaga keseimbangan tata letak (visual rhythm), gunakan utilitas spacing dari Bootstrap 5 secara konsisten:

* **Seksi Utama / Container**: Gunakan padding vertical `py-5` atau `py-4`.
* **Jarak antar Elemen**: Gunakan margin bottom `mb-3` untuk input form, `mb-4` untuk card, dan `gap-2`/`gap-3` untuk deretan tombol (flexbox).
* **Padding dalam Card**: Gunakan `p-4` untuk card standar, dan `p-3` untuk card berukuran kecil.

---

## 4. Komponen & Framework

Aplikasi ini menggunakan **Bootstrap 5.3** sebagai CSS Framework utama.

### Kustomisasi CSS Tambahan (dapat diletakkan di `<style>` atau file CSS terpisah):
```css
/* Custom Purple Theme utilities */
.bg-purple {
    background-color: #6f42c1 !important;
}
.text-purple {
    color: #6f42c1 !important;
}
.btn-purple {
    background-color: #6f42c1;
    color: #ffffff;
    border: none;
    transition: all 0.3s ease;
}
.btn-purple:hover {
    background-color: #5936a2;
    color: #ffffff;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(111, 66, 193, 0.2);
}
.btn-outline-purple {
    color: #6f42c1;
    border-color: #6f42c1;
    transition: all 0.3s ease;
}
.btn-outline-purple:hover {
    background-color: #6f42c1;
    color: #ffffff;
}
```

---

## 5. Penggunaan Icon

* **Library**: **Bootstrap Icons (v1.11)**.
* **Aturan Penting**:
  * **DILARANG menggunakan Emoji** dalam UI utama untuk menjaga kesan profesional dan konsisten.
  * Gunakan tag HTML `<i>` dengan kelas icon yang sesuai (contoh: `<i class="bi bi-check-circle-fill"></i>`).
  * Pastikan memberikan margin kanan (misal `me-2`) jika icon berdampingan dengan teks.

---

## 6. Standar Keamanan & UX Responsif

* **Responsivitas**: Gunakan kelas grid Bootstrap (`col-12 col-md-6 col-lg-4`) untuk tata letak yang fleksibel di perangkat Mobile, Tablet, dan Desktop.
* **Keamanan Form**: Semua input form harus memiliki validasi frontend (HTML5 `required`, `pattern`) dan wajib divalidasi/dibersihkan di backend menggunakan helper XSS protection (`esc()`).
* **Feedback Pengguna**: Tampilkan state sukses/error menggunakan alert Bootstrap yang menarik dengan icon pendukung (misalnya, `bi-check-circle-fill` untuk sukses, `bi-exclamation-triangle-fill` untuk error).
