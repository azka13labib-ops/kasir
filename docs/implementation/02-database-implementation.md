# Implementasi: Penyesuaian Migrasi Database dengan `02-database.md`

Berdasarkan pemeriksaan, file *migration* yang ada di dalam `database/migrations` **belum cocok** dengan spesifikasi yang tertulis di `docs/task/02-database.md`.

## 🚨 Daftar Ketidakcocokan yang Ditemukan:

1. **File Migration Kosong**  
   Semua file migration baru (seperti `2026_06_05_130034_login.php`, `..._barang.php`, dll) **masih kosong** pada *method* `up()` dan `down()`. Belum ada kode `Schema::create(...)` di dalamnya.
2. **Penamaan File Migration**  
   Penamaan file migration saat ini hanya nama tabelnya saja (contoh: `2026_06_05_130106_kategori.php`), bukan standar Laravel (contoh: `2026_06_05_130106_create_kategori_table.php`). Meski secara teknis bisa berjalan, ini menyulitkan pembacaan.
3. **Tabel Autentikasi (`login` vs `users`)**  
   Dokumen `02-database.md` mensyaratkan nama tabel autentikasi adalah `login` (dengan kolom `username`, `password`). Namun, standar bawaan Laravel menggunakan tabel `users`. Sebelumnya, kita juga sudah membuat `DatabaseSeeder` dengan format tabel `users` (menggunakan `email`). 

---

## 🛠️ Rencana Implementasi (Langkah Perbaikan)

Untuk menyesuaikan database dengan dokumen `02-database.md`, berikut adalah rencana perbaikannya:

### 1. Merapikan & Mengisi File Migration
Kita akan mengisi `method up()` dan `down()` di semua file migration yang sudah terlanjur dibuat agar sesuai spesifikasi tabel:

- **`login`**
  ```php
  Schema::create('login', function (Blueprint $table) {
      $table->id();
      $table->string('username', 100);
      $table->string('password');
      $table->timestamps(); // Opsional tapi disarankan
  });
  ```
- **`kategori`**
  ```php
  Schema::create('kategori', function (Blueprint $table) {
      $table->id();
      $table->string('nama', 100);
      $table->timestamps();
  });
  ```
- **`barang`** (harus dibuat *setelah* kategori)
  ```php
  Schema::create('barang', function (Blueprint $table) {
      $table->id();
      $table->string('nama', 150);
      $table->string('gambar')->nullable(); // Menyesuaikan varchar 255
      $table->foreignId('kategori_id')->constrained('kategori')->onDelete('cascade');
      $table->integer('stok')->default(0);
      $table->decimal('harga', 10, 2);
      $table->timestamps();
  });
  ```
- **`penjualan`** (harus dibuat *setelah* login)
  ```php
  Schema::create('penjualan', function (Blueprint $table) {
      $table->id();
      $table->foreignId('kasir_id')->constrained('login')->onDelete('cascade');
      $table->date('tanggal_pesan');
      $table->timestamps();
  });
  ```
- **`detail_penjualan`** (harus dibuat *setelah* penjualan & barang)
  ```php
  Schema::create('detail_penjualan', function (Blueprint $table) {
      $table->id();
      $table->foreignId('penjualan_id')->constrained('penjualan')->onDelete('cascade');
      $table->foreignId('barang_id')->constrained('barang')->onDelete('cascade');
      $table->integer('jumlah');
      $table->decimal('total_harga', 10, 2);
      $table->timestamps();
  });
  ```
- **`supplier`**
  ```php
  Schema::create('supplier', function (Blueprint $table) {
      $table->id();
      $table->string('nama', 150);
      $table->text('alamat');
      $table->string('kode_pos', 10);
      $table->timestamps();
  });
  ```
- **`pembelian`** (harus dibuat *setelah* barang & supplier)
  ```php
  Schema::create('pembelian', function (Blueprint $table) {
      $table->id();
      $table->foreignId('barang_id')->constrained('barang')->onDelete('cascade');
      $table->foreignId('supplier_id')->constrained('supplier')->onDelete('cascade');
      $table->integer('jumlah');
      $table->date('tanggal');
      $table->enum('status', ['pending', 'selesai'])->default('pending');
      $table->timestamps();
  });
  ```

### 2. Mengubah Model User (Autentikasi)
Karena kita akan menggunakan tabel `login` (sebagai ganti tabel `users`), maka:
1. Kita perlu menyesuaikan model `User.php` (`protected $table = 'login';`) dan menyesuaikan kolom yang dipakai untuk login menjadi `username` (bukan email).
2. Memperbarui `DatabaseSeeder.php` yang sebelumnya menggunakan email `kasir@gmail.com` menjadi `username` = `kasir`.
3. Menghapus bawaan migration tabel `users` milik Laravel agar tidak dobel.

*(Atau, alternatif lain jika lebih memilih mempertahankan `users`, kita hanya tinggal mengganti referensi di `docs/task/02-database.md` menjadi `users` alih-alih `login`. Namun rencana di atas dibuat agar kode patuh 100% pada dokumen md yang ada).*

---

### Langkah Eksekusi (Jika Anda Setuju):
1. Saya akan menulis ulang isi semua file migration yang kosong tersebut.
2. Memastikan urutan tanggal/waktu pada nama file migration tepat (karena *foreign key* mewajibkan tabel master seperti `login` dan `kategori` harus dibuat *sebelum* `penjualan` dan `barang`).
3. Menyesuaikan model `User` dan `DatabaseSeeder.php`.
4. Menjalankan `php artisan migrate:fresh --seed`.
