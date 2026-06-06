# 07 — Milestones & Timeline

> **Navigasi:** [README](../README.md) · [Overview](./01-overview.md) · [Database](./02-database.md) · [Requirements](./03-requirements.md) · [Routes](./04-routes.md) · [Folder](./05-folder.md) · [Validasi](./06-validation.md) · **Milestones**

---

## 🗓️ Rencana Pengerjaan (10 Hari)

| Hari | Tahapan | Selesai? |
|------|---------|----------|
| 1 | Setup Laravel + konfigurasi database & `.env` | [x] |
| 2 | Buat semua migration & seeder data dummy | [x] |
| 3 | Autentikasi: Login, Logout, Middleware | [x] |
| 4 | CRUD Kategori & Barang (+ upload gambar) | [x] |
| 5 | CRUD Supplier | [x] |
| 6 | Fitur Penjualan (multi-item + kurangi stok) | [x] |
| 7 | Fitur Detail Penjualan & tampilan invoice | [x] |
| 8 | Fitur Pembelian dari Supplier + update stok | [x] |
| 9 | Search, Pagination & Filter tanggal penjualan | [x] |
| 10 | Ekspor PDF + Toastr notifikasi + Testing akhir | [x] |

---

## ✅ Checklist Fitur

### Setup & Database
- [x] Proyek Laravel berhasil dibuat
- [x] File `.env` dikonfigurasi dengan benar
- [x] Semua tabel berhasil dimigrate (7 tabel)
- [x] Seeder berjalan dengan data dummy

### Autentikasi
- [x] Halaman login berfungsi
- [x] Login dengan username & password berhasil
- [x] Redirect ke dashboard setelah login
- [x] Middleware melindungi semua route
- [x] Logout berfungsi

### CRUD Kategori
- [x] Tampil daftar kategori + search + pagination
- [x] Form tambah kategori
- [x] Form edit kategori
- [x] Hapus kategori
- [x] Toastr muncul saat sukses/error

### CRUD Barang
- [x] Tampil daftar barang + search + pagination
- [x] Form tambah barang (dengan upload gambar)
- [x] Form edit barang
- [x] Hapus barang
- [x] Gambar tampil di tabel

### CRUD Supplier
- [x] Tampil daftar supplier + search + pagination
- [x] Form tambah supplier
- [x] Form edit supplier
- [x] Hapus supplier

### Penjualan
- [x] Form transaksi bisa pilih lebih dari 1 barang
- [x] Total harga otomatis dihitung
- [x] Stok berkurang setelah transaksi
- [x] Barang stok 0 tidak bisa dipilih
- [x] Riwayat penjualan tampil dengan pagination
- [x] Filter berdasarkan rentang tanggal
- [x] Ekspor PDF berfungsi

### Pembelian dari Supplier
- [x] Form pembelian baru (status default: pending)
- [x] Update status ke selesai
- [x] Stok bertambah otomatis saat selesai
- [x] Riwayat pembelian tampil dengan pagination

### UX & Kualitas
- [x] Pesan "Data kosong" muncul saat tidak ada data
- [x] Toastr notifikasi di semua aksi CRUD
- [x] Validasi form berjalan di semua form
- [x] Tidak ada bug/error saat testing akhir

---

## 🧪 Testing Manual

| [x] | Skenario | Expected Result |
|-----|----------|----------------|
| [x] | Login dengan data salah | Muncul pesan error |
| [x] | Login dengan data benar | Masuk ke dashboard |
| [x] | Tambah barang tanpa nama | Validasi error muncul |
| [x] | Beli barang stok = 0 | Tidak bisa dipilih |
| [x] | Penjualan berhasil | Stok berkurang, Toastr sukses muncul |
| [x] | Pembelian selesai | Stok bertambah, Toastr sukses muncul |
| [x] | Ekspor PDF | File PDF terunduh |
| [x] | Akses `/dashboard` tanpa login | Redirect ke login |

---

## 📦 Library yang Perlu Diinstall

- [x] Install Laravel: `composer create-project laravel/laravel aplikasi-kasir`
- [x] Install DomPDF: `composer require barryvdh/laravel-dompdf`
- [x] Tambahkan Toastr via CDN di layout blade

```bash
# Toastr CDN (taruh di layouts/app.blade.php)
# <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
# <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
```

---

*Semangat ngerjainnya! 💪 Centang `[x]` setiap kali kamu selesai satu task.*