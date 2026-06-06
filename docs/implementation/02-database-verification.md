# Hasil Verifikasi: Skema Database (`02-database.md`)

Berdasarkan pemeriksaan menyeluruh terhadap dokumen `docs/task/02-database.md` dan membandingkannya dengan file migrasi, model, seeder, serta file dokumentasi tugas lainnya, berikut adalah laporan hasil verifikasi dan status implementasi saat ini.

---

## 🔍 1. Hasil Pemeriksaan Dokumen `02-database.md`

Secara keseluruhan, struktur skema database yang dijabarkan dalam [02-database.md](file:///C:/laragon/www/tugas/tugas/docs/task/02-database.md) sudah **benar secara logis dan konsisten** untuk sistem Point of Sale (POS) sederhana:

1. **Struktur Tabel**:
   - Pembagian tabel master (`login`, `kategori`, `barang`, `supplier`) dan tabel transaksi (`penjualan`, `detail_penjualan`, `pembelian`) sudah sangat tepat.
   - Kolom `total_harga` di `detail_penjualan` disimpan untuk mencatat perkalian `jumlah × harga satuan` saat transaksi terjadi. Hal ini merupakan *best practice* untuk menghindari perubahan nilai historis transaksi jika harga barang diubah di kemudian hari.
   - Kolom `status` pada tabel `pembelian` menggunakan tipe ENUM (`pending`, `selesai`) untuk melacak proses penerimaan stok dari supplier secara sistematis.

2. **Relasi Antar Tabel**:
   - Hubungan foreign key (FK) sudah tepat (contohnya `barang.kategori_id` ke `kategori.id`, `detail_penjualan.penjualan_id` ke `penjualan.id`, dst.) dan tidak ada dependensi melingkar (*circular dependencies*).

3. **Contoh Migration**:
   - Contoh kode migrasi skema dalam dokumen tersebut menggunakan sintaks Laravel yang valid dan sesuai standar.

---

## ⚠️ 2. Inkonsistensi yang Ditemukan di Dokumen Lain (Terkait Database)

Meskipun dokumen [02-database.md](file:///C:/laragon/www/tugas/tugas/docs/task/02-database.md) sudah benar, terdapat **inkonsistensi besar** antara dokumen database dengan dokumen tugas lainnya terkait tabel `pembeli`:

1. **Penghapusan Tabel `pembeli`**:
   - [01-overview.md](file:///C:/laragon/www/tugas/tugas/docs/task/01-overview.md) dan [02-database.md](file:///C:/laragon/www/tugas/tugas/docs/task/02-database.md) menyatakan bahwa tabel `pembeli` **dihapus** karena kasir tidak perlu mengelola data pelanggan secara spesifik (transaksi dicatat tanpa identitas pembeli).
2. **Keterangan Kontradiktif di Dokumen Lain**:
   - [03-requirements.md](file:///C:/laragon/www/tugas/tugas/docs/task/03-requirements.md) masih mencantumkan **FR-04 (Manajemen Pembeli)** yang berisi instruksi CRUD data pembeli.
   - [04-routes.md](file:///C:/laragon/www/tugas/tugas/docs/task/04-routes.md) masih mendaftarkan rute resource `/pembeli` ke `PembeliController`.
   - [05-folder.md](file:///C:/laragon/www/tugas/tugas/docs/task/05-folder.md) (sebelumnya) sempat mengasumsikan keberadaan `Pembeli.php` dan `PembeliController.php`.
   - [07-milestones.md](file:///C:/laragon/www/tugas/tugas/docs/task/07-milestones.md) tidak mencantumkan pengerjaan Pembeli di daftar harian, yang berarti konsisten dengan keputusan **penghapusan pembeli**.

> [!IMPORTANT]
> **Rekomendasi Tindakan**: 
> Mengikuti spesifikasi utama dari `01-overview.md` dan `02-database.md`, pengerjaan fitur/tabel `pembeli` **diabaikan sepenuhnya**. Rute `/pembeli` pada `routes/web.php` tidak perlu dibuat, dan model/migration `pembeli` tidak diimplementasikan.

---

## 🛠️ 3. Status Implementasi di Sistem Saat Ini

Kami telah memeriksa struktur database nyata pada aplikasi Anda dan membandingkannya dengan spesifikasi. Berikut adalah rangkuman implementasinya:

### A. File Migration (`database/migrations`)
Semua file migrasi untuk 7 tabel telah dibuat dengan benar, terurut sesuai dependensi foreign key, dan telah berhasil dieksekusi (`Run/Ran`):
- `2026_06_05_131006_create_login_table.php` (Tabel `login`)
- `2026_06_05_131006_create_kategori_table.php` (Tabel `kategori`)
- `2026_06_05_131007_create_barang_table.php` (Tabel `barang` dengan FK ke `kategori`)
- `2026_06_05_131007_create_supplier_table.php` (Tabel `supplier`)
- `2026_06_05_131008_create_penjualan_table.php` (Tabel `penjualan` dengan FK ke `login`)
- `2026_06_05_131009_create_detail_penjualan_table.php` (Tabel `detail_penjualan` dengan FK ke `penjualan` & `barang`)
- `2026_06_05_131010_create_pembelian_table.php` (Tabel `pembelian` dengan FK ke `barang` & `supplier`)

### B. Konfigurasi Autentikasi (`app/Models/User.php`)
Model `User` Laravel telah disesuaikan agar terhubung dengan tabel `login` dan menggunakan kolom `username` sebagai pengenal autentikasi utama:
```php
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'login';
    
    protected $fillable = [
        'username',
        'password',
    ];
}
```

### C. Seeder Database (`database/seeders/DatabaseSeeder.php`)
Seeder utama telah disesuaikan untuk memasukkan kredensial awal kasir dengan username dan password terenkripsi:
```php
User::create([
    'username' => 'kasir@gmail.com', // Aturan username berupa format email
    'password' => bcrypt('password'),
]);
```

---

## 📅 4. Rekomendasi Peningkatan Skema Database (Opsional)

Jika ingin meningkatkan aspek ketahanan data (*data integrity*) dan kepatuhan sistem, berikut adalah poin-poin yang bisa diterapkan di masa mendatang:

1. **Foreign Key Deletion Constraint**:
   - Di file migrasi riil, foreign key menggunakan `onDelete('cascade')`. Namun, untuk tabel transaksi seperti `penjualan` dan `pembelian`, cascade delete dari barang/supplier/login berisiko menghapus riwayat transaksi secara tidak sengaja. 
   - *Alternatif:* Menggunakan soft deletes pada tabel master (`barang`, `supplier`, `kategori`) agar data transaksi tidak ikut terhapus.
2. **Tipe Kolom `tanggal_pesan`**:
   - Kolom `tanggal_pesan` saat ini bertipe `DATE` (hanya tanggal saja). Untuk melacak waktu transaksi kasir secara presisi, disarankan mengubah tipe kolom menjadi `DATETIME` atau `TIMESTAMP` (menggunakan `$table->timestamp('tanggal_pesan')` atau `$table->dateTime('tanggal_pesan')`).
