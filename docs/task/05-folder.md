# 05 — Struktur Folder Proyek

> **Navigasi:** [README](../README.md) · [Overview](./01-overview.md) · [Database](./02-database.md) · [Requirements](./03-requirements.md) · [Routes](./04-routes.md) · **Folder** · [Validasi](./06-validation.md) · [Milestones](./07-milestones.md)

---

## 📁 Struktur Lengkap

```
aplikasi-kasir/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          ← Login & Logout
│   │   │   ├── DashboardController.php     ← Halaman utama
│   │   │   ├── KategoriController.php      ← CRUD Kategori
│   │   │   ├── BarangController.php        ← CRUD Barang
│   │   │   ├── SupplierController.php      ← CRUD Supplier
│   │   │   ├── PenjualanController.php     ← Penjualan + PDF
│   │   │   └── PembelianController.php     ← Pembelian Supplier
│   │   │
│   │   └── Middleware/
│   │       └── Authenticate.php            ← Proteksi route
│   │
│   └── Models/
│       ├── Login.php
│       ├── Kategori.php
│       ├── Barang.php
│       ├── Supplier.php
│       ├── Penjualan.php
│       ├── DetailPenjualan.php
│       └── Pembelian.php
│
├── database/
│   ├── migrations/
│   │   ├── ..._create_login_table.php
│   │   ├── ..._create_kategori_table.php
│   │   ├── ..._create_barang_table.php
│   │   ├── ..._create_supplier_table.php
│   │   ├── ..._create_penjualan_table.php
│   │   ├── ..._create_detail_penjualan_table.php
│   │   └── ..._create_pembelian_table.php
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── LoginSeeder.php
│       └── KategoriSeeder.php
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php               ← Template utama
│       │
│       ├── auth/
│       │   └── login.blade.php
│       │
│       ├── dashboard/
│       │   └── index.blade.php
│       │
│       ├── kategori/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       │
│       ├── barang/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── show.blade.php
│       │
│       ├── supplier/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   └── edit.blade.php
│       │
│       ├── penjualan/
│       │   ├── index.blade.php
│       │   ├── create.blade.php
│       │   ├── show.blade.php
│       │   └── pdf.blade.php               ← Template ekspor PDF
│       │
│       └── pembelian/
│           ├── index.blade.php
│           ├── create.blade.php
│           └── show.blade.php
│
├── public/
│   └── images/
│       └── barang/                         ← Upload gambar barang
│
├── routes/
│   └── web.php
│
├── docs/                                   ← Dokumentasi proyek (ini)
│   ├── README.md
│   └── task/
│       ├── 01-overview.md
│       ├── 02-database.md
│       ├── 03-requirements.md
│       ├── 04-routes.md
│       ├── 05-folder.md
│       ├── 06-validation.md
│       └── 07-milestones.md
│
├── .env                                    ← Konfigurasi DB & App
├── composer.json
└── README.md
```

---

## 🧩 Penjelasan File Penting

### `AuthController.php`
Menangani login, autentikasi session, dan logout.

### `PenjualanController.php`
Menangani transaksi penjualan termasuk:
- Menyimpan detail penjualan (multiple items)
- Mengurangi stok barang otomatis
- Mengekspor laporan ke PDF

### `PembelianController.php`
Menangani pembelian dari supplier termasuk:
- Membuat pembelian baru dengan status `pending`
- Mengupdate status ke `selesai` dan menambah stok barang

### `layouts/app.blade.php`
Template utama yang dipakai semua halaman. Berisi navbar, sidebar, dan include Toastr.

### `penjualan/pdf.blade.php`
Template Blade khusus untuk generate laporan PDF menggunakan DomPDF.

---

## 📦 Cara Setup Proyek

```bash
# 1. Clone / buat proyek Laravel baru
composer create-project laravel/laravel aplikasi-kasir

# 2. Install library PDF
composer require barryvdh/laravel-dompdf

# 3. Copy file .env dan setting database
cp .env.example .env
# Edit DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env

# 4. Generate app key
php artisan key:generate

# 5. Jalankan migration
php artisan migrate

# 6. Jalankan seeder (opsional)
php artisan db:seed

# 7. Jalankan server
php artisan serve
```

---

> ➡️ Lanjut ke [06-validation.md](./06-validation.md)