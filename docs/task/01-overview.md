# 01 — Overview & Deskripsi Proyek

> **Navigasi:** [README](../README.md) · **Overview** · [Database](./02-database.md) · [Requirements](./03-requirements.md) · [Routes](./04-routes.md) · [Folder](./05-folder.md) · [Validasi](./06-validation.md) · [Milestones](./07-milestones.md)

---

## 📌 Informasi Proyek

| Item | Detail |
|------|--------|
| **Nama Proyek** | Aplikasi Kasir (Point of Sale) |
| **Tipe** | Web Application |
![alt text](image.png)
| **Tanggal** | Juni 2026 |

---

## 📖 Deskripsi

Aplikasi Kasir adalah sistem **Point of Sale (POS)** berbasis web yang dibangun menggunakan framework Laravel. Sistem ini dirancang untuk membantu pengelolaan:

- Transaksi penjualan barang
- Manajemen stok barang secara otomatis
- Pembelian barang dari supplier
- Pelaporan data penjualan (ekspor PDF)

---

## 🎯 Tujuan Proyek

1. Mempermudah proses transaksi penjualan barang secara digital.
2. Mengelola stok barang secara otomatis saat terjadi penjualan maupun pembelian dari supplier.
3. Menyediakan laporan penjualan yang dapat diekspor ke format PDF.
4. Memastikan keamanan akses menggunakan sistem autentikasi Laravel.

---

## 👤 User Role

Aplikasi ini memiliki satu role yaitu **Kasir**.

### Hak Akses Kasir:
- Login dan logout ke sistem
- Mengelola data Barang, Kategori, Supplier *(CRUD)*
- Membuat dan melihat transaksi Penjualan
- Mengelola Pembelian barang dari Supplier
- Memfilter & mengekspor laporan penjualan ke PDF

> ℹ️ **Catatan:** Data pembeli tidak disimpan di sistem karena kasir tidak perlu mengelola data pembeli.

---

## 🔄 Alur Bisnis Utama

### Alur Penjualan
```
Kasir Login
  → Buat Transaksi Baru
  → Tambah Barang (bisa lebih dari 1 item)
  → Sistem cek stok (jika 0 → tidak bisa dipilih)
  → Simpan → Stok otomatis berkurang
  → Notifikasi sukses (Toastr)
```

### Alur Pembelian dari Supplier
```
Kasir Login
  → Buat Pembelian Baru
  → Pilih Barang & Supplier, input jumlah
  → Status awal = "Pending"
  → Saat barang tiba → Update Status = "Selesai"
  → Stok barang otomatis bertambah
  → Notifikasi sukses (Toastr)
```

### Alur Ekspor PDF
```
Kasir Login
  → Menu Penjualan
  → Filter berdasarkan rentang tanggal (opsional)
  → Klik "Ekspor PDF" → File PDF terunduh
```

---

> ➡️ Lanjut ke [02-database.md](./02-database.md)