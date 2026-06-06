# 02 — Skema Database

> **Navigasi:** [README](../README.md) · [Overview](./01-overview.md) · **Database** · [Requirements](./03-requirements.md) · [Routes](./04-routes.md) · [Folder](./05-folder.md) · [Validasi](./06-validation.md) · [Milestones](./07-milestones.md)

---

## 🗄️ Daftar Tabel

Aplikasi ini menggunakan **7 tabel** yang saling berelasi.

> ℹ️ **Catatan perubahan:** Tabel `pembeli` dihapus dari skema. Kasir tidak perlu menyimpan data pembeli karena transaksi bisa langsung dicatat tanpa identitas pembeli.

---

### `login`
Menyimpan data akun kasir untuk autentikasi.

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | Primary Key, Auto Increment |
| username | VARCHAR(100) | Username kasir |
| password | VARCHAR(255) | Password (bcrypt hash) |

---

### `kategori`
Menyimpan kategori barang.

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | Primary Key, Auto Increment |
| nama | VARCHAR(100) | Nama kategori |

---

### `barang`
Menyimpan data barang yang dijual.

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | Primary Key, Auto Increment |
| nama | VARCHAR(150) | Nama barang |
| gambar | VARCHAR(255) | Path file gambar |
| kategori_id | INT (FK) | → `kategori.id` |
| stok | INT | Jumlah stok tersedia |
| harga | DECIMAL(10,2) | Harga satuan |

---

### `penjualan`
Header transaksi penjualan.

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | Primary Key, Auto Increment |
| kasir_id | INT (FK) | → `login.id` |
| tanggal_pesan | DATE | Tanggal transaksi |

---

### `detail_penjualan`
Rincian barang dalam satu transaksi penjualan.

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | Primary Key, Auto Increment |
| penjualan_id | INT (FK) | → `penjualan.id` |
| barang_id | INT (FK) | → `barang.id` |
| jumlah | INT | Jumlah barang dibeli |
| total_harga | DECIMAL(10,2) | jumlah × harga satuan |

---

### `supplier`
Menyimpan data pemasok barang.

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | Primary Key, Auto Increment |
| nama | VARCHAR(150) | Nama supplier |
| alamat | TEXT | Alamat supplier |
| kode_pos | VARCHAR(10) | Kode pos |

---

### `pembelian`
Transaksi pembelian barang dari supplier.

| Field | Tipe | Keterangan |
|-------|------|------------|
| id | INT (PK) | Primary Key, Auto Increment |
| barang_id | INT (FK) | → `barang.id` |
| supplier_id | INT (FK) | → `supplier.id` |
| jumlah | INT | Jumlah barang dibeli |
| tanggal | DATE | Tanggal pembelian |
| status | ENUM('pending','selesai') | Status pengiriman |

---

## 🔗 Relasi Antar Tabel

```
login ──────────────────┐
                        ↓
                    penjualan ──────── detail_penjualan
                                             ↑
                                          barang ──── kategori
                                             │
pembelian ───────────────────────────────────┘
    ↑
supplier
```

| Relasi | Tipe |
|--------|------|
| barang → kategori | Many to One |
| penjualan → login (kasir) | Many to One |
| detail_penjualan → penjualan | Many to One |
| detail_penjualan → barang | Many to One |
| pembelian → barang | Many to One |
| pembelian → supplier | Many to One |

---

## 🛠️ Contoh Migration Laravel

```php
// Contoh: create_penjualan_table
Schema::create('penjualan', function (Blueprint $table) {
    $table->id();
    $table->foreignId('kasir_id')->constrained('login');
    $table->date('tanggal_pesan');
    $table->timestamps();
});

// Contoh: create_barang_table
Schema::create('barang', function (Blueprint $table) {
    $table->id();
    $table->string('nama');
    $table->string('gambar')->nullable();
    $table->foreignId('kategori_id')->constrained('kategori');
    $table->integer('stok')->default(0);
    $table->decimal('harga', 10, 2);
    $table->timestamps();
});

// Contoh: create_pembelian_table
Schema::create('pembelian', function (Blueprint $table) {
    $table->id();
    $table->foreignId('barang_id')->constrained('barang');
    $table->foreignId('supplier_id')->constrained('supplier');
    $table->integer('jumlah');
    $table->date('tanggal');
    $table->enum('status', ['pending', 'selesai'])->default('pending');
    $table->timestamps();
});
```

---

> ➡️ Lanjut ke [03-requirements.md](./03-requirements.md)