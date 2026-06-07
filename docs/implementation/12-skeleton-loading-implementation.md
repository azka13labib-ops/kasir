# 12 — UI Improvements: Skeleton Loading di Seluruh Aplikasi

**Status:** SELESAI
**Tanggal Dibuat:** 2026-06-07
**Dibuat Oleh:** Antigravity (Frontend Senior Developer)

---

## Daftar Perubahan

| No | Perubahan | File yang Diubah | Status |
|----|-----------|-----------------|--------|
| 1  | Global CSS & JS Skeleton Handler | `resources/views/layouts/app.blade.php` | SELESAI |
| 2  | Skeleton Loading Dashboard | `resources/views/dashboard.blade.php` | SELESAI |
| 3  | Skeleton Loading Daftar Barang | `resources/views/barang/index.blade.php` | SELESAI |
| 4  | Skeleton Loading Detail Barang | `resources/views/barang/show.blade.php` | SELESAI |
| 5  | Skeleton Loading Daftar Kategori | `resources/views/kategori/index.blade.php` | SELESAI |
| 6  | Skeleton Loading Daftar Supplier | `resources/views/supplier/index.blade.php` | SELESAI |
| 7  | Skeleton Loading Daftar Penjualan & Pembelian | `resources/views/penjualan/index.blade.php`, `resources/views/pembelian/index.blade.php` | SELESAI |
| 8  | Skeleton Loading Detail Penjualan & Pembelian | `resources/views/penjualan/show.blade.php`, `resources/views/pembelian/show.blade.php` | SELESAI |
| 9  | Skeleton Loading Form Input Transaksi Baru | `resources/views/penjualan/create.blade.php`, `resources/views/pembelian/create.blade.php` | SELESAI |

---

## CARA IMPLEMENTASI SECARA GLOBAL

### 1. CSS & JS di Layout Utama (`layouts/app.blade.php`)
- **CSS Utility:** Kita menggunakan class bawaan Tailwind `animate-pulse` dan `bg-gray-200` atau `bg-gray-300` sebagai basis warna skeleton agar selaras dengan skema warna kasir.
- **JS Transition:** Kita menambahkan skrip kecil di bagian bawah layout untuk memantau pemuatan halaman:
  - Saat DOM siap (`DOMContentLoaded`), data asli yang awalnya dibungkus class `.real-content` akan ditampilkan (menghilangkan class `hidden`).
  - Elemen tiruan yang dibungkus class `.skeleton-placeholder` akan disembunyikan (menambahkan class `hidden`).
  - Ini memastikan transisi mulus dan instan tanpa merusak data asli.

### 2. Penataan Struktur Skeleton
- Setiap halaman memiliki kode HTML Skeleton yang dirender terlebih dahulu oleh Blade sebelum konten aslinya ditampilkan.
- Skeleton didesain semirip mungkin dengan layout asli:
  - Gambar menggunakan blok kotak abu-abu berdenyut.
  - Teks menggunakan garis abu-abu panjang/sedang berdenyut.
  - Badge kategori menggunakan kapsul abu-abu berdenyut.
  - Tombol aksi menggunakan kotak-kotak kecil berjejer abu-abu berdenyut.

---
