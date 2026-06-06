# 03 — Requirements

> **Navigasi:** [README](../README.md) · [Overview](./01-overview.md) · [Database](./02-database.md) · **Requirements** · [Routes](./04-routes.md) · [Folder](./05-folder.md) · [Validasi](./06-validation.md) · [Milestones](./07-milestones.md)

---

## ✅ Functional Requirements

### FR-01 · Autentikasi

| ID | Requirement |
|----|------------|
| FR-01 | Kasir dapat login menggunakan username dan password |
| FR-02 | Sistem memvalidasi kredensial dan menolak login jika salah |
| FR-03 | Kasir dapat logout dari sistem |
| FR-04 | Halaman yang membutuhkan login dilindungi middleware Laravel Auth |
| FR-05 | Akses ilegal diredirect ke halaman login |

---

### FR-02 · Manajemen Kategori

| ID | Requirement |
|----|------------|
| FR-06 | Kasir dapat menambah kategori baru |
| FR-07 | Kasir dapat melihat daftar semua kategori |
| FR-08 | Kasir dapat mengubah data kategori |
| FR-09 | Kasir dapat menghapus kategori |
| FR-10 | Tabel kategori memiliki fitur pencarian |
| FR-11 | Tabel kategori menggunakan pagination |

---

### FR-03 · Manajemen Barang

| ID | Requirement |
|----|------------|
| FR-12 | Kasir dapat menambah barang baru beserta gambar |
| FR-13 | Kasir dapat melihat daftar semua barang |
| FR-14 | Kasir dapat mengubah data barang |
| FR-15 | Kasir dapat menghapus data barang |
| FR-16 | Tabel barang memiliki fitur pencarian |
| FR-17 | Tabel barang menggunakan pagination |
| FR-18 | Jika stok barang = 0, barang tidak dapat dipilih saat penjualan |

---

### FR-04 · Manajemen Pembeli

| ID | Requirement |
|----|------------|
| FR-19 | Kasir dapat menambah data pembeli baru |
| FR-20 | Kasir dapat melihat daftar semua pembeli |
| FR-21 | Kasir dapat mengubah data pembeli |
| FR-22 | Kasir dapat menghapus data pembeli |
| FR-23 | Tabel pembeli memiliki fitur pencarian dan pagination |

---

### FR-05 · Manajemen Supplier

| ID | Requirement |
|----|------------|
| FR-24 | Kasir dapat menambah data supplier baru |
| FR-25 | Kasir dapat melihat daftar semua supplier |
| FR-26 | Kasir dapat mengubah data supplier |
| FR-27 | Kasir dapat menghapus data supplier |
| FR-28 | Tabel supplier memiliki fitur pencarian dan pagination |

---

### FR-06 · Manajemen Penjualan

| ID | Requirement |
|----|------------|
| FR-29 | Kasir dapat membuat transaksi penjualan baru |
| FR-30 | Dalam satu transaksi, kasir dapat memilih lebih dari satu barang |
| FR-31 | Sistem otomatis menghitung `total_harga` = jumlah × harga satuan |
| FR-32 | Saat transaksi berhasil, stok barang otomatis **berkurang** |
| FR-33 | Kasir dapat melihat riwayat semua transaksi penjualan |
| FR-34 | Kasir dapat memfilter penjualan berdasarkan rentang tanggal |
| FR-35 | Kasir dapat mengekspor laporan penjualan ke format **PDF** |
| FR-36 | Tabel penjualan memiliki fitur pencarian dan pagination |

---

### FR-07 · Manajemen Pembelian dari Supplier

| ID | Requirement |
|----|------------|
| FR-37 | Kasir dapat mencatat pembelian barang dari supplier |
| FR-38 | Status awal pembelian adalah `pending` |
| FR-39 | Ketika status diubah ke `selesai`, stok barang otomatis **bertambah** |
| FR-40 | Kasir dapat melihat riwayat pembelian dari supplier |
| FR-41 | Kasir dapat mengubah status pembelian |
| FR-42 | Tabel pembelian memiliki fitur pencarian dan pagination |

---

### FR-08 · Pencarian & Pagination

| ID | Requirement |
|----|------------|
| FR-43 | Setiap tabel/halaman data memiliki fitur pencarian |
| FR-44 | Data ditampilkan dengan pagination (10 data per halaman) |
| FR-45 | Jika data kosong, tampilkan pesan **"Data kosong"** |

---

### FR-09 · Notifikasi & Error Handling

| ID | Requirement |
|----|------------|
| FR-46 | Setiap aksi CRUD berhasil menampilkan notifikasi sukses via **Toastr** |
| FR-47 | Setiap error atau kegagalan menampilkan notifikasi error via **Toastr** |
| FR-48 | Validasi input dilakukan di setiap form sebelum data disimpan |

---

## ⚙️ Non-Functional Requirements

| ID | Kategori | Requirement |
|----|----------|------------|
| NFR-01 | Keamanan | Proteksi akses ilegal menggunakan middleware Laravel |
| NFR-02 | Keamanan | Password disimpan dalam bentuk hash bcrypt |
| NFR-03 | Performa | Menggunakan Eloquent ORM untuk query yang efisien |
| NFR-04 | Performa | Implementasi eager loading (`with()`) untuk relasi data |
| NFR-05 | Validasi | Setiap form memiliki validasi input server-side |
| NFR-06 | UX | Notifikasi interaktif menggunakan Toastr |
| NFR-07 | Maintainability | Kode mengikuti standar MVC Laravel |

---

> ➡️ Lanjut ke [04-routes.md](./04-routes.md)